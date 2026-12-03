<x-site-layout title="Catálogo de películas">
    <form method="GET" action="{{ route('movies.index') }}" class="grid gap-3 md:grid-cols-6 bg-white p-4 rounded-lg shadow mb-6">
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

    @if ($movies->isEmpty())
        <p class="text-center text-gray-500 py-12">No se han encontrado películas con esos criterios.</p>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach ($movies as $movie)
                @include('movies._card', ['movie' => $movie])
            @endforeach
        </div>
        <div class="mt-8">{{ $movies->links() }}</div>
    @endif
</x-site-layout>
