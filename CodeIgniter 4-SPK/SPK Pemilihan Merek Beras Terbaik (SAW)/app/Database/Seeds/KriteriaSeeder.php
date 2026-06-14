<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KriteriaSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'kode_kriteria' => 'C1',
                'nama_kriteria' => 'Harga per 5KG',
                'bobot'         => 0.2500,
                'jenis'         => 'cost',
                'satuan'        => 'Rupiah',
                'keterangan'    => 'Harga beras per karung 5KG',
                'urutan'        => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'kode_kriteria' => 'C2',
                'nama_kriteria' => 'Tingkat Kepulenan',
                'bobot'         => 0.1500,
                'jenis'         => 'benefit',
                'satuan'        => 'Kategori',
                'keterangan'    => 'Tekstur kepulenan beras saat dimasak',
                'urutan'        => 2,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'kode_kriteria' => 'C3',
                'nama_kriteria' => 'Kecerahan Warna',
                'bobot'         => 0.3000,
                'jenis'         => 'benefit',
                'satuan'        => 'Kategori',
                'keterangan'    => 'Warna fisik beras (putih bersih/kusam)',
                'urutan'        => 3,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'kode_kriteria' => 'C4',
                'nama_kriteria' => 'Persentase Butir Utuh',
                'bobot'         => 0.2000,
                'jenis'         => 'benefit',
                'satuan'        => 'Kategori',
                'keterangan'    => 'Kondisi fisik beras tidak banyak patah (menir)',
                'urutan'        => 4,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'kode_kriteria' => 'C5',
                'nama_kriteria' => 'Kebersihan',
                'bobot'         => 0.1000,
                'jenis'         => 'benefit',
                'satuan'        => 'Kategori',
                'keterangan'    => 'Tingkat kebersihan dari gabah, batu, atau kutu',
                'urutan'        => 5,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
        ];

        // Validasi dan hitung total bobot
        $totalBobot = 0;
        foreach ($data as $k) {
            $totalBobot += $k['bobot'];
        }

        echo "\n[INFO] Total Bobot Kriteria yang diinsert: " . number_format($totalBobot, 4) . "\n";
        
        if (number_format($totalBobot, 4) !== '1.0000') {
            echo "[WARNING] TOTAL BOBOT TIDAK SAMA DENGAN 1.0000!\n";
        } else {
            echo "[SUCCESS] Total Bobot VALID (1.0000).\n\n";
        }

        $this->db->table('kriteria')->insertBatch($data);
    }
}