<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class KonversiKriteriaSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // C1: Harga (Numerik Langsung)
            [
                'kriteria_id'    => 1,
                'label'          => 'Nilai Numerik Langsung',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 0.0000,
                'keterangan'     => 'Harga menggunakan nilai asli (Rp)',
                'created_at'     => Time::now(),
                'updated_at'     => Time::now(),
            ],

            // C2: Kualitas/Kejernihan (Skala 1-5)
            ['kriteria_id' => 2, 'label' => 'Sangat Buruk', 'nilai_min' => 0.00, 'nilai_max' => 1.99, 'nilai_konversi' => 1.0000, 'keterangan' => 'Sangat Keruh', 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['kriteria_id' => 2, 'label' => 'Buruk', 'nilai_min' => 2.00, 'nilai_max' => 2.99, 'nilai_konversi' => 2.0000, 'keterangan' => 'Keruh', 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['kriteria_id' => 2, 'label' => 'Cukup Baik', 'nilai_min' => 3.00, 'nilai_max' => 3.99, 'nilai_konversi' => 3.0000, 'keterangan' => 'Cukup Jernih', 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['kriteria_id' => 2, 'label' => 'Baik', 'nilai_min' => 4.00, 'nilai_max' => 4.99, 'nilai_konversi' => 4.0000, 'keterangan' => 'Jernih', 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['kriteria_id' => 2, 'label' => 'Sangat Baik', 'nilai_min' => 5.00, 'nilai_max' => 5.00, 'nilai_konversi' => 5.0000, 'keterangan' => 'Sangat Jernih', 'created_at' => Time::now(), 'updated_at' => Time::now()],

            // C3: Kandungan Asam Lemak (Numerik Langsung)
            [
                'kriteria_id'    => 3,
                'label'          => 'Nilai Numerik Langsung',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 0.0000,
                'keterangan'     => 'Menggunakan persentase (%)',
                'created_at'     => Time::now(),
                'updated_at'     => Time::now(),
            ],

            // C4: Kemasan & Higienitas (Skala 1-5)
            ['kriteria_id' => 4, 'label' => 'Sangat Buruk', 'nilai_min' => 0.00, 'nilai_max' => 1.99, 'nilai_konversi' => 1.0000, 'keterangan' => 'Rawan Bocor', 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['kriteria_id' => 4, 'label' => 'Buruk', 'nilai_min' => 2.00, 'nilai_max' => 2.99, 'nilai_konversi' => 2.0000, 'keterangan' => 'Kurang Kuat', 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['kriteria_id' => 4, 'label' => 'Cukup Baik', 'nilai_min' => 3.00, 'nilai_max' => 3.99, 'nilai_konversi' => 3.0000, 'keterangan' => 'Standar Plastik Bantal', 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['kriteria_id' => 4, 'label' => 'Baik', 'nilai_min' => 4.00, 'nilai_max' => 4.99, 'nilai_konversi' => 4.0000, 'keterangan' => 'Pouch Tebal', 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['kriteria_id' => 4, 'label' => 'Sangat Baik', 'nilai_min' => 5.00, 'nilai_max' => 5.00, 'nilai_konversi' => 5.0000, 'keterangan' => 'Botol Anti Tumpah', 'created_at' => Time::now(), 'updated_at' => Time::now()],

            // C5: Ketersediaan di Pasar (Skala 1-5)
            ['kriteria_id' => 5, 'label' => 'Sangat Sulit', 'nilai_min' => 0.00, 'nilai_max' => 1.99, 'nilai_konversi' => 1.0000, 'keterangan' => 'Langka', 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['kriteria_id' => 5, 'label' => 'Sulit', 'nilai_min' => 2.00, 'nilai_max' => 2.99, 'nilai_konversi' => 2.0000, 'keterangan' => 'Jarang Ditemukan', 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['kriteria_id' => 5, 'label' => 'Cukup Mudah', 'nilai_min' => 3.00, 'nilai_max' => 3.99, 'nilai_konversi' => 3.0000, 'keterangan' => 'Tersedia di Minimarket', 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['kriteria_id' => 5, 'label' => 'Mudah', 'nilai_min' => 4.00, 'nilai_max' => 4.99, 'nilai_konversi' => 4.0000, 'keterangan' => 'Banyak di Warung', 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['kriteria_id' => 5, 'label' => 'Sangat Mudah', 'nilai_min' => 5.00, 'nilai_max' => 5.00, 'nilai_konversi' => 5.0000, 'keterangan' => 'Ada Dimana-mana', 'created_at' => Time::now(), 'updated_at' => Time::now()],
        ];

        $this->db->table('konversi_kriteria')->insertBatch($data);
    }
}