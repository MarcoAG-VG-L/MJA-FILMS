<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Movie;
use App\Support\RatingStats;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class MovieController extends Controller
{
    private const SORTS = [
        'recent'  => ['release_year', 'desc'],
        'rating'  => ['avg_score', 'desc'],
        'popular' => ['ratings_count', 'desc'],
        'title'   => ['title', 'asc'],
    ];

    /** Valida los parámetros GET del buscador (compartido por la web y el JSON). */
    private function validated(Request $request): array
    {
        return $request->validate([
            'q'         => ['nullable', 'string', 'max:100'],
            'genre'     => ['nullable', 'string', 'exists:genres,slug'],
            'year'      => ['nullable', 'integer', 'between:1888,2100'],
            'min_score' => ['nullable', 'numeric', 'between:1,5'],
            'sort'      => ['nullable', 'in:'.implode(',', array_keys(self::SORTS))],
        ]);
    }

    private function query(array $filters)
    {
        [$column, $direction] = self::SORTS[$filters['sort'] ?? 'recent'];

        return Movie::query()
            ->with('genres')
            ->withRatingStats()
            ->filter($filters)
            ->orderBy($column, $direction)
            ->orderBy('title');
    }

    /** Guarda en la SESIÓN las últimas 5 búsquedas distintas (array de arrays). */
    private function rememberSearch(array $params): void
    {
        $history = collect(session('search_history', []))
            ->prepend(['params' => $params, 'hora' => now()->format('H:i')])
            ->unique(fn ($e) => json_encode($e['params']))
            ->take(5)
            ->values()
            ->all();

        session(['search_history' => $history]);
    }

    public function index(Request $request)
    {
        $filters = $this->validated($request);
        $active = array_filter(Arr::except($filters, 'sort'));

        registrar_evento('Catálogo consultado con '.count($active).' filtro(s)');
        session()->increment('visitas_catalogo');

        if ($active) {
            $this->rememberSearch($active);
        }

        return view('movies.index', [
            'movies' => $this->query($filters)->paginate(12)->withQueryString(),
            'genres' => Genre::orderBy('name')->get(),
            'panel'  => [
                'visitas'   => session('visitas_catalogo', 0),
                'busquedas' => session('search_history', []),
                'peticion'  => info_peticion(),
                'eventos'   => $GLOBALS['mja_eventos'] ?? [],
            ],
        ]);
    }

    /** Versión JSON del buscador: la usa el JavaScript del cliente (fetch). */
    public function search(Request $request): JsonResponse
    {
        $movies = $this->query($this->validated($request))->limit(24)->get();

        return response()->json([
            'total' => $movies->count(),
            'data'  => $movies->map(fn (Movie $m) => [
                'slug'   => $m->slug,
                'title'  => $m->title,
                'year'   => $m->release_year,
                'genres' => $m->genres->pluck('name')->all(),
                'avg'    => $m->avg_score ? round($m->avg_score, 1) : null,
                'count'  => $m->ratings_count,
                'poster' => $m->poster_url,
                'url'    => route('movies.show', $m),
            ])->all(),
        ]);
    }

    public function show(Movie $movie)
    {
        $movie->load('genres');

        return view('movies.show', [
            'movie'      => $movie,
            'stats'      => new RatingStats($movie->ratings()->pluck('score')->all()),
            'ratings'    => $movie->ratings()->with('user')->latest()->paginate(10),
            'userRating' => auth()->user()?->ratings()->where('movie_id', $movie->id)->first(),
        ]);
    }
}
