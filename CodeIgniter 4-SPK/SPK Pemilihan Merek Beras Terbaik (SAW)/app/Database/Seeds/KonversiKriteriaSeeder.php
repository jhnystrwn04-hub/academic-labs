<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KonversiKriteriaSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Kriteria 1: Harga (Cost)
            [
                'kriteria_id'    => 1,
                'label'          => 'Mahal (> Rp 70.000)',
                'nilai_min'      => 70001,
                'nilai_max'      => 999999,
                'nilai_konversi' => 0.4000,
                'keterangan'     => 'Harga mahal',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'kriteria_id'    => 1,
                'label'          => 'Sedang (Rp 65.000 - Rp 70.000)',
                'nilai_min'      => 65000,
                'nilai_max'      => 70000,
                'nilai_konversi' => 0.6000,
                'keterangan'     => 'Harga sedang standar',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'kriteria_id'    => 1,
                'label'          => 'Murah (< Rp 65.000)',
                'nilai_min'      => 0,
                'nilai_max'      => 64999,
                'nilai_konversi' => 1.0000,
                'keterangan'     => 'Harga terjangkau',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],

            // Kriteria 2: Kepulenan (Benefit)
            [
                'kriteria_id'    => 2,
                'label'          => 'Tidak Pulen',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 0.4000,
                'keterangan'     => 'Keras saat dingin',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'kriteria_id'    => 2,
                'label'          => 'Cukup Pulen',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 0.6000,
                'keterangan'     => 'Standar kepulenan',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'kriteria_id'    => 2,
                'label'          => 'Sangat Pulen',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 1.0000,
                'keterangan'     => 'Tekstur pulen dan lembut',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],

            // Kriteria 3: Kecerahan Warna (Benefit)
            [
                'kriteria_id'    => 3,
                'label'          => 'Kusam',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 0.4000,
                'keterangan'     => 'Warna agak gelap',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'kriteria_id'    => 3,
                'label'          => 'Putih',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 0.6000,
                'keterangan'     => 'Putih alami',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'kriteria_id'    => 3,
                'label'          => 'Putih Bersih',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 1.0000,
                'keterangan'     => 'Sangat cerah dan bersih',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],

            // Kriteria 4: Butir Utuh (Benefit)
            [
                'kriteria_id'    => 4,
                'label'          => 'Banyak Patah',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 0.4000,
                'keterangan'     => 'Banyak menir',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'kriteria_id'    => 4,
                'label'          => 'Standar',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 0.6000,
                'keterangan'     => 'Ada sedikit patahan',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'kriteria_id'    => 4,
                'label'          => 'Utuh',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 1.0000,
                'keterangan'     => 'Bulir utuh dan panjang',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],

            // Kriteria 5: Kebersihan (Benefit)
            [
                'kriteria_id'    => 5,
                'label'          => 'Kurang Bersih',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 0.4000,
                'keterangan'     => 'Ada gabah atau kotoran',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'kriteria_id'    => 5,
                'label'          => 'Cukup Bersih',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 0.6000,
                'keterangan'     => 'Relatif bersih dari kotoran',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
            [
                'kriteria_id'    => 5,
                'label'          => 'Sangat Bersih',
                'nilai_min'      => null,
                'nilai_max'      => null,
                'nilai_konversi' => 1.0000,
                'keterangan'     => 'Tanpa kutu, batu, atau gabah',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('konversi_kriteria')->insertBatch($data);
    }
}