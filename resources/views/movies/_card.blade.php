{{-- TARJETA DE PELÍCULA. El contenedor es un <div> y no un <a> porque un botón no puede ir dentro de un enlace.
     mja.js tiene una versión equivalente (cardNode) para las tarjetas de la búsqueda en vivo. --}}
<div class="relative bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden" data-slug="{{ $movie->slug }}">
    <a href="{{ route('movies.show', $movie) }}" class="flex flex-col">
        <div class="aspect-[2/3]" style="aspect-ratio:2/3;overflow:hidden">@include('movies._poster', ['movie' => $movie])</div>
        <div class="p-3">
            <h3 class="font-semibold leading-tight">{{ $movie->title }}</h3>
            <p class="text-sm text-gray-500">{{ $movie->release_year }} · {{ $movie->genres->pluck('name')->join(', ') }}</p>
            <p class="mt-1 text-sm">
                @if ($movie->ratings_count)
                    <span class="text-amber-500">★</span> {{ number_format($movie->avg_score, 1) }}
                    <span class="text-gray-400">({{ $movie->ratings_count }})</span>
                @else
                    <span class="text-gray-400">Sin valoraciones</span>
                @endif
            </p>
        </div>
    </a>
    {{-- Botón corazón: guarda los datos de la película en atributos data-* que el JavaScript lee
         (bindWatch) para añadirla a la lista "Quiero ver". --}}
    <button type="button" class="js-watch absolute top-2 right-2 bg-white rounded-full w-8 h-8 shadow text-lg leading-none"
            data-slug="{{ $movie->slug }}" data-title="{{ $movie->title }}" data-year="{{ $movie->release_year }}"
            data-url="{{ route('movies.show', $movie) }}" title="Añadir a mi lista">♡</button>
</div>
