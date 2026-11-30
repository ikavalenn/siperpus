<?php

namespace App\Controllers;

use App\Models\BukuModel;
use App\Models\UserModel;
use App\Models\PeminjamanModel;
use App\Models\RakModel;

class Admin extends BaseController
{
    public function dashboard()
    {
        // Cek apakah session role benar-benar admin
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Silakan login sebagai admin terlebih dahulu!');
        }

        $bukuModel = new BukuModel();
        $userModel = new UserModel();
        $peminjamanModel = new PeminjamanModel();

        // 1. Total Buku
        $total_buku = $bukuModel->countAllResults();

        // 2. Buku Dipinjam (status = 'Dipinjam')
        $buku_dipinjam = $peminjamanModel->where('status', 'Dipinjam')->countAllResults();

        // 3. Anggota Aktif (role = 'siswa')
        $anggota_aktif = $userModel->where('role', 'siswa')->countAllResults();

        // 4. Peminjaman Terlambat (status = 'Dipinjam' & tgl_kembali < hari ini)
        $today = date('Y-m-d');
        $peminjaman_terlambat = $peminjamanModel->where('status', 'Dipinjam')
                                               ->where('tgl_kembali <', $today)
                                               ->countAllResults();

        // Tabel Buku Terbaru (beserta informasi nama rak)
        $buku_terbaru = $bukuModel->select('buku.*, rak.nama_rak, rak.lokasi')
                                  ->join('rak', 'rak.id_rak = buku.id_rak', 'left')
                                  ->orderBy('buku.id_buku', 'DESC')
                                  ->limit(7)
                                  ->findAll();

        $data = [
            'title'                => 'Dashboard Admin',
            'subtitle'             => 'Statistik & Ringkasan Perpustakaan MTs Islamiyah',
            'page_icon'            => 'fas fa-chart-line',
            'active_menu'          => 'dashboard',
            'total_buku'           => $total_buku,
            'buku_dipinjam'        => $buku_dipinjam,
            'anggota_aktif'        => $anggota_aktif,
            'peminjaman_terlambat' => $peminjaman_terlambat,
            'buku_terbaru'         => $buku_terbaru,
            'user'                 => [
                'nama_lengkap' => session()->get('nama_lengkap') ?? 'Admin SIPERPUS',
                'username'     => session()->get('username') ?? 'admin',
                'role'         => session()->get('role') ?? 'admin'
            ]
        ];

        return view('admin/dashboard', $data);
    }

    public function katalog()
    {
        return (new BukuController())->index();
    }
}
