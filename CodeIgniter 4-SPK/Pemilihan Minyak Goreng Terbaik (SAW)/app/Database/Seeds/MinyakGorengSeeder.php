<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class MinyakGorengSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['kode_minyak' => 'A1', 'nama_minyak' => 'Fortune', 'deskripsi' => 'Minyak goreng kemasan ekonomis', 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['kode_minyak' => 'A2', 'nama_minyak' => 'Sania', 'deskripsi' => 'Minyak goreng premium', 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['kode_minyak' => 'A3', 'nama_minyak' => 'Sunco', 'deskripsi' => 'Minyak goreng bening diklaim cair seperti air', 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['kode_minyak' => 'A4', 'nama_minyak' => 'Bimoli', 'deskripsi' => 'Merek klasik andalan keluarga', 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['kode_minyak' => 'A5', 'nama_minyak' => 'Tropical', 'deskripsi' => 'Melalui proses penyaringan ganda', 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['kode_minyak' => 'A6', 'nama_minyak' => 'Filma', 'deskripsi' => 'Minyak goreng non-kolesterol', 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['kode_minyak' => 'A7', 'nama_minyak' => 'Rose Brand', 'deskripsi' => 'Pilihan cerdas harga terjangkau', 'created_at' => Time::now(), 'updated_at' => Time::now()],
            ['kode_minyak' => 'A8', 'nama_minyak' => 'Kunci Mas', 'deskripsi' => 'Bagus untuk hasil gorengan renyah', 'created_at' => Time::now(), 'updated_at' => Time::now()],
        ];

        $this->db->table('minyak_goreng')->insertBatch($data);
    }
}