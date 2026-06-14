<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateHistoryPerhitunganTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'tanggal_hitung' => [
                'type' => 'DATETIME',
            ],
            'jumlah_alternatif' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'jumlah_kriteria' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'keterangan' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->createTable('history_perhitungan');
    }

    public function down()
    {
        $this->forge->dropTable('history_perhitungan');
    }
}
