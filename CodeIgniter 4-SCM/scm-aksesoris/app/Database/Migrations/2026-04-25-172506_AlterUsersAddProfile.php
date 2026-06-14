<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterUsersAddProfile extends Migration
{
    public function up()
    {
        // Mendefinisikan kolom baru yang akan ditambahkan ke tabel 'users'
        $fields = [
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'no_hp' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],
            'foto_profile' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'default'    => 'default.png',
            ],
        ];

        // Menambahkan kolom ke tabel 'users'
        $this->forge->addColumn('users', $fields);
    }

    public function down()
    {
        // Menghapus kolom jika migration di-rollback
        $this->forge->dropColumn('users', ['nama', 'email', 'no_hp', 'foto_profile']);
    }
}