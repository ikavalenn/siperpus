<?php

namespace App\Controllers;

use App\Models\RakModel;
use App\Models\LogModel;

class RakController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        
        $data['total_rak']   = $db->table('rak')->countAll();
        $data['total_buku']  = $db->table('buku')->countAll();
        $data['total_pinjam']= $db->table('peminjaman')->where('status', 'Dipinjam')->countAll();
        
        // Data untuk Chart (Peminjaman 7 Hari Terakhir)
        $chart_labels = [];
        $chart_data = [];
        for($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $chart_labels[] = date('d M', strtotime($date));
            $count = $db->table('peminjaman')->where('tgl_pinjam', $date)->countAllResults();
            $chart_data[] = $count;
        }
        $data['chart_labels'] = json_encode($chart_labels);
        $data['chart_data'] = json_encode($chart_data);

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

        $session = session();
        LogModel::catat($session->get('id_user'), $session->get('role'), 'Menambahkan rak baru: "' . $this->request->getPost('nama_rak') . '" di lokasi ' . $this->request->getPost('lokasi'));

        return redirect()->to('/rak');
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

        $session = session();
        LogModel::catat($session->get('id_user'), $session->get('role'), 'Mengupdate data rak #' . $id . ': "' . $this->request->getPost('nama_rak') . '"');

        return redirect()->to('/rak');
    }

    public function hapus($id)
    {
        $rakModel = new RakModel();
        $rak = $rakModel->find($id);
        $namaRak = $rak ? $rak['nama_rak'] : 'ID #' . $id;

        $rakModel->delete($id);

        $session = session();
        LogModel::catat($session->get('id_user'), $session->get('role'), 'Menghapus rak: "' . $namaRak . '"');

        return redirect()->to('/rak');
    }
}