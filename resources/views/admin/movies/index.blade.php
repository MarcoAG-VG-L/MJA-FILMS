<x-site-layout title="Administrar películas">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Administrar películas</h1>
        <a href="{{ route('admin.peliculas.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded">+ Nueva película</a>
    </div>
    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-sm text-gray-500">
                <tr><th class="p-3">Título</th><th class="p-3">Año</th><th class="p-3">Géneros</th><th class="p-3">Nota</th><th class="p-3"></th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($movies as $movie)
                    <tr>
                        <td class="p-3"><a class="text-indigo-600 hover:underline" href="{{ route('movies.show', $movie) }}">{{ $movie->title }}</a></td>
                        <td class="p-3">{{ $movie->release_year }}</td>
                        <td class="p-3 text-sm">{{ $movie->genres->pluck('name')->join(', ') }}</td>
                        <td class="p-3">{{ $movie->ratings_count ? number_format($movie->avg_score, 1).' ('.$movie->ratings_count.')' : '—' }}</td>
                        <td class="p-3 flex gap-3 justify-end">
                            <a href="{{ route('admin.peliculas.edit', $movie) }}" class="text-indigo-600 hover:underline">Editar</a>
                            <form method="POST" action="{{ route('admin.peliculas.destroy', $movie) }}" onsubmit="return confirm('¿Eliminar «{{ $movie->title }}»?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $movies->links() }}</div>
</x-site-layout>
