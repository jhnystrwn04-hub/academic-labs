<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableLokasi extends Migration
{
    public function up()
    {
        // Mendefinisikan struktur kolom untuk tbl_lokasi
        $this->forge->addField([
            'id_lokasi' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_lokasi' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => false,
            ],
            'alamat_lokasi' => [
                'type' => 'TEXT',
                'null' => false,
            ],
            'latitude' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,8',
                'null'       => false,
            ],
            'longitude' => [
                'type'       => 'DECIMAL',
                'constraint' => '11,8',
                'null'       => false,
            ],
            'foto_lokasi' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        // Menjadikan id_lokasi sebagai Primary Key
        $this->forge->addKey('id_lokasi', true);
        
        // Mengeksekusi pembuatan tabel
        $this->forge->createTable('tbl_lokasi');
    }

    public function down()
    {
        // Menghapus tabel jika dilakukan rollback
        $this->forge->dropTable('tbl_lokasi');
    }
}