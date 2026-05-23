<?php
namespace App\Controllers;

class Admin extends BaseController {
    public function dashboard() {
        // Cek apakah session role benar-benar admin
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/')->with('error', 'Akses ditolak!');
        }

        // Return ke view admin kamu
        return view('admin/dashboard'); 
    }
}