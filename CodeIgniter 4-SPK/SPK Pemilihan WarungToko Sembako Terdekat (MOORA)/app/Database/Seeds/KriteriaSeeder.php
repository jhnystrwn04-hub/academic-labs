<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class KriteriaSeeder extends Seeder
{
    public function run()
    {
        // VALIDASI BOBOT:
        // C1 (0.132) + C2 (0.537) + C3 (0.079) + C4 (0.205) + C5 (0.047) = 1.0000
        
        $data = [
            [
                'kode_kriteria' => 'C1',
                'nama_kriteria' => 'Harga',
                'bobot'         => 0.1320,
                'jenis'         => 'cost',
                'satuan'        => 'Label',
                'keterangan'    => 'Tingkat harga barang dari toko sembako',
                'urutan'        => 1,
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'kode_kriteria' => 'C2',
                'nama_kriteria' => 'Jarak Lokasi',
                'bobot'         => 0.5370,
                'jenis'         => 'cost',
                'satuan'        => 'Km',
                'keterangan'    => 'Jarak fisik lokasi toko',
                'urutan'        => 2,
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'kode_kriteria' => 'C3',
                'nama_kriteria' => 'Pelayanan Toko',
                'bobot'         => 0.0790,
                'jenis'         => 'benefit',
                'satuan'        => 'Label',
                'keterangan'    => 'Kualitas pelayanan yang diberikan',
                'urutan'        => 3,
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'kode_kriteria' => 'C4',
                'nama_kriteria' => 'Ketersediaan Stok',
                'bobot'         => 0.2050,
                'jenis'         => 'benefit',
                'satuan'        => 'Label',
                'keterangan'    => 'Kapasitas dalam memenuhi kuantitas permintaan',
                'urutan'        => 4,
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'kode_kriteria' => 'C5',
                'nama_kriteria' => 'Kualitas Barang',
                'bobot'         => 0.0470,
                'jenis'         => 'benefit',
                'satuan'        => 'Label',
                'keterangan'    => 'Kondisi fisik barang yang disediakan',
                'urutan'        => 5,
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
        ];

        $this->db->table('kriteria')->insertBatch($data);
    }
}
