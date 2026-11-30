<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- RUTE PUBLIK ---
$routes->get('/', 'Auth::login'); 
$routes->get('login', 'Auth::login');
$routes->post('auth/proses_login', 'Auth::proses_login');
$routes->get('register', 'Auth::register');
$routes->post('auth/proses_register', 'Auth::proses_register');
$routes->get('logout', 'Auth::logout');
$routes->get('auth/logout', 'Auth::logout');

// Rute untuk Scan QR Code
$routes->get('qr/buku/(:num)', 'BukuController::scan/$1');

// --- RUTE TERPROTEKSI ---
$routes->group('', ['filter' => 'auth'], function($routes) {
    // Dashboard & Katalog Admin
    $routes->get('admin/dashboard', 'Admin::dashboard');
    $routes->get('admin/katalog', 'BukuController::index');

    // Admin akan diarahkan ke Manajemen Rak sebagai Dashboard
    $routes->get('rak', 'RakController::index');
    
    // Fitur Manajemen lainnya
    $routes->get('rak/tambah', 'RakController::tambah');
    $routes->post('rak/simpan', 'RakController::simpan');
    $routes->get('rak/edit/(:num)', 'RakController::edit/$1');
    $routes->post('rak/update', 'RakController::update');
    $routes->get('rak/hapus/(:num)', 'RakController::hapus/$1');

    // Manajemen & Pencarian Buku
    $routes->get('buku', 'BukuController::index');
    $routes->get('buku/rak/(:num)', 'BukuController::lihat/$1');
    $routes->get('buku/tambah/(:num)', 'BukuController::tambah/$1');
    $routes->post('buku/simpan', 'BukuController::simpan');
    $routes->get('buku/edit/(:num)', 'BukuController::edit/$1');
    $routes->post('buku/update', 'BukuController::update');
    $routes->get('buku/hapus/(:num)', 'BukuController::hapus/$1');
    $routes->get('buku/cetak_barcode/(:num)', 'BukuController::cetak_barcode/$1');
    $routes->get('buku/detail/(:num)', 'BukuController::detail/$1');

    $routes->get('peminjaman', 'PeminjamanController::index');
    $routes->get('peminjaman/tambah/(:num)', 'PeminjamanController::form_pinjam/$1');
    $routes->post('peminjaman/simpan', 'PeminjamanController::simpan_pinjam');
    $routes->get('peminjaman/kembalikan/(:num)', 'PeminjamanController::kembalikan/$1');
    $routes->get('peminjaman/setujui/(:num)', 'PeminjamanController::setujui/$1');
    $routes->get('peminjaman/tolak/(:num)', 'PeminjamanController::tolak/$1');
    $routes->get('peminjaman/struk/(:num)', 'PeminjamanController::struk/$1');

    // Dashboard khusus Siswa
    $routes->get('siswa/dashboard', 'Siswa::dashboard');
    $routes->get('siswa/buku', 'Siswa::buku');
    $routes->post('siswa/pinjam', 'Siswa::pinjam');
    $routes->get('siswa/profil', 'Siswa::profil');
    $routes->post('siswa/update_profil', 'Siswa::update_profil');

    // Dashboard khusus Kepala Sekolah
    $routes->get('kepsek/dashboard', 'KepsekController::dashboard');
    $routes->get('kepsek/laporan', 'KepsekController::laporan');
    $routes->get('kepsek/cetak_laporan', 'KepsekController::cetak_laporan');
    $routes->get('kepsek/pengguna', 'KepsekController::pengguna');
    $routes->get('log_aktivitas', 'KepsekController::log_aktivitas');
});