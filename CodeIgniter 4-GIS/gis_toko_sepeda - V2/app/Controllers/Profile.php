<?php

namespace App\Controllers;

use App\Models\ModelUser;

class Profile extends BaseController
{
    protected $modelUser;

    public function __construct()
    {
        $this->modelUser = new ModelUser();
    }

    public function index()
    {
        $id_user = session('id_user');
        
        // Cek ID user di sesi
        if (!$id_user) {
            return redirect()->to(base_url('auth/login'));
        }

        $user = $this->modelUser->find($id_user);

        $data = [
            'judul' => 'Pengaturan Profil',
            'page'  => 'v_profil',
            'user'  => $user
        ];

        return view('v_template', $data);
    }

    public function update()
    {
        $id_user = session('id_user');
        
        // Aturan validasi
        $rules = [
            'nama'  => 'required',
            // is_unique mengecualikan id_user saat ini agar email sendiri tidak dianggap duplikat
            'email' => "required|valid_email|is_unique[tbl_users.email,id_user,{$id_user}]"
        ];

        $messages = [
            'email' => [
                'is_unique' => 'Maaf, email tersebut sudah digunakan oleh pengguna lain.'
            ],
            'confirm_password' => [
                'matches' => 'Konfirmasi password tidak cocok dengan password baru.'
            ]
        ];

        // Jika mengisi field password, maka validasi panjang dan kecocokan
        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
            $rules['confirm_password'] = 'matches[password]';
        }

        if (!$this->validate($rules, $messages)) {
            // Ambil pesan error pertama dan kembalikan ke view
            $errors = $this->validator->getErrors();
            $firstError = reset($errors);
            return redirect()->to(base_url('Profile'))->withInput()->with('error', $firstError);
        }

        $data = [
            'nama'  => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
        ];

        // Jika password diisi, enkripsi lalu tambahkan ke array update
        if ($this->request->getPost('password')) {
            $data['password'] = password_hash((string)$this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        // Simpan pembaruan ke database
        $this->modelUser->update($id_user, $data);

        // Perbarui data nama dan email di Session agar langsung tampil di header
        session()->set([
            'nama'  => $data['nama'],
            'email' => $data['email']
        ]);

        return redirect()->to(base_url('Profile'))->with('success', 'Profil Anda berhasil diperbarui!');
    }
}
