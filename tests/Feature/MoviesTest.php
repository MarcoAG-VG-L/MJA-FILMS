<?php

namespace Tests\Feature;

use App\Models\Genre;
use App\Models\Movie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MoviesTest extends TestCase
{
    use RefreshDatabase;

    private function movie(string $title = 'Origen'): Movie
    {
        $movie = Movie::create([
            'title' => $title, 'synopsis' => 'Sinopsis', 'director' => 'Nolan',
            'release_year' => 2010, 'duration' => 148,
        ]);
        $movie->genres()->attach(Genre::create(['name' => 'Acción', 'slug' => 'accion']));

        return $movie;
    }

    public function test_catalog_is_public_and_searchable(): void
    {
        $this->movie('Origen');
        $this->movie('Matrix');

        $this->get('/?q=Matrix')->assertOk()->assertSee('Matrix')->assertDontSee('Origen');
    }

    public function test_guest_cannot_rate(): void
    {
        $movie = $this->movie();
        $this->post(route('ratings.store', $movie), ['score' => 5])->assertRedirect('/login');
    }

    public function test_user_rates_once_and_can_update(): void
    {
        $user = User::factory()->create();
        $movie = $this->movie();

        $this->actingAs($user)->post(route('ratings.store', $movie), ['score' => 3]);
        $this->actingAs($user)->post(route('ratings.store', $movie), ['score' => 5, 'comment' => 'Genial']);

        $this->assertDatabaseCount('ratings', 1);
        $this->assertDatabaseHas('ratings', ['user_id' => $user->id, 'score' => 5]);
    }

    public function test_score_must_be_between_1_and_5(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('ratings.store', $this->movie()), ['score' => 9])
            ->assertSessionHasErrors('score');
    }

    public function test_only_admin_can_access_panel(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/peliculas')->assertForbidden();

        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin)->get('/admin/peliculas')->assertOk();
    }
}
