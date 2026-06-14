<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class KonversiKriteriaSeeder extends Seeder
{
    public function run()
    {
        $now = Time::now()->toDateTimeString();

        $data = [
            // Konversi C1: Tempat Tidur (kriteria_id = 1)
            [
                'kriteria_id'    => 1,
                'label'          => 'Tingkat 4',
                'nilai_min'      => 1000.00,
                'nilai_max'      => 99999.00,
                'nilai_konversi' => 5.0000,
                'keterangan'     => '>= 1000 Tempat Tidur',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kriteria_id'    => 1,
                'label'          => 'Tingkat 3',
                'nilai_min'      => 301.00,
                'nilai_max'      => 999.00,
                'nilai_konversi' => 4.0000,
                'keterangan'     => '301 - 999 Tempat Tidur',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kriteria_id'    => 1,
                'label'          => 'Tingkat 2',
                'nilai_min'      => 101.00,
                'nilai_max'      => 300.00,
                'nilai_konversi' => 3.0000,
                'keterangan'     => '101 - 300 Tempat Tidur',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kriteria_id'    => 1,
                'label'          => 'Tingkat 1',
                'nilai_min'      => 0.00,
                'nilai_max'      => 100.00,
                'nilai_konversi' => 1.0000,
                'keterangan'     => '<= 100 Tempat Tidur',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],

            // Konversi C2: Tenaga Medis (kriteria_id = 2)
            [
                'kriteria_id'    => 2,
                'label'          => 'Tingkat 5',
                'nilai_min'      => 37.00,
                'nilai_max'      => 9999.00,
                'nilai_konversi' => 5.0000,
                'keterangan'     => '>= 37 Tenaga Medis',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kriteria_id'    => 2,
                'label'          => 'Tingkat 4',
                'nilai_min'      => 23.00,
                'nilai_max'      => 36.00,
                'nilai_konversi' => 4.0000,
                'keterangan'     => '23 - 36 Tenaga Medis',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kriteria_id'    => 2,
                'label'          => 'Tingkat 3',
                'nilai_min'      => 15.00,
                'nilai_max'      => 22.00,
                'nilai_konversi' => 3.0000,
                'keterangan'     => '15 - 22 Tenaga Medis',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kriteria_id'    => 2,
                'label'          => 'Tingkat 2',
                'nilai_min'      => 6.00,
                'nilai_max'      => 14.00,
                'nilai_konversi' => 2.0000,
                'keterangan'     => '6 - 14 Tenaga Medis',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kriteria_id'    => 2,
                'label'          => 'Tingkat 1',
                'nilai_min'      => 0.00,
                'nilai_max'      => 5.00,
                'nilai_konversi' => 1.0000,
                'keterangan'     => '<= 5 Tenaga Medis',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],

            // Konversi C3: Tahun Berdiri / Usia (kriteria_id = 3)
            [
                'kriteria_id'    => 3,
                'label'          => 'Lama',
                'nilai_min'      => 5.10,
                'nilai_max'      => 999.00,
                'nilai_konversi' => 5.0000,
                'keterangan'     => '> 5 Tahun',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kriteria_id'    => 3,
                'label'          => 'Sedang',
                'nilai_min'      => 1.00,
                'nilai_max'      => 5.00,
                'nilai_konversi' => 3.0000,
                'keterangan'     => '> 1 Tahun - <= 5 Tahun',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kriteria_id'    => 3,
                'label'          => 'Baru',
                'nilai_min'      => 0.00,
                'nilai_max'      => 0.99,
                'nilai_konversi' => 1.0000,
                'keterangan'     => '< 1 Tahun',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],

            // Konversi C4: Jarak (kriteria_id = 4)
            [
                'kriteria_id'    => 4,
                'label'          => 'Dekat',
                'nilai_min'      => 0.00,
                'nilai_max'      => 4.99,
                'nilai_konversi' => 5.0000,
                'keterangan'     => '< 5 km',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kriteria_id'    => 4,
                'label'          => 'Sedang',
                'nilai_min'      => 5.00,
                'nilai_max'      => 15.00,
                'nilai_konversi' => 3.0000,
                'keterangan'     => '>= 5 km - <= 15 km',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kriteria_id'    => 4,
                'label'          => 'Jauh',
                'nilai_min'      => 15.01,
                'nilai_max'      => 999.00,
                'nilai_konversi' => 1.0000,
                'keterangan'     => '> 15 km',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ];

        $this->db->table('konversi_kriteria')->insertBatch($data);
    }
}