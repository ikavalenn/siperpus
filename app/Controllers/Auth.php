<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\LogModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            return $this->_redirectByRole(session()->get('role'));
        }
        return view('auth/login');
    }

    public function register()
    {
        if (session()->get('logged_in')) {
            return $this->_redirectByRole(session()->get('role'));
        }
        return view('auth/register');
    }

    public function proses_register()
    {
        $userModel = new UserModel();
        $nama_lengkap = $this->request->getPost('nama_lengkap');
        $kelas = $this->request->getPost('kelas');
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        if (empty($nama_lengkap) || empty($kelas) || empty($username) || empty($password)) {
            return redirect()->back()->with('error', 'Semua field wajib diisi!')->withInput();
        }

        $exists = $userModel->where('username', $username)->first();
        if ($exists) {
            return redirect()->back()->with('error', 'Username sudah digunakan!')->withInput();
        }

        $userModel->save([
            'nama_lengkap' => $nama_lengkap,
            'kelas'        => $kelas,
            'username'     => $username,
            'password'     => password_hash($password, PASSWORD_DEFAULT),
            'role'         => 'siswa',
            'foto_profil'  => 'default.jpg'
        ]);

        return redirect()->to('/login')->with('success', 'Pendaftaran berhasil! Silakan login.');
    }

    public function proses_login()
    {
        $userModel = new UserModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $userModel->where('username', $username)->first();

        if ($user) {
            // Verifikasi (sesuaikan jika di DB menggunakan MD5/Hash)
            if (password_verify($password, $user['password']) || $password == $user['password']) {
                session()->set([
                    'id_user'       => $user['id_user'],
                    'username'      => $user['username'],
                    'nama_lengkap'  => $user['nama_lengkap'],
                    'role'          => strtolower($user['role']),
                    'logged_in'     => true
                ]);

                LogModel::catat($user['id_user'], strtolower($user['role']), 'Login ke sistem sebagai ' . ucfirst($user['role']));

                // Cek apakah ada redirect_url (contoh dari scan QR Code)
                $redirect_url = session()->get('redirect_url');
                if ($redirect_url) {
                    session()->remove('redirect_url');
                    return redirect()->to('/' . $redirect_url);
                }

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
            return redirect()->to('/admin/dashboard'); 
        } elseif ($role == 'kepsek') {
            return redirect()->to('/kepsek/dashboard');
        } else {
            return redirect()->to('/siswa/dashboard');
        }
    }

    public function logout()
    {
        $session = session();
        if ($session->get('logged_in')) {
            LogModel::catat($session->get('id_user'), $session->get('role'), 'Logout dari sistem');
        }
        $session->destroy();
        return redirect()->to('/')->with('success', 'Berhasil keluar.');
    }
}