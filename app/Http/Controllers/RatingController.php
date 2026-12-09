<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Rating;
use App\Support\RatingStats;
use Illuminate\Http\Request;

/**
 * ============================================================================
 *  RatingController  ·  VALORAR PELÍCULAS (POST) Y BORRAR VALORACIONES
 * ============================================================================
 *  Rutas (todas exigen haber iniciado sesión):
 *    POST   /peliculas/{slug}/valorar  -> store()
 *    DELETE /valoraciones/{id}         -> destroy()
 *
 *  Cada método responde de DOS formas según quién llame:
 *    - Si llama el JavaScript (fetch)  -> devuelve JSON (la página no recarga).
 *    - Si llama un formulario normal   -> redirige con un mensaje.
 *  Así la web sigue funcionando aunque el JavaScript esté desactivado.
 */
class RatingController extends Controller
{
    /**
     * Prepara los datos que el JavaScript necesita para actualizar la página.
     *
     * @param  Movie  $movie    Película afectada.
     * @param  string $message  Mensaje para el usuario.
     * @param  array  $extra    Datos adicionales (por ejemplo la valoración creada).
     * @return array            Array que se convertirá en JSON.
     */
    private function payload(Movie $movie, string $message, array $extra = []): array
    {
        // Creamos el OBJETO RatingStats con todas las notas actuales de la película
        // y lo convertimos en array (count, average, distribution, label).
        $stats = (new RatingStats($movie->ratings()->pluck('score')->all()))->toArray();

        // array_merge junta los datos extra con los datos nuevos en un solo array.
        return array_merge($extra, [
            'message'      => $message,
            'avg'          => $stats['average'],
            'count'        => $stats['count'],
            'label'        => $stats['label'],
            'distribution' => $stats['distribution'],
        ]);
    }

    /**
     * Crea o actualiza la valoración del usuario conectado (método POST).
     *
     * @param Request $request  Datos enviados (score y comment) + usuario.
     * @param Movie   $movie    Película (Laravel la busca por el slug de la URL).
     */
    public function store(Request $request, Movie $movie)
    {
        // 1) VALIDAR lo que envía el cliente. Si algo no cumple, Laravel responde
        //    con error 422 (JSON) o vuelve atrás con los errores (formulario).
        $data = $request->validate([
            'score'   => ['required', 'integer', 'between:1,5'],  // obligatoria, entera, 1-5
            'comment' => ['nullable', 'string', 'max:1000'],      // opcional, máx. 1000 letras
        ]);

        // 2) GUARDAR. updateOrCreate busca una valoración con ese usuario y esa
        //    película: si existe la ACTUALIZA, si no la CREA. Por eso cada usuario
        //    tiene como máximo una valoración por película.
        //    El usuario sale de la sesión ($request->user()), nunca del formulario.
        $rating = Rating::updateOrCreate(
            ['user_id' => $request->user()->id, 'movie_id' => $movie->id],  // cómo buscar
            $data                                                           // qué guardar
        );

        // 3) RESPONDER. expectsJson() es true cuando la petición pide JSON
        //    (la hace nuestro fetch con la cabecera Accept: application/json).
        if ($request->expectsJson()) {
            return response()->json($this->payload($movie, 'Tu valoración se ha guardado.', [
                // Datos de la valoración para que el JS la dibuje en la lista.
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

        // Si no es JSON: redirigimos a la ficha con un mensaje "flash" (se guarda
        // en la sesión y se muestra una sola vez).
        return redirect()->route('movies.show', $movie)->with('status', 'Tu valoración se ha guardado.');
    }

    /**
     * Elimina una valoración (método DELETE).
     * Solo puede hacerlo su autor o un administrador.
     */
    public function destroy(Request $request, Rating $rating)
    {
        // abort_unless(condición, 403): si la condición NO se cumple, corta con
        // error 403 (prohibido). can('admin') usa el Gate definido en AppServiceProvider.
        abort_unless($request->user()->id === $rating->user_id || $request->user()->can('admin'), 403);

        // Guardamos la película antes de borrar, para poder recalcular sus datos.
        $movie = $rating->movie;
        $rating->delete();

        if ($request->expectsJson()) {
            return response()->json($this->payload($movie, 'Valoración eliminada.'));
        }

        return redirect()->route('movies.show', $movie)->with('status', 'Valoración eliminada.');
    }
}
