<?php

namespace App\Database\Seeds; // <-- Perbaikan ada di baris ini

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class LokasiSeeder extends Seeder
{
    public function run()
    {
        // 10 Data sampel Madrasah/MIS (5 Kisaran, 5 Tanjungbalai)
        $data = [
            // --- Wilayah Kisaran ---
            [
                'nama_lokasi'   => 'MIN 1 Asahan (Kisaran)',
                'alamat_lokasi' => 'Jl. Latsitarda Nusantara VIII, Kisaran Naga, Kec. Kota Kisaran Timur',
                'latitude'      => 2.97985400,
                'longitude'     => 99.62412500,
                'foto_lokasi'   => 'default.jpg',
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'nama_lokasi'   => 'MTs Negeri 1 Asahan',
                'alamat_lokasi' => 'Jl. Latsitarda Nusantara VIII, Kisaran Naga, Kec. Kota Kisaran Timur',
                'latitude'      => 2.98150000,
                'longitude'     => 99.62530000,
                'foto_lokasi'   => 'default.jpg',
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'nama_lokasi'   => 'MAN Asahan',
                'alamat_lokasi' => 'Jl. Jend. Ahmad Yani, Kisaran Naga, Kec. Kota Kisaran Timur',
                'latitude'      => 2.97541200,
                'longitude'     => 99.61521000,
                'foto_lokasi'   => 'default.jpg',
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'nama_lokasi'   => 'MIS Al Washliyah Kisaran',
                'alamat_lokasi' => 'Jl. Sisingamangaraja, Kisaran, Kec. Kota Kisaran Barat',
                'latitude'      => 2.98305000,
                'longitude'     => 99.61875000,
                'foto_lokasi'   => 'default.jpg',
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'nama_lokasi'   => 'MIS Muhammadiyah Kisaran',
                'alamat_lokasi' => 'Jl. Madong Lubis, Selawan, Kec. Kota Kisaran Timur',
                'latitude'      => 2.98810000,
                'longitude'     => 99.62250000,
                'foto_lokasi'   => 'default.jpg',
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            
            // --- Wilayah Tanjungbalai ---
            [
                'nama_lokasi'   => 'MIN 1 Tanjungbalai',
                'alamat_lokasi' => 'Jl. Jend. Sudirman, Pahang, Kec. Datuk Bandar, Kota Tanjung Balai',
                'latitude'      => 2.96521000,
                'longitude'     => 99.79540000,
                'foto_lokasi'   => 'default.jpg',
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'nama_lokasi'   => 'MTsN 1 Tanjungbalai',
                'alamat_lokasi' => 'Jl. MT Haryono, Selat Tanjung Medan, Kec. Datuk Bandar Timur',
                'latitude'      => 2.96105000,
                'longitude'     => 99.80211000,
                'foto_lokasi'   => 'default.jpg',
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'nama_lokasi'   => 'MAN Tanjungbalai',
                'alamat_lokasi' => 'Jl. HM. Nur, Pahang, Kec. Datuk Bandar, Kota Tanjung Balai',
                'latitude'      => 2.96885000,
                'longitude'     => 99.79155000,
                'foto_lokasi'   => 'default.jpg',
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'nama_lokasi'   => 'MIS Al Washliyah Gading',
                'alamat_lokasi' => 'Jl. DI Panjaitan, Gading, Kec. Datuk Bandar, Kota Tanjung Balai',
                'latitude'      => 2.96255000,
                'longitude'     => 99.79830000,
                'foto_lokasi'   => 'default.jpg',
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'nama_lokasi'   => 'MIS YPI Tanjungbalai',
                'alamat_lokasi' => 'Jl. S. Parman, Tanjung Balai Kota II, Kec. Tanjung Balai Selatan',
                'latitude'      => 2.95540000,
                'longitude'     => 99.80575000,
                'foto_lokasi'   => 'default.jpg',
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
        ];

        // Memasukkan array data sekolah secara massal ke tbl_lokasi
        $this->db->table('tbl_lokasi')->insertBatch($data);
    }
}