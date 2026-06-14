<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class PupukSeeder extends Seeder
{
    public function run()
    {
        $now = Time::now('Asia/Jakarta', 'id_ID');

        $data = [
            ['kode_pupuk' => 'A1', 'nama_pupuk' => 'Ojiro B', 'jenis_pupuk' => 'Organik/Kimia', 'deskripsi' => 'Alternatif Pupuk A1', 'created_at' => $now, 'updated_at' => $now],
            ['kode_pupuk' => 'A2', 'nama_pupuk' => 'Kristalon Merah', 'jenis_pupuk' => 'Organik/Kimia', 'deskripsi' => 'Alternatif Pupuk A2', 'created_at' => $now, 'updated_at' => $now],
            ['kode_pupuk' => 'A3', 'nama_pupuk' => 'KCL Cair', 'jenis_pupuk' => 'Cair', 'deskripsi' => 'Alternatif Pupuk A3', 'created_at' => $now, 'updated_at' => $now],
            ['kode_pupuk' => 'A4', 'nama_pupuk' => 'Pupuk NPK Mutiara', 'jenis_pupuk' => 'Kimia NPK', 'deskripsi' => 'Alternatif Pupuk A4 - Produk Unggulan', 'created_at' => $now, 'updated_at' => $now],
            ['kode_pupuk' => 'A5', 'nama_pupuk' => 'B20', 'jenis_pupuk' => 'Organik/Kimia', 'deskripsi' => 'Alternatif Pupuk A5', 'created_at' => $now, 'updated_at' => $now],
            ['kode_pupuk' => 'A6', 'nama_pupuk' => 'Gibgro', 'jenis_pupuk' => 'ZPT', 'deskripsi' => 'Alternatif Pupuk A6', 'created_at' => $now, 'updated_at' => $now],
            ['kode_pupuk' => 'A7', 'nama_pupuk' => 'Tanivit B', 'jenis_pupuk' => 'Organik/Kimia', 'deskripsi' => 'Alternatif Pupuk A7', 'created_at' => $now, 'updated_at' => $now],
            ['kode_pupuk' => 'A8', 'nama_pupuk' => 'Progibb40 SG', 'jenis_pupuk' => 'ZPT', 'deskripsi' => 'Alternatif Pupuk A8', 'created_at' => $now, 'updated_at' => $now],
            ['kode_pupuk' => 'A9', 'nama_pupuk' => 'Patrazol', 'jenis_pupuk' => 'Organik/Kimia', 'deskripsi' => 'Alternatif Pupuk A9', 'created_at' => $now, 'updated_at' => $now],
            ['kode_pupuk' => 'A10', 'nama_pupuk' => 'Pupuk BMW', 'jenis_pupuk' => 'Organik/Kimia', 'deskripsi' => 'Alternatif Pupuk A10', 'created_at' => $now, 'updated_at' => $now],
        ];

        $this->db->table('pupuk')->insertBatch($data);
    }
}