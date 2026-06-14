<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class ProfileController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $userId = session('user_id');
        $user = $this->userModel->find($userId);

        if (!$user) {
            return redirect()->to('/login')->with('error', 'Sesi telah habis, silakan login kembali.');
        }

        $data = [
            'title' => 'Profil Saya — SPK Toko Sembako',
            'user'  => $user
        ];

        return view('layout/main', ['content' => view('profile/index', $data)] + $data);
    }

    public function update()
    {
        $userId = session('user_id');
        
        $rules = [
            'nama'  => 'required|min_length[3]|max_length[100]',
            'email' => "required|valid_email|is_unique[users.email,id,{$userId}]",
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $dataUpdate = [
            'nama'  => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
        ];

        // Update password jika diisi
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            if (strlen($password) < 6) {
                return redirect()->back()->withInput()->with('error', 'Password minimal 6 karakter.');
            }
            $dataUpdate['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->userModel->update($userId, $dataUpdate);

        // Update session jika nama berubah
        session()->set('user_nama', $dataUpdate['nama']);

        return redirect()->to('/profile')->with('success', 'Profil berhasil diperbarui.');
    }
}
