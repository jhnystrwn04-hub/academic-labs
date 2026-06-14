<?php

namespace App\Controllers;

use App\Models\ModelUser;

class Auth extends BaseController
{
    protected $modelUser;

    public function __construct()
    {
        // Inisialisasi ModelUser
        $this->modelUser = new ModelUser();
    }

    /**
     * Menampilkan halaman Login
     */
    public function login()
    {
        // Jika user sudah login, langsung arahkan ke dashboard
        if (session()->get('isLogin')) {
            return redirect()->to(base_url('dashboard'));
        }

        // Tampilkan view login (sesuai aturan view lowercase dengan underscore)
        return view('v_login');
    }

    /**
     * Memproses data submit login dari form
     */
    public function prosesLogin()
    {
        // 1. Validasi Input (Wajib ada)
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            // Jika validasi gagal, kembalikan ke halaman login beserta input sebelumnya dan pesan error
            return redirect()->to(base_url('auth/login'))->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $email    = $this->request->getPost('email');
            $password = (string) $this->request->getPost('password'); // Casting ke string untuk fungsi password_verify

            // Cari user berdasarkan email
            $user = $this->modelUser->getUserByEmail($email);

            // Verifikasi user ditemukan dan password cocok
            if ($user && password_verify($password, $user['password'])) {
                
                // Set Data Session sesuai aturan
                session()->set([
                    'id_user' => $user['id_user'],
                    'nama'    => $user['nama'],
                    'email'   => $user['email'],
                    'role'    => $user['role'],
                    'isLogin' => true
                ]);

                // Redirect berdasarkan Role
                if ($user['role'] === 'admin') {
                    return redirect()->to(base_url('dashboard'));
                } else {
                    // Jika role pengguna biasa, arahkan ke halaman pemetaan
                    return redirect()->to(base_url('Lokasi/pemetaan'));
                }
            } else {
                // Jika user tidak ditemukan atau password salah
                return redirect()->to(base_url('auth/login'))->with('error', 'Email atau password salah!');
            }
        } catch (\Exception $e) {
            // Handle error database atau sistem
            return redirect()->to(base_url('auth/login'))->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan halaman Register
     */
    public function register()
    {
        // Jika user sudah login, arahkan ke dashboard
        if (session()->get('isLogin')) {
            return redirect()->to(base_url('dashboard'));
        }

        // Tampilkan view register
        return view('v_register');
    }

    /**
     * Memproses data submit register dari form
     */
    public function prosesRegister()
    {
        // 1. Validasi Input
        $rules = [
            'nama'             => 'required',
            'email'            => 'required|valid_email|is_unique[tbl_users.email]',
            'password'         => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]'
        ];

        // Pesan error kustom untuk register (opsional, untuk kejelasan)
        $messages = [
            'email' => [
                'is_unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain.'
            ],
            'confirm_password' => [
                'matches' => 'Konfirmasi password tidak cocok dengan password.'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            // Jika validasi gagal
            return redirect()->to(base_url('auth/register'))->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            // Siapkan data user baru
            $data = [
                'nama'     => $this->request->getPost('nama'),
                'email'    => $this->request->getPost('email'),
                // Wajib di-hash sesuai aturan
                'password' => password_hash((string)$this->request->getPost('password'), PASSWORD_DEFAULT),
                'role'     => 'pengguna' // Secara default pendaftar baru menjadi 'pengguna'
            ];

            // Insert ke database via ModelUser
            $this->modelUser->insertUser($data);

            // Redirect ke login dengan pesan sukses
            return redirect()->to(base_url('auth/login'))->with('success', 'Registrasi berhasil! Silakan login.');
        } catch (\Exception $e) {
            // Handle error
            return redirect()->to(base_url('auth/register'))->withInput()->with('error', 'Gagal mendaftar: ' . $e->getMessage());
        }
    }

    /**
     * Memproses Log Out
     */
    public function logout()
    {
        // Hancurkan semua session
        session()->destroy();
        
        // Arahkan kembali ke halaman login
        return redirect()->to(base_url('auth/login'))->with('success', 'Anda telah berhasil logout.');
    }
}