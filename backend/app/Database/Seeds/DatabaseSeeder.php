<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call('PerangkatDaerahSeeder');
        $this->call('UserSeeder');
        $this->call('PermintaanSeeder');
    }
}