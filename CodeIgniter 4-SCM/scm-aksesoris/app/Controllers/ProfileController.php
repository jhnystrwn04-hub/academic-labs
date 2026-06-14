<?php

namespace App\Controllers;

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
        // Ambil data user yang sedang login berdasarkan ID di session
        $userId = session()->get('user_id');
        
        $data = [
            'title' => 'Pengaturan Profil',
            'user'  => $this->userModel->find($userId)
        ];
        
        return view('profile/index', $data);
    }

    public function update()
    {
        $userId = session()->get('user_id');
        $user   = $this->userModel->find($userId);

        // Casting input ke (string) agar linter/IDE mendeteksi tipe data dengan pasti
        $username        = (string) $this->request->getPost('username');
        $nama            = (string) $this->request->getPost('nama');
        $email           = (string) $this->request->getPost('email');
        $no_hp           = (string) $this->request->getPost('no_hp');
        $oldPassword     = (string) $this->request->getPost('old_password');
        $newPassword     = (string) $this->request->getPost('new_password');
        $confirmPassword = (string) $this->request->getPost('confirm_password');

        // 1. Cek apakah username diubah dan apakah username baru sudah ada yang pakai
        $existingUser = $this->userModel->where('username', $username)->where('id !=', $userId)->first();
        if ($existingUser) {
            return redirect()->back()->with('error', 'Update gagal! Username tersebut sudah terdaftar di sistem.');
        }

        // Siapkan array data yang akan diupdate secara dinamis
        $updateData = [
            'username' => $username,
            'nama'     => $nama,
            'email'    => $email,
            'no_hp'    => $no_hp
        ];

        // 2. Logika Update Foto Profil (Berjalan hanya jika user memilih file)
        $fileFoto = $this->request->getFile('foto_profile');
        $namaFoto = $user['foto_profile'] ?? 'default.png'; 

        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            
            // Validasi file (Maks 2MB, hanya ekstensi gambar)
            $validationRule = [
                'foto_profile' => [
                    'label' => 'Foto Profile',
                    'rules' => 'max_size[foto_profile,2048]|is_image[foto_profile]|mime_in[foto_profile,image/jpg,image/jpeg,image/png]'
                ]
            ];

            if (!$this->validate($validationRule)) {
                return redirect()->back()->with('error', 'Gagal upload! Pastikan file berupa gambar (JPG/PNG) dan maksimal ukuran 2MB.');
            }

            // Proses ganti file
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/profiles', $namaFoto);

            // Hapus foto lama jika bukan default
            if (!empty($user['foto_profile']) && $user['foto_profile'] !== 'default.png') {
                $pathLama = 'uploads/profiles/' . $user['foto_profile'];
                if (file_exists($pathLama)) {
                    unlink($pathLama);
                }
            }

            $updateData['foto_profile'] = $namaFoto;
        }

        // 3. Logika Update Password Fleksibel (Hanya dieksekusi jika password baru diisi)
        if (!empty($newPassword)) {
            
            // Jika mau ganti password, password lama dan konfirmasi wajib ada
            if (empty($oldPassword) || empty($confirmPassword)) {
                return redirect()->back()->with('error', 'Gagal! Untuk mengganti password, Anda wajib mengisi Password Saat Ini dan Konfirmasi Password Baru.');
            }

            // Validasi password lama
            $hashDatabase = isset($user['password']) ? (string) $user['password'] : '';
            if (!password_verify($oldPassword, $hashDatabase)) {
                return redirect()->back()->with('error', 'Gagal! Password Saat Ini yang Anda masukkan salah.');
            }

            // Validasi kecocokan konfirmasi
            if ($newPassword !== $confirmPassword) {
                return redirect()->back()->with('error', 'Gagal! Konfirmasi Password Baru tidak cocok.');
            }

            // Hash password baru
            $updateData['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        // 4. Eksekusi update ke database
        $this->userModel->update($userId, $updateData);

        // 5. Perbarui data di Session (Update semua info terbaru agar UI sinkron)
        session()->set([
            'username'     => $username,
            'nama'         => !empty($nama) ? $nama : $username,
            'email'        => $email,
            'no_hp'        => $no_hp,
            'foto_profile' => $updateData['foto_profile'] ?? $namaFoto
        ]);

        return redirect()->to('/profile')->with('success', 'Profil Anda berhasil diperbarui.');
    }
}