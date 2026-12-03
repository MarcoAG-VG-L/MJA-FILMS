<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    private const SORTS = [
        'recent'  => ['release_year', 'desc'],
        'rating'  => ['avg_score', 'desc'],
        'popular' => ['ratings_count', 'desc'],
        'title'   => ['title', 'asc'],
    ];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q'         => ['nullable', 'string', 'max:100'],
            'genre'     => ['nullable', 'string', 'exists:genres,slug'],
            'year'      => ['nullable', 'integer', 'between:1888,2100'],
            'min_score' => ['nullable', 'numeric', 'between:1,5'],
            'sort'      => ['nullable', 'in:'.implode(',', array_keys(self::SORTS))],
        ]);

        [$column, $direction] = self::SORTS[$filters['sort'] ?? 'recent'];

        $movies = Movie::query()
            ->with('genres')
            ->withRatingStats()
            ->filter($filters)
            ->orderBy($column, $direction)
            ->orderBy('title')
            ->paginate(12)
            ->withQueryString();

        return view('movies.index', [
            'movies' => $movies,
            'genres' => Genre::orderBy('name')->get(),
        ]);
    }

    public function show(Movie $movie)
    {
        $movie->load('genres')->loadAvg('ratings as avg_score', 'score')->loadCount('ratings');

        return view('movies.show', [
            'movie'      => $movie,
            'ratings'    => $movie->ratings()->with('user')->latest()->paginate(10),
            'userRating' => auth()->user()?->ratings()->where('movie_id', $movie->id)->first(),
        ]);
    }
}
