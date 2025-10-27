<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Tambahkan BlogSeeder di sini
        $this->call([
            BlogSeeder::class,
        ]);
    }
}
