<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitSeeder extends Seeder
{
    public function run()
    {
        // Mendapatkan waktu saat ini untuk field timestamps
        $now = date('Y-m-d H:i:s');

        // 1. Data Dummy Users
        $users = [
            [
                'username'   => 'admin',
                'password'   => password_hash('admin', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'username'   => 'gudang',
                'password'   => password_hash('gudang', PASSWORD_DEFAULT),
                'role'       => 'staff_gudang',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'username'   => 'owner',
                'password'   => password_hash('owner', PASSWORD_DEFAULT),
                'role'       => 'owner',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        // 2. Data Dummy Kategori
        $categories = [
            [
                'nama_kategori' => 'Kalung',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'nama_kategori' => 'Cincin',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'nama_kategori' => 'Gelang',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];

        // 3. Eksekusi Insert ke Database (Menggunakan Query Builder insertBatch)
        $this->db->table('users')->insertBatch($users);
        $this->db->table('categories')->insertBatch($categories);
    }
}