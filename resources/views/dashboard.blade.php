<x-site-layout title="Mis valoraciones">
    <h1 class="text-2xl font-bold mb-4">Mis valoraciones</h1>
    <div class="bg-white rounded-lg shadow divide-y">
        @forelse ($ratings as $rating)
            <div class="p-4 flex items-center justify-between gap-4">
                <div>
                    <a href="{{ route('movies.show', $rating->movie) }}" class="font-semibold text-indigo-600 hover:underline">{{ $rating->movie->title }}</a>
                    <span class="text-amber-500 ml-2">{{ str_repeat('★', $rating->score) }}</span>
                    @if ($rating->comment)<p class="text-gray-600 text-sm">{{ $rating->comment }}</p>@endif
                </div>
                <span class="text-xs text-gray-400 whitespace-nowrap">{{ $rating->updated_at->format('d/m/Y') }}</span>
            </div>
        @empty
            <p class="p-6 text-gray-500">Aún no has valorado ninguna película. <a href="{{ route('movies.index') }}" class="text-indigo-600 underline">Explora el catálogo</a>.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $ratings->links() }}</div>
</x-site-layout>
