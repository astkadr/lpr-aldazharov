<?php

namespace Database\Factories;

use App\Models\Author;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'author_id' => Author::factory(),
            'title' => mb_convert_case(fake()->unique()->words(3, true), MB_CASE_TITLE),
            'description' => fake()->optional()->realText(120),
            'isbn' => fake()->unique()->isbn13(),
            'pages' => fake()->numberBetween(64, 1200),
            'published_at' => fake()->dateTimeBetween('1900-01-01', 'now')->format('Y-m-d'),
            'is_available' => fake()->boolean(75),
        ];
    }
}
