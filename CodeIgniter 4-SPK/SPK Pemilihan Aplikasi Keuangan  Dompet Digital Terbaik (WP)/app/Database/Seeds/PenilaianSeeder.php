<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class PenilaianSeeder extends Seeder
{
    public function run()
    {
        $now = Time::now('Asia/Jakarta', 'en_US');
        
        $data = [
            // Ecommerce 1: DANA
            ['ecommerce_id' => 1, 'kriteria_id' => 1, 'nilai_asli' => 4.025, 'nilai_konversi' => 4.025, 'created_at' => $now, 'updated_at' => $now],
            ['ecommerce_id' => 1, 'kriteria_id' => 2, 'nilai_asli' => 3.750, 'nilai_konversi' => 3.750, 'created_at' => $now, 'updated_at' => $now],
            ['ecommerce_id' => 1, 'kriteria_id' => 3, 'nilai_asli' => 3.650, 'nilai_konversi' => 3.650, 'created_at' => $now, 'updated_at' => $now],
            ['ecommerce_id' => 1, 'kriteria_id' => 4, 'nilai_asli' => 3.975, 'nilai_konversi' => 3.975, 'created_at' => $now, 'updated_at' => $now],
            ['ecommerce_id' => 1, 'kriteria_id' => 5, 'nilai_asli' => 4.175, 'nilai_konversi' => 4.175, 'created_at' => $now, 'updated_at' => $now],

            // Ecommerce 2: GoPay
            ['ecommerce_id' => 2, 'kriteria_id' => 1, 'nilai_asli' => 4.025, 'nilai_konversi' => 4.025, 'created_at' => $now, 'updated_at' => $now],
            ['ecommerce_id' => 2, 'kriteria_id' => 2, 'nilai_asli' => 4.325, 'nilai_konversi' => 4.325, 'created_at' => $now, 'updated_at' => $now],
            ['ecommerce_id' => 2, 'kriteria_id' => 3, 'nilai_asli' => 4.050, 'nilai_konversi' => 4.050, 'created_at' => $now, 'updated_at' => $now],
            ['ecommerce_id' => 2, 'kriteria_id' => 4, 'nilai_asli' => 4.050, 'nilai_konversi' => 4.050, 'created_at' => $now, 'updated_at' => $now],
            ['ecommerce_id' => 2, 'kriteria_id' => 5, 'nilai_asli' => 4.050, 'nilai_konversi' => 4.050, 'created_at' => $now, 'updated_at' => $now],

            // Ecommerce 3: OVO
            ['ecommerce_id' => 3, 'kriteria_id' => 1, 'nilai_asli' => 3.500, 'nilai_konversi' => 3.500, 'created_at' => $now, 'updated_at' => $now],
            ['ecommerce_id' => 3, 'kriteria_id' => 2, 'nilai_asli' => 3.825, 'nilai_konversi' => 3.825, 'created_at' => $now, 'updated_at' => $now],
            ['ecommerce_id' => 3, 'kriteria_id' => 3, 'nilai_asli' => 3.400, 'nilai_konversi' => 3.400, 'created_at' => $now, 'updated_at' => $now],
            ['ecommerce_id' => 3, 'kriteria_id' => 4, 'nilai_asli' => 3.675, 'nilai_konversi' => 3.675, 'created_at' => $now, 'updated_at' => $now],
            ['ecommerce_id' => 3, 'kriteria_id' => 5, 'nilai_asli' => 3.500, 'nilai_konversi' => 3.500, 'created_at' => $now, 'updated_at' => $now],

            // Ecommerce 4: LinkAja
            ['ecommerce_id' => 4, 'kriteria_id' => 1, 'nilai_asli' => 3.500, 'nilai_konversi' => 3.500, 'created_at' => $now, 'updated_at' => $now],
            ['ecommerce_id' => 4, 'kriteria_id' => 2, 'nilai_asli' => 3.575, 'nilai_konversi' => 3.575, 'created_at' => $now, 'updated_at' => $now],
            ['ecommerce_id' => 4, 'kriteria_id' => 3, 'nilai_asli' => 3.200, 'nilai_konversi' => 3.200, 'created_at' => $now, 'updated_at' => $now],
            ['ecommerce_id' => 4, 'kriteria_id' => 4, 'nilai_asli' => 3.500, 'nilai_konversi' => 3.500, 'created_at' => $now, 'updated_at' => $now],
            ['ecommerce_id' => 4, 'kriteria_id' => 5, 'nilai_asli' => 3.500, 'nilai_konversi' => 3.500, 'created_at' => $now, 'updated_at' => $now],

            // Ecommerce 5: ShopeePay
            ['ecommerce_id' => 5, 'kriteria_id' => 1, 'nilai_asli' => 3.200, 'nilai_konversi' => 3.200, 'created_at' => $now, 'updated_at' => $now],
            ['ecommerce_id' => 5, 'kriteria_id' => 2, 'nilai_asli' => 3.400, 'nilai_konversi' => 3.400, 'created_at' => $now, 'updated_at' => $now],
            ['ecommerce_id' => 5, 'kriteria_id' => 3, 'nilai_asli' => 3.050, 'nilai_konversi' => 3.050, 'created_at' => $now, 'updated_at' => $now],
            ['ecommerce_id' => 5, 'kriteria_id' => 4, 'nilai_asli' => 3.225, 'nilai_konversi' => 3.225, 'created_at' => $now, 'updated_at' => $now],
            ['ecommerce_id' => 5, 'kriteria_id' => 5, 'nilai_asli' => 3.450, 'nilai_konversi' => 3.450, 'created_at' => $now, 'updated_at' => $now],
        ];

        $this->db->table('penilaian')->insertBatch($data);
    }
}