<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class PenilaianSeeder extends Seeder
{
    public function run()
    {
        $now = Time::now()->toDateTimeString();

        $data = [
            // Faskes 1: RSUD Dr. Saiful Anwar
            [ 'faskes_id' => 1, 'kriteria_id' => 1, 'nilai_asli' => 898.00, 'nilai_konversi' => 4.0000, 'created_at' => $now, 'updated_at' => $now ], // Tingkat 3
            [ 'faskes_id' => 1, 'kriteria_id' => 2, 'nilai_asli' => 284.00, 'nilai_konversi' => 5.0000, 'created_at' => $now, 'updated_at' => $now ], // Tingkat 5
            [ 'faskes_id' => 1, 'kriteria_id' => 3, 'nilai_asli' => 71.00,  'nilai_konversi' => 5.0000, 'created_at' => $now, 'updated_at' => $now ], // Lama
            [ 'faskes_id' => 1, 'kriteria_id' => 4, 'nilai_asli' => 4.50,   'nilai_konversi' => 5.0000, 'created_at' => $now, 'updated_at' => $now ], // Dekat

            // Faskes 2: RS Islam Malang
            [ 'faskes_id' => 2, 'kriteria_id' => 1, 'nilai_asli' => 100.00, 'nilai_konversi' => 1.0000, 'created_at' => $now, 'updated_at' => $now ], // Tingkat 1
            [ 'faskes_id' => 2, 'kriteria_id' => 2, 'nilai_asli' => 54.00,  'nilai_konversi' => 5.0000, 'created_at' => $now, 'updated_at' => $now ], // Tingkat 5
            [ 'faskes_id' => 2, 'kriteria_id' => 3, 'nilai_asli' => 24.00,  'nilai_konversi' => 5.0000, 'created_at' => $now, 'updated_at' => $now ], // Lama
            [ 'faskes_id' => 2, 'kriteria_id' => 4, 'nilai_asli' => 1.00,   'nilai_konversi' => 5.0000, 'created_at' => $now, 'updated_at' => $now ], // Dekat

            // Faskes 3: RS Lavalette
            [ 'faskes_id' => 3, 'kriteria_id' => 1, 'nilai_asli' => 160.00, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now ], // Tingkat 2
            [ 'faskes_id' => 3, 'kriteria_id' => 2, 'nilai_asli' => 88.00,  'nilai_konversi' => 5.0000, 'created_at' => $now, 'updated_at' => $now ], // Tingkat 5
            [ 'faskes_id' => 3, 'kriteria_id' => 3, 'nilai_asli' => 100.00, 'nilai_konversi' => 5.0000, 'created_at' => $now, 'updated_at' => $now ], // Lama
            [ 'faskes_id' => 3, 'kriteria_id' => 4, 'nilai_asli' => 4.60,   'nilai_konversi' => 5.0000, 'created_at' => $now, 'updated_at' => $now ], // Dekat

            // Faskes 4: RS Universitas Brawijaya
            [ 'faskes_id' => 4, 'kriteria_id' => 1, 'nilai_asli' => 63.00,  'nilai_konversi' => 1.0000, 'created_at' => $now, 'updated_at' => $now ], // Tingkat 1
            [ 'faskes_id' => 4, 'kriteria_id' => 2, 'nilai_asli' => 37.00,  'nilai_konversi' => 5.0000, 'created_at' => $now, 'updated_at' => $now ], // Tingkat 5
            [ 'faskes_id' => 4, 'kriteria_id' => 3, 'nilai_asli' => 2.00,   'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now ], // Sedang
            [ 'faskes_id' => 4, 'kriteria_id' => 4, 'nilai_asli' => 1.90,   'nilai_konversi' => 5.0000, 'created_at' => $now, 'updated_at' => $now ], // Dekat

            // Faskes 5: RS Panti Nirmala
            [ 'faskes_id' => 5, 'kriteria_id' => 1, 'nilai_asli' => 200.00, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now ], // Tingkat 2
            [ 'faskes_id' => 5, 'kriteria_id' => 2, 'nilai_asli' => 40.00,  'nilai_konversi' => 5.0000, 'created_at' => $now, 'updated_at' => $now ], // Tingkat 5
            [ 'faskes_id' => 5, 'kriteria_id' => 3, 'nilai_asli' => 30.00,  'nilai_konversi' => 5.0000, 'created_at' => $now, 'updated_at' => $now ], // Lama
            [ 'faskes_id' => 5, 'kriteria_id' => 4, 'nilai_asli' => 3.20,   'nilai_konversi' => 5.0000, 'created_at' => $now, 'updated_at' => $now ], // Dekat

            // Faskes 6: RS Hermina Tangkubanprahu
            [ 'faskes_id' => 6, 'kriteria_id' => 1, 'nilai_asli' => 150.00, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now ], // Tingkat 2
            [ 'faskes_id' => 6, 'kriteria_id' => 2, 'nilai_asli' => 45.00,  'nilai_konversi' => 5.0000, 'created_at' => $now, 'updated_at' => $now ], // Tingkat 5
            [ 'faskes_id' => 6, 'kriteria_id' => 3, 'nilai_asli' => 15.00,  'nilai_konversi' => 5.0000, 'created_at' => $now, 'updated_at' => $now ], // Lama
            [ 'faskes_id' => 6, 'kriteria_id' => 4, 'nilai_asli' => 2.50,   'nilai_konversi' => 5.0000, 'created_at' => $now, 'updated_at' => $now ], // Dekat

            // Faskes 7: RS Prima Husada
            [ 'faskes_id' => 7, 'kriteria_id' => 1, 'nilai_asli' => 120.00, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now ], // Tingkat 2
            [ 'faskes_id' => 7, 'kriteria_id' => 2, 'nilai_asli' => 25.00,  'nilai_konversi' => 4.0000, 'created_at' => $now, 'updated_at' => $now ], // Tingkat 4
            [ 'faskes_id' => 7, 'kriteria_id' => 3, 'nilai_asli' => 10.00,  'nilai_konversi' => 5.0000, 'created_at' => $now, 'updated_at' => $now ], // Lama
            [ 'faskes_id' => 7, 'kriteria_id' => 4, 'nilai_asli' => 10.50,  'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now ], // Sedang

            // Faskes 8: RS Wafa Husada
            [ 'faskes_id' => 8, 'kriteria_id' => 1, 'nilai_asli' => 180.00, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now ], // Tingkat 2
            [ 'faskes_id' => 8, 'kriteria_id' => 2, 'nilai_asli' => 35.00,  'nilai_konversi' => 4.0000, 'created_at' => $now, 'updated_at' => $now ], // Tingkat 4
            [ 'faskes_id' => 8, 'kriteria_id' => 3, 'nilai_asli' => 12.00,  'nilai_konversi' => 5.0000, 'created_at' => $now, 'updated_at' => $now ], // Lama
            [ 'faskes_id' => 8, 'kriteria_id' => 4, 'nilai_asli' => 16.00,  'nilai_konversi' => 1.0000, 'created_at' => $now, 'updated_at' => $now ], // Jauh
        ];

        $this->db->table('penilaian')->insertBatch($data);
    }
}