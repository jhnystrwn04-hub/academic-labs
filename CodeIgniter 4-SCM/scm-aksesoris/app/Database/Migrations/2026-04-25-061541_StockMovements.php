<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class StockMovements extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'produk_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'tipe'       => ['type' => 'ENUM', 'constraint' => ['IN', 'OUT', 'ADJUSTMENT']],
            'qty'        => ['type' => 'INT', 'constraint' => 11],
            'keterangan' => ['type' => 'TEXT', 'null' => true],
            'tanggal'    => ['type' => 'DATE'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('produk_id', 'products', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('stock_movements');
    }

    public function down()
    {
        $this->forge->dropTable('stock_movements');
    }
}