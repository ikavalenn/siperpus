<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            return $this->_redirectByRole(session()->get('role'));
        }
        return view('auth/login');
    }

    public function proses_login()
    {
        $userModel = new UserModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $userModel->where('username', $username)->first();

        if ($user) {
            // Verifikasi (sesuaikan jika di DB menggunakan MD5/Hash)
            if ($password == $user['password']) {
                session()->set([
                    'id_user'       => $user['id_user'],
                    'username'      => $user['username'],
                    'role'          => strtolower($user['role']),
                    'logged_in'     => true
                ]);

                return $this->_redirectByRole(strtolower($user['role']));
            } else {
                return redirect()->back()->with('error', 'Password salah!');
            }
        } else {
            return redirect()->back()->with('error', 'Username tidak ditemukan!');
        }
    }

    private function _redirectByRole($role)
    {
        if ($role == 'admin') {
            // Diarahkan ke rute 'rak' (Dashboard lama)
            return redirect()->to('/rak'); 
        } else {
            return redirect()->to('/siswa/dashboard');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Berhasil keluar.');
    }
}