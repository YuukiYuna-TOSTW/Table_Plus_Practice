<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BlogFactory extends Factory
{
    public function definition(): array
    {
        $colors = ['blue', 'purple', 'green', 'yellow', 'red'];
        $categories = ['Tutorial', 'Tips', 'Teknologi', 'Update', 'Lainnya'];

        return [
            'title' => $this->faker->sentence(6),
            'description' => $this->faker->paragraph(4),
            'category' => $this->faker->randomElement($categories),
            'color' => $this->faker->randomElement($colors),
            'author' => $this->faker->name(),
            'reading_time' => $this->faker->numberBetween(5, 15),
            'comments' => $this->faker->numberBetween(0, 20),
            'date' => $this->faker->date('d M Y'),
            'image' => $this->faker->imageUrl(800, 400, 'blog', true, 'Blog'),
        ];
    }
}
