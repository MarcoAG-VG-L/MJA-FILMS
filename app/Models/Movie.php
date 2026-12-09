<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * ============================================================================
 *  Movie  ·  MODELO ELOQUENT DE LA TABLA "movies"
 * ============================================================================
 *  Cada objeto Movie representa una fila de la tabla. Eloquent permite leer y
 *  guardar datos sin escribir SQL a mano.
 */
class Movie extends Model
{
    /**
     * Campos que se pueden rellenar en bloque con Movie::create([...]).
     * Cualquier otro campo se ignora (protege frente a datos no deseados).
     */
    protected $fillable = [
        'title', 'slug', 'synopsis', 'director',
        'release_year', 'duration', 'poster_url', 'trailer_url',
    ];

    /**
     * booted() se ejecuta una vez al arrancar el modelo. Registramos un
     * "evento": código que se ejecuta cada vez que se va a GUARDAR una película.
     */
    protected static function booted(): void
    {
        static::saving(function (Movie $movie) {
            // Solo generamos el slug si aún no existe o si ha cambiado el título.
            if (! $movie->slug || $movie->isDirty('title')) {
                // Str::slug convierte "El padrino" en "el-padrino".
                $base = Str::slug($movie->title);
                $slug = $base;
                $i = 2;

                // Mientras exista OTRA película con ese slug, probamos
                // "el-padrino-2", "el-padrino-3"... (el slug debe ser único).
                while (static::where('slug', $slug)->where('id', '!=', $movie->id ?? 0)->exists()) {
                    $slug = $base.'-'.$i++;
                }

                $movie->slug = $slug;
            }
        });
    }

    /**
     * Le dice a Laravel que en las URLs identifique la película por su "slug"
     * (/peliculas/el-padrino) y no por su id numérico.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** RELACIÓN muchos a muchos: una película tiene varios géneros (tabla genre_movie). */
    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class);
    }

    /** RELACIÓN uno a muchos: una película tiene muchas valoraciones. */
    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    /**
     * SCOPE: consulta reutilizable. Se usa como Movie::withRatingStats().
     * Añade a cada película dos columnas calculadas:
     *   avg_score     -> nota media (withAvg)
     *   ratings_count -> número de valoraciones (withCount)
     * La media NO se guarda en la base de datos: se calcula siempre, así nunca
     * queda desactualizada.
     */
    public function scopeWithRatingStats(Builder $query): Builder
    {
        return $query->withAvg('ratings as avg_score', 'score')->withCount('ratings');
    }

    /**
     * SCOPE del buscador: aplica los filtros que haya enviado el usuario.
     * when($valor, función) ejecuta la función SOLO si $valor tiene contenido,
     * así cada filtro es opcional sin escribir un "if" por cada uno.
     *
     * @param array $f  Filtros: q, genre, year, min_score.
     */
    public function scopeFilter(Builder $query, array $f): Builder
    {
        return $query
            // Texto: busca en título, director o sinopsis (LIKE %texto%).
            ->when($f['q'] ?? null, function ($q, $term) {
                $q->where(fn ($w) => $w->where('title', 'like', "%{$term}%")
                    ->orWhere('director', 'like', "%{$term}%")
                    ->orWhere('synopsis', 'like', "%{$term}%"));
            })
            // Género: solo películas que tengan un género con ese slug.
            ->when($f['genre'] ?? null, fn ($q, $slug) => $q->whereHas('genres', fn ($g) => $g->where('genres.slug', $slug)))
            // Año exacto.
            ->when($f['year'] ?? null, fn ($q, $year) => $q->where('release_year', $year))
            // Nota mínima: subconsulta SQL que calcula la media de cada película.
            // Las películas sin valoraciones quedan fuera (su media es nula).
            ->when($f['min_score'] ?? null, fn ($q, $min) => $q->whereRaw(
                '(select avg(score) from ratings where ratings.movie_id = movies.id) >= ?', [$min]
            ));
    }
}
