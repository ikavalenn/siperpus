<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model
{
    protected $table            = 'peminjaman';
    protected $primaryKey       = 'id_pinjam'; // Sesuai DB Anda
    protected $allowedFields    = ['nama_siswa', 'kelas', 'id_buku', 'status', 'tgl_pinjam', 'tgl_kembali', 'id_user'];
}