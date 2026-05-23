<?php

namespace App\Models;

use CodeIgniter\Model;

class BukuModel extends Model
{
    protected $table      = 'buku';
    protected $primaryKey = 'id_buku';

    protected $allowedFields = [
        'id_rak',
        'judul_buku',
        'penulis',
        'genre',
        'stok',
        'status_buku'
    ];
}