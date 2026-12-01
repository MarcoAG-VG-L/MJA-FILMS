<?php

namespace App\Http\Controllers;

use App\Services\Catalogo;
use App\Services\MiLista;
use Illuminate\Http\Request;

class MiListaController
{
    public function __construct(private MiLista $lista, private Catalogo $catalogo)
    {
    }

    private function usuario(Request $request): string
    {
        return (string) $request->user()->getAuthIdentifier();
    }

    public function index(Request $request)
    {
        return response()->json($this->lista->ids($this->usuario($request)))->header('Cache-Control', 'no-store, private');
    }

    private function cambiar(Request $request, int $id, ?bool $guardar = null)
    {
        abort_unless($this->catalogo->existe($id), 404, 'Película no encontrada.');
        $en = $this->lista->cambiar($this->usuario($request), $id, $guardar);
        return response()->json(['en' => $en])->header('Cache-Control', 'no-store, private');
    }

    public function store(Request $request, int $id)
    {
        return $this->cambiar($request, $id, true);
    }

    public function destroy(Request $request, int $id)
    {
        return $this->cambiar($request, $id, false);
    }

    public function alternar(Request $request, int $id)
    {
        return $this->cambiar($request, $id);
    }
}
