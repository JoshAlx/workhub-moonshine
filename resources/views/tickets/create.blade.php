@extends('layout')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4 text-gray-800">Reportar Nuevo Problema</h2>
    
    <form action="{{ route('tickets.store') }}" method="POST">
        @csrf
        
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">¿Quién eres?</label>
            <select name="user_id" class="w-full border rounded px-3 py-2 bg-gray-50">
                @foreach($members as $member)
                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Asunto (Breve)</label>
            <input type="text" name="title" placeholder="Ej: Aire acondicionado gotea" class="w-full border rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Descripción Detallada</label>
            <textarea name="description" rows="4" placeholder="Describe qué pasó y dónde..." class="w-full border rounded px-3 py-2" required></textarea>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Prioridad</label>
            <select name="priority" class="w-full border rounded px-3 py-2">
                <option value="low">Baja (No urge)</option>
                <option value="medium" selected>Media (Molesto)</option>
                <option value="high">Alta (Impide trabajar)</option>
            </select>
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700">
            Enviar Reporte
        </button>
    </form>
</div>
@endsection