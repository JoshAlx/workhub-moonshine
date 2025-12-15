@extends('layout')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded shadow border-t-4 border-blue-500">
    <div class="mb-6 border-b pb-4">
        <h2 class="text-xl font-bold text-gray-800">Gestionar Ticket #{{ $ticket->id }}</h2>
        <p class="text-gray-600 mt-2 font-semibold">{{ $ticket->title }}</p>
        <p class="text-gray-500 text-sm mt-1">{{ $ticket->description }}</p>
    </div>
    
    <form action="{{ route('tickets.update', $ticket) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Estado del Ticket</label>
            <select name="status" class="w-full border rounded px-3 py-2">
                <option value="open" {{ $ticket->status == 'open' ? 'selected' : '' }}>Abierto (Sin resolver)</option>
                <option value="in_progress" {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>En Progreso (Trabajando)</option>
                <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>Resuelto (Cerrar)</option>
            </select>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">Asignar a Staff</label>
            <select name="assigned_to" class="w-full border rounded px-3 py-2">
                <option value="">-- Sin Asignar --</option>
                @foreach($staff as $person)
                    <option value="{{ $person->id }}" {{ $ticket->assigned_to == $person->id ? 'selected' : '' }}>
                        {{ $person->name }} ({{ ucfirst($person->role) }})
                    </option>
                @endforeach
            </select>
            <p class="text-xs text-gray-500 mt-1">Según Regla 5, los coordinadores toman tickets inicialmente.</p>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('tickets.index') }}" class="text-gray-600 hover:underline py-2">Cancelar</a>
            <button type="submit" class="bg-green-600 text-white font-bold py-2 px-6 rounded hover:bg-green-700">
                Actualizar Ticket
            </button>
        </div>
    </form>
</div>
@endsection