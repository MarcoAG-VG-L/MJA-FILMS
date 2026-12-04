<?php

namespace Tests\Unit;

use Tests\TestCase;

/** Prueba las funciones propias de app/helpers.php (no usa base de datos). */
class HelpersTest extends TestCase
{
    public function test_format_duration(): void
    {
        $this->assertSame('2 h 28 min', format_duration(148));
        $this->assertSame('2 h', format_duration(120));
        $this->assertSame('45 min', format_duration(45));
    }

    public function test_star_string(): void
    {
        $this->assertSame('★★★☆☆', star_string(3));
        $this->assertSame('☆☆☆☆☆', star_string(0));
        $this->assertSame('★★★★★', star_string(9)); // se limita a 5
    }

    public function test_registrar_evento_usa_la_variable_global(): void
    {
        $antes = count($GLOBALS['mja_eventos']);

        registrar_evento('prueba');

        $this->assertCount($antes + 1, $GLOBALS['mja_eventos']);
        $this->assertStringContainsString('prueba', end($GLOBALS['mja_eventos']));
    }

    public function test_info_peticion_lee_las_superglobales(): void
    {
        $info = info_peticion();

        $this->assertSame(['metodo', 'parametros_get', 'parametros_post', 'ip', 'navegador'], array_keys($info));
    }
}
