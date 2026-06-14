<?php

namespace App\Controllers;

use App\Models\ModelUser;

class Profil extends BaseController
{
    protected $modelUser;

    public function __construct()
    {
        helper('form');
        $this->modelUser = new ModelUser();
    }

    public function index()
    {
        $id_user = session()->get('id_user');
        if (!$id_user) {
            return redirect()->to(base_url('auth/login'));
        }

        $user = $this->modelUser->find($id_user);

        $data = [
            'judul' => 'Manajemen Profil',
            'page'  => 'v_profil',
            'user'  => $user
        ];

        return view('v_template', $data);
    }

    public function updateData()
    {
        $id_user = session()->get('id_user');
        if (!$id_user) {
            return redirect()->to(base_url('auth/login'));
        }

        $rules = [
            'nama' => 'required'
        ];

        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
            $rules['konfirmasi_password'] = 'matches[password]';
        }

        if (!$this->validate($rules)) {
            return redirect()->to(base_url('Profil'))->withInput()->with('errors', $this->validator->getErrors());
        }

        $dataUpdate = [
            'nama' => $this->request->getPost('nama')
        ];

        if ($this->request->getPost('password')) {
            $dataUpdate['password'] = password_hash((string)$this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $this->modelUser->update($id_user, $dataUpdate);

        // Update session name
        session()->set('nama', $this->request->getPost('nama'));

        return redirect()->to(base_url('Profil'))->with('pesan', 'Profil berhasil diperbarui!');
    }
}
