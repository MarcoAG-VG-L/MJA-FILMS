<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Movie;
use App\Support\RatingStats;

class StatsController extends Controller
{
    public function index()
    {
        // Matriz (array de arrays): primera fila = cabecera
        $matrix = [['Género', 'Películas', 'Valoraciones', 'Nota media']];

        foreach (Genre::with('movies.ratings')->orderBy('name')->get() as $genre) {
            $scores = [];
            foreach ($genre->movies as $movie) {
                foreach ($movie->ratings as $rating) {
                    $scores[] = $rating->score;
                }
            }

            $stats = new RatingStats($scores);
            $matrix[] = [
                $genre->name,
                $genre->movies->count(),
                $stats->count(),
                $stats->count() ? number_format($stats->average(), 2) : '—',
            ];
        }

        return view('stats', [
            'matrix' => $matrix,
            'top'    => Movie::withRatingStats()->whereHas('ratings')->orderByDesc('avg_score')->limit(5)->get(),
        ]);
    }
}
