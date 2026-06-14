<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama'       => 'Administrator',
                'email'      => 'admin@gis.com',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => Time::now(),
                'updated_at' => Time::now(),
            ],
            [
                'nama'       => 'Pengguna',
                'email'      => 'user@gis.com',
                'password'   => password_hash('user123', PASSWORD_DEFAULT),
                'role'       => 'pengguna',
                'created_at' => Time::now(),
                'updated_at' => Time::now(),
            ]
        ];

        $this->db->table('tbl_users')->insertBatch($data);
    }
}