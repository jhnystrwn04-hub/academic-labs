<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class KriteriaSeeder extends Seeder
{
    public function run()
    {
        $now = Time::now()->toDateTimeString();

        $data = [
            [
                'kode_kriteria' => 'C1',
                'nama_kriteria' => 'Rata-rata Tempat Tidur',
                'bobot'         => 0.2500,
                'jenis'         => 'benefit',
                'satuan'        => 'Unit',
                'keterangan'    => 'Kelengkapan fasilitas rawat inap',
                'urutan'        => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'kode_kriteria' => 'C2',
                'nama_kriteria' => 'Rata-rata Tenaga Medis',
                'bobot'         => 0.2500,
                'jenis'         => 'benefit',
                'satuan'        => 'Orang',
                'keterangan'    => 'Jumlah ketersediaan dokter/nakes',
                'urutan'        => 2,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'kode_kriteria' => 'C3',
                'nama_kriteria' => 'Tahun Berdiri (Usia)',
                'bobot'         => 0.2500,
                'jenis'         => 'benefit',
                'satuan'        => 'Tahun',
                'keterangan'    => 'Menggambarkan pengalaman operasional',
                'urutan'        => 3,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'kode_kriteria' => 'C4',
                'nama_kriteria' => 'Jarak Lokasi',
                'bobot'         => 0.2500,
                'jenis'         => 'cost',
                'satuan'        => 'Km',
                'keterangan'    => 'Jarak dari lokasi user ke Rumah Sakit',
                'urutan'        => 4,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];

        $this->db->table('kriteria')->insertBatch($data);
    }
}