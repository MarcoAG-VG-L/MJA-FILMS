<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Funciones propias del proyecto (app/helpers.php)
        require_once app_path('helpers.php');
    }

    public function boot(): void
    {
        // Nombre de la web (afecta a barra, títulos, footer y páginas de Breeze)
        config(['app.name' => 'MJA-FILMS']);

        // Permiso "admin": ->middleware('can:admin') en rutas y @can('admin') en vistas
        Gate::define('admin', fn (User $user) => $user->is_admin);
    }
}
