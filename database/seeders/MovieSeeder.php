<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Movie;
use Illuminate\Database\Seeder;

class MovieSeeder extends Seeder
{
    public function run(): void
    {
        $movies = [
            ['El padrino', 1972, 'Francis Ford Coppola', 175, ['Drama', 'Crimen'], 'La saga de una familia mafiosa italoamericana y el traspaso del poder de padre a hijo.'],
            ['Pulp Fiction', 1994, 'Quentin Tarantino', 154, ['Crimen', 'Drama'], 'Historias entrelazadas de criminales de Los Ángeles contadas sin orden cronológico.'],
            ['Matrix', 1999, 'Lana y Lilly Wachowski', 136, ['Ciencia ficción', 'Acción'], 'Un programador descubre que su mundo es una simulación y se une a la resistencia.'],
            ['El viaje de Chihiro', 2001, 'Hayao Miyazaki', 125, ['Animación', 'Fantasía'], 'Una niña queda atrapada en un mundo de espíritus y debe salvar a sus padres.'],
            ['Parásitos', 2019, 'Bong Joon-ho', 132, ['Thriller', 'Drama'], 'Una familia humilde se infiltra poco a poco en la vida de una familia adinerada.'],
            ['Blade Runner', 1982, 'Ridley Scott', 117, ['Ciencia ficción', 'Thriller'], 'Un cazador de androides persigue a unos replicantes fugados en una ciudad distópica.'],
            ['Amélie', 2001, 'Jean-Pierre Jeunet', 122, ['Comedia', 'Romance'], 'Una joven parisina decide mejorar en secreto la vida de quienes la rodean.'],
            ['El laberinto del fauno', 2006, 'Guillermo del Toro', 118, ['Fantasía', 'Drama'], 'En la posguerra española, una niña encuentra un laberinto con criaturas fantásticas.'],
            ['Origen', 2010, 'Christopher Nolan', 148, ['Ciencia ficción', 'Acción'], 'Un ladrón especializado en sueños debe implantar una idea en la mente de un empresario.'],
            ['Volver', 2006, 'Pedro Almodóvar', 121, ['Drama', 'Comedia'], 'Tres generaciones de mujeres manchegas se enfrentan a secretos familiares.'],
            ['Mad Max: Furia en la carretera', 2015, 'George Miller', 120, ['Acción', 'Ciencia ficción'], 'Una persecución a través del desierto para huir de un tirano y liberar a sus esclavas.'],
            ['Cinema Paradiso', 1988, 'Giuseppe Tornatore', 155, ['Drama', 'Romance'], 'Un director recuerda su infancia en un cine de pueblo siciliano y a su mentor, el proyeccionista.'],
        ];

        foreach ($movies as [$title, $year, $director, $duration, $genres, $synopsis]) {
            $movie = Movie::create([
                'title' => $title, 'release_year' => $year, 'director' => $director,
                'duration' => $duration, 'synopsis' => $synopsis,
            ]);
            $movie->genres()->attach(Genre::whereIn('name', $genres)->pluck('id'));
        }
    }
}
