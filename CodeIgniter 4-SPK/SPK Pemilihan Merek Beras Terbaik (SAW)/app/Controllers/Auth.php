<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session('logged_in')) {
            return redirect()->to('/dashboard');
        }
        return redirect()->to('/login');
    }

    public function login()
    {
        if (session('logged_in')) {
            return redirect()->to('/dashboard');
        }

        $data = [
            'title' => 'Login — SPK Pemilihan Merek Beras Terbaik'
        ];
        
        return view('auth/login', $data);
    }

    public function proses()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', 'Validasi gagal, pastikan format email benar.');
            return redirect()->back()->withInput();
        }

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            session()->setFlashdata('error', 'Email atau password salah');
            return redirect()->to('/login');
        }

        $sessionData = [
            'user_id'    => $user['id'],
            'user_nama'  => $user['nama'],
            'user_email' => $user['email'],
            'user_role'  => $user['role'],
            'logged_in'  => true
        ];
        
        session()->set($sessionData);
        session()->setFlashdata('success', 'Selamat datang, ' . $user['nama'] . '!');

        return redirect()->to('/dashboard');
    }

    public function logout()
    {
        session()->destroy();
        session()->setFlashdata('info', 'Berhasil logout');
        return redirect()->to('/login');
    }
}