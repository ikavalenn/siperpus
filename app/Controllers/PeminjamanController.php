<?php

namespace App\Controllers;

use App\Models\PeminjamanModel;
use App\Models\BukuModel;

class PeminjamanController extends BaseController
{
    public function index()
    {
        $peminjamanModel = new PeminjamanModel();
        
        $data['daftar_pinjam'] = $peminjamanModel->select('peminjaman.*, buku.judul_buku')
                                                ->join('buku', 'buku.id_buku = peminjaman.id_buku')
                                                ->orderBy('peminjaman.id_pinjam', 'DESC') // Sesuaikan dengan DB
                                                ->findAll();

        return view('view_peminjaman', $data);
    }

    public function simpan_pinjam()
    {
        $peminjamanModel = new PeminjamanModel();
        $bukuModel = new BukuModel();
        
        $id_buku = $this->request->getPost('id_buku');
        $buku = $bukuModel->find($id_buku);

        if ($buku['stok'] <= 0) {
            return redirect()->back()->with('error', 'Stok buku habis!');
        }
        
        $peminjamanModel->save([
            'nama_siswa' => $this->request->getPost('nama_siswa'),
            'kelas'      => $this->request->getPost('kelas'),
            'id_buku'    => $id_buku,
            'tgl_pinjam' => date('Y-m-d'), // Sesuaikan dengan DB
            'status'     => 'Dipinjam'
        ]);

        $bukuModel->update($id_buku, ['stok' => $buku['stok'] - 1]);

        return redirect()->to(base_url('peminjaman'))->with('success', 'Buku berhasil dipinjam.');
    }
    // Pastikan fungsi ini ada di dalam PeminjamanController
    public function form_pinjam($id_buku)
    {
        $bukuModel = new \App\Models\BukuModel();
        $data['buku'] = $bukuModel->find($id_buku);
        
        if (!$data['buku']) {
            return redirect()->to('/rak')->with('error', 'Buku tidak ditemukan');
        }

        return view('view_form_pinjam', $data);
    }

    public function kembalikan($id_pinjam)
    {
        $peminjamanModel = new PeminjamanModel();
        $bukuModel = new BukuModel();

        $pinjam = $peminjamanModel->find($id_pinjam);

        if ($pinjam && $pinjam['status'] == 'Dipinjam') {
            $peminjamanModel->update($id_pinjam, [
                'status'      => 'Kembali',
                'tgl_kembali' => date('Y-m-d') // Sesuaikan dengan DB
            ]);

            $buku = $bukuModel->find($pinjam['id_buku']);
            $bukuModel->update($pinjam['id_buku'], ['stok' => $buku['stok'] + 1]);
        }

        return redirect()->to(base_url('peminjaman'))->with('success', 'Buku telah dikembalikan.');
    }
}