<?php

namespace App\Services;

use RuntimeException;

/** Persistencia en archivos JSON privados; no utiliza Eloquent ni SQL. */
class MiLista
{
    public function __construct(private ?string $directorio = null)
    {
    }

    private function ruta(string $usuario): string
    {
        return ($this->directorio ?? storage_path('app/private')).DIRECTORY_SEPARATOR
            .'mi-lista-'.hash('sha256', $usuario).'.json';
    }

    public function ids(string $usuario): array
    {
        return $this->operar($usuario, null);
    }

    public function cambiar(string $usuario, int $id, ?bool $guardar = null): bool
    {
        return $this->operar($usuario, function (array &$ids) use ($id, $guardar): bool {
            $en = $guardar ?? !in_array($id, $ids, true);
            if ($en && !in_array($id, $ids, true)) $ids[] = $id;
            if (!$en) $ids = array_values(array_filter($ids, fn (int $x): bool => $x !== $id));
            return $en;
        });
    }

    private function operar(string $usuario, ?callable $cambio): array|bool
    {
        $ruta = $this->ruta($usuario);
        // Un archivo de bloqueo separado permite sustituir el JSON de forma atomica.
        $lock = fopen($ruta.'.lock', 'c+');
        if ($lock === false) throw new RuntimeException('No se puede abrir Mi lista.');
        try {
            if (!flock($lock, $cambio ? LOCK_EX : LOCK_SH)) throw new RuntimeException('No se puede bloquear Mi lista.');
            clearstatcache(true, $ruta);
            $raw = is_file($ruta) ? file_get_contents($ruta) : '[]';
            if ($raw === false) throw new RuntimeException('No se puede leer Mi lista.');
            $ids = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
            if (!is_array($ids) || !array_is_list($ids)) throw new RuntimeException('Formato de Mi lista no valido.');
            foreach ($ids as $id) {
                if (!is_int($id)) throw new RuntimeException('Identificador no valido en Mi lista.');
            }
            if ($cambio === null) return $ids;
            $resultado = $cambio($ids);
            $json = json_encode($ids, JSON_THROW_ON_ERROR);
            $temporal = tempnam(dirname($ruta), 'lista-');
            if ($temporal === false) throw new RuntimeException('No se puede crear Mi lista.');
            try {
                if (file_put_contents($temporal, $json) !== strlen($json) || !rename($temporal, $ruta)) {
                    throw new RuntimeException('No se puede guardar Mi lista.');
                }
            } finally {
                if (is_file($temporal)) unlink($temporal);
            }
            return $resultado;
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }
}
