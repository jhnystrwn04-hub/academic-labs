<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class KriteriaSeeder extends Seeder
{
    public function run()
    {
        $now = Time::now('Asia/Jakarta', 'en_US');
        
        $data = [
            [
                'kode_kriteria' => 'K1',
                'nama_kriteria' => 'Kualitas Produk',
                'bobot'         => 0.2273,
                'jenis'         => 'benefit',
                'satuan'        => 'Poin',
                'keterangan'    => 'Rata-rata kuesioner kualitas produk',
                'urutan'        => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'kode_kriteria' => 'K2',
                'nama_kriteria' => 'Kemudahan Aplikasi',
                'bobot'         => 0.1818,
                'jenis'         => 'benefit',
                'satuan'        => 'Poin',
                'keterangan'    => 'Rata-rata kuesioner kemudahan aplikasi',
                'urutan'        => 2,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'kode_kriteria' => 'K3',
                'nama_kriteria' => 'Promosi',
                'bobot'         => 0.1818,
                'jenis'         => 'benefit',
                'satuan'        => 'Poin',
                'keterangan'    => 'Rata-rata kuesioner promo yang diberikan',
                'urutan'        => 3,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'kode_kriteria' => 'K4',
                'nama_kriteria' => 'Tampilan',
                'bobot'         => 0.1818,
                'jenis'         => 'benefit',
                'satuan'        => 'Poin',
                'keterangan'    => 'Rata-rata kuesioner tampilan UI/UX',
                'urutan'        => 4,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'kode_kriteria' => 'K5',
                'nama_kriteria' => 'Kepercayaan',
                'bobot'         => 0.2273,
                'jenis'         => 'benefit',
                'satuan'        => 'Poin',
                'keterangan'    => 'Rata-rata kuesioner kepercayaan pelanggan',
                'urutan'        => 5,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];

        // VALIDASI TOTAL BOBOT = 1.0000
        // 0.2273 + 0.1818 + 0.1818 + 0.1818 + 0.2273 = 1.0000
        $this->db->table('kriteria')->insertBatch($data);
    }
}