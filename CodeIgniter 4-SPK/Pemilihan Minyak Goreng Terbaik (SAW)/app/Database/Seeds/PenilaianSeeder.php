<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class PenilaianSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Minyak Goreng 1: Fortune
            ['minyak_goreng_id' => 1, 'kriteria_id' => 1, 'nilai_asli' => 24500, 'nilai_konversi' => 24500.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 1, 'kriteria_id' => 2, 'nilai_asli' => 3, 'nilai_konversi' => 3.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 1, 'kriteria_id' => 3, 'nilai_asli' => 15.2, 'nilai_konversi' => 15.2000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 1, 'kriteria_id' => 4, 'nilai_asli' => 3, 'nilai_konversi' => 3.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 1, 'kriteria_id' => 5, 'nilai_asli' => 4, 'nilai_konversi' => 4.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],

            // Minyak Goreng 2: Sania
            ['minyak_goreng_id' => 2, 'kriteria_id' => 1, 'nilai_asli' => 26500, 'nilai_konversi' => 26500.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 2, 'kriteria_id' => 2, 'nilai_asli' => 4, 'nilai_konversi' => 4.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 2, 'kriteria_id' => 3, 'nilai_asli' => 12.5, 'nilai_konversi' => 12.5000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 2, 'kriteria_id' => 4, 'nilai_asli' => 4, 'nilai_konversi' => 4.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 2, 'kriteria_id' => 5, 'nilai_asli' => 5, 'nilai_konversi' => 5.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],

            // Minyak Goreng 3: Sunco
            ['minyak_goreng_id' => 3, 'kriteria_id' => 1, 'nilai_asli' => 27000, 'nilai_konversi' => 27000.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 3, 'kriteria_id' => 2, 'nilai_asli' => 5, 'nilai_konversi' => 5.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 3, 'kriteria_id' => 3, 'nilai_asli' => 10.1, 'nilai_konversi' => 10.1000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 3, 'kriteria_id' => 4, 'nilai_asli' => 4, 'nilai_konversi' => 4.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 3, 'kriteria_id' => 5, 'nilai_asli' => 3, 'nilai_konversi' => 3.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],

            // Minyak Goreng 4: Bimoli
            ['minyak_goreng_id' => 4, 'kriteria_id' => 1, 'nilai_asli' => 28000, 'nilai_konversi' => 28000.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 4, 'kriteria_id' => 2, 'nilai_asli' => 5, 'nilai_konversi' => 5.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 4, 'kriteria_id' => 3, 'nilai_asli' => 11.5, 'nilai_konversi' => 11.5000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 4, 'kriteria_id' => 4, 'nilai_asli' => 5, 'nilai_konversi' => 5.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 4, 'kriteria_id' => 5, 'nilai_asli' => 5, 'nilai_konversi' => 5.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],

            // Minyak Goreng 5: Tropical
            ['minyak_goreng_id' => 5, 'kriteria_id' => 1, 'nilai_asli' => 25000, 'nilai_konversi' => 25000.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 5, 'kriteria_id' => 2, 'nilai_asli' => 4, 'nilai_konversi' => 4.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 5, 'kriteria_id' => 3, 'nilai_asli' => 13.0, 'nilai_konversi' => 13.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 5, 'kriteria_id' => 4, 'nilai_asli' => 4, 'nilai_konversi' => 4.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 5, 'kriteria_id' => 5, 'nilai_asli' => 4, 'nilai_konversi' => 4.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],

            // Minyak Goreng 6: Filma
            ['minyak_goreng_id' => 6, 'kriteria_id' => 1, 'nilai_asli' => 29000, 'nilai_konversi' => 29000.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 6, 'kriteria_id' => 2, 'nilai_asli' => 5, 'nilai_konversi' => 5.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 6, 'kriteria_id' => 3, 'nilai_asli' => 10.5, 'nilai_konversi' => 10.5000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 6, 'kriteria_id' => 4, 'nilai_asli' => 5, 'nilai_konversi' => 5.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 6, 'kriteria_id' => 5, 'nilai_asli' => 3, 'nilai_konversi' => 3.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],

            // Minyak Goreng 7: Rose Brand
            ['minyak_goreng_id' => 7, 'kriteria_id' => 1, 'nilai_asli' => 24000, 'nilai_konversi' => 24000.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 7, 'kriteria_id' => 2, 'nilai_asli' => 3, 'nilai_konversi' => 3.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 7, 'kriteria_id' => 3, 'nilai_asli' => 15.8, 'nilai_konversi' => 15.8000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 7, 'kriteria_id' => 4, 'nilai_asli' => 3, 'nilai_konversi' => 3.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 7, 'kriteria_id' => 5, 'nilai_asli' => 4, 'nilai_konversi' => 4.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],

            // Minyak Goreng 8: Kunci Mas
            ['minyak_goreng_id' => 8, 'kriteria_id' => 1, 'nilai_asli' => 23500, 'nilai_konversi' => 23500.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 8, 'kriteria_id' => 2, 'nilai_asli' => 3, 'nilai_konversi' => 3.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 8, 'kriteria_id' => 3, 'nilai_asli' => 16.5, 'nilai_konversi' => 16.5000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 8, 'kriteria_id' => 4, 'nilai_asli' => 3, 'nilai_konversi' => 3.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['minyak_goreng_id' => 8, 'kriteria_id' => 5, 'nilai_asli' => 3, 'nilai_konversi' => 3.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()],
        ];

        $this->db->table('penilaian')->insertBatch($data);
    }
}