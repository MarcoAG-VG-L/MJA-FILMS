<?php

namespace App\Support;

/**
 * ============================================================================
 *  RatingStats  ·  OBJETO PROPIO QUE CALCULA ESTADÍSTICAS DE VALORACIONES
 * ============================================================================
 *  Es una CLASE: una plantilla para crear OBJETOS. Cada objeto guarda un
 *  array de notas (de 1 a 5) y ofrece métodos para analizarlas.
 *
 *  Uso:   $stats = new RatingStats([5, 4, 3, 4]);
 *         $stats->average();   // 4.0
 *         $stats->label();     // "Muy buena"
 *
 *  REQUISITOS QUE CUBRE:
 *    - "Creación y utilización de objetos" (clase, constructor y métodos).
 *    - "Arrays" (propiedad $scores y array asociativo de distribution()).
 *
 *  Se usa en: MovieController::show, RatingController::payload y
 *  StatsController::index.
 * ============================================================================
 */
class RatingStats
{
    /**
     * Lista de notas. "private" = solo se puede leer/modificar desde dentro de
     * la propia clase (ENCAPSULACIÓN): el resto del código debe usar los métodos.
     *
     * @var int[]
     */
    private array $scores;

    /**
     * CONSTRUCTOR: se ejecuta automáticamente al hacer "new RatingStats(...)".
     *
     * @param array $scores  Notas recibidas (pueden llegar como texto: "4").
     */
    public function __construct(array $scores)
    {
        // array_values  -> reinicia los índices (0, 1, 2...).
        // array_map     -> aplica una función a cada elemento del array;
        //                  'intval' convierte cada nota a número entero.
        // $this->scores -> guarda el resultado en la propiedad del objeto.
        $this->scores = array_map('intval', array_values($scores));
    }

    /** Número de valoraciones recibidas. */
    public function count(): int
    {
        return count($this->scores);
    }

    /**
     * Nota media redondeada a 2 decimales.
     * Si no hay notas devuelve 0.0 (así evitamos dividir entre cero).
     */
    public function average(): float
    {
        // Operador ternario: (hay notas) ? media : 0.0
        // array_sum suma todas las notas; se divide entre la cantidad.
        return $this->count() ? round(array_sum($this->scores) / $this->count(), 2) : 0.0;
    }

    /**
     * Cuántas valoraciones hay de cada nota.
     * Devuelve un ARRAY ASOCIATIVO (clave => valor), por ejemplo:
     *   [1 => 0, 2 => 0, 3 => 1, 4 => 2, 5 => 1]
     */
    public function distribution(): array
    {
        // array_fill_keys crea un array con las claves 1..5 y el valor 0 en todas.
        $dist = array_fill_keys([1, 2, 3, 4, 5], 0);

        // Recorremos cada nota con un bucle foreach.
        foreach ($this->scores as $s) {
            // isset comprueba que la clave exista (ignora notas fuera de 1-5).
            if (isset($dist[$s])) {
                // "++" suma 1 al contador de esa nota.
                $dist[$s]++;
            }
        }

        return $dist;
    }

    /**
     * Etiqueta de calidad según la nota media.
     * Debe coincidir con los textos de las estrellas del JavaScript.
     */
    public function label(): string
    {
        // Sin valoraciones no hay nada que clasificar.
        if ($this->count() === 0) {
            return 'Sin valoraciones';
        }

        $avg = $this->average();

        // match(true) evalúa las condiciones EN ORDEN y devuelve el valor de
        // la primera que sea verdadera. "default" se usa si ninguna se cumple.
        return match (true) {
            $avg >= 4.5 => 'Excelente',
            $avg >= 3.5 => 'Muy buena',
            $avg >= 2.5 => 'Correcta',
            $avg >= 1.5 => 'Floja',
            default     => 'Mala',
        };
    }

    /**
     * Resume todo en un array. El servidor lo convierte a JSON para que el
     * JavaScript del navegador lo reciba.
     */
    public function toArray(): array
    {
        return [
            'count'        => $this->count(),
            'average'      => $this->average(),
            // array_values quita las claves (1..5) y deja una lista [n, n, n, n, n]
            'distribution' => array_values($this->distribution()),
            'label'        => $this->label(),
        ];
    }
}
