<?php

use Illuminate\Support\Str;

/*
 * ============================================================================
 *  app/helpers.php  ·  FUNCIONES PROPIAS DEL PROYECTO
 * ============================================================================
 *  Este archivo reúne funciones PHP sueltas (no pertenecen a ninguna clase)
 *  que se pueden llamar desde cualquier controlador o vista.
 *
 *  ¿Cómo se carga?  AppServiceProvider::register() hace require_once de este
 *  archivo, por eso estas funciones están disponibles en toda la aplicación.
 *
 *  REQUISITOS QUE CUBRE:
 *    - "Uso de funciones"      -> las 4 funciones de este archivo.
 *    - "Variables globales"    -> $GLOBALS['mja_eventos'] y la palabra
 *                                 clave "global" (líneas de registrar_evento).
 *    - "Uso de variables
 *       globales/superglobales"-> $_SERVER, $_GET y $_POST (info_peticion).
 * ============================================================================
 */

// ---------------------------------------------------------------------------
// VARIABLE GLOBAL
// ---------------------------------------------------------------------------
// $GLOBALS es un array especial de PHP que contiene todas las variables
// globales. Aquí creamos la variable global "mja_eventos" como un array vacío.
// Servirá para anotar (durante una misma petición) lo que va haciendo la web.
$GLOBALS['mja_eventos'] = [];

// "function_exists" evita un error fatal si este archivo se cargase dos veces
// (PHP no permite declarar dos veces una función con el mismo nombre).
if (! function_exists('registrar_evento')) {
    /**
     * Anota un evento en el registro global de la petición actual.
     *
     * @param  string $texto  Descripción del evento. Ej.: "Catálogo consultado".
     * @return void           No devuelve nada; solo modifica la variable global.
     */
    function registrar_evento(string $texto): void
    {
        // Dentro de una función, las variables globales NO se ven por defecto.
        // La palabra clave "global" le dice a PHP: "usa la variable global
        // $mja_eventos, no crees una local con ese nombre".
        global $mja_eventos;

        // "[]" añade un nuevo elemento al final del array.
        // Guardamos la hora actual (H:i:s = horas:minutos:segundos) y el texto.
        $mja_eventos[] = date('H:i:s').' · '.$texto;
    }
}

if (! function_exists('info_peticion')) {
    /**
     * Devuelve datos de la petición HTTP actual leyendo las SUPERGLOBALES.
     * Las superglobales ($_SERVER, $_GET, $_POST...) son arrays que PHP rellena
     * automáticamente y que se pueden leer desde cualquier sitio.
     *
     * @return array  Array asociativo con: metodo, parametros_get,
     *                parametros_post, ip y navegador.
     */
    function info_peticion(): array
    {
        return [
            // $_SERVER['REQUEST_METHOD'] contiene el método HTTP (GET, POST...).
            // "??" significa: si no existe, usa el valor de la derecha ('GET').
            'metodo'          => $_SERVER['REQUEST_METHOD'] ?? 'GET',

            // $_GET contiene los parámetros de la URL (?q=matrix&year=1999).
            // count() devuelve cuántos hay.
            'parametros_get'  => count($_GET),

            // $_POST contiene los datos enviados por un formulario POST.
            'parametros_post' => count($_POST),

            // Dirección IP desde la que se conecta el visitante.
            'ip'              => $_SERVER['REMOTE_ADDR'] ?? '-',

            // Navegador del visitante. Str::limit lo recorta a 40 caracteres
            // para que no ocupe demasiado en pantalla.
            'navegador'       => Str::limit($_SERVER['HTTP_USER_AGENT'] ?? 'desconocido', 40),
        ];
    }
}

if (! function_exists('format_duration')) {
    /**
     * Convierte minutos en un texto legible.
     * Ejemplos:  148 -> "2 h 28 min"   |   120 -> "2 h"   |   45 -> "45 min".
     *
     * @param  int    $minutos  Duración total en minutos.
     * @return string           Texto con horas y minutos.
     */
    function format_duration(int $minutos): string
    {
        // intdiv() hace una división ENTERA (sin decimales): 148 / 60 = 2.
        $h = intdiv($minutos, 60);

        // "%" es el operador RESTO: 148 % 60 = 28 minutos sobrantes.
        $m = $minutos % 60;

        // Si dura menos de una hora, solo mostramos los minutos.
        if ($h === 0) {
            return "{$m} min";
        }

        // Operador ternario (condición ? si_cierto : si_falso):
        //  - si no sobran minutos -> "2 h"
        //  - si sobran           -> "2 h 28 min"
        return $m === 0 ? "{$h} h" : "{$h} h {$m} min";
    }
}

if (! function_exists('star_string')) {
    /**
     * Convierte una nota en estrellas de texto. Ej.: 3 -> "★★★☆☆".
     *
     * @param  int    $puntuacion  Nota de 0 a 5.
     * @return string              5 símbolos: llenos y vacíos.
     */
    function star_string(int $puntuacion): string
    {
        // min(5, nota) evita pasar de 5 y max(0, ...) evita bajar de 0.
        // Así, aunque llegue un 9 o un -2, el resultado siempre es válido.
        $puntuacion = max(0, min(5, $puntuacion));

        // str_repeat repite un texto N veces: estrellas llenas + vacías (hasta 5).
        return str_repeat('★', $puntuacion).str_repeat('☆', 5 - $puntuacion);
    }
}
