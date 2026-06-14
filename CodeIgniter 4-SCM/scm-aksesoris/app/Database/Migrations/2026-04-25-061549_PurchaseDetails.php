<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PurchaseDetails extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'purchase_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'produk_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'qty'         => ['type' => 'INT', 'constraint' => 11],
            'harga'       => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('purchase_id', 'purchases', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('produk_id', 'products', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('purchase_details');
    }

    public function down()
    {
        $this->forge->dropTable('purchase_details');
    }
}