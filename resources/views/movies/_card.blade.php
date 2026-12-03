<a href="{{ route('movies.show', $movie) }}" class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden flex flex-col">
    <div class="aspect-[2/3]">@include('movies._poster', ['movie' => $movie])</div>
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
