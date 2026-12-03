# MJA-FILMS — Búsqueda y valoración de películas (Laravel)

Este paquete contiene **solo los archivos propios del proyecto** (modelos, migraciones,
controladores, rutas, vistas, seeders y tests). Se aplican sobre una instalación limpia
de Laravel + Breeze.

## Requisitos
PHP 8.2+, Composer, Node 18+ y npm.

## Instalación
```bash
composer create-project laravel/laravel mja-films
cd mja-films

# Autenticación (login, registro, perfil)
composer require laravel/breeze --dev
php artisan breeze:install blade        # elige las opciones por defecto

# Copia los archivos de este paquete sobre el proyecto
# (sobrescribe routes/web.php, User.php, AppServiceProvider.php, DatabaseSeeder.php y dashboard.blade.php)
cp -r /ruta/al/paquete/mja-films-overlay/* .

php artisan migrate --seed
npm install && npm run dev              # en una terminal
php artisan serve                       # en otra
```
Abre http://127.0.0.1:8000

## Usuarios de prueba (contraseña: `password`)
- Administrador: `admin@example.com`
- Usuarios: `ana@example.com`, `luis@example.com`, `marta@example.com`...

## Tests
```bash
php artisan test
```

## Opcional
En `.env` pon `APP_NAME=MJA-FILMS`, `APP_LOCALE=es` y `APP_FAKER_LOCALE=es_ES`.
