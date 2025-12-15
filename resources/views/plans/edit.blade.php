@extends('layout')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Editar Plan: {{ $plan->name }}</h2>
    
    <form action="{{ route('plans.update', $plan) }}" method="POST">
        @csrf
        @method('PUT') <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Nombre del Plan</label>
            <input type="text" name="name" value="{{ old('name', $plan->name) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Precio Mensual</label>
            <input type="number" step="0.01" name="price" value="{{ old('price', $plan->price) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Créditos Sala Reuniones (Horas)</label>
            <input type="number" name="meeting_room_credits" value="{{ old('meeting_room_credits', $plan->meeting_room_credits) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Descripción / Beneficios</label>
            <textarea name="description" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('description', $plan->description) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="inline-flex items-center">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ $plan->is_active ? 'checked' : '' }} class="form-checkbox h-5 w-5 text-blue-600">
                <span class="ml-2 text-gray-700">Plan Activo</span>
            </label>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('plans.index') }}" class="text-gray-600 font-bold py-2 px-4 rounded hover:bg-gray-100">Cancelar</a>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Actualizar Plan
            </button>
        </div>
    </form>
</div>
@endsection