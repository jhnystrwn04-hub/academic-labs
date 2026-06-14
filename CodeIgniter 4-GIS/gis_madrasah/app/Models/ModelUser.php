<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelUser extends Model
{
    protected $table            = 'tbl_users';
    protected $primaryKey       = 'id_user';
    
    // Field yang diizinkan untuk dimanipulasi
    protected $allowedFields    = ['nama', 'email', 'password', 'role'];
    
    // Mengaktifkan timestamps
    protected $useTimestamps    = true;

    /**
     * Mencari user berdasarkan email untuk proses autentikasi (login)
     */
    public function getUserByEmail($email)
    {
        return $this->where('email', $email)->first();
    }

    /**
     * Menyimpan data user baru ke database (Register / Tambah Admin)
     */
    public function insertUser($data)
    {
        return $this->insert($data);
    }

    /**
     * Mengecek apakah email sudah terdaftar sebelumnya (untuk validasi form)
     * Mengembalikan true jika email ada, false jika belum ada
     */
    public function isEmailExist($email)
    {
        $count = $this->where('email', $email)->countAllResults();
        return $count > 0;
    }

    /**
     * Mengambil semua data user, biasanya untuk halaman manajemen user oleh Admin
     */
    public function getAllUsers()
    {
        return $this->orderBy('id_user', 'DESC')->findAll();
    }
}