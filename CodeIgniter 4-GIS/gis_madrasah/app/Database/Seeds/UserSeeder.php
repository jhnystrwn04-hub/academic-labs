<?php

namespace App\Database\Seeds; // <-- Perbaikan ada di baris ini

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Menyiapkan data default untuk Admin
        $data = [
            'nama'       => 'Administrator',
            'email'      => 'admin@gis.com',
            // Wajib menggunakan password_hash sesuai aturan
            'password'   => password_hash('admin123', PASSWORD_DEFAULT),
            'role'       => 'admin',
            'created_at' => Time::now(),
            'updated_at' => Time::now(),
        ];

        // Memasukkan data ke dalam tbl_users
        $this->db->table('tbl_users')->insert($data);
    }
}