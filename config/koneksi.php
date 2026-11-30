<?php
// config/koneksi.php
// File koneksi database MySQLi native untuk kemudahan konfigurasi hosting

$host = "localhost";
$user = "root";
$pass = "";
$db   = "siperpus";

// Membuat koneksi database native (bisa digunakan untuk script native apa saja)
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
