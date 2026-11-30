<?php

namespace App\Controllers;

use App\Models\BukuModel;
use App\Models\RakModel;
use App\Models\LogModel;

class BukuController extends BaseController
{
    /**
     * 1 & 2 & 3. Pencarian, Filter Multi-Kriteria, dan Pagination Buku
     */
    public function index()
    {
        $bukuModel = new BukuModel();
        $rakModel  = new RakModel();

        // Mengambil parameter query string dari form pencarian/filter
        $keyword  = trim($this->request->getGet('keyword') ?? '');
        $kategori = trim($this->request->getGet('kategori') ?? '');
        $id_rak   = trim($this->request->getGet('id_rak') ?? '');
        $tahun    = trim($this->request->getGet('tahun') ?? '');

        // Menyiapkan query builder dengan method filter dari model
        $bukuModel->filterBuku($keyword, $kategori, $id_rak, $tahun);

        // 3. Pagination data buku (10 data per halaman, grup pager 'buku')
        $daftar_buku = $bukuModel->paginate(10, 'buku');
        $pager       = $bukuModel->pager;

        // Data pendukung untuk dropdown filter
        $daftar_rak   = $rakModel->orderBy('nama_rak', 'ASC')->findAll();
        $daftar_tahun = $bukuModel->getDaftarTahun();
        $daftar_genre = ['Romance', 'Thriller', 'Islami', 'Sains', 'Sejarah', 'Motivasi', 'Fiksi', 'Lainnya'];

        $data = [
            'title'          => 'Katalog & Pencarian Buku',
            'subtitle'       => 'Pencarian, Filter Rak, dan Inventaris Pustaka',
            'page_icon'      => 'fas fa-book',
            'active_menu'    => 'katalog',
            'daftar_buku'    => $daftar_buku,
            'pager'          => $pager,
            'daftar_rak'     => $daftar_rak,
            'daftar_tahun'   => $daftar_tahun,
            'daftar_genre'   => $daftar_genre,
            'filter'         => [
                'keyword'  => $keyword,
                'kategori' => $kategori,
                'id_rak'   => $id_rak,
                'tahun'    => $tahun
            ]
        ];

        return view('admin/katalog_buku', $data);
    }

    /**
     * Tampilan buku per rak tertentu
     */
    public function lihat($id_rak)
    {
        $bukuModel = new BukuModel();
        $rakModel  = new RakModel();

        $keyword      = $this->request->getGet('keyword');
        $genre_filter = $this->request->getGet('genre');

        $data['rak']          = $rakModel->find($id_rak);
        if (!$data['rak']) {
            return redirect()->to('/rak')->with('error', 'Rak buku tidak ditemukan.');
        }
        $data['keyword']      = $keyword;
        $data['genre_filter'] = $genre_filter;

        $query = $bukuModel->where('id_rak', $id_rak);

        if ($genre_filter && $genre_filter !== '') {
            $query = $query->where('genre', $genre_filter);
        }

        if ($keyword) {
            $query = $query->groupStart()
                           ->like('judul_buku', $keyword)
                           ->orLike('penulis', $keyword)
                           ->groupEnd();
        }

        $data['daftar_buku'] = $query->findAll();

        $semua = $bukuModel->where('id_rak', $id_rak)->findAll();
        $genre_counts = [];
        foreach ($semua as $b) {
            $g = $b['genre'] ?? 'Lainnya';
            $genre_counts[$g] = ($genre_counts[$g] ?? 0) + 1;
        }
        $data['genre_counts'] = $genre_counts;

        return view('view_buku', $data);
    }

    public function tambah($id_rak)
    {
        $rakModel = new RakModel();
        $data['rak'] = $rakModel->find($id_rak);
        return view('view_tambah_buku', $data);
    }

    /**
     * 4. Validasi input form saat admin menambah data buku
     */
    public function simpan()
    {
        $bukuModel = new BukuModel();

        // Aturan validasi input form
        $rules = [
            'judul_buku'   => 'required|min_length[3]|max_length[255]',
            'id_rak'       => 'required|numeric',
            'penulis'      => 'permit_empty|max_length[100]',
            'genre'        => 'permit_empty|max_length[50]',
            'penerbit'     => 'permit_empty|max_length[100]',
            'tahun_terbit' => 'permit_empty|exact_length[4]|numeric',
            'isbn'         => 'permit_empty|max_length[30]',
            'stok'         => 'required|numeric|greater_than_equal_to[0]'
        ];

        $messages = [
            'judul_buku' => [
                'required'   => 'Judul buku wajib diisi.',
                'min_length' => 'Judul buku minimal harus memiliki 3 karakter.',
                'max_length' => 'Judul buku maksimal 255 karakter.'
            ],
            'id_rak' => [
                'required' => 'Lokasi rak buku wajib dipilih.',
                'numeric'  => 'Pilihan rak tidak valid.'
            ],
            'tahun_terbit' => [
                'exact_length' => 'Tahun terbit harus 4 digit angka (contoh: 2024).',
                'numeric'      => 'Tahun terbit harus berupa angka.'
            ],
            'stok' => [
                'required'              => 'Jumlah stok buku wajib diisi.',
                'numeric'               => 'Stok harus berupa angka.',
                'greater_than_equal_to' => 'Jumlah stok tidak boleh bernilai negatif.'
            ]
        ];

        // Validasi input
        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $id_rak = $this->request->getPost('id_rak');
        $judul  = $this->request->getPost('judul_buku');

        $bukuModel->save([
            'id_rak'       => $id_rak,
            'judul_buku'   => $judul,
            'penulis'      => $this->request->getPost('penulis'),
            'genre'        => $this->request->getPost('genre') ?: 'Lainnya',
            'penerbit'     => $this->request->getPost('penerbit'),
            'sinopsis'     => $this->request->getPost('sinopsis'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit') ?: null,
            'isbn'         => $this->request->getPost('isbn'),
            'stok'         => $this->request->getPost('stok'),
            'status_buku'  => 'Tersedia'
        ]);

        $session = session();
        LogModel::catat($session->get('id_user'), $session->get('role'), 'Menambahkan buku baru: "' . $judul . '"');

        return redirect()->to(base_url('buku/rak/' . $id_rak))->with('success', 'Buku "' . $judul . '" berhasil ditambahkan!');
    }

    public function edit($id_buku)
    {
        $bukuModel = new BukuModel();
        $rakModel  = new RakModel();

        $data['buku'] = $bukuModel->find($id_buku);
        if (!$data['buku']) {
            return redirect()->to('/buku')->with('error', 'Data buku tidak ditemukan.');
        }

        $data['rak'] = $rakModel->find($data['buku']['id_rak']);
        return view('view_edit_buku', $data);
    }

    /**
     * 4. Validasi input form saat admin mengedit data buku
     */
    public function update()
    {
        $bukuModel = new BukuModel();
        $id_buku   = $this->request->getPost('id_buku');
        $id_rak    = $this->request->getPost('id_rak');

        $rules = [
            'judul_buku'   => 'required|min_length[3]|max_length[255]',
            'penulis'      => 'permit_empty|max_length[100]',
            'genre'        => 'permit_empty|max_length[50]',
            'penerbit'     => 'permit_empty|max_length[100]',
            'tahun_terbit' => 'permit_empty|exact_length[4]|numeric',
            'isbn'         => 'permit_empty|max_length[30]',
            'stok'         => 'required|numeric|greater_than_equal_to[0]'
        ];

        $messages = [
            'judul_buku' => [
                'required'   => 'Judul buku wajib diisi.',
                'min_length' => 'Judul buku minimal harus 3 karakter.',
                'max_length' => 'Judul buku maksimal 255 karakter.'
            ],
            'tahun_terbit' => [
                'exact_length' => 'Tahun terbit harus 4 digit angka (contoh: 2024).',
                'numeric'      => 'Tahun terbit harus berupa angka.'
            ],
            'stok' => [
                'required'              => 'Jumlah stok buku wajib diisi.',
                'numeric'               => 'Stok harus berupa angka.',
                'greater_than_equal_to' => 'Jumlah stok tidak boleh bernilai negatif.'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $judul = $this->request->getPost('judul_buku');

        $bukuModel->update($id_buku, [
            'judul_buku'   => $judul,
            'penulis'      => $this->request->getPost('penulis'),
            'genre'        => $this->request->getPost('genre') ?: 'Lainnya',
            'penerbit'     => $this->request->getPost('penerbit'),
            'sinopsis'     => $this->request->getPost('sinopsis'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit') ?: null,
            'isbn'         => $this->request->getPost('isbn'),
            'stok'         => $this->request->getPost('stok'),
        ]);

        $session = session();
        LogModel::catat($session->get('id_user'), $session->get('role'), 'Mengupdate data buku: "' . $judul . '"');

        return redirect()->to(base_url('buku/rak/' . $id_rak))->with('success', 'Data buku berhasil diperbarui!');
    }

    public function hapus($id_buku)
    {
        $bukuModel = new BukuModel();
        $buku = $bukuModel->find($id_buku);

        if ($buku) {
            $id_rak = $buku['id_rak'];
            $judul  = $buku['judul_buku'];
            $bukuModel->delete($id_buku);

            $session = session();
            LogModel::catat($session->get('id_user'), $session->get('role'), 'Menghapus buku: "' . $judul . '"');

            return redirect()->to(base_url('buku/rak/' . $id_rak))->with('success', 'Buku "' . $judul . '" berhasil dihapus.');
        }

        return redirect()->to('/');
    }

    public function detail($id_buku)
    {
        $bukuModel = new BukuModel();
        $rakModel  = new RakModel();

        $buku = $bukuModel->find($id_buku);

        if (!$buku) {
            return $this->response->setJSON(['error' => 'Buku tidak ditemukan'])->setStatusCode(404);
        }

        $rak = $rakModel->find($buku['id_rak']);
        $buku['nama_rak'] = $rak ? $rak['nama_rak'] : '-';
        $buku['lokasi_rak'] = $rak ? $rak['lokasi'] : '-';

        return $this->response->setJSON($buku);
    }

    public function cetak_barcode($id_rak)
    {
        $bukuModel = new BukuModel();
        $rakModel  = new RakModel();

        $data['rak']  = $rakModel->find($id_rak);
        $data['buku'] = $bukuModel->where('id_rak', $id_rak)->findAll();

        if (empty($data['buku'])) {
            return redirect()->to(base_url('buku/rak/' . $id_rak))->with('error', 'Tidak ada buku di rak ini untuk dicetak.');
        }

        return view('view_cetak_barcode', $data);
    }

    public function scan($id_buku)
    {
        $bukuModel = new BukuModel();
        $buku = $bukuModel->find($id_buku);

        if (!$buku) {
            return redirect()->to('/')->with('error', 'Buku tidak ditemukan.');
        }

        $session = session();
        if (!$session->get('logged_in')) {
            $session->set('redirect_url', 'qr/buku/' . $id_buku);
            return redirect()->to('/login')->with('success', 'Silakan login terlebih dahulu untuk meminjam buku ini.');
        }

        if ($session->get('role') != 'siswa') {
            return redirect()->to('/')->with('error', 'Fitur peminjaman via QR Code hanya untuk Siswa.');
        }

        $rakModel = new RakModel();
        $rak = $rakModel->find($buku['id_rak']);
        
        $data['buku'] = $buku;
        $data['rak']  = $rak;
        $data['user'] = (new \App\Models\UserModel())->find($session->get('id_user'));

        return view('siswa/view_scan_buku', $data);
    }
}
