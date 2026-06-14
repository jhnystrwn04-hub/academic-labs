<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class PenilaianSeeder extends Seeder
{
    public function run()
    {
        $now = Time::now('Asia/Jakarta', 'id_ID');

        $data = [
            // --- Pupuk 1: Ojiro B ---
            ['pupuk_id' => 1, 'kriteria_id' => 1, 'nilai_asli' => 110, 'nilai_konversi' => 4.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 1, 'kriteria_id' => 2, 'nilai_asli' => 17, 'nilai_konversi' => 2.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 1, 'kriteria_id' => 3, 'nilai_asli' => 25, 'nilai_konversi' => 2.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 1, 'kriteria_id' => 4, 'nilai_asli' => 25, 'nilai_konversi' => 2.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 1, 'kriteria_id' => 5, 'nilai_asli' => 850, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now],

            // --- Pupuk 2: Kristalon Merah ---
            ['pupuk_id' => 2, 'kriteria_id' => 1, 'nilai_asli' => 110, 'nilai_konversi' => 4.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 2, 'kriteria_id' => 2, 'nilai_asli' => 17, 'nilai_konversi' => 2.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 2, 'kriteria_id' => 3, 'nilai_asli' => 25, 'nilai_konversi' => 2.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 2, 'kriteria_id' => 4, 'nilai_asli' => 35, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 2, 'kriteria_id' => 5, 'nilai_asli' => 850, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now],

            // --- Pupuk 3: KCL Cair ---
            ['pupuk_id' => 3, 'kriteria_id' => 1, 'nilai_asli' => 100, 'nilai_konversi' => 5.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 3, 'kriteria_id' => 2, 'nilai_asli' => 22, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 3, 'kriteria_id' => 3, 'nilai_asli' => 35, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 3, 'kriteria_id' => 4, 'nilai_asli' => 35, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 3, 'kriteria_id' => 5, 'nilai_asli' => 1100, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now],

            // --- Pupuk 4: Pupuk NPK Mutiara (Pemenang) ---
            ['pupuk_id' => 4, 'kriteria_id' => 1, 'nilai_asli' => 100, 'nilai_konversi' => 5.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 4, 'kriteria_id' => 2, 'nilai_asli' => 20, 'nilai_konversi' => 4.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 4, 'kriteria_id' => 3, 'nilai_asli' => 50, 'nilai_konversi' => 4.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 4, 'kriteria_id' => 4, 'nilai_asli' => 50, 'nilai_konversi' => 4.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 4, 'kriteria_id' => 5, 'nilai_asli' => 1100, 'nilai_konversi' => 4.0000, 'created_at' => $now, 'updated_at' => $now],

            // --- Pupuk 5: B20 ---
            ['pupuk_id' => 5, 'kriteria_id' => 1, 'nilai_asli' => 110, 'nilai_konversi' => 4.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 5, 'kriteria_id' => 2, 'nilai_asli' => 17, 'nilai_konversi' => 2.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 5, 'kriteria_id' => 3, 'nilai_asli' => 25, 'nilai_konversi' => 2.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 5, 'kriteria_id' => 4, 'nilai_asli' => 25, 'nilai_konversi' => 2.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 5, 'kriteria_id' => 5, 'nilai_asli' => 850, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now],

            // --- Pupuk 6: Gibgro ---
            ['pupuk_id' => 6, 'kriteria_id' => 1, 'nilai_asli' => 110, 'nilai_konversi' => 4.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 6, 'kriteria_id' => 2, 'nilai_asli' => 17, 'nilai_konversi' => 2.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 6, 'kriteria_id' => 3, 'nilai_asli' => 25, 'nilai_konversi' => 2.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 6, 'kriteria_id' => 4, 'nilai_asli' => 25, 'nilai_konversi' => 2.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 6, 'kriteria_id' => 5, 'nilai_asli' => 850, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now],

            // --- Pupuk 7: Tanivit B ---
            ['pupuk_id' => 7, 'kriteria_id' => 1, 'nilai_asli' => 110, 'nilai_konversi' => 4.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 7, 'kriteria_id' => 2, 'nilai_asli' => 17, 'nilai_konversi' => 2.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 7, 'kriteria_id' => 3, 'nilai_asli' => 25, 'nilai_konversi' => 2.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 7, 'kriteria_id' => 4, 'nilai_asli' => 35, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 7, 'kriteria_id' => 5, 'nilai_asli' => 850, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now],

            // --- Pupuk 8: Progibb40 SG ---
            ['pupuk_id' => 8, 'kriteria_id' => 1, 'nilai_asli' => 110, 'nilai_konversi' => 4.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 8, 'kriteria_id' => 2, 'nilai_asli' => 17, 'nilai_konversi' => 2.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 8, 'kriteria_id' => 3, 'nilai_asli' => 25, 'nilai_konversi' => 2.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 8, 'kriteria_id' => 4, 'nilai_asli' => 35, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 8, 'kriteria_id' => 5, 'nilai_asli' => 850, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now],

            // --- Pupuk 9: Patrazol ---
            ['pupuk_id' => 9, 'kriteria_id' => 1, 'nilai_asli' => 100, 'nilai_konversi' => 5.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 9, 'kriteria_id' => 2, 'nilai_asli' => 22, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 9, 'kriteria_id' => 3, 'nilai_asli' => 35, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 9, 'kriteria_id' => 4, 'nilai_asli' => 35, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 9, 'kriteria_id' => 5, 'nilai_asli' => 850, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now],

            // --- Pupuk 10: Pupuk BMW ---
            ['pupuk_id' => 10, 'kriteria_id' => 1, 'nilai_asli' => 100, 'nilai_konversi' => 5.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 10, 'kriteria_id' => 2, 'nilai_asli' => 22, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 10, 'kriteria_id' => 3, 'nilai_asli' => 35, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 10, 'kriteria_id' => 4, 'nilai_asli' => 35, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now],
            ['pupuk_id' => 10, 'kriteria_id' => 5, 'nilai_asli' => 850, 'nilai_konversi' => 3.0000, 'created_at' => $now, 'updated_at' => $now],
        ];

        $this->db->table('penilaian')->insertBatch($data);
    }
}