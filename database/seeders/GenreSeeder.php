<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Acción', 'Animación', 'Ciencia ficción', 'Comedia', 'Crimen', 'Drama', 'Fantasía', 'Romance', 'Thriller'] as $name) {
            Genre::create(['name' => $name, 'slug' => Str::slug($name)]);
        }
    }
}
