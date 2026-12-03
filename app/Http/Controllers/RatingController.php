<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    /** Crea o actualiza la valoración del usuario autenticado. */
    public function store(Request $request, Movie $movie)
    {
        $data = $request->validate([
            'score'   => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        Rating::updateOrCreate(
            ['user_id' => $request->user()->id, 'movie_id' => $movie->id],
            $data
        );

        return redirect()->route('movies.show', $movie)->with('status', 'Tu valoración se ha guardado.');
    }

    /** Elimina una valoración (solo su autor o un administrador). */
    public function destroy(Request $request, Rating $rating)
    {
        abort_unless($request->user()->id === $rating->user_id || $request->user()->can('admin'), 403);

        $movie = $rating->movie;
        $rating->delete();

        return redirect()->route('movies.show', $movie)->with('status', 'Valoración eliminada.');
    }
}
