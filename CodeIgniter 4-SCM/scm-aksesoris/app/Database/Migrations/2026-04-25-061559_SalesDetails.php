<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class SalesDetails extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'sales_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'produk_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'qty'         => ['type' => 'INT', 'constraint' => 11],
            'harga'       => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('sales_id', 'sales', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('produk_id', 'products', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('sales_details');
    }

    public function down()
    {
        $this->forge->dropTable('sales_details');
    }
}