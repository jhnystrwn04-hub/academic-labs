<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * initController adalah metode bawaan CI4 yang berjalan persis setelah __construct.
     * Sangat cocok untuk meletakkan logika proteksi/redirect sebelum method lain dieksekusi.
     */
    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        // Proteksi keamanan: Tendang jika bukan admin
        if (session()->get('role') !== 'admin') {
            header('Location: ' . base_url('dashboard'));
            exit;
        }
    }

    // 1. Index: Menampilkan semua user KECUALI yang sedang login
    public function index()
    {
        $currentUserId = session()->get('user_id');
        
        $data = [
            'title' => 'Manajemen User',
            'users' => $this->userModel->where('id !=', $currentUserId)->findAll()
        ];
        
        return view('user/index', $data);
    }

    // 2. Create: Menampilkan form (Opsional jika Anda pakai modal di index)
    public function create()
    {
        $data = ['title' => 'Tambah User'];
        return view('user/create', $data);
    }

    // Fungsi untuk memproses penambahan user baru
    public function store()
    {
        $username = $this->request->getPost('username');
        
        // Cek apakah username sudah ada untuk mencegah duplikat
        if ($this->userModel->where('username', $username)->first()) {
            return redirect()->back()->withInput()->with('error', 'Username sudah terdaftar! Gunakan username lain.');
        }

        $this->userModel->save([
            'username' => $username,
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => $this->request->getPost('role')
        ]);

        return redirect()->to('/users')->with('success', 'User baru berhasil ditambahkan.');
    }

    // 3. Update Role & Username (Edit info dasar)
    public function update($id)
    {
        $username = $this->request->getPost('username');

        // Cek apakah username dipakai oleh user lain (selain dirinya sendiri)
        $existing = $this->userModel->where('username', $username)->where('id !=', $id)->first();
        if ($existing) {
            return redirect()->back()->with('error', 'Gagal update! Username sudah dipakai user lain.');
        }

        $this->userModel->update($id, [
            'username' => $username,
            'role'     => $this->request->getPost('role')
        ]);

        return redirect()->to('/users')->with('success', 'Data user berhasil diperbarui.');
    }

    // 4. Reset Password: Admin mengubah password user lain
    public function resetPassword($id)
    {
        $newPassword = $this->request->getPost('new_password');

        if (empty($newPassword)) {
            return redirect()->back()->with('error', 'Password baru tidak boleh kosong.');
        }

        $this->userModel->update($id, [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);

        return redirect()->to('/users')->with('success', 'Password user berhasil di-reset.');
    }

    // 5. Delete: Menghapus user
    public function delete($id)
    {
        // Pengecekan ganda agar admin tidak menghapus dirinya sendiri dari URL
        if ($id == session()->get('user_id')) {
            return redirect()->to('/users')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri!');
        }

        $this->userModel->delete($id);
        return redirect()->to('/users')->with('success', 'Akun user berhasil dihapus.');
    }
}