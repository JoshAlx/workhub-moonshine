@extends('layout')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4 text-gray-800">Organizar Nuevo Evento</h2>

    <form action="{{ route('events.store') }}" method="POST">
        @csrf
        
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Título del Evento</label>
            <input type="text" name="title" class="w-full border rounded px-3 py-2" placeholder="Ej: Taller de Marketing Digital" required>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2">Inicio</label>
                <input type="datetime-local" name="start_time" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2">Fin</label>
                <input type="datetime-local" name="end_time" class="w-full border rounded px-3 py-2" required>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2">Ubicación</label>
                <input type="text" name="location" class="w-full border rounded px-3 py-2" placeholder="Ej: Sala de Juntas A">
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2">Cupo Máximo (Opcional)</label>
                <input type="number" name="capacity" class="w-full border rounded px-3 py-2" placeholder="Ej: 20">
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">Descripción</label>
            <textarea name="description" rows="4" class="w-full border rounded px-3 py-2" required></textarea>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('community.index') }}" class="text-gray-600 py-2 px-4 hover:underline">Cancelar</a>
            <button type="submit" class="bg-indigo-600 text-white font-bold py-2 px-6 rounded hover:bg-indigo-700">
                Crear Evento
            </button>
        </div>
    </form>
</div>
@endsection