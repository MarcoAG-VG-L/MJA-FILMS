<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Movie;
use App\Support\RatingStats;

/**
 * ============================================================================
 *  StatsController  ·  PÁGINA DE ESTADÍSTICAS  (ruta GET /estadisticas)
 * ============================================================================
 *  REQUISITOS QUE CUBRE: "Arrays y matrices" (se construye una MATRIZ) y
 *  "Procesamiento de datos mediante PHP".
 */
class StatsController extends Controller
{
    /**
     * Prepara los datos de la página y devuelve la vista.
     */
    public function index()
    {
        // MATRIZ = array de arrays (filas y columnas).
        // Empezamos con UNA fila: la cabecera de la tabla.
        //   $matrix[0] = ['Género', 'Películas', 'Valoraciones', 'Nota media']
        $matrix = [['Género', 'Películas', 'Valoraciones', 'Nota media']];

        // Recorremos todos los géneros ordenados por nombre.
        // with('movies.ratings') carga de golpe las películas de cada género y
        // las valoraciones de cada película: una consulta en vez de cientos.
        foreach (Genre::with('movies.ratings')->orderBy('name')->get() as $genre) {

            // Aquí iremos guardando TODAS las notas de este género.
            $scores = [];

            // Dos bucles anidados: por cada película del género...
            foreach ($genre->movies as $movie) {
                // ...y por cada valoración de esa película.
                foreach ($movie->ratings as $rating) {
                    // "[]" añade la nota al final del array.
                    $scores[] = $rating->score;
                }
            }

            // Creamos un OBJETO RatingStats con las notas para calcular la media.
            $stats = new RatingStats($scores);

            // Añadimos una NUEVA FILA (un array) a la matriz.
            $matrix[] = [
                $genre->name,                          // columna 1: nombre del género
                $genre->movies->count(),               // columna 2: nº de películas
                $stats->count(),                       // columna 3: nº de valoraciones
                // columna 4: media con 2 decimales, o un guion si no hay notas
                $stats->count() ? number_format($stats->average(), 2) : '—',
            ];
        }

        // Enviamos a la vista "stats.blade.php" la matriz y el ranking.
        return view('stats', [
            'matrix' => $matrix,
            // Top 5: películas con valoraciones, ordenadas de mayor a menor media.
            'top'    => Movie::withRatingStats()->whereHas('ratings')->orderByDesc('avg_score')->limit(5)->get(),
        ]);
    }
}
