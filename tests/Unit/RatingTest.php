<?php

namespace Tests\Unit;

use App\Models\Movie;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesMovies;
use Tests\TestCase;

class RatingTest extends TestCase
{
    use RefreshDatabase, CreatesMovies;

    public function test_una_valoracion_pertenece_a_un_usuario_y_a_una_pelicula(): void
    {
        $user = User::factory()->create();
        $movie = $this->movie();
        $rating = $this->rate($movie, 4, $user);

        $this->assertTrue($rating->user->is($user));
        $this->assertTrue($rating->movie->is($movie));
    }

    public function test_la_base_de_datos_impide_valorar_dos_veces_la_misma_pelicula(): void
    {
        $user = User::factory()->create();
        $movie = $this->movie();
        $this->rate($movie, 3, $user);

        $this->expectException(QueryException::class);
        $this->rate($movie, 5, $user);
    }

    public function test_update_or_create_actualiza_en_lugar_de_duplicar(): void
    {
        $user = User::factory()->create();
        $movie = $this->movie();

        Rating::updateOrCreate(['user_id' => $user->id, 'movie_id' => $movie->id], ['score' => 2]);
        Rating::updateOrCreate(['user_id' => $user->id, 'movie_id' => $movie->id], ['score' => 5]);

        $this->assertSame(1, Rating::count());
        $this->assertSame(5, Rating::first()->score);
    }

    public function test_al_borrar_una_pelicula_se_borran_sus_valoraciones_y_generos(): void
    {
        $movie = $this->movie();
        $movie->genres()->attach($this->genre()->id);
        $this->rate($movie, 4);

        $movie->delete();

        $this->assertSame(0, Rating::count());
        $this->assertDatabaseCount('genre_movie', 0);
    }

    public function test_al_borrar_un_usuario_se_borran_sus_valoraciones(): void
    {
        $user = User::factory()->create();
        $this->rate($this->movie(), 4, $user);

        $user->delete();

        $this->assertSame(0, Rating::count());
        $this->assertSame(1, Movie::count()); // la película se conserva
    }
}
