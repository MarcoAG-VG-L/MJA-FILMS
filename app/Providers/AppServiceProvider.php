<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Nombre de la web (afecta a la barra, títulos, footer y páginas de Breeze)
        config(['app.name' => 'MJA-FILMS']);

        // Permiso "admin": se usa en rutas con ->middleware('can:admin') y en vistas con @can('admin')
        Gate::define('admin', fn (User $user) => $user->is_admin);
    }
}
