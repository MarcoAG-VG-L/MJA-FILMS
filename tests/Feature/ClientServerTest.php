<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesMovies;
use Tests\TestCase;

/** Integración cliente-servidor: endpoints JSON que consume el JavaScript. */
class ClientServerTest extends TestCase
{
    use RefreshDatabase, CreatesMovies;

    public function test_el_buscador_json_devuelve_las_peliculas_filtradas(): void
    {
        $this->movie(['title' => 'Matrix']);
        $this->movie(['title' => 'Origen']);

        $this->getJson('/buscar?q=Matrix')
            ->assertOk()
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.title', 'Matrix')
            ->assertJsonStructure(['total', 'data' => [['slug', 'title', 'year', 'genres', 'avg', 'count', 'poster', 'url']]]);
    }

    public function test_el_buscador_json_valida_los_parametros(): void
    {
        $this->getJson('/buscar?year=abc')->assertStatus(422);
    }

    public function test_valorar_por_json_devuelve_las_estadisticas_actualizadas(): void
    {
        $movie = $this->movie();

        $response = $this->actingAs(User::factory()->create())
            ->postJson(route('ratings.store', $movie), ['score' => 4, 'comment' => 'Muy buena'])
            ->assertOk();

        $this->assertEquals(4, $response->json('avg'));
        $this->assertSame(1, $response->json('count'));
        $this->assertSame(4, $response->json('rating.score'));
        $this->assertTrue($response->json('rating.mine'));
    }

    public function test_valorar_por_json_con_datos_invalidos_devuelve_422(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson(route('ratings.store', $this->movie()), ['score' => 0])
            ->assertStatus(422)
            ->assertJsonValidationErrors('score');
    }

    public function test_borrar_una_valoracion_por_json_actualiza_los_datos(): void
    {
        $user = User::factory()->create();
        $movie = $this->movie();
        $rating = $this->rate($movie, 5, $user);

        $this->actingAs($user)->deleteJson(route('ratings.destroy', $rating))
            ->assertOk()
            ->assertJsonPath('count', 0);

        $this->assertDatabaseCount('ratings', 0);
    }

    public function test_otro_usuario_no_puede_borrar_mi_valoracion(): void
    {
        $rating = $this->rate($this->movie(), 5);

        $this->actingAs(User::factory()->create())
            ->deleteJson(route('ratings.destroy', $rating))
            ->assertForbidden();
    }

    public function test_el_catalogo_guarda_visitas_y_busquedas_en_la_sesion(): void
    {
        $this->movie(['title' => 'Matrix']);

        $this->get('/?q=Matrix')->assertOk();

        $this->assertSame(1, session('visitas_catalogo'));
        $this->assertSame('Matrix', session('search_history')[0]['params']['q']);
    }

    public function test_la_pagina_de_estadisticas_muestra_la_matriz(): void
    {
        $this->movie();

        $this->get('/estadisticas')->assertOk()->assertSee('Nota media');
    }
}
