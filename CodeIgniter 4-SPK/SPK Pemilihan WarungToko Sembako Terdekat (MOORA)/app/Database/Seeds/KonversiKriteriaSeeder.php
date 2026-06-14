<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class KonversiKriteriaSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Konversi C1 (Harga) - Cost - kriteria_id: 1
            [
                'kriteria_id'    => 1,
                'label'          => 'Murah',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 1.0000,
                'keterangan'     => 'Harga terjangkau',
                'created_at'     => Time::now(),
                'updated_at'     => Time::now(),
            ],
            [
                'kriteria_id'    => 1,
                'label'          => 'Mahal',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 2.0000,
                'keterangan'     => 'Harga di atas rata-rata',
                'created_at'     => Time::now(),
                'updated_at'     => Time::now(),
            ],

            // Konversi C2 (Jarak Lokasi) - Cost - kriteria_id: 2
            [
                'kriteria_id'    => 2,
                'label'          => 'Nilai Numerik Langsung',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 1.0000, // Nilai dummy, perhitungan akan menggunakan nilai asli
                'keterangan'     => 'Menggunakan angka jarak aktual dalam Km',
                'created_at'     => Time::now(),
                'updated_at'     => Time::now(),
            ],

            // Konversi C3 (Pelayanan) - Benefit - kriteria_id: 3
            [
                'kriteria_id'    => 3,
                'label'          => 'Kurang',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 1.0000,
                'keterangan'     => 'Pelayanan di bawah standar',
                'created_at'     => Time::now(),
                'updated_at'     => Time::now(),
            ],
            [
                'kriteria_id'    => 3,
                'label'          => 'Cukup',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 2.0000,
                'keterangan'     => 'Pelayanan standar',
                'created_at'     => Time::now(),
                'updated_at'     => Time::now(),
            ],
            [
                'kriteria_id'    => 3,
                'label'          => 'Baik',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 3.0000,
                'keterangan'     => 'Pelayanan memuaskan',
                'created_at'     => Time::now(),
                'updated_at'     => Time::now(),
            ],
            [
                'kriteria_id'    => 3,
                'label'          => 'Sangat Baik',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 4.0000,
                'keterangan'     => 'Pelayanan sangat memuaskan',
                'created_at'     => Time::now(),
                'updated_at'     => Time::now(),
            ],

            // Konversi C4 (Ketersediaan Stok) - Benefit - kriteria_id: 4
            [
                'kriteria_id'    => 4,
                'label'          => 'Sangat Sedikit',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 1.0000,
                'keterangan'     => 'Stok sering kosong',
                'created_at'     => Time::now(),
                'updated_at'     => Time::now(),
            ],
            [
                'kriteria_id'    => 4,
                'label'          => 'Sedikit',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 2.0000,
                'keterangan'     => 'Stok terbatas',
                'created_at'     => Time::now(),
                'updated_at'     => Time::now(),
            ],
            [
                'kriteria_id'    => 4,
                'label'          => 'Cukup',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 3.0000,
                'keterangan'     => 'Stok stabil',
                'created_at'     => Time::now(),
                'updated_at'     => Time::now(),
            ],
            [
                'kriteria_id'    => 4,
                'label'          => 'Banyak',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 4.0000,
                'keterangan'     => 'Stok melimpah',
                'created_at'     => Time::now(),
                'updated_at'     => Time::now(),
            ],
            [
                'kriteria_id'    => 4,
                'label'          => 'Sangat Banyak',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 5.0000,
                'keterangan'     => 'Stok sangat melimpah dan lengkap',
                'created_at'     => Time::now(),
                'updated_at'     => Time::now(),
            ],

            // Konversi C5 (Kualitas Barang) - Benefit - kriteria_id: 5
            [
                'kriteria_id'    => 5,
                'label'          => 'Kurang',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 1.0000,
                'keterangan'     => 'Banyak barang cacat/rusak',
                'created_at'     => Time::now(),
                'updated_at'     => Time::now(),
            ],
            [
                'kriteria_id'    => 5,
                'label'          => 'Cukup',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 2.0000,
                'keterangan'     => 'Standar kelayakan umum',
                'created_at'     => Time::now(),
                'updated_at'     => Time::now(),
            ],
            [
                'kriteria_id'    => 5,
                'label'          => 'Baik',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 3.0000,
                'keterangan'     => 'Kondisi barang bagus',
                'created_at'     => Time::now(),
                'updated_at'     => Time::now(),
            ],
            [
                'kriteria_id'    => 5,
                'label'          => 'Sangat Baik',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 4.0000,
                'keterangan'     => 'Kondisi barang prima',
                'created_at'     => Time::now(),
                'updated_at'     => Time::now(),
            ],
        ];

        $this->db->table('konversi_kriteria')->insertBatch($data);
    }
}
