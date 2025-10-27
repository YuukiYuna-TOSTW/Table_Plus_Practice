<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Blog;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        // Gunakan factory untuk membuat data palsu
        Blog::factory()->count(10)->create();
    }
}
