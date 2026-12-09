<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

/**
 * ============================================================================
 *  AppServiceProvider  ·  CONFIGURACIÓN INICIAL DE LA APLICACIÓN
 * ============================================================================
 *  Laravel ejecuta los "service providers" al arrancar. Aquí:
 *    1. Cargamos nuestras funciones propias (app/helpers.php).
 *    2. Fijamos el nombre de la web.
 *    3. Definimos el permiso "admin" (autorización).
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * register() se ejecuta PRIMERO, antes de arrancar el resto.
     */
    public function register(): void
    {
        // require_once incluye un archivo PHP una sola vez. app_path() devuelve
        // la ruta de la carpeta "app". Así registrar_evento(), info_peticion(),
        // format_duration() y star_string() quedan disponibles en toda la web.
        require_once app_path('helpers.php');
    }

    /**
     * boot() se ejecuta cuando la aplicación ya está lista.
     */
    public function boot(): void
    {
        // Cambia el nombre de la aplicación en tiempo de ejecución. Lo usan la
        // barra de navegación, el título de la pestaña y las páginas de Breeze.
        config(['app.name' => 'MJA-FILMS']);

        // GATE = regla de autorización. Definimos el permiso llamado "admin":
        // devuelve true solo si el usuario tiene is_admin = true.
        // Se usa en tres sitios:
        //   - rutas:  ->middleware('can:admin')   (routes/web.php)
        //   - vistas: @can('admin') ... @endcan   (menú de la barra)
        //   - código: $user->can('admin')         (RatingController::destroy)
        Gate::define('admin', fn (User $user) => $user->is_admin);
    }
}
