<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class KriteriaSeeder extends Seeder
{
    public function run()
    {
        $now = Time::now('Asia/Jakarta', 'id_ID');

        $data = [
            [
                'kode_kriteria' => 'C1',
                'nama_kriteria' => 'Masa Panen',
                'bobot'         => 0.3000,
                'jenis'         => 'benefit',
                'satuan'        => 'Hari',
                'keterangan'    => 'Kecepatan masa panen padi',
                'urutan'        => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'kode_kriteria' => 'C2',
                'nama_kriteria' => 'Pertumbuhan Bibit',
                'bobot'         => 0.2000,
                'jenis'         => 'benefit',
                'satuan'        => 'Hari',
                'keterangan'    => 'Waktu pertumbuhan bibit yang ideal',
                'urutan'        => 2,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'kode_kriteria' => 'C3',
                'nama_kriteria' => 'Kandungan Selulosa',
                'bobot'         => 0.1500,
                'jenis'         => 'benefit',
                'satuan'        => '%',
                'keterangan'    => 'Persentase kandungan selulosa pada pupuk',
                'urutan'        => 3,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'kode_kriteria' => 'C4',
                'nama_kriteria' => 'Kandungan Lignin',
                'bobot'         => 0.1500,
                'jenis'         => 'benefit',
                'satuan'        => '%',
                'keterangan'    => 'Persentase kandungan lignin pada pupuk',
                'urutan'        => 4,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'kode_kriteria' => 'C5',
                'nama_kriteria' => 'Produksi yang dihasilkan',
                'bobot'         => 0.2000,
                'jenis'         => 'benefit',
                'satuan'        => 'Kg',
                'keterangan'    => 'Estimasi hasil panen',
                'urutan'        => 5,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];

        $this->db->table('kriteria')->insertBatch($data);
    }
}