<x-site-layout title="Editar película">
    <h1 class="text-2xl font-bold mb-4">Editar «{{ $movie->title }}»</h1>
    <form method="POST" action="{{ route('admin.peliculas.update', $movie) }}">
        @csrf @method('PUT')
        @include('admin.movies._form')
    </form>
</x-site-layout>
