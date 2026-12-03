<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index()
    {
        return view('admin.movies.index', [
            'movies' => Movie::with('genres')->withRatingStats()->orderBy('title')->paginate(15),
        ]);
    }

    public function create()
    {
        return view('admin.movies.create', ['genres' => Genre::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $movie = Movie::create(collect($data)->except('genres')->all());
        $movie->genres()->sync($data['genres']);

        return redirect()->route('admin.peliculas.index')->with('status', 'Película creada.');
    }

    public function edit(Movie $movie)
    {
        return view('admin.movies.edit', [
            'movie'  => $movie->load('genres'),
            'genres' => Genre::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Movie $movie)
    {
        $data = $request->validate($this->rules());
        $movie->update(collect($data)->except('genres')->all());
        $movie->genres()->sync($data['genres']);

        return redirect()->route('admin.peliculas.index')->with('status', 'Película actualizada.');
    }

    public function destroy(Movie $movie)
    {
        $movie->delete();

        return redirect()->route('admin.peliculas.index')->with('status', 'Película eliminada.');
    }

    private function rules(): array
    {
        return [
            'title'        => ['required', 'string', 'max:255'],
            'synopsis'     => ['required', 'string'],
            'director'     => ['required', 'string', 'max:255'],
            'release_year' => ['required', 'integer', 'between:1888,'.(now()->year + 2)],
            'duration'     => ['required', 'integer', 'between:1,600'],
            'poster_url'   => ['nullable', 'url', 'max:500'],
            'trailer_url'  => ['nullable', 'url', 'max:500'],
            'genres'       => ['required', 'array', 'min:1'],
            'genres.*'     => ['exists:genres,id'],
        ];
    }
}
