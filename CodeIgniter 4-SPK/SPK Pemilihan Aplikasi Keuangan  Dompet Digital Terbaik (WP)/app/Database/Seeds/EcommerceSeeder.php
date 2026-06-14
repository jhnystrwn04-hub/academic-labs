<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class EcommerceSeeder extends Seeder
{
    public function run()
    {
        $now = Time::now('Asia/Jakarta', 'en_US');

        $data = [
            [
                'kode_ecommerce' => 'D1',
                'nama_ecommerce' => 'DANA',
                'url_website'    => 'https://dana.id',
                'deskripsi'      => 'Dompet digital dari Indonesia yang didesain untuk menjadikan setiap transaksi non-tunai dan non-kartu secara digital.',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kode_ecommerce' => 'D2',
                'nama_ecommerce' => 'GoPay',
                'url_website'    => 'https://gopay.co.id',
                'deskripsi'      => 'Layanan dompet digital terintegrasi dalam ekosistem Gojek dan Tokopedia.',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kode_ecommerce' => 'D3',
                'nama_ecommerce' => 'OVO',
                'url_website'    => 'https://ovo.id',
                'deskripsi'      => 'Aplikasi pintar yang memberikan layanan pembayaran dan transaksi secara online (OVO Cash).',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kode_ecommerce' => 'D4',
                'nama_ecommerce' => 'LinkAja',
                'url_website'    => 'https://linkaja.id',
                'deskripsi'      => 'Layanan keuangan elektronik sinergi dari BUMN untuk memudahkan transaksi digital.',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kode_ecommerce' => 'D5',
                'nama_ecommerce' => 'ShopeePay',
                'url_website'    => 'https://shopeepay.co.id',
                'deskripsi'      => 'Fitur layanan uang elektronik yang dapat digunakan sebagai metode pembayaran online di aplikasi Shopee, offline di Merchant ShopeePay.',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ];

        // Seeder tabel ecommerce
        $this->db->table('ecommerce')->insertBatch($data);
    }
}