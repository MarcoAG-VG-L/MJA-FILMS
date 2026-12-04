<?php

namespace Tests\Unit;

use App\Support\RatingStats;
use PHPUnit\Framework\TestCase;

/** Test unitario "puro": no arranca Laravel ni usa la base de datos. */
class RatingStatsTest extends TestCase
{
    public function test_sin_puntuaciones_todo_es_cero(): void
    {
        $stats = new RatingStats([]);

        $this->assertSame(0, $stats->count());
        $this->assertSame(0.0, $stats->average());
        $this->assertSame('Sin valoraciones', $stats->label());
        $this->assertSame([1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0], $stats->distribution());
    }

    public function test_calcula_la_media_y_la_distribucion(): void
    {
        $stats = new RatingStats([5, 4, 3, 4]);

        $this->assertSame(4, $stats->count());
        $this->assertSame(4.0, $stats->average());
        $this->assertSame([1 => 0, 2 => 0, 3 => 1, 4 => 2, 5 => 1], $stats->distribution());
    }

    public function test_la_etiqueta_depende_de_la_media(): void
    {
        $this->assertSame('Excelente', (new RatingStats([5, 5, 4]))->label());
        $this->assertSame('Muy buena', (new RatingStats([4, 4]))->label());
        $this->assertSame('Correcta', (new RatingStats([3]))->label());
        $this->assertSame('Floja', (new RatingStats([2]))->label());
        $this->assertSame('Mala', (new RatingStats([1, 1]))->label());
    }

    public function test_to_array_devuelve_los_datos_que_usa_el_javascript(): void
    {
        $data = (new RatingStats([2, 4]))->toArray();

        $this->assertSame(['count', 'average', 'distribution', 'label'], array_keys($data));
        $this->assertSame([0, 1, 0, 1, 0], $data['distribution']);
    }
}
