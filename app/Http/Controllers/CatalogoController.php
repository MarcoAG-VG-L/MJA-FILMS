<?php

namespace App\Http\Controllers;

use App\Services\Catalogo;
use App\Services\MiLista;
use Illuminate\Http\Request;

class CatalogoController
{
    public function __construct(private Catalogo $catalogo, private MiLista $lista)
    {
    }

    public function inicio()
    {
        return response()->view('inicio')->header('Cache-Control', 'no-store, private');
    }

    public function explorar()
    {
        return response()->view('explorar')->header('Cache-Control', 'no-store, private');
    }

    private function usuario(Request $request): string
    {
        return (string) $request->user()->getAuthIdentifier();
    }

    public function datosInicio(Request $request)
    {
        return $this->json($this->catalogo->inicio($this->lista->ids($this->usuario($request))));
    }

    public function peliculas(Request $request)
    {
        $filtros = $request->only(['q', 'genero', 'anio', 'min', 'orden', 'lista']);
        if ($filtros === []) return $this->json($this->catalogo->peliculas());
        $ids = $request->boolean('lista') ? $this->lista->ids($this->usuario($request)) : [];
        return $this->json($this->catalogo->buscar($filtros, $ids));
    }

    public function generos()
    {
        return $this->json($this->catalogo->generos());
    }

    private function json(array $datos)
    {
        return response()->json($datos)->header('Cache-Control', 'no-store, private');
    }
}
