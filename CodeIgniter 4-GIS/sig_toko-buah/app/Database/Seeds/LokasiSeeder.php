<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class LokasiSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // --- Wilayah Kisaran ---
            [
                'nama_lokasi'   => 'Toko Buah Packing Kisaran',
                'alamat_lokasi' => 'Jl. Budi Utomo No.385, Kisaran',
                'latitude'      => 2.98360000,
                'longitude'     => 99.62780000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => 'Buka pukul 08.00 - 21.00',
                'no_telepon'    => '0812-3456-7890',
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'nama_lokasi'   => 'Istana Buah Kisaran',
                'alamat_lokasi' => 'Jl. Cokroaminoto No.12, Kisaran',
                'latitude'      => 2.98410000,
                'longitude'     => 99.62500000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => 'Buka pukul 07.30 - 22.00',
                'no_telepon'    => '0813-4455-6677',
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'nama_lokasi'   => 'Sentra Buah Segar',
                'alamat_lokasi' => 'Jl. Imam Bonjol, Kisaran Timur',
                'latitude'      => 2.98150000,
                'longitude'     => 99.62910000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => 'Buka 24 Jam',
                'no_telepon'    => '0852-1122-3344',
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'nama_lokasi'   => 'Grosir Buah Nusantara',
                'alamat_lokasi' => 'Jl. Sisingamangaraja, Kisaran Barat',
                'latitude'      => 2.98500000,
                'longitude'     => 99.62100000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => 'Buka pukul 06.00 - 18.00',
                'no_telepon'    => '0821-9988-7766',
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'nama_lokasi'   => 'Kios Buah Mutiara',
                'alamat_lokasi' => 'Pusat Pasar Kisaran',
                'latitude'      => 2.97900000,
                'longitude'     => 99.63100000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => 'Buka pukul 05.00 - 17.00',
                'no_telepon'    => '0853-4444-5555',
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'nama_lokasi'   => 'Aneka Buah Segar',
                'alamat_lokasi' => 'Jl. Diponegoro No.88, Kisaran',
                'latitude'      => 2.98700000,
                'longitude'     => 99.62350000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => 'Buka pukul 08.00 - 21.00',
                'no_telepon'    => '0811-2233-4455',
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],

            // --- Wilayah Tanjungbalai ---
            [
                'nama_lokasi'   => 'Radja Buah Tanjungbalai',
                'alamat_lokasi' => 'Jl. Gereja No.79A, Tanjungbalai',
                'latitude'      => 2.96670000,
                'longitude'     => 99.80030000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => 'Buka pukul 07.30 - 22.00',
                'no_telepon'    => '0858-0975-8914',
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'nama_lokasi'   => 'Toko Buah Segar Cokro',
                'alamat_lokasi' => 'Jl. Cokroaminoto, Tanjungbalai',
                'latitude'      => 2.96500000,
                'longitude'     => 99.80200000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => 'Buka pukul 08.00 - 21.30',
                'no_telepon'    => '0812-7777-8888',
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'nama_lokasi'   => 'Grosir Buah Sudirman',
                'alamat_lokasi' => 'Jl. Jend. Sudirman, Tanjungbalai',
                'latitude'      => 2.96800000,
                'longitude'     => 99.79800000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => 'Buka pukul 06.00 - 20.00',
                'no_telepon'    => '0813-9999-0000',
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'nama_lokasi'   => 'Kios Buah Veteran',
                'alamat_lokasi' => 'Jl. Veteran No.15, Tanjungbalai',
                'latitude'      => 2.96450000,
                'longitude'     => 99.80500000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => 'Buka pukul 07.00 - 21.00',
                'no_telepon'    => '0852-6666-5555',
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'nama_lokasi'   => 'Istana Buah Tanjungbalai',
                'alamat_lokasi' => 'Jl. S. Parman, Tanjungbalai',
                'latitude'      => 2.96950000,
                'longitude'     => 99.79500000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => 'Buka pukul 08.00 - 22.00',
                'no_telepon'    => '0821-3333-2222',
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'nama_lokasi'   => 'Central Buah Asahan',
                'alamat_lokasi' => 'Pusat Kota Tanjungbalai',
                'latitude'      => 2.96200000,
                'longitude'     => 99.80700000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => 'Buka pukul 06.30 - 19.30',
                'no_telepon'    => '0853-1111-9999',
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ]
        ];

        $this->db->table('tbl_lokasi')->insertBatch($data);
    }
}