<?php

namespace App\Models;

use CodeIgniter\Model;

class LogModel extends Model
{
    protected $table            = 'log_aktivitas';
    protected $primaryKey       = 'id_log';
    protected $allowedFields    = ['id_user', 'role', 'aksi', 'created_at'];
    protected $useTimestamps    = false;

    /**
     * Simpan log aktivitas ke database
     *
     * @param int    $id_user  ID user yang melakukan aksi
     * @param string $role     Role user (admin, kepsek, siswa)
     * @param string $aksi     Deskripsi aksi yang dilakukan
     */
    public static function catat($id_user, $role, $aksi)
    {
        $logModel = new self();
        $logModel->save([
            'id_user'    => $id_user,
            'role'       => $role,
            'aksi'       => $aksi,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
