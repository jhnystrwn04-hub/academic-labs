<?php

namespace App\Controllers;

use App\Models\UserModel;

class ProfileController extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        // Assume user id is stored in session as 'user_id'
        $userId = session()->get('user_id');
        
        $data = [
            'title' => 'Profil Pengguna',
            // Default admin if not found
            'user'  => $userId ? $userModel->find($userId) : ['nama' => 'Administrator', 'email' => 'admin@spkberas.com', 'role' => 'admin']
        ];

        return view('profile/index', $data);
    }

    public function update()
    {
        $userId = session()->get('user_id');
        if (!$userId) {
            return redirect()->to('/login');
        }

        $userModel = new UserModel();
        
        $rules = [
            'nama'  => 'required|min_length[3]',
            'email' => "required|valid_email|is_unique[users.email,id,{$userId}]"
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', 'Gagal menyimpan profil. Pastikan email valid dan belum digunakan oleh akun lain.');
            return redirect()->to('/profile')->withInput();
        }

        $updateData = [
            'nama'  => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
        ];

        // Jika password diisi, update password
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            if (strlen($password) < 6) {
                session()->setFlashdata('error', 'Password minimal 6 karakter.');
                return redirect()->to('/profile')->withInput();
            }
            $updateData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $userModel->update($userId, $updateData);

        // Update session data so changes reflect in the header
        session()->set([
            'user_nama'  => $updateData['nama'],
            'user_email' => $updateData['email']
        ]);

        session()->setFlashdata('success', 'Profil Anda berhasil diperbarui!');
        return redirect()->to('/profile');
    }
}
