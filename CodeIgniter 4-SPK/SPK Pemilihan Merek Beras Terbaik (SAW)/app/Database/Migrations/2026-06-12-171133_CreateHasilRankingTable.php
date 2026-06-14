<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateHasilRankingTable extends Migration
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
            'history_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'beras_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'nilai_preferensi' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,6',
            ],
            'ranking' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        
        // Foreign Keys
        $this->forge->addForeignKey('history_id', 'history_perhitungan', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('beras_id', 'beras', 'id', 'CASCADE', 'CASCADE');
        
        $this->forge->createTable('hasil_ranking');
    }

    public function down()
    {
        $this->forge->dropTable('hasil_ranking');
    }
}