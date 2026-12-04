<?php

namespace Tests\Unit;

use App\Models\Movie;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesMovies;
use Tests\TestCase;

class MovieTest extends TestCase
{
    use RefreshDatabase, CreatesMovies;

    // ---------- Slug ----------

    public function test_el_slug_se_genera_a_partir_del_titulo(): void
    {
        $this->assertSame('el-padrino', $this->movie(['title' => 'El padrino'])->slug);
    }

    public function test_un_titulo_repetido_recibe_un_sufijo_numerico(): void
    {
        $this->movie(['title' => 'Matrix']);

        $this->assertSame('matrix-2', $this->movie(['title' => 'Matrix'])->slug);
    }

    public function test_el_slug_cambia_si_se_edita_el_titulo(): void
    {
        $movie = $this->movie(['title' => 'Origen']);
        $movie->update(['title' => 'Inception']);

        $this->assertSame('inception', $movie->fresh()->slug);
    }

    public function test_el_slug_no_cambia_si_se_edita_otro_campo(): void
    {
        $movie = $this->movie(['title' => 'Origen']);
        $movie->update(['duration' => 150]);

        $this->assertSame('origen', $movie->fresh()->slug);
    }

    public function test_las_rutas_usan_el_slug_como_clave(): void
    {
        $this->assertSame('slug', (new Movie)->getRouteKeyName());
    }

    // ---------- Relaciones ----------

    public function test_una_pelicula_tiene_muchos_generos(): void
    {
        $movie = $this->movie();
        $movie->genres()->attach([$this->genre('Acción')->id, $this->genre('Drama')->id]);

        $this->assertInstanceOf(BelongsToMany::class, $movie->genres());
        $this->assertCount(2, $movie->genres);
    }

    public function test_una_pelicula_tiene_muchas_valoraciones(): void
    {
        $movie = $this->movie();
        $this->rate($movie, 4);
        $this->rate($movie, 5);

        $this->assertInstanceOf(HasMany::class, $movie->ratings());
        $this->assertCount(2, $movie->ratings);
    }

    // ---------- scopeWithRatingStats ----------

    public function test_calcula_la_nota_media_y_el_numero_de_valoraciones(): void
    {
        $movie = $this->movie();
        $this->rate($movie, 4);
        $this->rate($movie, 2);

        $result = Movie::withRatingStats()->find($movie->id);

        $this->assertEquals(3.0, (float) $result->avg_score);
        $this->assertSame(2, $result->ratings_count);
    }

    public function test_una_pelicula_sin_valoraciones_tiene_media_nula_y_cero_votos(): void
    {
        $movie = $this->movie();

        $result = Movie::withRatingStats()->find($movie->id);

        $this->assertNull($result->avg_score);
        $this->assertSame(0, $result->ratings_count);
    }

    // ---------- scopeFilter ----------

    public function test_filtra_por_titulo(): void
    {
        $this->movie(['title' => 'Matrix']);
        $this->movie(['title' => 'Origen']);

        $this->assertSame(['Matrix'], Movie::filter(['q' => 'Matri'])->pluck('title')->all());
    }

    public function test_filtra_por_director(): void
    {
        $this->movie(['title' => 'Origen', 'director' => 'Christopher Nolan']);
        $this->movie(['title' => 'Volver', 'director' => 'Pedro Almodóvar']);

        $this->assertSame(['Origen'], Movie::filter(['q' => 'Nolan'])->pluck('title')->all());
    }

    public function test_filtra_por_texto_de_la_sinopsis(): void
    {
        $this->movie(['title' => 'A', 'synopsis' => 'Un robo en un banco']);
        $this->movie(['title' => 'B', 'synopsis' => 'Una historia de amor']);

        $this->assertSame(['A'], Movie::filter(['q' => 'banco'])->pluck('title')->all());
    }

    public function test_filtra_por_genero(): void
    {
        $a = $this->movie(['title' => 'A']);
        $b = $this->movie(['title' => 'B']);
        $a->genres()->attach($this->genre('Acción')->id);
        $b->genres()->attach($this->genre('Comedia')->id);

        $this->assertSame(['A'], Movie::filter(['genre' => 'accion'])->pluck('title')->all());
    }

    public function test_filtra_por_anio(): void
    {
        $this->movie(['title' => 'Vieja', 'release_year' => 1999]);
        $this->movie(['title' => 'Nueva', 'release_year' => 2010]);

        $this->assertSame(['Nueva'], Movie::filter(['year' => 2010])->pluck('title')->all());
    }

    public function test_filtra_por_nota_minima_y_excluye_las_peliculas_sin_valorar(): void
    {
        $buena = $this->movie(['title' => 'Buena']);
        $mala = $this->movie(['title' => 'Mala']);
        $this->movie(['title' => 'SinValorar']);
        $this->rate($buena, 5);
        $this->rate($mala, 2);

        $this->assertSame(['Buena'], Movie::filter(['min_score' => 4])->pluck('title')->all());
    }

    public function test_combina_varios_filtros_a_la_vez(): void
    {
        $a = $this->movie(['title' => 'Matrix', 'release_year' => 1999]);
        $b = $this->movie(['title' => 'Matrix Reloaded', 'release_year' => 2003]);
        $genre = $this->genre('Ciencia ficción');
        $a->genres()->attach($genre->id);
        $b->genres()->attach($genre->id);

        $result = Movie::filter(['q' => 'Matrix', 'genre' => 'ciencia-ficcion', 'year' => 1999])->pluck('title')->all();

        $this->assertSame(['Matrix'], $result);
    }

    public function test_sin_filtros_devuelve_todas_las_peliculas(): void
    {
        $this->movie();
        $this->movie();

        $this->assertCount(2, Movie::filter([])->get());
    }
}
