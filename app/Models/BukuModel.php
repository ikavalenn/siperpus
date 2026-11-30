<?php

namespace App\Models;

use CodeIgniter\Model;

class BukuModel extends Model
{
    protected $table            = 'buku';
    protected $primaryKey       = 'id_buku';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'id_rak',
        'judul_buku',
        'penulis',
        'genre',
        'penerbit',
        'sinopsis',
        'tahun_terbit',
        'isbn',
        'stok',
        'status_buku'
    ];

    // ── ATURAN VALIDASI FORM (Tambah & Edit) ──
    protected $validationRules = [
        'judul_buku'   => 'required|min_length[3]|max_length[255]',
        'id_rak'       => 'required|numeric',
        'penulis'      => 'permit_empty|max_length[100]',
        'genre'        => 'permit_empty|max_length[50]',
        'penerbit'     => 'permit_empty|max_length[100]',
        'tahun_terbit' => 'permit_empty|exact_length[4]|numeric',
        'isbn'         => 'permit_empty|max_length[30]',
        'stok'         => 'required|numeric|greater_than_equal_to[0]',
        'status_buku'  => 'permit_empty|in_list[Tersedia,Dipinjam]'
    ];

    protected $validationMessages = [
        'judul_buku' => [
            'required'   => 'Judul buku wajib diisi.',
            'min_length' => 'Judul buku minimal harus 3 karakter.',
            'max_length' => 'Judul buku maksimal 255 karakter.'
        ],
        'id_rak' => [
            'required' => 'Lokasi rak penyimpanan buku wajib dipilih.',
            'numeric'  => 'Pilihan rak buku tidak valid.'
        ],
        'tahun_terbit' => [
            'exact_length' => 'Tahun terbit harus 4 digit angka (contoh: 2024).',
            'numeric'      => 'Tahun terbit harus berupa angka.'
        ],
        'stok' => [
            'required'              => 'Jumlah stok buku wajib diisi.',
            'numeric'               => 'Jumlah stok harus berupa angka.',
            'greater_than_equal_to' => 'Jumlah stok tidak boleh bernilai negatif.'
        ]
    ];

    protected $skipValidation = false;

    /**
     * Query Builder Pencarian & Filter Multi-Kriteria
     *
     * @param string|null $keyword   Kata kunci (Judul atau Penulis)
     * @param string|null $kategori  Kategori/Genre buku
     * @param int|null    $id_rak    ID Rak penyimpanan
     * @param int|null    $tahun     Tahun terbit
     * @return $this
     */
    public function filterBuku($keyword = null, $kategori = null, $id_rak = null, $tahun = null)
    {
        $this->select('buku.*, rak.nama_rak, rak.lokasi')
             ->join('rak', 'rak.id_rak = buku.id_rak', 'left');

        // 1. Pencarian berdasarkan Judul, Penulis, atau ISBN
        if (!empty($keyword)) {
            $this->groupStart()
                 ->like('buku.judul_buku', $keyword)
                 ->orLike('buku.penulis', $keyword)
                 ->orLike('buku.isbn', $keyword)
                 ->groupEnd();
        }

        // 2. Filter Kategori (genre)
        if (!empty($kategori)) {
            $this->where('buku.genre', $kategori);
        }

        // 3. Filter Rak Penyimpanan
        if (!empty($id_rak)) {
            $this->where('buku.id_rak', $id_rak);
        }

        // 4. Filter Tahun Terbit
        if (!empty($tahun)) {
            $this->where('buku.tahun_terbit', $tahun);
        }

        return $this->orderBy('buku.id_buku', 'DESC');
    }

    /**
     * Mendapatkan daftar tahun terbit unik untuk dropdown filter
     *
     * @return array
     */
    public function getDaftarTahun()
    {
        return $this->distinct()
                    ->select('tahun_terbit')
                    ->where('tahun_terbit IS NOT NULL')
                    ->where('tahun_terbit !=', 0)
                    ->orderBy('tahun_terbit', 'DESC')
                    ->findAll();
    }
}
