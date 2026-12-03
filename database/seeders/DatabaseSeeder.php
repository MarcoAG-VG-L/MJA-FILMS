<?php

namespace Database\Seeders;

use App\Models\Movie;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([GenreSeeder::class, MovieSeeder::class]);

        $admin = User::create(['name' => 'Administrador', 'email' => 'admin@example.com', 'password' => 'password']);
        $admin->forceFill(['is_admin' => true])->save();

        $users = collect(['Ana', 'Luis', 'Marta', 'Carlos', 'Lucía'])->map(fn ($n) => User::create([
            'name' => $n, 'email' => strtolower($n).'@example.com', 'password' => 'password',
        ]));

        // Valoraciones de ejemplo
        $comments = ['Una obra maestra.', 'Muy entretenida.', 'Me esperaba más.', 'Imprescindible.', null, 'Gran reparto y mejor banda sonora.'];
        foreach (Movie::all() as $movie) {
            foreach ($users as $user) {
                if (random_int(1, 10) <= 7) {
                    Rating::create([
                        'user_id' => $user->id, 'movie_id' => $movie->id,
                        'score' => random_int(2, 5), 'comment' => $comments[array_rand($comments)],
                    ]);
                }
            }
        }
    }
}
