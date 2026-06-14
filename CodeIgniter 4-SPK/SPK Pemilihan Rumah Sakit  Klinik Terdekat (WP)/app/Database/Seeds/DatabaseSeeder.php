<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // $this->call('UserSeeder'); // Buka komentar jika sudah ada UserSeeder
        $this->call('KriteriaSeeder');
        $this->call('KonversiKriteriaSeeder');
        $this->call('FaskesSeeder');
        $this->call('PenilaianSeeder');
    }
}