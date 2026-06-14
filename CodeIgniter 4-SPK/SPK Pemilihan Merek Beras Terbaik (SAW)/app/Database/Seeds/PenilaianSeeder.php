<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PenilaianSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Beras 1: Maknyuss
            // C1: 68000 (Sedang = 0.6), C2: Sangat Pulen (1.0), C3: Putih Bersih (1.0), C4: Utuh (1.0), C5: Sangat Bersih (1.0)
            ['beras_id' => 1, 'kriteria_id' => 1, 'nilai_asli' => 68000, 'nilai_konversi' => 0.6000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 1, 'kriteria_id' => 2, 'nilai_asli' => 3,     'nilai_konversi' => 1.0000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 1, 'kriteria_id' => 3, 'nilai_asli' => 3,     'nilai_konversi' => 1.0000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 1, 'kriteria_id' => 4, 'nilai_asli' => 3,     'nilai_konversi' => 1.0000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 1, 'kriteria_id' => 5, 'nilai_asli' => 3,     'nilai_konversi' => 1.0000, 'created_at' => date('Y-m-d H:i:s')],

            // Beras 2: Sania
            // C1: 65000 (Sedang = 0.6), C2: Sangat Pulen (1.0), C3: Putih (0.6), C4: Standar (0.6), C5: Cukup Bersih (0.6)
            ['beras_id' => 2, 'kriteria_id' => 1, 'nilai_asli' => 65000, 'nilai_konversi' => 0.6000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 2, 'kriteria_id' => 2, 'nilai_asli' => 3,     'nilai_konversi' => 1.0000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 2, 'kriteria_id' => 3, 'nilai_asli' => 2,     'nilai_konversi' => 0.6000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 2, 'kriteria_id' => 4, 'nilai_asli' => 2,     'nilai_konversi' => 0.6000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 2, 'kriteria_id' => 5, 'nilai_asli' => 2,     'nilai_konversi' => 0.6000, 'created_at' => date('Y-m-d H:i:s')],

            // Beras 3: Topi Koki
            // C1: 62000 (Murah = 1.0), C2: Cukup Pulen (0.6), C3: Putih (0.6), C4: Standar (0.6), C5: Cukup Bersih (0.6)
            ['beras_id' => 3, 'kriteria_id' => 1, 'nilai_asli' => 62000, 'nilai_konversi' => 1.0000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 3, 'kriteria_id' => 2, 'nilai_asli' => 2,     'nilai_konversi' => 0.6000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 3, 'kriteria_id' => 3, 'nilai_asli' => 2,     'nilai_konversi' => 0.6000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 3, 'kriteria_id' => 4, 'nilai_asli' => 2,     'nilai_konversi' => 0.6000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 3, 'kriteria_id' => 5, 'nilai_asli' => 2,     'nilai_konversi' => 0.6000, 'created_at' => date('Y-m-d H:i:s')],

            // Beras 4: Anak Raja
            // C1: 60000 (Murah = 1.0), C2: Cukup Pulen (0.6), C3: Kusam (0.4), C4: Banyak Patah (0.4), C5: Kurang Bersih (0.4)
            ['beras_id' => 4, 'kriteria_id' => 1, 'nilai_asli' => 60000, 'nilai_konversi' => 1.0000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 4, 'kriteria_id' => 2, 'nilai_asli' => 2,     'nilai_konversi' => 0.6000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 4, 'kriteria_id' => 3, 'nilai_asli' => 1,     'nilai_konversi' => 0.4000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 4, 'kriteria_id' => 4, 'nilai_asli' => 1,     'nilai_konversi' => 0.4000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 4, 'kriteria_id' => 5, 'nilai_asli' => 1,     'nilai_konversi' => 0.4000, 'created_at' => date('Y-m-d H:i:s')],

            // Beras 5: BMW
            // C1: 72000 (Mahal = 0.4), C2: Sangat Pulen (1.0), C3: Putih Bersih (1.0), C4: Utuh (1.0), C5: Sangat Bersih (1.0)
            ['beras_id' => 5, 'kriteria_id' => 1, 'nilai_asli' => 72000, 'nilai_konversi' => 0.4000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 5, 'kriteria_id' => 2, 'nilai_asli' => 3,     'nilai_konversi' => 1.0000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 5, 'kriteria_id' => 3, 'nilai_asli' => 3,     'nilai_konversi' => 1.0000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 5, 'kriteria_id' => 4, 'nilai_asli' => 3,     'nilai_konversi' => 1.0000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 5, 'kriteria_id' => 5, 'nilai_asli' => 3,     'nilai_konversi' => 1.0000, 'created_at' => date('Y-m-d H:i:s')],

            // Beras 6: Fortune
            // C1: 64000 (Murah = 1.0), C2: Cukup Pulen (0.6), C3: Putih (0.6), C4: Standar (0.6), C5: Cukup Bersih (0.6)
            ['beras_id' => 6, 'kriteria_id' => 1, 'nilai_asli' => 64000, 'nilai_konversi' => 1.0000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 6, 'kriteria_id' => 2, 'nilai_asli' => 2,     'nilai_konversi' => 0.6000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 6, 'kriteria_id' => 3, 'nilai_asli' => 2,     'nilai_konversi' => 0.6000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 6, 'kriteria_id' => 4, 'nilai_asli' => 2,     'nilai_konversi' => 0.6000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 6, 'kriteria_id' => 5, 'nilai_asli' => 2,     'nilai_konversi' => 0.6000, 'created_at' => date('Y-m-d H:i:s')],

            // Beras 7: Bunga
            // C1: 58000 (Murah = 1.0), C2: Tidak Pulen (0.4), C3: Kusam (0.4), C4: Banyak Patah (0.4), C5: Kurang Bersih (0.4)
            ['beras_id' => 7, 'kriteria_id' => 1, 'nilai_asli' => 58000, 'nilai_konversi' => 1.0000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 7, 'kriteria_id' => 2, 'nilai_asli' => 1,     'nilai_konversi' => 0.4000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 7, 'kriteria_id' => 3, 'nilai_asli' => 1,     'nilai_konversi' => 0.4000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 7, 'kriteria_id' => 4, 'nilai_asli' => 1,     'nilai_konversi' => 0.4000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 7, 'kriteria_id' => 5, 'nilai_asli' => 1,     'nilai_konversi' => 0.4000, 'created_at' => date('Y-m-d H:i:s')],

            // Beras 8: Rojo Lele Super
            // C1: 69000 (Sedang = 0.6), C2: Sangat Pulen (1.0), C3: Putih Bersih (1.0), C4: Utuh (1.0), C5: Sangat Bersih (1.0)
            ['beras_id' => 8, 'kriteria_id' => 1, 'nilai_asli' => 69000, 'nilai_konversi' => 0.6000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 8, 'kriteria_id' => 2, 'nilai_asli' => 3,     'nilai_konversi' => 1.0000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 8, 'kriteria_id' => 3, 'nilai_asli' => 3,     'nilai_konversi' => 1.0000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 8, 'kriteria_id' => 4, 'nilai_asli' => 3,     'nilai_konversi' => 1.0000, 'created_at' => date('Y-m-d H:i:s')],
            ['beras_id' => 8, 'kriteria_id' => 5, 'nilai_asli' => 3,     'nilai_konversi' => 1.0000, 'created_at' => date('Y-m-d H:i:s')],
        ];

        $this->db->table('penilaian')->insertBatch($data);
    }
}