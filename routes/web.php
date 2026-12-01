<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\MiListaController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [CatalogoController::class, 'inicio'])->name('inicio');
    Route::get('/explorar', [CatalogoController::class, 'explorar'])->name('explorar');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // API del mismo sitio. Se mantiene en web.php para usar sesion y CSRF,
    // sin tokens externos ni paquetes de autenticacion con base de datos.
    Route::prefix('api')->group(function () {
        Route::get('/inicio', [CatalogoController::class, 'datosInicio']);
        Route::get('/peliculas', [CatalogoController::class, 'peliculas']);
        Route::get('/generos', [CatalogoController::class, 'generos']);
        Route::get('/mi-lista', [MiListaController::class, 'index']);
        Route::post('/mi-lista/{id}', [MiListaController::class, 'store'])->whereNumber('id');
        Route::delete('/mi-lista/{id}', [MiListaController::class, 'destroy'])->whereNumber('id');
        Route::post('/mi-lista/{id}/alternar', [MiListaController::class, 'alternar'])->whereNumber('id');
    });
});
