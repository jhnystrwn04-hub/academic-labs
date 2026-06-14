<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class KonversiKriteriaSeeder extends Seeder
{
    public function run()
    {
        $now = Time::now('Asia/Jakarta', 'en_US');
        $data = [];

        // Loop untuk 5 Kriteria karena semua menggunakan Skala Likert 1-5
        for ($i = 1; $i <= 5; $i++) {
            $data = array_merge($data, [
                [
                    'kriteria_id'    => $i,
                    'label'          => 'Sangat Tidak Penting',
                    'nilai_min'      => 1.00,
                    'nilai_max'      => 1.99,
                    'nilai_konversi' => 1.0000,
                    'keterangan'     => 'Skor Likert 1',
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ],
                [
                    'kriteria_id'    => $i,
                    'label'          => 'Tidak Penting',
                    'nilai_min'      => 2.00,
                    'nilai_max'      => 2.99,
                    'nilai_konversi' => 2.0000,
                    'keterangan'     => 'Skor Likert 2',
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ],
                [
                    'kriteria_id'    => $i,
                    'label'          => 'Netral',
                    'nilai_min'      => 3.00,
                    'nilai_max'      => 3.99,
                    'nilai_konversi' => 3.0000,
                    'keterangan'     => 'Skor Likert 3',
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ],
                [
                    'kriteria_id'    => $i,
                    'label'          => 'Penting',
                    'nilai_min'      => 4.00,
                    'nilai_max'      => 4.99,
                    'nilai_konversi' => 4.0000,
                    'keterangan'     => 'Skor Likert 4',
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ],
                [
                    'kriteria_id'    => $i,
                    'label'          => 'Sangat Penting',
                    'nilai_min'      => 5.00,
                    'nilai_max'      => 5.00,
                    'nilai_konversi' => 5.0000,
                    'keterangan'     => 'Skor Likert 5',
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ],
            ]);
        }

        $this->db->table('konversi_kriteria')->insertBatch($data);
    }
}