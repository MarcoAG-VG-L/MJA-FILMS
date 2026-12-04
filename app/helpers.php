<?php

use Illuminate\Support\Str;

/*
 * Funciones PHP propias del proyecto (cargadas desde AppServiceProvider).
 * Incluye el uso de una VARIABLE GLOBAL ($mja_eventos) y de las SUPERGLOBALES
 * $_SERVER, $_GET y $_POST.
 */

// Variable global: registro de eventos de la petición actual
$GLOBALS['mja_eventos'] = [];

if (! function_exists('registrar_evento')) {
    /** Añade un evento al registro global de la petición. */
    function registrar_evento(string $texto): void
    {
        global $mja_eventos;
        $mja_eventos[] = date('H:i:s').' · '.$texto;
    }
}

if (! function_exists('info_peticion')) {
    /** Devuelve datos de la petición leyendo las superglobales de PHP. */
    function info_peticion(): array
    {
        return [
            'metodo'          => $_SERVER['REQUEST_METHOD'] ?? 'GET',
            'parametros_get'  => count($_GET),
            'parametros_post' => count($_POST),
            'ip'              => $_SERVER['REMOTE_ADDR'] ?? '-',
            'navegador'       => Str::limit($_SERVER['HTTP_USER_AGENT'] ?? 'desconocido', 40),
        ];
    }
}

if (! function_exists('format_duration')) {
    /** 148 -> "2 h 28 min"; 120 -> "2 h"; 45 -> "45 min". */
    function format_duration(int $minutos): string
    {
        $h = intdiv($minutos, 60);
        $m = $minutos % 60;

        if ($h === 0) {
            return "{$m} min";
        }

        return $m === 0 ? "{$h} h" : "{$h} h {$m} min";
    }
}

if (! function_exists('star_string')) {
    /** 3 -> "★★★☆☆". */
    function star_string(int $puntuacion): string
    {
        $puntuacion = max(0, min(5, $puntuacion));

        return str_repeat('★', $puntuacion).str_repeat('☆', 5 - $puntuacion);
    }
}
