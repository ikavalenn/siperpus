<?php

namespace App\Controllers;

use App\Models\BukuModel;
use App\Models\PeminjamanModel;
use App\Models\UserModel;

class KepsekController extends BaseController
{
    public function dashboard()
    {
        $session = session();
        if ($session->get('role') != 'kepsek') {
            return redirect()->to('/login');
        }

        $bukuModel = new BukuModel();
        $userModel = new UserModel();
        $peminjamanModel = new PeminjamanModel();
        $db = \Config\Database::connect();

        $id_user = $session->get('id_user');
        $data['user'] = $userModel->find($id_user);

        // Menghitung total koleksi buku
        $data['total_buku'] = $bukuModel->countAllResults();

        // Menghitung total siswa terdaftar
        $data['total_siswa'] = $userModel->where('role', 'siswa')->countAllResults();

        // Data peminjaman (status 'Dipinjam')
        $data['sirkulasi_aktif'] = $peminjamanModel->where('status', 'Dipinjam')->countAllResults();

        // Menghitung total denda terkumpul
        $total_denda_query = $peminjamanModel->selectSum('denda')->get()->getRow();
        $data['total_denda'] = $total_denda_query->denda ?? 0;

        // Data untuk Chart (Distribusi Status Peminjaman)
        $data['chart_labels'] = json_encode(['Pending', 'Dipinjam', 'Kembali', 'Ditolak']);
        $chart_data = [
            $peminjamanModel->where('status', 'Pending')->countAllResults(),
            $peminjamanModel->where('status', 'Dipinjam')->countAllResults(),
            $peminjamanModel->where('status', 'Kembali')->countAllResults(),
            $peminjamanModel->where('status', 'Ditolak')->countAllResults()
        ];
        $data['chart_data'] = json_encode($chart_data);

        // Mendapatkan riwayat aktivitas terkini (10 transaksi terakhir)
        $builder = $db->table('peminjaman');
        $builder->select('peminjaman.*, buku.judul_buku');
        $builder->join('buku', 'buku.id_buku = peminjaman.id_buku');
        $builder->orderBy('peminjaman.id_pinjam', 'DESC');
        $builder->limit(10);
        $data['riwayat_terkini'] = $builder->get()->getResultArray();

        return view('kepsek/dashboard', $data);
    }
    public function laporan()
    {
        $session = session();
        if ($session->get('role') != 'kepsek' && $session->get('role') != 'admin') { return redirect()->to('/login'); }

        $userModel = new UserModel();
        $db = \Config\Database::connect();
        
        $data['user'] = $userModel->find($session->get('id_user'));

        $tgl_mulai = $this->request->getGet('tgl_mulai');
        $tgl_selesai = $this->request->getGet('tgl_selesai');

        $builder = $db->table('peminjaman');
        $builder->select('peminjaman.*, buku.judul_buku');
        $builder->join('buku', 'buku.id_buku = peminjaman.id_buku');

        if (!empty($tgl_mulai) && !empty($tgl_selesai)) {
            $builder->where('peminjaman.tgl_pinjam >=', $tgl_mulai);
            $builder->where('peminjaman.tgl_pinjam <=', $tgl_selesai);
        }

        $builder->orderBy('peminjaman.id_pinjam', 'DESC');
        $data['laporan'] = $builder->get()->getResultArray();
        $data['tgl_mulai'] = $tgl_mulai;
        $data['tgl_selesai'] = $tgl_selesai;

        return view('kepsek/laporan', $data);
    }

    public function cetak_laporan()
    {
        $session = session();
        if ($session->get('role') != 'kepsek' && $session->get('role') != 'admin') { return redirect()->to('/login'); }

        $db = \Config\Database::connect();
        $tgl_mulai = $this->request->getGet('tgl_mulai');
        $tgl_selesai = $this->request->getGet('tgl_selesai');

        $builder = $db->table('peminjaman');
        $builder->select('peminjaman.*, buku.judul_buku');
        $builder->join('buku', 'buku.id_buku = peminjaman.id_buku');

        if (!empty($tgl_mulai) && !empty($tgl_selesai)) {
            $builder->where('peminjaman.tgl_pinjam >=', $tgl_mulai);
            $builder->where('peminjaman.tgl_pinjam <=', $tgl_selesai);
        }

        $builder->orderBy('peminjaman.tgl_pinjam', 'ASC');
        $data['laporan'] = $builder->get()->getResultArray();
        $data['tgl_mulai'] = $tgl_mulai;
        $data['tgl_selesai'] = $tgl_selesai;

        return view('kepsek/cetak_laporan', $data);
    }

    public function pengguna()
    {
        $session = session();
        if ($session->get('role') != 'kepsek' && $session->get('role') != 'admin') { return redirect()->to('/login'); }

        $userModel = new UserModel();
        $data['user'] = $userModel->find($session->get('id_user'));

        // Ambil semua admin dan siswa
        $data['pengguna'] = $userModel->whereIn('role', ['admin', 'siswa'])
                                      ->orderBy('role', 'ASC')
                                      ->orderBy('nama_lengkap', 'ASC')
                                      ->findAll();

        return view('kepsek/pengguna', $data);
    }

    public function log_aktivitas()
    {
        $session = session();
        $role = $session->get('role');
        if ($role != 'kepsek' && $role != 'admin') { return redirect()->to('/login'); }

        $userModel = new UserModel();
        $db = \Config\Database::connect();

        $data['user'] = $userModel->find($session->get('id_user'));
        $data['role'] = $role;

        // Filter tanggal (opsional)
        $tgl_mulai = $this->request->getGet('tgl_mulai');
        $tgl_selesai = $this->request->getGet('tgl_selesai');

        $builder = $db->table('log_aktivitas');
        $builder->select('log_aktivitas.*, user.nama_lengkap, user.username');
        $builder->join('user', 'user.id_user = log_aktivitas.id_user', 'left');

        if (!empty($tgl_mulai) && !empty($tgl_selesai)) {
            $builder->where('log_aktivitas.created_at >=', $tgl_mulai . ' 00:00:00');
            $builder->where('log_aktivitas.created_at <=', $tgl_selesai . ' 23:59:59');
        }

        $builder->orderBy('log_aktivitas.created_at', 'DESC');
        $builder->limit(100);
        $data['logs'] = $builder->get()->getResultArray();
        $data['tgl_mulai'] = $tgl_mulai;
        $data['tgl_selesai'] = $tgl_selesai;

        return view('view_log', $data);
    }
}
