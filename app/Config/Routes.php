<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- RUTE PUBLIK ---
$routes->get('/', 'Auth::login'); 
$routes->get('login', 'Auth::login');
$routes->post('auth/proses_login', 'Auth::proses_login');
$routes->get('logout', 'Auth::logout');
$routes->get('auth/logout', 'Auth::logout');

// --- RUTE TERPROTEKSI ---
$routes->group('', ['filter' => 'auth'], function($routes) {
    // Admin akan diarahkan ke Manajemen Rak sebagai Dashboard
    $routes->get('rak', 'RakController::index');
    
    // Fitur Manajemen lainnya
    $routes->get('rak/tambah', 'RakController::tambah');
    $routes->post('rak/simpan', 'RakController::simpan');
    $routes->get('rak/edit/(:num)', 'RakController::edit/$1');
    $routes->post('rak/update', 'RakController::update');
    $routes->get('rak/hapus/(:num)', 'RakController::hapus/$1');

    $routes->get('buku/rak/(:num)', 'BukuController::lihat/$1');
    $routes->get('buku/tambah/(:num)', 'BukuController::tambah/$1');
    $routes->post('buku/simpan', 'BukuController::simpan');
    $routes->get('buku/edit/(:num)', 'BukuController::edit/$1');
    $routes->post('buku/update', 'BukuController::update');
    $routes->get('buku/hapus/(:num)', 'BukuController::hapus/$1');

    $routes->get('peminjaman', 'PeminjamanController::index');
    $routes->get('peminjaman/tambah/(:num)', 'PeminjamanController::form_pinjam/$1');
    $routes->post('peminjaman/simpan', 'PeminjamanController::simpan_pinjam');
    $routes->get('peminjaman/kembalikan/(:num)', 'PeminjamanController::kembalikan/$1');

    // Dashboard khusus Siswa
    $routes->get('siswa/dashboard', 'Siswa::dashboard');
});