<?php

namespace App\Controllers;

use App\Models\RakModel;

class RakController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        
        $data['total_rak']   = $db->table('rak')->countAll();
        $data['total_buku']  = $db->table('buku')->countAll();
        $data['total_pinjam']= $db->table('peminjaman')->where('status', 'Dipinjam')->countAll();
        
        $rakModel = new \App\Models\RakModel();
        $data['daftar_rak'] = $rakModel->findAll();

        return view('view_rak', $data);
    }

    public function tambah()
    {
        return view('view_tambah_rak');
    }

    public function simpan()
    {
        $rakModel = new RakModel();
        $rakModel->save([
            'nama_rak' => $this->request->getPost('nama_rak'),
            'lokasi'   => $this->request->getPost('lokasi'),
        ]);
        return redirect()->to('/');
    }

    public function edit($id)
    {
        $rakModel = new RakModel();
        $data['rak'] = $rakModel->find($id);
        return view('view_edit_rak', $data);
    }

    public function update()
    {
        $rakModel = new RakModel();
        $id = $this->request->getPost('id_rak');
        $rakModel->update($id, [
            'nama_rak' => $this->request->getPost('nama_rak'),
            'lokasi'   => $this->request->getPost('lokasi'),
        ]);
        return redirect()->to('/');
    }

    public function hapus($id)
    {
        $rakModel = new RakModel();
        $rakModel->delete($id);
        return redirect()->to('/');
    }
}