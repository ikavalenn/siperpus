<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model
{
    protected $table            = 'peminjaman';
    protected $primaryKey       = 'id_pinjam';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'id_user',
        'id_buku',
        'nama_siswa',
        'kelas',
        'status',
        'tgl_pinjam',
        'tgl_kembali',
        'tgl_realisasi',
        'denda'
    ];
}
