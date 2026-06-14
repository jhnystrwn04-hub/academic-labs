<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BerasSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'kode_beras'   => 'B001',
                'nama_beras'   => 'Maknyuss',
                'jenis_beras'  => 'Setra Ramos',
                'produsen'     => 'PT. Maknyus Nusantara',
                'kemasan'      => '5 KG',
                'harga_per_kg' => 13600.00, // Rp 68.000 / 5kg
                'gambar'       => 'maknyuss.jpg',
                'deskripsi'    => 'Beras premium tanpa pemutih',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'kode_beras'   => 'B002',
                'nama_beras'   => 'Sania',
                'jenis_beras'  => 'Premium',
                'produsen'     => 'PT. Wilmar',
                'kemasan'      => '5 KG',
                'harga_per_kg' => 13000.00, // Rp 65.000 / 5kg
                'gambar'       => 'sania.jpg',
                'deskripsi'    => 'Beras pulen keluarga',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'kode_beras'   => 'B003',
                'nama_beras'   => 'Topi Koki',
                'jenis_beras'  => 'Setra Ramos',
                'produsen'     => 'PT. Buyung Poetra',
                'kemasan'      => '5 KG',
                'harga_per_kg' => 12400.00, // Rp 62.000 / 5kg
                'gambar'       => 'topikoki.jpg',
                'deskripsi'    => 'Beras standar rumah makan',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'kode_beras'   => 'B004',
                'nama_beras'   => 'Anak Raja',
                'jenis_beras'  => 'Rojolele',
                'produsen'     => 'PT. Lumbung Padi',
                'kemasan'      => '5 KG',
                'harga_per_kg' => 12000.00, // Rp 60.000 / 5kg
                'gambar'       => 'anakraja.jpg',
                'deskripsi'    => 'Beras ekonomis',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'kode_beras'   => 'B005',
                'nama_beras'   => 'BMW',
                'jenis_beras'  => 'Pandan Wangi',
                'produsen'     => 'PT. Bumi Mas Wangi',
                'kemasan'      => '5 KG',
                'harga_per_kg' => 14400.00, // Rp 72.000 / 5kg
                'gambar'       => 'bmw.jpg',
                'deskripsi'    => 'Beras wangi super pulen',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'kode_beras'   => 'B006',
                'nama_beras'   => 'Fortune',
                'jenis_beras'  => 'Premium',
                'produsen'     => 'PT. Wilmar',
                'kemasan'      => '5 KG',
                'harga_per_kg' => 12800.00, // Rp 64.000 / 5kg
                'gambar'       => 'fortune.jpg',
                'deskripsi'    => 'Beras lezat dan terjangkau',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'kode_beras'   => 'B007',
                'nama_beras'   => 'Bunga',
                'jenis_beras'  => 'IR 64',
                'produsen'     => 'Lokal Daerah',
                'kemasan'      => '5 KG',
                'harga_per_kg' => 11600.00, // Rp 58.000 / 5kg
                'gambar'       => 'bunga.jpg',
                'deskripsi'    => 'Beras murah untuk subsidi',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'kode_beras'   => 'B008',
                'nama_beras'   => 'Rojo Lele Super',
                'jenis_beras'  => 'Rojolele',
                'produsen'     => 'PT. Beras Makmur',
                'kemasan'      => '5 KG',
                'harga_per_kg' => 13800.00, // Rp 69.000 / 5kg
                'gambar'       => 'rojolele.jpg',
                'deskripsi'    => 'Beras legend dengan kepulenan ekstra',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('beras')->insertBatch($data);
    }
}