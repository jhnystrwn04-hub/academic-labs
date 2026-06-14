<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        // Jika sudah login, tendang ke dashboard
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        
        return view('auth/login');
    }

    public function process()
    {
        $userModel = new UserModel();
        
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        
        $user = $userModel->where('username', $username)->first();

        // Verifikasi keberadaan user dan kecocokan password
        if ($user && password_verify($password, $user['password'])) {
            
            // Logika Fallback: Jika field 'nama' dari database kosong/null, gunakan 'username'
            $namaLengkap = !empty($user['nama']) ? $user['nama'] : $user['username'];

            // Set data session termasuk data profil baru
            $sessionData = [
                'user_id'      => $user['id'],
                'username'     => $user['username'],
                'role'         => $user['role'],
                'nama'         => $namaLengkap,
                'email'        => $user['email'],
                'no_hp'        => $user['no_hp'],
                'foto_profile' => $user['foto_profile'] ?? 'default.png',
                'isLoggedIn'   => true
            ];
            session()->set($sessionData);
            
            return redirect()->to('/dashboard'); // Pastikan route /dashboard nanti dibuat
        }

        // Jika gagal
        return redirect()->back()->with('error', 'Username atau password salah!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth/login');
    }
}