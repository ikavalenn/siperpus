<?php

namespace App\Controllers;

use App\Models\BukuModel;
use App\Models\RakModel;

class BukuController extends BaseController
{
    public function lihat($id_rak)
    {
        $bukuModel = new BukuModel();
        $rakModel  = new RakModel();

        $keyword      = $this->request->getGet('keyword');
        $genre_filter = $this->request->getGet('genre');

        $data['rak']          = $rakModel->find($id_rak);
        $data['keyword']      = $keyword;
        $data['genre_filter'] = $genre_filter;

        // Query buku dengan filter keyword + genre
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

        // Hitung jumlah buku per genre untuk badge angka di tombol filter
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

    public function simpan()
    {
        $bukuModel = new BukuModel();
        $id_rak = $this->request->getPost('id_rak');

        $bukuModel->save([
            'id_rak'      => $id_rak,
            'judul_buku'  => $this->request->getPost('judul_buku'),
            'penulis'     => $this->request->getPost('penulis'),
            'genre'       => $this->request->getPost('genre') ?: 'Lainnya',
            'stok'        => $this->request->getPost('stok'),
            'status_buku' => 'Tersedia'
        ]);

        return redirect()->to(base_url('buku/rak/' . $id_rak));
    }

    public function edit($id_buku)
    {
        $bukuModel = new BukuModel();
        $rakModel  = new RakModel();

        $data['buku'] = $bukuModel->find($id_buku);
        $data['rak']  = $rakModel->find($data['buku']['id_rak']);

        return view('view_edit_buku', $data);
    }

    public function update()
    {
        $bukuModel = new BukuModel();
        $id_buku = $this->request->getPost('id_buku');
        $id_rak  = $this->request->getPost('id_rak');

        $bukuModel->update($id_buku, [
            'judul_buku' => $this->request->getPost('judul_buku'),
            'penulis'    => $this->request->getPost('penulis'),
            'genre'      => $this->request->getPost('genre') ?: 'Lainnya',
            'stok'       => $this->request->getPost('stok'),
        ]);

        return redirect()->to(base_url('buku/rak/' . $id_rak));
    }

    public function hapus($id_buku)
    {
        $bukuModel = new BukuModel();
        $buku = $bukuModel->find($id_buku);

        if ($buku) {
            $id_rak = $buku['id_rak'];
            $bukuModel->delete($id_buku);
            return redirect()->to(base_url('buku/rak/' . $id_rak));
        }

        return redirect()->to('/');
    }
}
