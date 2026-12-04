<?php

namespace App\Support;

/**
 * Objeto que resume una lista (array) de puntuaciones de 1 a 5:
 * número de votos, media, distribución por estrellas y etiqueta de calidad.
 */
class RatingStats
{
    /** @var int[] */
    private array $scores;

    public function __construct(array $scores)
    {
        $this->scores = array_map('intval', array_values($scores));
    }

    public function count(): int
    {
        return count($this->scores);
    }

    public function average(): float
    {
        return $this->count() ? round(array_sum($this->scores) / $this->count(), 2) : 0.0;
    }

    /** Array asociativo [1 => n, 2 => n, ... 5 => n]. */
    public function distribution(): array
    {
        $dist = array_fill_keys([1, 2, 3, 4, 5], 0);

        foreach ($this->scores as $s) {
            if (isset($dist[$s])) {
                $dist[$s]++;
            }
        }

        return $dist;
    }

    public function label(): string
    {
        if ($this->count() === 0) {
            return 'Sin valoraciones';
        }

        $avg = $this->average();

        return match (true) {
            $avg >= 4.5 => 'Excelente',
            $avg >= 3.5 => 'Muy buena',
            $avg >= 2.5 => 'Correcta',
            $avg >= 1.5 => 'Floja',
            default     => 'Mala',
        };
    }

    public function toArray(): array
    {
        return [
            'count'        => $this->count(),
            'average'      => $this->average(),
            'distribution' => array_values($this->distribution()),
            'label'        => $this->label(),
        ];
    }
}
