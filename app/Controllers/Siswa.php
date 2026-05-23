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
}