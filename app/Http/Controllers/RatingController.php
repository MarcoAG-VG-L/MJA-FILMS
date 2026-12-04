<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Rating;
use App\Support\RatingStats;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    /** Datos actualizados de la película que el JavaScript pinta sin recargar. */
    private function payload(Movie $movie, string $message, array $extra = []): array
    {
        $stats = (new RatingStats($movie->ratings()->pluck('score')->all()))->toArray();

        return array_merge($extra, [
            'message'      => $message,
            'avg'          => $stats['average'],
            'count'        => $stats['count'],
            'label'        => $stats['label'],
            'distribution' => $stats['distribution'],
        ]);
    }

    /** Crea o actualiza la valoración. Responde JSON (fetch) o redirige (formulario normal). */
    public function store(Request $request, Movie $movie)
    {
        $data = $request->validate([
            'score'   => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $rating = Rating::updateOrCreate(
            ['user_id' => $request->user()->id, 'movie_id' => $movie->id],
            $data
        );

        if ($request->expectsJson()) {
            return response()->json($this->payload($movie, 'Tu valoración se ha guardado.', [
                'rating' => [
                    'id'         => $rating->id,
                    'score'      => $rating->score,
                    'comment'    => $rating->comment,
                    'user'       => $request->user()->name,
                    'date'       => 'ahora mismo',
                    'delete_url' => route('ratings.destroy', $rating),
                    'mine'       => true,
                ],
            ]));
        }

        return redirect()->route('movies.show', $movie)->with('status', 'Tu valoración se ha guardado.');
    }

    /** Elimina una valoración (solo su autor o un administrador). */
    public function destroy(Request $request, Rating $rating)
    {
        abort_unless($request->user()->id === $rating->user_id || $request->user()->can('admin'), 403);

        $movie = $rating->movie;
        $rating->delete();

        if ($request->expectsJson()) {
            return response()->json($this->payload($movie, 'Valoración eliminada.'));
        }

        return redirect()->route('movies.show', $movie)->with('status', 'Valoración eliminada.');
    }
}
