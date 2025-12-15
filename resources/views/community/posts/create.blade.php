@extends('layout')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4 text-gray-800">Publicar Nueva Noticia</h2>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf
        
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Título</label>
            <input type="text" name="title" class="w-full border rounded px-3 py-2" placeholder="Ej: Cierre por mantenimiento" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Contenido</label>
            <textarea name="content" rows="6" class="w-full border rounded px-3 py-2" placeholder="Escribe aquí el anuncio..." required></textarea>
        </div>

        <div class="mb-6">
            <label class="inline-flex items-center">
                <input type="checkbox" name="is_pinned" value="1" class="form-checkbox h-5 w-5 text-blue-600">
                <span class="ml-2 text-gray-700">Fijar al inicio del muro (Pin)</span>
            </label>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('community.index') }}" class="text-gray-600 py-2 px-4 hover:underline">Cancelar</a>
            <button type="submit" class="bg-blue-600 text-white font-bold py-2 px-6 rounded hover:bg-blue-700">
                Publicar Noticia
            </button>
        </div>
    </form>
</div>
@endsection