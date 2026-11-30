<?php

namespace App\Controllers;

use App\Models\PeminjamanModel;
use App\Models\UserModel;

class Siswa extends BaseController
{
    public function dashboard()
    {
        $session = session();
        $db = \Config\Database::connect();
        
        $id_user = $session->get('id_user');

        $userModel = new UserModel();
        $data['user'] = $userModel->find($id_user);

        // BAGIAN YANG DIPERBAIKI
        $builder = $db->table('peminjaman');
        $builder->select('peminjaman.*, buku.judul_buku as judul'); // Pakai as judul agar sinkron
        $builder->join('buku', 'buku.id_buku = peminjaman.id_buku');
        $builder->where('peminjaman.id_user', $id_user);
        $data['pinjaman'] = $builder->get()->getResultArray();

        $terlambat = 0;
        foreach ($data['pinjaman'] as $p) {
            // Gunakan isset untuk jaga-jaga jika kolom tgl_kembali kosong
            if (isset($p['tgl_kembali']) && $p['status'] == 'Dipinjam' && strtotime($p['tgl_kembali']) < time()) {
                $terlambat++;
            }
        }
        $data['jumlah_terlambat'] = $terlambat;

        return view('siswa/dashboard', $data);
    }

    public function buku()
    {
        $session = session();
        $id_user = $session->get('id_user');
        $userModel = new UserModel();
        $data['user'] = $userModel->find($id_user);

        $bukuModel = new \App\Models\BukuModel();
        $keyword = $this->request->getGet('keyword');

        $query = $bukuModel->select('buku.*, rak.nama_rak')
                           ->join('rak', 'rak.id_rak = buku.id_rak', 'left');
        
        if ($keyword) {
            $query = $query->groupStart()
                           ->like('buku.judul_buku', $keyword)
                           ->orLike('buku.penulis', $keyword)
                           ->orLike('buku.genre', $keyword)
                           ->groupEnd();
        }

        $data['daftar_buku'] = $query->findAll();
        $data['keyword'] = $keyword;

        return view('siswa/buku', $data);
    }

    public function pinjam()
    {
        $session = session();
        $id_user = $session->get('id_user');
        
        $userModel = new UserModel();
        $user = $userModel->find($id_user);

        $id_buku = $this->request->getPost('id_buku');
        $bukuModel = new \App\Models\BukuModel();
        $buku = $bukuModel->find($id_buku);

        if (!$buku) {
            return redirect()->back()->with('error', 'Buku tidak ditemukan.');
        }

        if ($buku['stok'] <= 0) {
            return redirect()->back()->with('error', 'Stok buku habis!');
        }

        $peminjamanModel = new PeminjamanModel();
        $existing = $peminjamanModel->where('id_user', $id_user)
                                    ->where('id_buku', $id_buku)
                                    ->whereIn('status', ['Dipinjam', 'Pending'])
                                    ->first();
        if ($existing) {
            return redirect()->back()->with('error', 'Anda masih memiliki peminjaman aktif atau pengajuan pending untuk buku ini.');
        }

        $peminjamanModel->save([
            'id_user'     => $id_user,
            'nama_siswa'  => $user['nama_lengkap'],
            'kelas'       => $user['kelas'],
            'id_buku'     => $id_buku,
            'tgl_pinjam'  => null,
            'tgl_kembali' => null,
            'status'      => 'Pending',
            'denda'       => 0
        ]);

        $bukuModel->update($id_buku, ['stok' => $buku['stok'] - 1]);

        return redirect()->to('/siswa/dashboard')->with('success', 'Pengajuan peminjaman berhasil dibuat. Silakan tunggu persetujuan Admin.');
    }

    public function profil()
    {
        $session = session();
        $id_user = $session->get('id_user');

        $userModel = new UserModel();
        $data['user'] = $userModel->find($id_user);

        // Hitung statistik peminjaman user
        $db = \Config\Database::connect();
        $data['total_pinjam'] = $db->table('peminjaman')->where('id_user', $id_user)->countAllResults();
        $data['total_aktif'] = $db->table('peminjaman')->where('id_user', $id_user)->where('status', 'Dipinjam')->countAllResults();
        $data['total_selesai'] = $db->table('peminjaman')->where('id_user', $id_user)->where('status', 'Kembali')->countAllResults();

        return view('siswa/profil', $data);
    }

    public function update_profil()
    {
        $session = session();
        $id_user = $session->get('id_user');

        $userModel = new UserModel();

        $updateData = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'kelas'        => $this->request->getPost('kelas'),
        ];

        // Update password hanya jika diisi
        $password_baru = $this->request->getPost('password_baru');
        if (!empty($password_baru)) {
            $updateData['password'] = md5($password_baru);
        }

        $userModel->update($id_user, $updateData);

        // Update session data
        $session->set('nama_lengkap', $updateData['nama_lengkap']);

        return redirect()->to('/siswa/profil')->with('success', 'Profil berhasil diperbarui!');
    }


}