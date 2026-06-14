<?php

namespace App\Controllers;

use App\Models\ModelUser;

class Profil extends BaseController
{
    protected $modelUser;

    public function __construct()
    {
        $this->modelUser = new ModelUser();
    }

    /**
     * Tampilkan halaman edit profil
     */
    public function index()
    {
        return view('v_template', [
            'judul'      => 'Profil Saya',
            'page'       => 'v_profil',
            'validation' => \Config\Services::validation(),
        ]);
    }

    /**
     * Proses update profil (nama, email, password opsional)
     */
    public function update()
    {
        $id = session()->get('id_user');

        // Rules dasar
        $rules = [
            'nama'  => 'required|min_length[3]',
            'email' => "required|valid_email|is_unique[tbl_users.email,id_user,{$id}]",
        ];

        // Tambah rules password hanya jika diisi
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $rules['password']     = 'min_length[6]';
            $rules['pass_confirm'] = 'matches[password]';
        }

        if (!$this->validate($rules)) {
            return view('v_template', [
                'judul'      => 'Profil Saya',
                'page'       => 'v_profil',
                'validation' => $this->validator,
            ]);
        }

        $updateData = [
            'nama'  => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
        ];

        // Update password hanya jika diisi
        if (!empty($password)) {
            $updateData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->modelUser->update($id, $updateData);

        // Perbarui session dengan data baru
        session()->set('nama',  $updateData['nama']);
        session()->set('email', $updateData['email']);

        session()->setFlashdata('success', 'Profil berhasil diperbarui!');
        return redirect()->to(base_url('profil'));
    }
}
