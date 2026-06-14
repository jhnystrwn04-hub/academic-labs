<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call('UserSeeder'); // Hilangkan komentar jika kamu menggunakan UserSeeder
        $this->call('KriteriaSeeder');
        $this->call('KonversiKriteriaSeeder');
        $this->call('TokoSembakoSeeder');
        $this->call('PenilaianSeeder');
    }
}
