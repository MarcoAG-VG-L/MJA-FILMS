@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- TOKEN CSRF: Laravel exige este código secreto en cada petición POST/DELETE.
         El JavaScript (Utils.csrf) lo lee de aquí para enviarlo con fetch. --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' · ' : '' }}{{ config('app.name') }}</title>
    {{-- ESTILOS: Vite carga el CSS de Tailwind (hay que compilarlo con npm run build o npm run dev). --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- JAVASCRIPT PROPIO: public/js/mja.js. "defer" = se ejecuta cuando el HTML ya está cargado. --}}
    <script defer src="{{ asset('js/mja.js') }}"></script>
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col">
    <nav class="bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap items-center gap-4">
            <a href="{{ route('movies.index') }}" class="text-xl font-bold">🎬 {{ config('app.name') }}</a>
            <a href="{{ route('movies.index') }}" class="hover:text-amber-300">Catálogo</a>
            <a href="{{ route('stats') }}" class="hover:text-amber-300">Estadísticas</a>
            <div class="ml-auto flex flex-wrap items-center gap-4 text-sm">
                {{-- MENÚ SEGÚN EL USUARIO: @auth = ha iniciado sesión, @guest = invitado,
                     @can('admin') = tiene el permiso de administrador (Gate de AppServiceProvider). --}}
                @auth
                    <a href="{{ route('dashboard') }}" class="hover:text-amber-300">Mis valoraciones</a>
                    @can('admin')
                        <a href="{{ route('admin.peliculas.index') }}" class="hover:text-amber-300">Administrar</a>
                    @endcan
                    <a href="{{ route('profile.edit') }}" class="hover:text-amber-300">{{ auth()->user()->name }}</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="hover:text-amber-300">Salir</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-amber-300">Entrar</a>
                    <a href="{{ route('register') }}" class="hover:text-amber-300">Registrarse</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-7xl w-full mx-auto px-4 py-8 flex-1">
        {{-- AVISOS: aquí se muestran los mensajes del servidor (session status, errores de
             validación) y los que crea el JavaScript con flash(). --}}
        <div id="flash">
            @if (session('status'))
                <div class="mb-6 rounded bg-green-100 border border-green-300 text-green-800 px-4 py-3">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-6 rounded bg-red-100 border border-red-300 text-red-800 px-4 py-3">
                    <ul class="list-disc ml-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif
        </div>
        {{-- $slot = contenido de cada página que usa <x-site-layout>...</x-site-layout>. --}}
        {{ $slot }}
    </main>

    <footer class="text-center text-sm text-gray-500 py-4">{{ config('app.name') }} · Proyecto Laravel</footer>
</body>
</html>
