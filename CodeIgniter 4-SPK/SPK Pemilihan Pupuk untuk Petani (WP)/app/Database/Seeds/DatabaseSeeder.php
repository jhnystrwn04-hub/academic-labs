<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // $this->call('UserSeeder'); // Buka komentar ini jika kamu memiliki UserSeeder untuk login
        $this->call('KriteriaSeeder');
        $this->call('KonversiKriteriaSeeder');
        $this->call('PupukSeeder');
        $this->call('PenilaianSeeder');
    }
}