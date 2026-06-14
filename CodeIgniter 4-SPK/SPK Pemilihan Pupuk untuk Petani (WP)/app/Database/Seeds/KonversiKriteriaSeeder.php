<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class KonversiKriteriaSeeder extends Seeder
{
    public function run()
    {
        $now = Time::now('Asia/Jakarta', 'id_ID');

        $data = [
            // Kriteria C1 (Masa Panen) - kriteria_id: 1
            ['kriteria_id' => 1, 'label' => '100 Hari', 'nilai_min' => 100, 'nilai_max' => 100, 'nilai_konversi' => 5.0000, 'keterangan' => 'Sangat Cepat', 'created_at' => $now, 'updated_at' => $now],
            ['kriteria_id' => 1, 'label' => '110 Hari', 'nilai_min' => 110, 'nilai_max' => 110, 'nilai_konversi' => 4.0000, 'keterangan' => 'Cepat', 'created_at' => $now, 'updated_at' => $now],
            ['kriteria_id' => 1, 'label' => '120 Hari', 'nilai_min' => 120, 'nilai_max' => 120, 'nilai_konversi' => 3.0000, 'keterangan' => 'Cukup', 'created_at' => $now, 'updated_at' => $now],
            ['kriteria_id' => 1, 'label' => 'Dibawah 100 Hari', 'nilai_min' => 0, 'nilai_max' => 99, 'nilai_konversi' => 2.0000, 'keterangan' => 'Kurang', 'created_at' => $now, 'updated_at' => $now],
            ['kriteria_id' => 1, 'label' => 'Diatas 120 Hari', 'nilai_min' => 121, 'nilai_max' => 999, 'nilai_konversi' => 1.0000, 'keterangan' => 'Sangat Kurang', 'created_at' => $now, 'updated_at' => $now],

            // Kriteria C2 (Pertumbuhan Bibit) - kriteria_id: 2
            ['kriteria_id' => 2, 'label' => '18-19 Hari', 'nilai_min' => 18, 'nilai_max' => 19, 'nilai_konversi' => 5.0000, 'keterangan' => 'Sangat Cepat', 'created_at' => $now, 'updated_at' => $now],
            ['kriteria_id' => 2, 'label' => '20-21 Hari', 'nilai_min' => 20, 'nilai_max' => 21, 'nilai_konversi' => 4.0000, 'keterangan' => 'Cepat', 'created_at' => $now, 'updated_at' => $now],
            ['kriteria_id' => 2, 'label' => '22-23 Hari', 'nilai_min' => 22, 'nilai_max' => 23, 'nilai_konversi' => 3.0000, 'keterangan' => 'Cukup', 'created_at' => $now, 'updated_at' => $now],
            ['kriteria_id' => 2, 'label' => 'Dibawah 18 Hari', 'nilai_min' => 0, 'nilai_max' => 17, 'nilai_konversi' => 2.0000, 'keterangan' => 'Kurang', 'created_at' => $now, 'updated_at' => $now],
            ['kriteria_id' => 2, 'label' => 'Diatas 24 Hari', 'nilai_min' => 24, 'nilai_max' => 999, 'nilai_konversi' => 1.0000, 'keterangan' => 'Sangat Kurang', 'created_at' => $now, 'updated_at' => $now],

            // Kriteria C3 (Kandungan Selulosa) - kriteria_id: 3
            ['kriteria_id' => 3, 'label' => '60% < k < 70%', 'nilai_min' => 61, 'nilai_max' => 69, 'nilai_konversi' => 5.0000, 'keterangan' => 'Sangat Baik', 'created_at' => $now, 'updated_at' => $now],
            ['kriteria_id' => 3, 'label' => '40% < k < 60%', 'nilai_min' => 41, 'nilai_max' => 59, 'nilai_konversi' => 4.0000, 'keterangan' => 'Baik', 'created_at' => $now, 'updated_at' => $now],
            ['kriteria_id' => 3, 'label' => '30% < k < 40%', 'nilai_min' => 30, 'nilai_max' => 40, 'nilai_konversi' => 3.0000, 'keterangan' => 'Cukup', 'created_at' => $now, 'updated_at' => $now],
            ['kriteria_id' => 3, 'label' => '20% < k < 30%', 'nilai_min' => 20, 'nilai_max' => 29, 'nilai_konversi' => 2.0000, 'keterangan' => 'Kurang', 'created_at' => $now, 'updated_at' => $now],
            ['kriteria_id' => 3, 'label' => 'k < 20%', 'nilai_min' => 0, 'nilai_max' => 19, 'nilai_konversi' => 1.0000, 'keterangan' => 'Sangat Kurang', 'created_at' => $now, 'updated_at' => $now],

            // Kriteria C4 (Kandungan Lignin) - kriteria_id: 4
            ['kriteria_id' => 4, 'label' => '60% < l < 70%', 'nilai_min' => 61, 'nilai_max' => 69, 'nilai_konversi' => 5.0000, 'keterangan' => 'Sangat Baik', 'created_at' => $now, 'updated_at' => $now],
            ['kriteria_id' => 4, 'label' => '40% < l < 60%', 'nilai_min' => 41, 'nilai_max' => 59, 'nilai_konversi' => 4.0000, 'keterangan' => 'Baik', 'created_at' => $now, 'updated_at' => $now],
            ['kriteria_id' => 4, 'label' => '30% < l < 40%', 'nilai_min' => 30, 'nilai_max' => 40, 'nilai_konversi' => 3.0000, 'keterangan' => 'Cukup', 'created_at' => $now, 'updated_at' => $now],
            ['kriteria_id' => 4, 'label' => '20% < l < 30%', 'nilai_min' => 20, 'nilai_max' => 29, 'nilai_konversi' => 2.0000, 'keterangan' => 'Kurang', 'created_at' => $now, 'updated_at' => $now],
            ['kriteria_id' => 4, 'label' => 'l < 20%', 'nilai_min' => 0, 'nilai_max' => 19, 'nilai_konversi' => 1.0000, 'keterangan' => 'Sangat Kurang', 'created_at' => $now, 'updated_at' => $now],

            // Kriteria C5 (Produksi yang dihasilkan) - kriteria_id: 5
            ['kriteria_id' => 5, 'label' => 'P > 1200 kg', 'nilai_min' => 1201, 'nilai_max' => 9999, 'nilai_konversi' => 5.0000, 'keterangan' => 'Sangat Tinggi', 'created_at' => $now, 'updated_at' => $now],
            ['kriteria_id' => 5, 'label' => '1000 kg < p < 1200 kg', 'nilai_min' => 1000, 'nilai_max' => 1200, 'nilai_konversi' => 4.0000, 'keterangan' => 'Tinggi', 'created_at' => $now, 'updated_at' => $now],
            ['kriteria_id' => 5, 'label' => '700 kg < p < 1000 kg', 'nilai_min' => 700, 'nilai_max' => 999, 'nilai_konversi' => 3.0000, 'keterangan' => 'Cukup', 'created_at' => $now, 'updated_at' => $now],
            ['kriteria_id' => 5, 'label' => '500 kg < p < 700 kg', 'nilai_min' => 500, 'nilai_max' => 699, 'nilai_konversi' => 2.0000, 'keterangan' => 'Kurang', 'created_at' => $now, 'updated_at' => $now],
            ['kriteria_id' => 5, 'label' => 'P < 500 kg', 'nilai_min' => 0, 'nilai_max' => 499, 'nilai_konversi' => 1.0000, 'keterangan' => 'Sangat Kurang', 'created_at' => $now, 'updated_at' => $now],
        ];

        $this->db->table('konversi_kriteria')->insertBatch($data);
    }
}