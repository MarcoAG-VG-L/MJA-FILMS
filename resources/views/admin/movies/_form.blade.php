@php($selected = old('genres', isset($movie) ? $movie->genres->pluck('id')->all() : []))
<div class="grid gap-4 bg-white rounded-lg shadow p-6 max-w-3xl">
    <label class="block">Título
        <input name="title" value="{{ old('title', $movie->title ?? '') }}" required class="w-full rounded border-gray-300">
    </label>
    <label class="block">Director
        <input name="director" value="{{ old('director', $movie->director ?? '') }}" required class="w-full rounded border-gray-300">
    </label>
    <div class="grid grid-cols-2 gap-4">
        <label class="block">Año
            <input type="number" name="release_year" value="{{ old('release_year', $movie->release_year ?? '') }}" required class="w-full rounded border-gray-300">
        </label>
        <label class="block">Duración (min)
            <input type="number" name="duration" value="{{ old('duration', $movie->duration ?? '') }}" required class="w-full rounded border-gray-300">
        </label>
    </div>
    <label class="block">Sinopsis
        <textarea name="synopsis" rows="5" required class="w-full rounded border-gray-300">{{ old('synopsis', $movie->synopsis ?? '') }}</textarea>
    </label>
    <label class="block">URL del cartel (opcional)
        <input type="url" name="poster_url" value="{{ old('poster_url', $movie->poster_url ?? '') }}" class="w-full rounded border-gray-300">
    </label>
    <label class="block">URL del tráiler (opcional)
        <input type="url" name="trailer_url" value="{{ old('trailer_url', $movie->trailer_url ?? '') }}" class="w-full rounded border-gray-300">
    </label>
    <fieldset>
        <legend class="mb-1">Géneros</legend>
        <div class="flex flex-wrap gap-4">
            @foreach ($genres as $genre)
                <label class="flex items-center gap-1">
                    <input type="checkbox" name="genres[]" value="{{ $genre->id }}" @checked(in_array($genre->id, $selected))> {{ $genre->name }}
                </label>
            @endforeach
        </div>
    </fieldset>
    <div class="flex gap-3">
        <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded">Guardar</button>
        <a href="{{ route('admin.peliculas.index') }}" class="px-5 py-2 text-gray-600">Cancelar</a>
    </div>
</div>
