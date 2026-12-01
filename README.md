# MJA FILMS — Laravel sin base de datos

Conversión del proyecto original a Laravel 12 (PHP 8.2 o superior compatible). No se ha modificado el CSS: es exactamente el archivo original. Las tres páginas conservan su estructura visual, clases, textos, pósteres y animaciones. Se han sustituido los enlaces y formularios HTML por rutas y vistas Blade. JavaScript se utiliza para las interacciones del navegador y para llamar a Laravel; no decide las credenciales ni filtra el catálogo.

## 1. Requisitos

- PHP 8.2, 8.3, 8.4 o 8.5 con las extensiones requeridas por Laravel (entre ellas `mbstring`, `openssl`, `curl`, `dom`, `xml`, `fileinfo`, `ctype`, `PDO` y `tokenizer`). PDO es un requisito del framework, pero no se configura ni se usa ninguna base de datos.
- Composer 2: https://getcomposer.org/download/
- Internet durante la primera instalación de dependencias. Las fuentes y la imagen del fondo de login conservan sus URL externas originales.

Comprueba en la terminal que PHP y Composer están disponibles:

```sh
php -v
composer --version
```

## 2. Instalar y arrancar

Descomprime el ZIP y abre la carpeta `mja-films-laravel` en Visual Studio Code. Abre Terminal > Nueva terminal, situada en esa carpeta (donde está `artisan`). Ejecuta, uno a uno:

```sh
php -r "if (!file_exists('.env')) copy('.env.example', '.env');"
composer install
php artisan key:generate
php artisan serve
```

El primer comando funciona tanto en Windows como en macOS y Linux. No sobrescribe un `.env` existente. Genera la clave de aplicación una sola vez en una instalación nueva. Si más adelante solo quieres volver a abrir el proyecto, basta con `php artisan serve`.

Abre http://127.0.0.1:8000 en el navegador (o la dirección que indique Artisan). No abras directamente las vistas Blade ni utilices Live Server. Deja abierta la terminal; para detener el servidor, pulsa Ctrl+C.

No hay que iniciar MySQL, crear SQLite, ejecutar migraciones, instalar npm ni compilar Vite. El ZIP no incluye la carpeta `vendor`; Composer la descarga.

## 3. Probar el proyecto

Usuario de demostración: `admin`  
Contraseña de demostración: `1234`

1. Abre `/` sin iniciar sesión: Laravel debe redirigirte a `/login`.
2. Prueba una contraseña incorrecta y comprueba el mensaje de error.
3. Entra con los datos anteriores. Comprueba el carrusel, las categorías y las tarjetas.
4. Ve a Explorar y busca `orbita` (sin tilde); debe aparecer Órbita. Prueba también el filtro de comedia (2 películas), el filtro de películas anteriores a 2000 (1 película) y la ordenación por valoración.
5. Pulsa + en una tarjeta y comprueba que aparece en Mi lista. Recarga la página: debe mantenerse. Cierra sesión, vuelve a entrar y verifica que sigue ahí. Quítala y comprueba que desaparece.
6. Abre una ficha y ciérrala; prueba también el botón de cerrar sesión. Una vez fuera, no podrás abrir `/explorar` sin autenticarte.
7. Si quieres comprobar Recordarme, inicia sesión con la casilla marcada y vuelve a abrir el navegador sin pulsar Cerrar sesión. Cerrar sesión invalida el acceso recordado.

El botón «Ver ahora» mantiene el comportamiento del original: no reproduce vídeo, porque no se entregaron archivos de películas ni fuentes de reproducción.

## 4. Estructura

```text
mja-films-laravel/
├── app/
│   ├── Auth/AdminUserProvider.php
│   ├── Http/Controllers/
│   │   ├── AuthController.php
│   │   ├── CatalogoController.php
│   │   └── MiListaController.php
│   ├── Providers/AppServiceProvider.php
│   └── Services/
│       ├── Catalogo.php
│       └── MiLista.php
├── bootstrap/
├── config/
│   ├── auth.php
│   ├── catalogo.php
│   ├── database.php (sin conexion)
│   └── mja.php
├── public/assets/
│   ├── scripts/
│   └── styles/app.css
├── resources/views/
│   ├── login.blade.php
│   ├── inicio.blade.php
│   └── explorar.blade.php
├── routes/web.php
├── storage/
├── tests/comprobar.php
├── .env.example
├── artisan
└── composer.json
```

- Catálogo: `config/catalogo.php` contiene las 12 películas y los 6 géneros originales, con los mismos valores.
- Autenticación: Laravel Auth usa un proveedor propio sin base de datos. El hash de contraseña se configura en `config/mja.php` o en `.env`; el token de Recordarme usa la caché de archivos. Las sesiones se guardan en `storage/framework/sessions`.
- Mi lista: se crea un JSON privado por usuario dentro de `storage/app/private/` al guardar un favorito. El archivo queda fuera de `public`, y se actualiza con bloqueo de archivo. No se usa localStorage ni sessionStorage.
- Las rutas `/api/...` se definen en `routes/web.php` deliberadamente para compartir la sesión de Laravel y la protección CSRF. Todas están protegidas por `auth`.
- Caché: archivos. Cola: ejecución síncrona. No se han incluido migraciones ni conexiones activas de bases de datos.
- Las credenciales visibles son exclusivamente para pruebas locales. Si se publica el proyecto, cambia las credenciales y retira la pista de demostración; establece también `APP_DEBUG=false` y utiliza HTTPS. Se conserva la pista original por petición de no modificar el diseño ni los textos.

## 5. Comprobaciones y problemas frecuentes

```sh
php tests/comprobar.php
php artisan route:list
```

La primera orden comprueba 22 condiciones del catálogo y los favoritos (sin dependencias externas); la segunda, una vez instalado Laravel, enumera las rutas.

- Si `php` o `composer` no se reconocen, instala las herramientas y añádelas al PATH; vuelve a abrir VS Code.
- Si Composer informa de una extensión `ext-...` que falta, habilítala en el `php.ini` que indica `php --ini`; no uses `--ignore-platform-reqs`.
- Si falta `vendor/autoload.php`, ejecuta `composer install`.
- Si falta la clave de aplicación, crea `.env` y ejecuta `php artisan key:generate`.
- Si hay un error de permisos, revisa que `bootstrap/cache` y `storage` sean escribibles.
- Si el puerto 8000 está ocupado, usa `php artisan serve --port=8001` y abre la URL indicada.
- Si cambias la configuración, `php artisan optimize:clear` limpia las cachés. No borres el JSON de `storage/app/private` si quieres conservar los favoritos.

Validaciones realizadas durante la conversión: CSS idéntico byte a byte; datos del catálogo idénticos a los originales; sintaxis PHP y JavaScript revisada; 22 pruebas de servicios superadas. No se pudo instalar Composer ni las dependencias del framework en el entorno de creación (sin acceso a los repositorios), por lo que queda pendiente la prueba de integración con Laravel ejecutándose en tu equipo.

Documentación de referencia: https://laravel.com/docs/12.x/installation
