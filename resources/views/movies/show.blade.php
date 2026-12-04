<x-site-layout :title="$movie->title">
    <div class="mb-4">
        <button type="button" id="btn-back" data-home="{{ route('movies.index') }}" class="text-sm text-indigo-600 hover:underline">← Volver</button>
    </div>

    <div class="bg-white rounded-lg shadow p-6 grid md:grid-cols-[260px_1fr] gap-6">
        <div class="aspect-[2/3] rounded overflow-hidden" style="aspect-ratio:2/3;overflow:hidden;max-width:260px">@include('movies._poster', ['movie' => $movie])</div>
        <div>
            <h1 class="text-3xl font-bold">{{ $movie->title }} <span class="text-gray-400 font-normal">({{ $movie->release_year }})</span></h1>
            <p class="text-gray-500 mt-1">Dirigida por {{ $movie->director }} · {{ format_duration($movie->duration) }}</p>
            <div class="flex flex-wrap gap-2 mt-3">
                @foreach ($movie->genres as $genre)
                    <a href="{{ route('movies.index', ['genre' => $genre->slug]) }}"
                       class="text-xs bg-indigo-100 text-indigo-700 px-2 py-1 rounded-full">{{ $genre->name }}</a>
                @endforeach
            </div>
            <p class="mt-4 text-lg">
                <span class="text-amber-500 text-2xl">★</span>
                <strong id="avg">{{ $stats->count() ? number_format($stats->average(), 1) : '—' }}</strong>/5
                <span class="text-gray-400 text-sm">(<span id="count">{{ $stats->count() }}</span> valoraciones)
                    <span id="label">{{ $stats->count() ? '· '.$stats->label() : '' }}</span></span>
            </p>
            <div id="distribution" class="mt-3 max-w-sm space-y-1" data-values='@json(array_values($stats->distribution()))'></div>
            <p class="mt-4 leading-relaxed">{{ $movie->synopsis }}</p>
            @if ($movie->trailer_url)
                <a href="{{ $movie->trailer_url }}" data-popup target="_blank" rel="noopener" class="inline-block mt-4 text-indigo-600 hover:underline">▶ Ver tráiler</a>
            @endif
        </div>
    </div>

    <section class="mt-8 grid md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow p-6 h-fit">
            <h2 class="text-xl font-semibold mb-3">{{ $userRating ? 'Tu valoración' : 'Valora esta película' }}</h2>
            @auth
                <form id="rating-form" method="POST" action="{{ route('ratings.store', $movie) }}" class="space-y-3">
                    @csrf
                    <input type="hidden" name="score" id="score-input" value="{{ old('score', $userRating?->score) }}">
                    <div id="star-picker" class="flex gap-1" aria-label="Puntuación"></div>
                    <p id="star-label" class="text-sm text-gray-500">Elige una puntuación</p>
                    <noscript>
                        <select name="score" class="rounded border-gray-300">
                            @foreach (range(1, 5) as $n)<option value="{{ $n }}">{{ $n }}★</option>@endforeach
                        </select>
                    </noscript>
                    <textarea name="comment" rows="4" maxlength="1000" placeholder="Escribe tu opinión (opcional)"
                              class="w-full rounded border-gray-300">{{ old('comment', $userRating?->comment) }}</textarea>
                    <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded">Guardar valoración</button>
                </form>
            @else
                <p class="text-gray-600"><a href="{{ route('login') }}" class="text-indigo-600 underline">Inicia sesión</a> para valorar esta película.</p>
            @endauth
        </div>

        <div class="md:col-span-2 bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-3">Opiniones</h2>
            <div id="ratings-list">
                @forelse ($ratings as $rating)
                    <article class="border-b last:border-0 py-3" data-rating-id="{{ $rating->id }}">
                        <div class="flex items-center justify-between">
                            <p><strong>{{ $rating->user->name }}</strong>
                                <span class="text-amber-500">{{ str_repeat('★', $rating->score) }}</span><span class="text-gray-300">{{ str_repeat('★', 5 - $rating->score) }}</span>
                            </p>
                            <span class="text-xs text-gray-400">{{ $rating->created_at->diffForHumans() }}</span>
                        </div>
                        @if ($rating->comment)<p class="mt-1 text-gray-700">{{ $rating->comment }}</p>@endif
                        @auth
                            @if (auth()->id() === $rating->user_id || auth()->user()->can('admin'))
                                <form method="POST" action="{{ route('ratings.destroy', $rating) }}" class="js-delete">
                                    @csrf @method('DELETE')
                                    <button class="text-xs text-red-600 hover:underline mt-1">Eliminar</button>
                                </form>
                            @endif
                        @endauth
                    </article>
                @empty
                    <p id="no-ratings" class="text-gray-500">Sé el primero en opinar.</p>
                @endforelse
            </div>
            <div class="mt-4">{{ $ratings->links() }}</div>
        </div>
    </section>
</x-site-layout>
