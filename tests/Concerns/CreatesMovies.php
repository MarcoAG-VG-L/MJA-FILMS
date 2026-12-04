<?php

namespace Tests\Concerns;

use App\Models\Genre;
use App\Models\Movie;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Support\Str;

/** Ayudantes para crear datos de prueba sin repetir código en cada test. */
trait CreatesMovies
{
    protected function movie(array $attrs = []): Movie
    {
        return Movie::create($attrs + [
            'title'        => 'Película '.Str::random(8),
            'synopsis'     => 'Sinopsis de prueba',
            'director'     => 'Director de prueba',
            'release_year' => 2000,
            'duration'     => 100,
        ]);
    }

    protected function genre(string $name = 'Acción'): Genre
    {
        return Genre::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
    }

    protected function rate(Movie $movie, int $score, ?User $user = null): Rating
    {
        return Rating::create([
            'user_id'  => ($user ?? User::factory()->create())->id,
            'movie_id' => $movie->id,
            'score'    => $score,
        ]);
    }
}
