<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class FaskesSeeder extends Seeder
{
    public function run()
    {
        $now = Time::now()->toDateTimeString();

        $data = [
            [
                'kode_faskes' => 'RS-01',
                'nama_faskes' => 'RSUD Dr. Saiful Anwar',
                'alamat'      => 'Jl. Jaksa Agung Suprapto No.2, Malang',
                'latitude'    => -7.9723,
                'longitude'   => 112.6322,
                'telepon'     => '0341-362101',
                'status_bpjs' => 'Menerima BPJS',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'kode_faskes' => 'RS-02',
                'nama_faskes' => 'RS Islam Malang',
                'alamat'      => 'Jl. Mayjen Haryono No.139, Malang',
                'latitude'    => -7.9404,
                'longitude'   => 112.6105,
                'telepon'     => '0341-551356',
                'status_bpjs' => 'Menerima BPJS',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'kode_faskes' => 'RS-03',
                'nama_faskes' => 'RS Lavalette',
                'alamat'      => 'Jl. W.R. Supratman No.10, Malang',
                'latitude'    => -7.9676,
                'longitude'   => 112.6358,
                'telepon'     => '0341-327059',
                'status_bpjs' => 'Menerima BPJS',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'kode_faskes' => 'RS-04',
                'nama_faskes' => 'RS Universitas Brawijaya',
                'alamat'      => 'Jl. Soekarno Hatta, Malang',
                'latitude'    => -7.9392,
                'longitude'   => 112.6234,
                'telepon'     => '0341-4382222',
                'status_bpjs' => 'Menerima BPJS',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'kode_faskes' => 'RS-05',
                'nama_faskes' => 'RS Panti Nirmala',
                'alamat'      => 'Jl. Kebalen Wetan No.2-8, Malang',
                'latitude'    => -7.9897,
                'longitude'   => 112.6338,
                'telepon'     => '0341-362459',
                'status_bpjs' => 'Menerima BPJS',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'kode_faskes' => 'RS-06',
                'nama_faskes' => 'RS Hermina Tangkubanprahu',
                'alamat'      => 'Jl. Tangkuban Perahu No.31-33, Malang',
                'latitude'    => -7.9712,
                'longitude'   => 112.6288,
                'telepon'     => '0341-322525',
                'status_bpjs' => 'Menerima BPJS',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'kode_faskes' => 'RS-07',
                'nama_faskes' => 'RS Prima Husada',
                'alamat'      => 'Jl. R. Tumenggung Suryo No.17, Malang',
                'latitude'    => -7.9645,
                'longitude'   => 112.6450,
                'telepon'     => '0341-482482',
                'status_bpjs' => 'Menerima BPJS',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'kode_faskes' => 'RS-08',
                'nama_faskes' => 'RS Wafa Husada',
                'alamat'      => 'Jl. Panglima Sudirman No.73, Kepanjen',
                'latitude'    => -8.1328,
                'longitude'   => 112.5714,
                'telepon'     => '0341-397333',
                'status_bpjs' => 'Menerima BPJS',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        $this->db->table('faskes')->insertBatch($data);
    }
}