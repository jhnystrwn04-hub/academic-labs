<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class KriteriaSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'kode_kriteria' => 'C1',
                'nama_kriteria' => 'Harga per Liter',
                'bobot'         => 0.3000,
                'jenis'         => 'cost',
                'satuan'        => 'Rp',
                'keterangan'    => 'Semakin murah harganya, semakin tinggi nilainya',
                'urutan'        => 1,
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'kode_kriteria' => 'C2',
                'nama_kriteria' => 'Kualitas/Kejernihan',
                'bobot'         => 0.2500,
                'jenis'         => 'benefit',
                'satuan'        => 'Skala 1-5',
                'keterangan'    => 'Penilaian subjektif konsumen (makin jernih makin baik)',
                'urutan'        => 2,
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'kode_kriteria' => 'C3',
                'nama_kriteria' => 'Kandungan Asam Lemak',
                'bobot'         => 0.2000,
                'jenis'         => 'cost',
                'satuan'        => 'Persentase (%)',
                'keterangan'    => 'Semakin rendah kadarnya, semakin tinggi nilainya',
                'urutan'        => 3,
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'kode_kriteria' => 'C4',
                'nama_kriteria' => 'Kemasan & Higienitas',
                'bobot'         => 0.1500,
                'jenis'         => 'benefit',
                'satuan'        => 'Skala 1-5',
                'keterangan'    => 'Kualitas bahan dan kepraktisan kemasan',
                'urutan'        => 4,
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
            [
                'kode_kriteria' => 'C5',
                'nama_kriteria' => 'Ketersediaan di Pasar',
                'bobot'         => 0.1000,
                'jenis'         => 'benefit',
                'satuan'        => 'Skala 1-5',
                'keterangan'    => 'Kemudahan ditemukan di warung/minimarket',
                'urutan'        => 5,
                'created_at'    => Time::now(),
                'updated_at'    => Time::now(),
            ],
        ];

        $this->db->table('kriteria')->insertBatch($data);
    }
}