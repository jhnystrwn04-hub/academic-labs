<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // $this->call('UserSeeder'); // Uncomment jika ada tabel user
        $this->call('KriteriaSeeder');
        $this->call('KonversiKriteriaSeeder');
        $this->call('BerasSeeder');
        $this->call('PenilaianSeeder');
    }
}