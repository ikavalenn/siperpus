<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    // Nama tabel di database kamu
    protected $table      = 'user'; 
    
    // Nama kolom kunci utama
    protected $primaryKey = 'id_user';

    // Daftar kolom yang diizinkan untuk diisi/diubah melalui aplikasi
    // Sesuaikan dengan kolom yang sudah kamu tambahkan di phpMyAdmin sebelumnya
    protected $allowedFields = [
        'username', 
        'password', 
        'role', 
        'nama_lengkap', 
        'kelas', 
        'foto_profil'
    ];

    // Mengaktifkan fitur otomatis mencatat waktu (opsional)
    protected $useTimestamps = false;
}