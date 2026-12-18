<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Genre;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $authors = Author::factory()->count(4)->create();
        $genres = collect(['Роман', 'Повесть', 'Поэзия', 'Научная литература'])
            ->map(fn ($name) => Genre::firstOrCreate(['name' => $name]));

        // 4 + 3 + 3 + 3 = 13 книг. У каждого автора есть книги.
        foreach ($authors as $index => $author) {
            Book::factory()->count($index === 0 ? 4 : 3)
                ->for($author)
                ->create()
                ->each(fn (Book $book) => $book->genres()->sync(
                    $genres->random(2)->pluck('id')->all()
                ));
        }

        $this->call(ApiUserSeeder::class);
    }
}
