<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama'       => 'Administrator',
                'email'      => 'admin@spk.com',
                'password'   => password_hash(getenv('DEFAULT_ADMIN_PASS') ?: 'admin123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama'       => 'Operator',
                'email'      => 'operator@spk.com',
                'password'   => password_hash(getenv('DEFAULT_OPERATOR_PASS') ?: 'operator123', PASSWORD_DEFAULT),
                'role'       => 'operator',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama'       => 'User',
                'email'      => 'user@spk.com',
                'password'   => password_hash(getenv('DEFAULT_USER_PASS') ?: 'user123', PASSWORD_DEFAULT),
                'role'       => 'user',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]
        ];

        $this->db->table('users')->insertBatch($data);
    }
}