@if ($movie->poster_url)
    <img src="{{ $movie->poster_url }}" alt="Cartel de {{ $movie->title }}" class="w-full h-full object-cover" style="width:100%;height:100%;object-fit:cover;display:block" loading="lazy">
@else
    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-700 to-purple-900 text-white text-5xl font-bold">
        {{ mb_strtoupper(mb_substr($movie->title, 0, 1)) }}
    </div>
@endif
