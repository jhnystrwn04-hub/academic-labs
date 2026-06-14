<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class ProfileController extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $userId = session('user_id');
        $user = $userModel->find($userId);

        $data = [
            'title' => 'Profil Pengguna',
            'user'  => $user
        ];

        return view('user/profile', $data);
    }

    public function update()
    {
        $userModel = new UserModel();
        $userId = session('user_id');
        
        $rules = [
            'nama'  => 'required|min_length[3]|max_length[100]',
            'email' => "required|valid_email|is_unique[users.email,id,{$userId}]",
        ];

        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui profil: ' . implode(', ', $this->validator->getErrors()));
        }

        $dataToUpdate = [
            'nama'  => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
        ];

        if ($this->request->getPost('password')) {
            $dataToUpdate['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $userModel->update($userId, $dataToUpdate);

        // Perbarui data di sesi aktif
        session()->set('user_nama', $dataToUpdate['nama']);
        session()->set('user_email', $dataToUpdate['email']);

        return redirect()->to('/profile')->with('success', 'Informasi profil berhasil diperbarui!');
    }
}
