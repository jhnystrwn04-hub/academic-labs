<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class TokoSembakoSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'kode_toko'       => 'A1',
                'nama_toko'       => 'Bintang Karawang',
                'alamat'          => 'Kendal, Jawa Tengah',
                'kontak'          => '081200000001',
                'jam_operasional' => '07:00 - 21:00',
                'deskripsi'       => 'Toko grosir dan eceran dengan pelayanan prima.',
                'created_at'      => Time::now(),
                'updated_at'      => Time::now(),
            ],
            [
                'kode_toko'       => 'A2',
                'nama_toko'       => 'Unggul Rejeki',
                'alamat'          => 'Kendal, Jawa Tengah',
                'kontak'          => '081200000002',
                'jam_operasional' => '08:00 - 20:00',
                'deskripsi'       => 'Penyedia kebutuhan pokok harian.',
                'created_at'      => Time::now(),
                'updated_at'      => Time::now(),
            ],
            [
                'kode_toko'       => 'A3',
                'nama_toko'       => 'Salam Sari Grosir',
                'alamat'          => 'Kendal, Jawa Tengah',
                'kontak'          => '081200000003',
                'jam_operasional' => '06:00 - 22:00',
                'deskripsi'       => 'Grosir besar dengan stok melimpah.',
                'created_at'      => Time::now(),
                'updated_at'      => Time::now(),
            ],
            [
                'kode_toko'       => 'A4',
                'nama_toko'       => 'Sigit',
                'alamat'          => 'Kendal, Jawa Tengah',
                'kontak'          => '081200000004',
                'jam_operasional' => '07:00 - 18:00',
                'deskripsi'       => 'Warung kelontong pemukiman.',
                'created_at'      => Time::now(),
                'updated_at'      => Time::now(),
            ],
            [
                'kode_toko'       => 'A5',
                'nama_toko'       => 'Maju Mulyo',
                'alamat'          => 'Kendal, Jawa Tengah',
                'kontak'          => '081200000005',
                'jam_operasional' => '08:00 - 21:00',
                'deskripsi'       => 'Toko bahan pokok modern.',
                'created_at'      => Time::now(),
                'updated_at'      => Time::now(),
            ],
            [
                'kode_toko'       => 'A6',
                'nama_toko'       => 'Suhar',
                'alamat'          => 'Kendal, Jawa Tengah',
                'kontak'          => '081200000006',
                'jam_operasional' => '06:00 - 17:00',
                'deskripsi'       => 'Warung sembako tradisional.',
                'created_at'      => Time::now(),
                'updated_at'      => Time::now(),
            ],
            [
                'kode_toko'       => 'A7',
                'nama_toko'       => 'Mbak Sri',
                'alamat'          => 'Kendal, Jawa Tengah',
                'kontak'          => '081200000007',
                'jam_operasional' => '07:00 - 20:00',
                'deskripsi'       => 'Mitra penyedia bahan pokok.',
                'created_at'      => Time::now(),
                'updated_at'      => Time::now(),
            ],
            [
                'kode_toko'       => 'A8',
                'nama_toko'       => 'Beringin Jaya',
                'alamat'          => 'Kendal, Jawa Tengah',
                'kontak'          => '081200000008',
                'jam_operasional' => '08:00 - 22:00',
                'deskripsi'       => 'Toko grosir dan distributor sembako.',
                'created_at'      => Time::now(),
                'updated_at'      => Time::now(),
            ],
        ];

        $this->db->table('toko_sembako')->insertBatch($data);
    }
}
