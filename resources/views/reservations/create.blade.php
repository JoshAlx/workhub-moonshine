@extends('layout')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Nueva Reserva de Espacio</h2>

    @if($errors->has('credits'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <strong>¡Atención!</strong> {{ $errors->first('credits') }}
        </div>
    @endif
    
    @if($errors->has('workspace_id'))
        <div class="bg-orange-100 border border-orange-400 text-orange-700 px-4 py-3 rounded mb-4">
            {{ $errors->first('workspace_id') }}
        </div>
    @endif

    <form action="{{ route('reservations.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Miembro</label>
            <select name="user_id" class="w-full border rounded px-3 py-2">
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }} (Plan: {{ $user->plan->name ?? 'Sin Plan' }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Espacio / Sala</label>
            <select name="workspace_id" class="w-full border rounded px-3 py-2">
                @foreach($workspaces as $space)
                    <option value="{{ $space->id }}">{{ $space->name }} (Cap: {{ $space->capacity }})</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2">Inicio</label>
                <input type="datetime-local" name="start_time" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2">Fin</label>
                <input type="datetime-local" name="end_time" class="w-full border rounded px-3 py-2" required>
            </div>
        </div>

        <button type="submit" class="bg-indigo-600 hover:bg-indigo-800 text-white font-bold py-2 px-4 rounded w-full">
            Confirmar Reserva
        </button>
    </form>
</div>
@endsection