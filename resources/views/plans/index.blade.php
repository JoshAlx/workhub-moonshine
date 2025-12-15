@extends('layout')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Planes de Membresía</h2>
    <a href="{{ route('plans.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
        + Crear Nuevo Plan
    </a>
</div>

<div class="bg-white shadow-md rounded my-6 overflow-x-auto">
    <table class="min-w-full w-full table-auto">
        <thead>
            <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                <th class="py-3 px-6 text-left">Nombre</th>
                <th class="py-3 px-6 text-left">Precio</th>
                <th class="py-3 px-6 text-center">Créditos (Horas)</th>
                <th class="py-3 px-6 text-center">Estado</th>
                <th class="py-3 px-6 text-center">Acciones</th>
            </tr>
        </thead>
        <tbody class="text-gray-600 text-sm font-light">
            @foreach($plans as $plan)
            <tr class="border-b border-gray-200 hover:bg-gray-100">
                <td class="py-3 px-6 text-left whitespace-nowrap font-medium">{{ $plan->name }}</td>
                <td class="py-3 px-6 text-left">${{ number_format($plan->price, 2) }}</td>
                <td class="py-3 px-6 text-center">{{ $plan->meeting_room_credits }}</td>
                <td class="py-3 px-6 text-center">
                    <span class="{{ $plan->is_active ? 'bg-green-200 text-green-600' : 'bg-red-200 text-red-600' }} py-1 px-3 rounded-full text-xs">
                        {{ $plan->is_active ? 'Activo' : 'Inactivo' }}
                    </span>
                </td>
                <td class="py-3 px-6 text-center">
                    <div class="flex item-center justify-center gap-4">

                        <a href="{{ route('plans.edit', $plan) }}" class="transform hover:text-blue-500 hover:scale-110 transition duration-150 ease-in-out" title="Editar">
                            <i class="fas fa-edit fa-lg"></i>
                        </a>

                        <form action="{{ route('plans.destroy', $plan) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este plan?');">
                            @csrf 
                            @method('DELETE')
                            <button type="submit" class="transform hover:text-red-500 hover:scale-110 transition duration-150 ease-in-out" title="Eliminar">
                                <i class="fas fa-trash-alt fa-lg"></i>
                            </button>
                        </form>

                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

