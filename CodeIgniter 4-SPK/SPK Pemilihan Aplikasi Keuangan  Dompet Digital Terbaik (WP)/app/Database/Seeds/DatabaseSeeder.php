<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call('UserSeeder'); // Uncomment jika kamu sudah punya tabel user
        $this->call('KriteriaSeeder');
        $this->call('KonversiKriteriaSeeder');
        $this->call('EcommerceSeeder');
        $this->call('PenilaianSeeder');
    }
}