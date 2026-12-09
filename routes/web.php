<?php

use App\Http\Controllers\Admin\MovieController as AdminMovieController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\StatsController;
use Illuminate\Support\Facades\Route;

/*
 * ============================================================================
 *  routes/web.php  ·  TODAS LAS RUTAS (URLs) DE LA APLICACIÓN
 * ============================================================================
 *  Cada ruta une un MÉTODO HTTP + una URL con el método de un controlador:
 *    Route::get('/url', [Controlador::class, 'metodo'])->name('nombre');
 *  El "name" sirve para generar enlaces con route('nombre') en las vistas.
 *
 *  Métodos HTTP usados:  GET (pedir datos), POST (enviar datos),
 *                        PUT/PATCH (modificar) y DELETE (borrar).
 */

// ---------------------------------------------------------------------------
// ZONA PÚBLICA: cualquier visitante puede entrar (no hace falta iniciar sesión)
// ---------------------------------------------------------------------------
Route::get('/', [MovieController::class, 'index'])->name('movies.index');                 // catálogo (GET)
Route::get('/buscar', [MovieController::class, 'search'])->name('movies.search');         // buscador en JSON
Route::get('/estadisticas', [StatsController::class, 'index'])->name('stats');            // matriz de estadísticas
Route::get('/peliculas/{movie}', [MovieController::class, 'show'])->name('movies.show');  // ficha ({movie} = slug)

// ---------------------------------------------------------------------------
// ZONA DE USUARIOS: el middleware 'auth' exige haber iniciado sesión
// ---------------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    // "Mis valoraciones": función anónima que devuelve la vista con las
    // valoraciones del usuario conectado, de 10 en 10.
    Route::get('/dashboard', fn () => view('dashboard', [
        'ratings' => auth()->user()->ratings()->with('movie')->latest()->paginate(10),
    ]))->name('dashboard');

    Route::post('/peliculas/{movie}/valorar', [RatingController::class, 'store'])->name('ratings.store');       // POST: valorar
    Route::delete('/valoraciones/{rating}', [RatingController::class, 'destroy'])->name('ratings.destroy');     // DELETE: borrar

    // Perfil de usuario (lo aporta Laravel Breeze).
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ---------------------------------------------------------------------------
// PANEL DE ADMINISTRACIÓN: exige sesión ('auth') Y permiso 'admin' ('can:admin',
// definido con Gate en AppServiceProvider). Todas las URLs empiezan por /admin.
// ---------------------------------------------------------------------------
Route::prefix('admin')->name('admin.')->middleware(['auth', 'can:admin'])->group(function () {
    // resource() crea de golpe las 7 rutas del CRUD (listar, crear, editar...).
    // except('show') quita la de "ver una", que no usamos en el panel.
    Route::resource('peliculas', AdminMovieController::class)
        ->parameters(['peliculas' => 'movie'])
        ->except('show');
});

// Rutas de login, registro y recuperación de contraseña (Laravel Breeze).
require __DIR__.'/auth.php';
