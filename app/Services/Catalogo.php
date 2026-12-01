<?php

namespace App\Services;

/** Catalogo de solo lectura, servido desde un archivo PHP. */
class Catalogo
{
    public function __construct(private ?array $datos = null)
    {
    }

    private function datos(): array
    {
        return $this->datos ??= config('catalogo');
    }

    public function peliculas(): array
    {
        return $this->datos()['peliculas'];
    }

    public function generos(): array
    {
        return $this->datos()['generos'];
    }

    public function existe(int $id): bool
    {
        return in_array($id, array_column($this->peliculas(), 'id'), true);
    }

    private function texto(mixed $value, string $default = ''): string
    {
        return is_scalar($value) ? (string) $value : $default;
    }

    private function normalizar(string $texto): string
    {
        $texto = strtr($texto, [
            'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U', 'Ü' => 'U', 'Ñ' => 'N',
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
            'À' => 'A', 'È' => 'E', 'Ì' => 'I', 'Ò' => 'O', 'Ù' => 'U',
            'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
        ]);
        $texto = preg_replace('/\p{Mn}+/u', '', $texto) ?? $texto;
        return strtolower($texto);
    }

    private function enRango(int $anio, string $rango): bool
    {
        return match ($rango) {
            '2020-2026' => $anio >= 2020,
            '2010-2019' => $anio >= 2010 && $anio <= 2019,
            '2000-2009' => $anio >= 2000 && $anio <= 2009,
            'antes-2000' => $anio < 2000,
            default => true,
        };
    }

    public function buscar(array $filtros, array $ids = []): array
    {
        $q = $this->normalizar(trim($this->texto($filtros['q'] ?? '')));
        $genero = $this->texto($filtros['genero'] ?? '');
        $anio = $this->texto($filtros['anio'] ?? '');
        $min = (float) $this->texto($filtros['min'] ?? 0, '0');
        $orden = $this->texto($filtros['orden'] ?? 'featured', 'featured');
        $soloLista = $this->texto($filtros['lista'] ?? '') === '1';
        $nombres = array_column($this->generos(), 'nombre', 'slug');

        $resultado = array_values(array_filter($this->peliculas(), function (array $p) use ($q, $genero, $anio, $min, $soloLista, $ids, $nombres): bool {
            if ($soloLista && !in_array($p['id'], $ids, true)) return false;
            if ($genero !== '' && $p['genero'] !== $genero) return false;
            if (!$this->enRango($p['anio'], $anio)) return false;
            if ($p['valoracion'] < $min) return false;
            if ($q !== '') {
                $donde = $this->normalizar(implode(' ', [
                    $p['titulo'], $p['director'], implode(' ', $p['reparto']), $nombres[$p['genero']] ?? $p['genero'],
                ]));
                if (!str_contains($donde, $q)) return false;
            }
            return true;
        }));

        usort($resultado, fn (array $a, array $b): int => match ($orden) {
            'rating' => $b['valoracion'] <=> $a['valoracion'],
            'recent' => $b['anio'] <=> $a['anio'],
            'title' => strcmp($this->normalizar($a['titulo']), $this->normalizar($b['titulo'])),
            default => ($b['destacada'] <=> $a['destacada']) ?: ($b['valoracion'] <=> $a['valoracion']),
        });
        return $resultado;
    }

    public function inicio(array $ids): array
    {
        $peliculas = $this->peliculas();
        $generos = $this->generos();
        $destacadas = $peliculas;
        usort($destacadas, fn (array $a, array $b): int => ($b['destacada'] <=> $a['destacada']) ?: ($b['anio'] <=> $a['anio']));
        $slides = array_values(array_filter($peliculas, fn (array $p): bool => $p['destacada']));
        $totales = array_count_values(array_column($peliculas, 'genero'));
        return [
            'peliculas' => $peliculas,
            'generos' => $generos,
            'ids' => $ids,
            'totales' => $totales,
            'destacadas' => array_slice($destacadas, 0, 8),
            'mejores' => array_slice($this->buscar(['orden' => 'rating']), 0, 4),
            'slides' => array_slice($slides ?: $peliculas, 0, 3),
        ];
    }
}
