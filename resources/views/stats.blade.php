<x-site-layout title="Estadísticas">
    <h1 class="text-2xl font-bold mb-4">Estadísticas del catálogo</h1>

    <div class="bg-white rounded-lg shadow overflow-x-auto mb-8">
        <table class="w-full text-left">
            {{-- MATRIZ: $matrix es un array de arrays. La fila 0 es la cabecera (<thead>) y las demás son datos.
                 $i = número de fila, $row = array con las columnas de esa fila. --}}
            @foreach ($matrix as $i => $row)
                @if ($i === 0)
                    <thead class="bg-gray-50 text-sm text-gray-500"><tr>
                        @foreach ($row as $cell)<th class="p-3">{{ $cell }}</th>@endforeach
                    </tr></thead><tbody class="divide-y">
                @else
                    <tr>@foreach ($row as $cell)<td class="p-3">{{ $cell }}</td>@endforeach</tr>
                @endif
            @endforeach
            </tbody>
        </table>
    </div>

    <h2 class="text-xl font-semibold mb-3">Las 5 mejor valoradas</h2>
    <ol class="bg-white rounded-lg shadow divide-y">
        @forelse ($top as $movie)
            <li class="p-3 flex justify-between">
                <a href="{{ route('movies.show', $movie) }}" class="text-indigo-600 hover:underline">{{ $movie->title }}</a>
                <span>★ {{ number_format($movie->avg_score, 2) }} ({{ $movie->ratings_count }})</span>
            </li>
        @empty
            <li class="p-3 text-gray-500">Todavía no hay valoraciones.</li>
        @endforelse
    </ol>
</x-site-layout>
