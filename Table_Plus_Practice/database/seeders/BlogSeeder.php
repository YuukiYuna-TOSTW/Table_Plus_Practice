<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Blog;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        Blog::create([
            'title' => 'Cara Membuat Aplikasi Web Sederhana dengan Laravel dan Tailwind CSS',
            'category' => 'Tutorial',
            'content' => 'Pelajari langkah demi langkah membuat aplikasi web modern dari nol...',
            'author' => 'YuukiYuna',
            'published_at' => '2023-07-15',
            'reading_time' => 10,
            'comments_count' => 5,
            'color' => 'blue',
        ]);

        Blog::create([
            'title' => '10 Tips Meningkatkan Produktivitas dalam Pengembangan Web',
            'category' => 'Tips',
            'content' => 'Temukan strategi dan alat untuk bekerja lebih efisien...',
            'author' => 'YuukiYuna',
            'published_at' => '2023-07-10',
            'reading_time' => 7,
            'comments_count' => 12,
            'color' => 'purple',
        ]);
    }
}
