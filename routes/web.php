<?php

use App\Http\Controllers\Admin\MovieController as AdminMovieController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\StatsController;
use Illuminate\Support\Facades\Route;

// Zona pública
Route::get('/', [MovieController::class, 'index'])->name('movies.index');
Route::get('/buscar', [MovieController::class, 'search'])->name('movies.search');
Route::get('/estadisticas', [StatsController::class, 'index'])->name('stats');
Route::get('/peliculas/{movie}', [MovieController::class, 'show'])->name('movies.show');

// Zona de usuarios registrados
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard', [
        'ratings' => auth()->user()->ratings()->with('movie')->latest()->paginate(10),
    ]))->name('dashboard');

    Route::post('/peliculas/{movie}/valorar', [RatingController::class, 'store'])->name('ratings.store');
    Route::delete('/valoraciones/{rating}', [RatingController::class, 'destroy'])->name('ratings.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Panel de administración
Route::prefix('admin')->name('admin.')->middleware(['auth', 'can:admin'])->group(function () {
    Route::resource('peliculas', AdminMovieController::class)
        ->parameters(['peliculas' => 'movie'])
        ->except('show');
});

require __DIR__.'/auth.php';
