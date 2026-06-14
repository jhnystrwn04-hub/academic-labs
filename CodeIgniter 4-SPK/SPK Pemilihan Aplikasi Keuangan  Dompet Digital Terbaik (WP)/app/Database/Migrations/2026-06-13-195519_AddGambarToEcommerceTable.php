<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddGambarToEcommerceTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('ecommerce', [
            'gambar' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'default'    => null,
                'after'      => 'url_website',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('ecommerce', 'gambar');
    }
}
