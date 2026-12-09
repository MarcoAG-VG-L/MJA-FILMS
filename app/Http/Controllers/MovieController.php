<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Movie;
use App\Support\RatingStats;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

/**
 * ============================================================================
 *  MovieController  ·  CATÁLOGO, BUSCADOR Y FICHA DE PELÍCULA
 * ============================================================================
 *  Rutas que atiende (ver routes/web.php):
 *    GET /                    -> index()   catálogo en HTML (usa GET)
 *    GET /buscar              -> search()  el mismo buscador pero en JSON
 *    GET /peliculas/{slug}    -> show()    ficha de una película
 *
 *  REQUISITOS QUE CUBRE: GET, sesiones, variables globales, arrays,
 *  objetos, procesamiento de datos y comunicación cliente-servidor (JSON).
 */
class MovieController extends Controller
{
    /**
     * Ordenaciones permitidas (ARRAY ASOCIATIVO). Cada clave es lo que llega en
     * la URL (?sort=rating) y cada valor es [columna, dirección].
     * Usamos una "lista blanca": solo se aceptan estas opciones, así nadie
     * puede inyectar un nombre de columna inventado.
     */
    private const SORTS = [
        'recent'  => ['release_year', 'desc'],   // más recientes primero
        'rating'  => ['avg_score', 'desc'],      // mejor nota primero
        'popular' => ['ratings_count', 'desc'],  // más votadas primero
        'title'   => ['title', 'asc'],           // alfabético
    ];

    /**
     * Valida los parámetros GET del buscador (?q=...&genre=...&year=...).
     * Lo usan index() y search(), así la validación está en un único sitio.
     *
     * @param  Request $request  Petición HTTP (contiene los parámetros GET).
     * @return array             Solo los datos que han pasado la validación.
     */
    private function validated(Request $request): array
    {
        // validate() comprueba cada campo con sus reglas. Si alguno falla,
        // Laravel corta la ejecución y responde con error (422 si se pidió JSON).
        return $request->validate([
            'q'         => ['nullable', 'string', 'max:100'],               // texto libre
            'genre'     => ['nullable', 'string', 'exists:genres,slug'],    // debe existir en BD
            'year'      => ['nullable', 'integer', 'between:1888,2100'],
            'min_score' => ['nullable', 'numeric', 'between:1,5'],
            'sort'      => ['nullable', 'in:'.implode(',', array_keys(self::SORTS))],
        ]);
    }

    /**
     * Construye la consulta a la base de datos aplicando filtros y orden.
     * NO la ejecuta: devuelve el "constructor de consultas" para que cada
     * método decida si pagina (index) o limita (search).
     *
     * @param  array $filters  Filtros ya validados.
     */
    private function query(array $filters)
    {
        // Desestructuración de array: separamos [columna, dirección].
        // Si no hay ?sort, usamos 'recent'.
        [$column, $direction] = self::SORTS[$filters['sort'] ?? 'recent'];

        return Movie::query()
            ->with('genres')            // carga los géneros de golpe (evita muchas consultas)
            ->withRatingStats()         // añade avg_score y ratings_count (scope del modelo)
            ->filter($filters)          // aplica texto/género/año/nota (scope del modelo)
            ->orderBy($column, $direction)
            ->orderBy('title');         // desempate alfabético
    }

    /**
     * Guarda en la SESIÓN las últimas 5 búsquedas distintas.
     * Estructura guardada: array de arrays
     *   [ ['params' => ['q' => 'matrix'], 'hora' => '10:32'], ... ]
     *
     * @param array $params  Filtros que el usuario ha usado en esta búsqueda.
     */
    private function rememberSearch(array $params): void
    {
        // collect() convierte un array en una "colección" con métodos útiles.
        // session('search_history', []) lee el historial guardado (o [] si no hay).
        $history = collect(session('search_history', []))
            // prepend: añade la búsqueda nueva AL PRINCIPIO de la lista
            ->prepend(['params' => $params, 'hora' => now()->format('H:i')])
            // unique: elimina búsquedas repetidas (compara los parámetros como JSON)
            ->unique(fn ($e) => json_encode($e['params']))
            // take(5): nos quedamos solo con las 5 más recientes
            ->take(5)
            // values: reinicia los índices (0, 1, 2...)
            ->values()
            // all: convierte la colección otra vez en un array normal
            ->all();

        // Guardamos el array en la sesión del usuario.
        session(['search_history' => $history]);
    }

    /**
     * CATÁLOGO (GET /). Devuelve la página HTML completa.
     */
    public function index(Request $request)
    {
        // 1) Leer y validar los parámetros GET.
        $filters = $this->validated($request);

        // 2) Quedarnos solo con los filtros realmente usados:
        //    Arr::except quita 'sort' (ordenar no es "buscar") y
        //    array_filter elimina los vacíos.
        $active = array_filter(Arr::except($filters, 'sort'));

        // 3) VARIABLE GLOBAL: anotamos un evento (función de app/helpers.php).
        registrar_evento('Catálogo consultado con '.count($active).' filtro(s)');

        // 4) SESIÓN: suma 1 al contador de visitas de este usuario.
        session()->increment('visitas_catalogo');

        // 5) SESIÓN: si hubo filtros, recordamos la búsqueda en el historial.
        if ($active) {
            $this->rememberSearch($active);
        }

        // 6) Devolvemos la vista con todos los datos que necesita.
        return view('movies.index', [
            // paginate(12): 12 películas por página; withQueryString conserva
            // los filtros en los enlaces de "página siguiente".
            'movies' => $this->query($filters)->paginate(12)->withQueryString(),
            'genres' => Genre::orderBy('name')->get(),   // para el desplegable de géneros
            // Datos del panel "Datos de tu sesión":
            'panel'  => [
                'visitas'   => session('visitas_catalogo', 0),
                'busquedas' => session('search_history', []),
                'peticion'  => info_peticion(),                    // lee $_SERVER, $_GET, $_POST
                'eventos'   => $GLOBALS['mja_eventos'] ?? [],      // variable global
            ],
        ]);
    }

    /**
     * BUSCADOR EN JSON (GET /buscar). Lo llama el JavaScript con fetch().
     * Devuelve datos (no HTML) para que el navegador dibuje las tarjetas.
     */
    public function search(Request $request): JsonResponse
    {
        // limit(24): máximo 24 resultados; get(): ejecuta la consulta.
        $movies = $this->query($this->validated($request))->limit(24)->get();

        return response()->json([
            'total' => $movies->count(),
            // map() transforma cada película (objeto) en un array sencillo.
            'data'  => $movies->map(fn (Movie $m) => [
                'slug'   => $m->slug,
                'title'  => $m->title,
                'year'   => $m->release_year,
                'genres' => $m->genres->pluck('name')->all(),     // solo los nombres
                // round(...,1): una decimal. Si no hay votos, null.
                'avg'    => $m->avg_score ? round($m->avg_score, 1) : null,
                'count'  => $m->ratings_count,
                'poster' => $m->poster_url,
                'url'    => route('movies.show', $m),             // enlace a la ficha
            ])->all(),
        ]);
    }

    /**
     * FICHA DE UNA PELÍCULA (GET /peliculas/{slug}).
     * Laravel recibe {slug} y busca la película automáticamente
     * (route model binding): por eso el parámetro es Movie $movie.
     */
    public function show(Movie $movie)
    {
        // load(): carga los géneros de la película.
        $movie->load('genres');

        return view('movies.show', [
            'movie'      => $movie,
            // OBJETO propio: recibe el array de notas (pluck('score')->all()).
            'stats'      => new RatingStats($movie->ratings()->pluck('score')->all()),
            // Opiniones ordenadas de la más reciente a la más antigua, 10 por página.
            'ratings'    => $movie->ratings()->with('user')->latest()->paginate(10),
            // Valoración del usuario conectado (null si es invitado o no ha votado).
            'userRating' => auth()->user()?->ratings()->where('movie_id', $movie->id)->first(),
        ]);
    }
}
