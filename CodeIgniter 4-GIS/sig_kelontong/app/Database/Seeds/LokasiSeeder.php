<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LokasiSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // --- 6 DATA WILAYAH KISARAN ---
            [
                'nama_lokasi'   => 'Toko Maju Jaya',
                'alamat_lokasi' => 'Jl. Ahmad Yani No.3 Kisaran',
                'latitude'      => 2.98360000,
                'longitude'     => 99.62780000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => '08:00 - 22:00 WIB',
                'no_telepon'    => '081260001111',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_lokasi'   => 'Toko Sinar Rejeki',
                'alamat_lokasi' => 'Jl. Cokroaminoto No. 12 Kisaran',
                'latitude'      => 2.98125000,
                'longitude'     => 99.62540000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => '07:30 - 21:00 WIB',
                'no_telepon'    => '081370002222',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_lokasi'   => 'Toko Kelontong Amin',
                'alamat_lokasi' => 'Jl. Diponegoro No. 45 Kisaran',
                'latitude'      => 2.98502000,
                'longitude'     => 99.63015000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => '06:00 - 23:00 WIB',
                'no_telepon'    => '082180003333',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_lokasi'   => 'Warung Sembako Budi',
                'alamat_lokasi' => 'Jl. Imam Bonjol Kisaran',
                'latitude'      => 2.97801000,
                'longitude'     => 99.62100000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => '08:00 - 20:00 WIB',
                'no_telepon'    => '085290004444',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_lokasi'   => 'Toko Makmur Abadi',
                'alamat_lokasi' => 'Jl. Sutomo No. 88 Kisaran',
                'latitude'      => 2.98755000,
                'longitude'     => 99.62955000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => '07:00 - 21:30 WIB',
                'no_telepon'    => '081122334455',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_lokasi'   => 'Kedai Harian Yani',
                'alamat_lokasi' => 'Jl. Sisingamangaraja Kisaran',
                'latitude'      => 2.98050000,
                'longitude'     => 99.63500000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => '06:30 - 22:30 WIB',
                'no_telepon'    => '082233445566',
                'created_at'    => date('Y-m-d H:i:s'),
            ],

            // --- 6 DATA WILAYAH TANJUNGBALAI ---
            [
                'nama_lokasi'   => 'Toko Berkah',
                'alamat_lokasi' => 'Jl. Gatot Subroto No.8 Tanjungbalai',
                'latitude'      => 2.96670000,
                'longitude'     => 99.80030000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => '08:00 - 22:00 WIB',
                'no_telepon'    => '081266667777',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_lokasi'   => 'Toko Kelontong Ratuliu',
                'alamat_lokasi' => 'Jl. Sudirman Tanjungbalai',
                'latitude'      => 2.96805000,
                'longitude'     => 99.79500000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => '07:00 - 23:00 WIB',
                'no_telepon'    => '081388889999',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_lokasi'   => 'Warung Harian Nusantara',
                'alamat_lokasi' => 'Jl. Pahlawan Tanjungbalai',
                'latitude'      => 2.96450000,
                'longitude'     => 99.80510000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => '06:00 - 21:00 WIB',
                'no_telepon'    => '082155556666',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_lokasi'   => 'Toko Rejeki Lancar',
                'alamat_lokasi' => 'Jl. Teuku Umar Tanjungbalai',
                'latitude'      => 2.96200000,
                'longitude'     => 99.81050000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => '08:30 - 22:00 WIB',
                'no_telepon'    => '085277778888',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_lokasi'   => 'Kios Sembako Makmur',
                'alamat_lokasi' => 'Jl. S. Parman Tanjungbalai',
                'latitude'      => 2.97050000,
                'longitude'     => 99.79000000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => '07:00 - 21:00 WIB',
                'no_telepon'    => '081199990000',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_lokasi'   => 'Toko Sahabat',
                'alamat_lokasi' => 'Jl. Asahan Tanjungbalai',
                'latitude'      => 2.96105000,
                'longitude'     => 99.79850000,
                'foto_lokasi'   => 'default.jpg',
                'jam_buka'      => '06:30 - 23:00 WIB',
                'no_telepon'    => '082211112222',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('tbl_lokasi')->insertBatch($data);
    }
}