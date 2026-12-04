<?php

namespace Tests\Unit;

use App\Models\Genre;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesMovies;
use Tests\TestCase;

class GenreTest extends TestCase
{
    use RefreshDatabase, CreatesMovies;

    public function test_un_genero_tiene_muchas_peliculas(): void
    {
        $genre = $this->genre('Drama');
        $this->movie()->genres()->attach($genre->id);
        $this->movie()->genres()->attach($genre->id);

        $this->assertCount(2, $genre->movies);
    }

    public function test_no_se_permiten_generos_con_el_mismo_nombre(): void
    {
        Genre::create(['name' => 'Drama', 'slug' => 'drama']);

        $this->expectException(QueryException::class);
        Genre::create(['name' => 'Drama', 'slug' => 'drama-2']);
    }
}
