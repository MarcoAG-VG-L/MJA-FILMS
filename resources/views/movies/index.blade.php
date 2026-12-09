<x-site-layout title="Catálogo de películas">
    {{-- BUSCADOR. method="GET": los filtros viajan en la URL (?q=matrix&year=1999).
         data-search-url: dirección del JSON que usa el JavaScript para la búsqueda en vivo.
         request('q') recupera el valor enviado para que el campo no se vacíe al buscar. --}}
    <form id="search-form" method="GET" action="{{ route('movies.index') }}" data-search-url="{{ route('movies.search') }}"
          class="grid gap-3 md:grid-cols-6 bg-white p-4 rounded-lg shadow mb-6">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Título, director o sinopsis…"
               class="md:col-span-2 rounded border-gray-300">
        <select name="genre" class="rounded border-gray-300">
            <option value="">Todos los géneros</option>
            @foreach ($genres as $genre)
                <option value="{{ $genre->slug }}" @selected(request('genre') === $genre->slug)>{{ $genre->name }}</option>
            @endforeach
        </select>
        <input type="number" name="year" value="{{ request('year') }}" placeholder="Año" min="1888" max="2100"
               class="rounded border-gray-300">
        <select name="min_score" class="rounded border-gray-300">
            <option value="">Cualquier nota</option>
            @foreach ([4, 3, 2] as $s)
                <option value="{{ $s }}" @selected((string) request('min_score') === (string) $s)>{{ $s }}★ o más</option>
            @endforeach
        </select>
        <select name="sort" class="rounded border-gray-300">
            @foreach (['recent' => 'Más recientes', 'rating' => 'Mejor valoradas', 'popular' => 'Más valoradas', 'title' => 'Título A-Z'] as $k => $label)
                <option value="{{ $k }}" @selected(request('sort', 'recent') === $k)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="md:col-span-6 md:justify-self-end bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded">Buscar</button>
    </form>
    {{-- Línea de estado: el JavaScript escribe aquí "N películas encontradas". --}}
    <p id="search-status" class="text-sm text-gray-500 mb-3" aria-live="polite"></p>

    <div class="grid lg:grid-cols-4 gap-6">
        <section class="lg:col-span-3">
            {{-- CUADRÍCULA DE TARJETAS. Adaptable: 2 columnas en móvil, 3 en pantallas pequeñas y 4 en grandes
                 (prefijos sm: y xl: de Tailwind). El JavaScript reemplaza su contenido en la búsqueda en vivo. --}}
            <div id="grid" class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach ($movies as $movie)
                    @include('movies._card', ['movie' => $movie])
                @endforeach
            </div>
            @if ($movies->isEmpty())
                <p class="text-center text-gray-500 py-12">No se han encontrado películas con esos criterios.</p>
            @endif
            {{-- Paginación del servidor (se oculta cuando la búsqueda en vivo muestra resultados). --}}
            <div id="pagination" class="mt-8">{{ $movies->links() }}</div>
        </section>

        {{-- PANEL LATERAL: lista "Quiero ver" (la dibuja el JavaScript desde localStorage) y datos de la sesión. --}}
        <aside class="space-y-4">
            <div class="bg-white rounded-lg shadow p-4">
                <h2 class="font-semibold mb-2">Mi lista «Quiero ver» (<span id="watchlist-count">0</span>)</h2>
                <p id="watchlist-empty" class="text-sm text-gray-500">Pulsa el corazón de una película para guardarla aquí.</p>
                <ul id="watchlist" class="space-y-1 text-sm"></ul>
                <button type="button" id="watchlist-clear" hidden class="mt-2 text-xs text-red-600 hover:underline">Vaciar lista</button>
            </div>

            {{-- DATOS DE LA SESIÓN (variable $panel que prepara MovieController::index):
                 visitas y últimas búsquedas vienen de la SESIÓN de Laravel; el bloque "Petición" muestra variables
                 globales/superglobales de PHP ($_SERVER, $_GET, $_POST, $GLOBALS). --}}
            <details class="bg-white rounded-lg shadow p-4 text-sm">
                <summary class="font-semibold cursor-pointer">Datos de tu sesión</summary>
                <p class="mt-2">Visitas al catálogo en esta sesión: <strong>{{ $panel['visitas'] }}</strong></p>
                <p class="mt-2 font-medium">Últimas búsquedas:</p>
                @forelse ($panel['busquedas'] as $b)
                    <a href="{{ route('movies.index', $b['params']) }}" class="block text-indigo-600 hover:underline">
                        {{ $b['hora'] }} · {{ collect($b['params'])->map(fn ($v, $k) => "$k=$v")->join(', ') }}
                    </a>
                @empty
                    <p class="text-gray-500">Todavía no has buscado nada.</p>
                @endforelse
                <p class="mt-3 font-medium">Petición (variables globales de PHP):</p>
                <ul class="text-gray-600">
                    <li>Método: {{ $panel['peticion']['metodo'] }}</li>
                    <li>Parámetros GET: {{ $panel['peticion']['parametros_get'] }}</li>
                    <li>Parámetros POST: {{ $panel['peticion']['parametros_post'] }}</li>
                    <li>IP: {{ $panel['peticion']['ip'] }}</li>
                    <li>Navegador: {{ $panel['peticion']['navegador'] }}</li>
                    {{-- Eventos anotados con registrar_evento() en la variable global $mja_eventos. --}}
                    @foreach ($panel['eventos'] as $evento)<li>{{ $evento }}</li>@endforeach
                </ul>
            </details>
        </aside>
    </div>
</x-site-layout>
