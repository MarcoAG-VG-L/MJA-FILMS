<x-site-layout title="Nueva película">
    <h1 class="text-2xl font-bold mb-4">Nueva película</h1>
    <form method="POST" action="{{ route('admin.peliculas.store') }}">
        @csrf
        @include('admin.movies._form')
    </form>
</x-site-layout>
