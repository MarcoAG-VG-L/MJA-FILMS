<?php

// Pruebas de los servicios PHP, sin Composer ni Laravel instalado.
require __DIR__.'/../app/Services/Catalogo.php';
require __DIR__.'/../app/Services/MiLista.php';

use App\Services\Catalogo;
use App\Services\MiLista;

function comprobar(bool $condicion, string $texto): void {
    if (!$condicion) throw new RuntimeException('FALLO: '.$texto);
    echo 'OK: '.$texto.PHP_EOL;
}

$catalogo = new Catalogo(require __DIR__.'/../config/catalogo.php');
comprobar(count($catalogo->peliculas()) === 12, '12 peliculas originales');
comprobar(count($catalogo->generos()) === 6, '6 generos originales');
comprobar(array_column($catalogo->buscar(['q'=>'orbita']), 'id') === [3], 'busqueda sin tildes');
comprobar(array_column($catalogo->buscar(['q'=>'Lucia Navarro']), 'id') === [1,8], 'busqueda por directora');
comprobar(array_column($catalogo->buscar(['q'=>'Nadia Ferrer']), 'id') === [3,7], 'busqueda por reparto');
comprobar(array_column($catalogo->buscar(['genero'=>'comedia']), 'id') === [6,11], 'filtro por genero');
comprobar(array_column($catalogo->buscar(['anio'=>'antes-2000']), 'id') === [12], 'filtro por anio');
comprobar(array_column($catalogo->buscar(['min'=>9,'orden'=>'rating']), 'id') === [2,7], 'valoracion minima');
comprobar(array_column($catalogo->buscar(['orden'=>'rating']), 'id')[0] === 2, 'orden por valoracion');
comprobar(array_column($catalogo->buscar(['orden'=>'recent']), 'id')[0] === 5, 'orden por fecha');
comprobar(array_column($catalogo->buscar(['orden'=>'title']), 'id')[0] === 10, 'orden por titulo');
comprobar(array_column($catalogo->buscar(['lista'=>'1'], [4,7]), 'id') === [7,4], 'filtro de favoritos');
comprobar($catalogo->buscar(['q'=>'inexistente']) === [], 'busqueda sin resultados');
$inicio = $catalogo->inicio([3]);
comprobar(array_column($inicio['slides'],'id') === [1,2,3], 'carrusel original');
comprobar(count($inicio['destacadas']) === 8 && count($inicio['mejores']) === 4, 'secciones originales de inicio');
comprobar($inicio['totales']['aventura'] === 2 && $inicio['ids'] === [3], 'totales y favoritos de inicio');
comprobar($catalogo->existe(12) && !$catalogo->existe(99), 'validacion de identificadores');

$dir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'mja-test-'.bin2hex(random_bytes(6));
mkdir($dir);
try {
    $lista = new MiLista($dir);
    comprobar($lista->ids('admin') === [], 'lista vacia inicial');
    comprobar($lista->cambiar('admin', 3) === true, 'anadir a favoritos');
    comprobar((new MiLista($dir))->ids('admin') === [3], 'persistencia en archivo entre instancias');
    comprobar($lista->cambiar('admin', 3, true) === true && $lista->ids('admin') === [3], 'sin duplicados');
    comprobar($lista->ids('otro') === [], 'separacion de usuarios');
    comprobar($lista->cambiar('admin', 3) === false && $lista->ids('admin') === [], 'quitar favorito');
} finally {
    foreach (glob($dir.DIRECTORY_SEPARATOR.'*') as $archivo) unlink($archivo);
    rmdir($dir);
}
echo 'Todas las pruebas de servicios han pasado.'.PHP_EOL;
