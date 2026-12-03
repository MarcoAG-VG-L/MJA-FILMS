<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Movie extends Model
{
    protected $fillable = [
        'title', 'slug', 'synopsis', 'director',
        'release_year', 'duration', 'poster_url', 'trailer_url',
    ];

    protected static function booted(): void
    {
        // Genera un slug único a partir del título
        static::saving(function (Movie $movie) {
            if (! $movie->slug || $movie->isDirty('title')) {
                $base = Str::slug($movie->title);
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->where('id', '!=', $movie->id ?? 0)->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $movie->slug = $slug;
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    /** Carga la media y el número de valoraciones (avg_score, ratings_count). */
    public function scopeWithRatingStats(Builder $query): Builder
    {
        return $query->withAvg('ratings as avg_score', 'score')->withCount('ratings');
    }

    /** Búsqueda y filtros del catálogo. */
    public function scopeFilter(Builder $query, array $f): Builder
    {
        return $query
            ->when($f['q'] ?? null, function ($q, $term) {
                $q->where(fn ($w) => $w->where('title', 'like', "%{$term}%")
                    ->orWhere('director', 'like', "%{$term}%")
                    ->orWhere('synopsis', 'like', "%{$term}%"));
            })
            ->when($f['genre'] ?? null, fn ($q, $slug) => $q->whereHas('genres', fn ($g) => $g->where('genres.slug', $slug)))
            ->when($f['year'] ?? null, fn ($q, $year) => $q->where('release_year', $year))
            ->when($f['min_score'] ?? null, fn ($q, $min) => $q->whereRaw(
                '(select avg(score) from ratings where ratings.movie_id = movies.id) >= ?', [$min]
            ));
    }
}
