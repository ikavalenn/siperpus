<?php

namespace App\Controllers;

use App\Models\PeminjamanModel;
use App\Models\BukuModel;
use App\Models\UserModel;
use App\Models\LogModel;
use Config\Database;

class PeminjamanController extends BaseController
{
    /**
     * Menampilkan daftar transaksi peminjaman
     */
    public function index()
    {
        $db = Database::connect();
        $builder = $db->table('peminjaman');
        $builder->select('peminjaman.*, buku.judul_buku')
                ->join('buku', 'buku.id_buku = peminjaman.id_buku', 'left')
                ->orderBy('peminjaman.id_pinjam', 'DESC');

        $data['daftar_pinjam'] = $builder->get()->getResultArray();

        return view('view_peminjaman', $data);
    }

    /**
     * Menampilkan formulir peminjaman untuk buku tertentu
     */
    public function form_pinjam($id_buku)
    {
        $bukuModel = new BukuModel();
        $userModel = new UserModel();

        $data['buku'] = $bukuModel->find($id_buku);
        if (!$data['buku']) {
            return redirect()->to('/rak')->with('error', 'Buku tidak ditemukan.');
        }

        $data['siswa'] = $userModel->where('role', 'siswa')
                                  ->orderBy('nama_lengkap', 'ASC')
                                  ->findAll();

        return view('view_form_pinjam', $data);
    }

    /**
     * 1. PROSES TRANSAKSI PEMINJAMAN BUKU
     * - Validasi ketersediaan buku & stok
     * - Mencatat ID Anggota, ID Buku, Tanggal Pinjam (hari ini)
     * - Menghitung Tanggal Jatuh Tempo otomatis +7 hari
     * - Mengurangi stok buku secara atomik
     * - Mencatat aktivitas ke LogModel
     */
    public function simpan_pinjam()
    {
        // 1. Validasi input request
        $rules = [
            'id_buku' => 'required|numeric',
            'id_user' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Data buku atau anggota tidak valid.');
        }

        $id_buku = (int) $this->request->getPost('id_buku');
        $id_user = (int) $this->request->getPost('id_user');

        $db        = Database::connect();
        $userModel = new UserModel();

        // Ambil data anggota/siswa
        $user = $userModel->find($id_user);
        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'Data anggota/siswa tidak ditemukan.');
        }

        $nama_siswa = $this->request->getPost('nama_siswa') ?: $user['nama_lengkap'];
        $kelas      = $this->request->getPost('kelas') ?: ($user['kelas'] ?? '-');

        // Mulai Database Transaction untuk integritas data (ACID)
        $db->transBegin();

        try {
            // Ambil data buku dengan query lock / pengecekan stok terkini
            $buku = $db->table('buku')->where('id_buku', $id_buku)->get()->getRowArray();

            if (!$buku) {
                $db->transRollback();
                return redirect()->back()->with('error', 'Buku tidak ditemukan dalam database.');
            }

            if ((int) $buku['stok'] <= 0) {
                $db->transRollback();
                return redirect()->back()->with('error', 'Stok buku "' . $buku['judul_buku'] . '" saat ini sedang habis!');
            }

            // 1. Tanggal Pinjam (hari ini) & Tanggal Jatuh Tempo (+7 hari otomatis)
            $tgl_pinjam  = date('Y-m-d');
            $tgl_kembali = date('Y-m-d', strtotime('+7 days'));

            // 2. Insert data peminjaman menggunakan Query Builder
            $dataPinjam = [
                'id_user'       => $id_user,
                'id_buku'       => $id_buku,
                'nama_siswa'    => $nama_siswa,
                'kelas'         => $kelas,
                'tgl_pinjam'    => $tgl_pinjam,
                'tgl_kembali'   => $tgl_kembali,
                'tgl_realisasi' => null,
                'denda'         => 0,
                'status'        => 'Dipinjam'
            ];

            $db->table('peminjaman')->insert($dataPinjam);

            // 3. Pengurangan stok buku secara atomik (-1)
            $db->table('buku')
               ->where('id_buku', $id_buku)
               ->set('stok', 'stok - 1', false)
               ->update();

            // Selesaikan transaksi
            if ($db->transStatus() === false) {
                $db->transRollback();
                return redirect()->back()->with('error', 'Terjadi kesalahan sistem saat memproses peminjaman.');
            }

            $db->transCommit();

            // 4. Catat aktivitas transaksi ke LogModel
            $session = session();
            $id_petugas = $session->get('id_user') ?? $id_user;
            $role       = $session->get('role') ?? 'admin';
            
            LogModel::catat(
                $id_petugas,
                $role,
                'Mencatat peminjaman buku "' . $buku['judul_buku'] . '" untuk siswa: ' . $nama_siswa . ' (Jatuh tempo: ' . date('d/m/Y', strtotime($tgl_kembali)) . ')'
            );

            return redirect()->to(base_url('peminjaman'))->with('success', 'Peminjaman berhasil dicatat! Batas waktu pengembalian: ' . date('d/m/Y', strtotime($tgl_kembali)));

        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Gagal memproses peminjaman: ' . $e->getMessage());
        }
    }

    /**
     * 2 & 3. PROSES PENGEMBALIAN BUKU & KALKULASI DENDA
     * - Tanggal pengembalian aktual (hari ini)
     * - Menghitung selisih hari keterlambatan otomatis
     * - Kalkulasi denda Rp1.000 / hari keterlambatan
     * - Menambah kembali stok buku (+1)
     * - Mencatat aktivitas ke LogModel
     */
    public function kembalikan($id_pinjam)
    {
        $id_pinjam = (int) $id_pinjam;
        $db = Database::connect();

        // Ambil data transaksi peminjaman
        $pinjam = $db->table('peminjaman')
                     ->select('peminjaman.*, buku.judul_buku')
                     ->join('buku', 'buku.id_buku = peminjaman.id_buku', 'left')
                     ->where('peminjaman.id_pinjam', $id_pinjam)
                     ->get()
                     ->getRowArray();

        if (!$pinjam) {
            return redirect()->to(base_url('peminjaman'))->with('error', 'Data transaksi peminjaman tidak ditemukan.');
        }

        if ($pinjam['status'] !== 'Dipinjam') {
            return redirect()->to(base_url('peminjaman'))->with('error', 'Buku pada transaksi ini sudah pernah dikembalikan atau belum disetujui.');
        }

        // 2. Tanggal pengembalian aktual
        $tgl_realisasi = date('Y-m-d');
        $tgl_kembali   = $pinjam['tgl_kembali'];

        // 3. Kalkulasi Keterlambatan dan Denda
        $hari_terlambat = 0;
        $denda          = 0;
        $tarif_denda    = 1000; // Rp1.000 per hari keterlambatan

        if (!empty($tgl_kembali)) {
            $waktu_jatuh_tempo = strtotime($tgl_kembali);
            $waktu_kembali     = strtotime($tgl_realisasi);

            // Jika tanggal pengembalian aktual melewati tanggal jatuh tempo
            if ($waktu_kembali > $waktu_jatuh_tempo) {
                $selisih_detik  = $waktu_kembali - $waktu_jatuh_tempo;
                $hari_terlambat = (int) floor($selisih_detik / 86400); // 1 hari = 86400 detik
                $denda          = $hari_terlambat * $tarif_denda;
            }
        }

        // Mulai Database Transaction
        $db->transBegin();

        try {
            // Update status transaksi peminjaman
            $db->table('peminjaman')
               ->where('id_pinjam', $id_pinjam)
               ->update([
                   'status'        => 'Kembali',
                   'tgl_realisasi' => $tgl_realisasi,
                   'denda'         => $denda
               ]);

            // Kembalikan stok buku secara atomik (+1)
            $db->table('buku')
               ->where('id_buku', $pinjam['id_buku'])
               ->set('stok', 'stok + 1', false)
               ->update();

            if ($db->transStatus() === false) {
                $db->transRollback();
                return redirect()->to(base_url('peminjaman'))->with('error', 'Gagal memproses pengembalian buku.');
            }

            $db->transCommit();

            // 4. Catat aktivitas transaksi pengembalian ke LogModel
            $session = session();
            $judul   = $pinjam['judul_buku'] ?? ('Buku ID #' . $pinjam['id_buku']);
            
            $pesanLog = 'Menerima pengembalian buku "' . $judul . '" dari ' . $pinjam['nama_siswa'];
            if ($denda > 0) {
                $pesanLog .= ' (Terlambat ' . $hari_terlambat . ' hari, Denda: Rp ' . number_format($denda, 0, ',', '.') . ')';
            } else {
                $pesanLog .= ' (Tepat waktu, Tanpa denda)';
            }

            LogModel::catat(
                $session->get('id_user') ?? 1,
                $session->get('role') ?? 'admin',
                $pesanLog
            );

            // Susun pesan notifikasi untuk pengguna
            $notif = 'Buku "' . $judul . '" berhasil dikembalikan.';
            if ($denda > 0) {
                $notif .= ' Keterlambatan: ' . $hari_terlambat . ' hari. Total denda: Rp ' . number_format($denda, 0, ',', '.') . '.';
            } else {
                $notif .= ' Pengembalian tepat waktu tanpa denda.';
            }

            return redirect()->to(base_url('peminjaman'))->with('success', $notif);

        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->to(base_url('peminjaman'))->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Persetujuan pengajuan pinjam dari siswa
     */
    public function setujui($id_pinjam)
    {
        $db = Database::connect();
        $pinjam = $db->table('peminjaman')->where('id_pinjam', $id_pinjam)->get()->getRowArray();

        if ($pinjam && $pinjam['status'] === 'Pending') {
            $tgl_pinjam  = date('Y-m-d');
            $tgl_kembali = date('Y-m-d', strtotime('+7 days'));

            $db->table('peminjaman')->where('id_pinjam', $id_pinjam)->update([
                'status'      => 'Dipinjam',
                'tgl_pinjam'  => $tgl_pinjam,
                'tgl_kembali' => $tgl_kembali
            ]);

            $session = session();
            LogModel::catat(
                $session->get('id_user') ?? 1,
                $session->get('role') ?? 'admin',
                'Menyetujui peminjaman #' . $id_pinjam . ' (Siswa: ' . $pinjam['nama_siswa'] . ')'
            );

            return redirect()->to(base_url('peminjaman'))->with('success', 'Peminjaman disetujui. Jatuh tempo: ' . date('d/m/Y', strtotime($tgl_kembali)));
        }

        return redirect()->to(base_url('peminjaman'))->with('error', 'Gagal menyetujui peminjaman.');
    }

    /**
     * Penolakan pengajuan pinjam dari siswa
     */
    public function tolak($id_pinjam)
    {
        $db = Database::connect();
        $pinjam = $db->table('peminjaman')->where('id_pinjam', $id_pinjam)->get()->getRowArray();

        if ($pinjam && $pinjam['status'] === 'Pending') {
            $db->transBegin();

            $db->table('peminjaman')->where('id_pinjam', $id_pinjam)->update([
                'status' => 'Ditolak'
            ]);

            // Kembalikan stok buku
            $db->table('buku')
               ->where('id_buku', $pinjam['id_buku'])
               ->set('stok', 'stok + 1', false)
               ->update();

            $db->transCommit();

            $session = session();
            LogModel::catat(
                $session->get('id_user') ?? 1,
                $session->get('role') ?? 'admin',
                'Menolak peminjaman #' . $id_pinjam . ' (Siswa: ' . $pinjam['nama_siswa'] . ')'
            );

            return redirect()->to(base_url('peminjaman'))->with('success', 'Peminjaman ditolak dan stok dikembalikan.');
        }

        return redirect()->to(base_url('peminjaman'))->with('error', 'Gagal menolak peminjaman.');
    }

    /**
     * Cetak Struk Peminjaman
     */
    public function struk($id_pinjam)
    {
        $db = Database::connect();
        $builder = $db->table('peminjaman');
        $builder->select('peminjaman.*, buku.judul_buku, buku.penulis, buku.isbn')
                ->join('buku', 'buku.id_buku = peminjaman.id_buku', 'left')
                ->where('peminjaman.id_pinjam', $id_pinjam);

        $data['pinjam'] = $builder->get()->getRowArray();

        if (!$data['pinjam']) {
            return redirect()->back()->with('error', 'Data peminjaman tidak ditemukan.');
        }

        // Keamanan: Siswa hanya bisa mencetak struk miliknya sendiri
        $session = session();
        if ($session->get('role') === 'siswa') {
            if ($data['pinjam']['id_user'] != $session->get('id_user')) {
                return redirect()->to('/siswa/dashboard')->with('error', 'Akses ditolak.');
            }
        }

        return view('view_struk', $data);
    }
}
