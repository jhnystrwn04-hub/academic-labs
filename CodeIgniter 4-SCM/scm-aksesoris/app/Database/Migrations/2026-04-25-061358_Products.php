<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Products extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama_produk' => ['type' => 'VARCHAR', 'constraint' => '150'],
            'kategori_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'harga_beli'  => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'harga_jual'  => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'stok'        => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'min_stok'    => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        
        $this->forge->addKey('id', true);
        // Menambahkan relasi Foreign Key ke tabel categories
        $this->forge->addForeignKey('kategori_id', 'categories', 'id', 'CASCADE', 'RESTRICT');
        
        $this->forge->createTable('products');
    }

    public function down()
    {
        $this->forge->dropTable('products');
    }
}