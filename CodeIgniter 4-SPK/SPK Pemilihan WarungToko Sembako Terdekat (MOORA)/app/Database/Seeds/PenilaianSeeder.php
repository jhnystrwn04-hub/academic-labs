<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class PenilaianSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Toko Sembako 1: Bintang Karawang (A1)
            ['toko_id' => 1, 'kriteria_id' => 1, 'nilai_asli' => 1.00, 'nilai_konversi' => 1.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Murah
            ['toko_id' => 1, 'kriteria_id' => 2, 'nilai_asli' => 5.00, 'nilai_konversi' => 1.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // 5 Km
            ['toko_id' => 1, 'kriteria_id' => 3, 'nilai_asli' => 4.00, 'nilai_konversi' => 4.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Sangat Baik
            ['toko_id' => 1, 'kriteria_id' => 4, 'nilai_asli' => 4.00, 'nilai_konversi' => 4.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Banyak
            ['toko_id' => 1, 'kriteria_id' => 5, 'nilai_asli' => 4.00, 'nilai_konversi' => 4.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Sangat Baik

            // Toko Sembako 2: Unggul Rejeki (A2)
            ['toko_id' => 2, 'kriteria_id' => 1, 'nilai_asli' => 1.00, 'nilai_konversi' => 1.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Murah
            ['toko_id' => 2, 'kriteria_id' => 2, 'nilai_asli' => 15.00, 'nilai_konversi' => 1.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // 15 Km
            ['toko_id' => 2, 'kriteria_id' => 3, 'nilai_asli' => 3.00, 'nilai_konversi' => 3.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Baik
            ['toko_id' => 2, 'kriteria_id' => 4, 'nilai_asli' => 3.00, 'nilai_konversi' => 3.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Cukup
            ['toko_id' => 2, 'kriteria_id' => 5, 'nilai_asli' => 4.00, 'nilai_konversi' => 4.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Sangat Baik

            // Toko Sembako 3: Salam Sari Grosir (A3)
            ['toko_id' => 3, 'kriteria_id' => 1, 'nilai_asli' => 2.00, 'nilai_konversi' => 2.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Mahal
            ['toko_id' => 3, 'kriteria_id' => 2, 'nilai_asli' => 20.00, 'nilai_konversi' => 1.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // 20 Km
            ['toko_id' => 3, 'kriteria_id' => 3, 'nilai_asli' => 4.00, 'nilai_konversi' => 4.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Sangat Baik
            ['toko_id' => 3, 'kriteria_id' => 4, 'nilai_asli' => 5.00, 'nilai_konversi' => 5.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Sangat Banyak
            ['toko_id' => 3, 'kriteria_id' => 5, 'nilai_asli' => 4.00, 'nilai_konversi' => 4.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Sangat Baik

            // Toko Sembako 4: Sigit (A4)
            ['toko_id' => 4, 'kriteria_id' => 1, 'nilai_asli' => 2.00, 'nilai_konversi' => 2.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Mahal
            ['toko_id' => 4, 'kriteria_id' => 2, 'nilai_asli' => 14.00, 'nilai_konversi' => 1.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // 14 Km
            ['toko_id' => 4, 'kriteria_id' => 3, 'nilai_asli' => 3.00, 'nilai_konversi' => 3.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Baik
            ['toko_id' => 4, 'kriteria_id' => 4, 'nilai_asli' => 2.00, 'nilai_konversi' => 2.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Sedikit
            ['toko_id' => 4, 'kriteria_id' => 5, 'nilai_asli' => 3.00, 'nilai_konversi' => 3.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Baik

            // Toko Sembako 5: Maju Mulyo (A5)
            ['toko_id' => 5, 'kriteria_id' => 1, 'nilai_asli' => 2.00, 'nilai_konversi' => 2.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Mahal
            ['toko_id' => 5, 'kriteria_id' => 2, 'nilai_asli' => 6.00, 'nilai_konversi' => 1.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // 6 Km
            ['toko_id' => 5, 'kriteria_id' => 3, 'nilai_asli' => 2.00, 'nilai_konversi' => 2.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Cukup
            ['toko_id' => 5, 'kriteria_id' => 4, 'nilai_asli' => 2.00, 'nilai_konversi' => 2.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Sedikit
            ['toko_id' => 5, 'kriteria_id' => 5, 'nilai_asli' => 2.00, 'nilai_konversi' => 2.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Cukup

            // Toko Sembako 6: Suhar (A6)
            ['toko_id' => 6, 'kriteria_id' => 1, 'nilai_asli' => 1.00, 'nilai_konversi' => 1.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Murah
            ['toko_id' => 6, 'kriteria_id' => 2, 'nilai_asli' => 3.00, 'nilai_konversi' => 1.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // 3 Km
            ['toko_id' => 6, 'kriteria_id' => 3, 'nilai_asli' => 3.00, 'nilai_konversi' => 3.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Baik
            ['toko_id' => 6, 'kriteria_id' => 4, 'nilai_asli' => 1.00, 'nilai_konversi' => 1.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Sangat Sedikit
            ['toko_id' => 6, 'kriteria_id' => 5, 'nilai_asli' => 3.00, 'nilai_konversi' => 3.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Baik

            // Toko Sembako 7: Mbak Sri (A7)
            ['toko_id' => 7, 'kriteria_id' => 1, 'nilai_asli' => 1.00, 'nilai_konversi' => 1.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Murah
            ['toko_id' => 7, 'kriteria_id' => 2, 'nilai_asli' => 12.00, 'nilai_konversi' => 1.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // 12 Km
            ['toko_id' => 7, 'kriteria_id' => 3, 'nilai_asli' => 3.00, 'nilai_konversi' => 3.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Baik
            ['toko_id' => 7, 'kriteria_id' => 4, 'nilai_asli' => 3.00, 'nilai_konversi' => 3.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Cukup
            ['toko_id' => 7, 'kriteria_id' => 5, 'nilai_asli' => 4.00, 'nilai_konversi' => 4.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Sangat Baik

            // Toko Sembako 8: Beringin Jaya (A8)
            ['toko_id' => 8, 'kriteria_id' => 1, 'nilai_asli' => 1.00, 'nilai_konversi' => 1.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Murah
            ['toko_id' => 8, 'kriteria_id' => 2, 'nilai_asli' => 23.00, 'nilai_konversi' => 1.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // 23 Km
            ['toko_id' => 8, 'kriteria_id' => 3, 'nilai_asli' => 2.00, 'nilai_konversi' => 2.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Cukup
            ['toko_id' => 8, 'kriteria_id' => 4, 'nilai_asli' => 3.00, 'nilai_konversi' => 3.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Cukup
            ['toko_id' => 8, 'kriteria_id' => 5, 'nilai_asli' => 4.00, 'nilai_konversi' => 4.0000, 'created_at' => Time::now(), 'updated_at' => Time::now()], // Sangat Baik
        ];

        $this->db->table('penilaian')->insertBatch($data);
    }
}
