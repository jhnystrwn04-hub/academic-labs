<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserManagement extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Manajemen User — SPK Pemilihan Dompet Digital',
            'users' => $this->userModel->orderBy('id', 'DESC')->findAll()
        ];

        return view('user/index', $data);
    }

    public function tambah()
    {
        $data = [
            'title' => 'Tambah User — SPK Pemilihan Dompet Digital',
            'roles' => ['admin', 'operator', 'user']
        ];

        return view('user/create', $data);
    }

    public function simpan()
    {
        $rules = [
            'nama'     => 'required|min_length[3]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[admin,operator,user]'
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', 'Gagal menyimpan data. Pastikan format email benar dan belum digunakan, serta password minimal 6 karakter.');
            return redirect()->to('/user/tambah')->withInput();
        }

        $this->userModel->insert([
            'nama'     => $this->request->getPost('nama'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => $this->request->getPost('role'),
        ]);

        session()->setFlashdata('success', 'User berhasil ditambahkan.');
        return redirect()->to('/user');
    }

    public function edit($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            session()->setFlashdata('error', 'User tidak ditemukan.');
            return redirect()->to('/user');
        }

        $data = [
            'title' => 'Edit User — SPK Pemilihan Dompet Digital',
            'user'  => $user,
            'roles' => ['admin', 'operator', 'user']
        ];

        return view('user/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'nama'  => 'required|min_length[3]',
            'email' => "required|valid_email|is_unique[users.email,id,{$id}]",
            'role'  => 'required|in_list[admin,operator,user]'
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', 'Gagal mengupdate data. Pastikan format email benar dan belum digunakan.');
            return redirect()->to('/user/edit/' . $id)->withInput();
        }

        $updateData = [
            'nama'  => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'role'  => $this->request->getPost('role'),
        ];

        // Update password hanya jika diisi
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $updateData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $updateData);

        // Jika admin mengupdate akunnya sendiri, perbarui session
        if ($id == session('user_id')) {
            session()->set([
                'user_nama'  => $updateData['nama'],
                'user_email' => $updateData['email'],
                'user_role'  => $updateData['role']
            ]);
        }

        session()->setFlashdata('success', 'Data user berhasil diperbarui.');
        return redirect()->to('/user');
    }

    public function hapus($id)
    {
        if ($id == session('user_id')) {
            session()->setFlashdata('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang login.');
            return redirect()->to('/user');
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            session()->setFlashdata('error', 'User tidak ditemukan.');
            return redirect()->to('/user');
        }

        $this->userModel->delete($id);
        session()->setFlashdata('success', 'User berhasil dihapus.');
        return redirect()->to('/user');
    }
}
