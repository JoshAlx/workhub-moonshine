@extends('layout')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Directorio de Miembros</h2>
    <a href="{{ route('members.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
        + Registrar Miembro
    </a>
</div>

<div class="bg-white shadow-md rounded my-6 overflow-x-auto">
    <table class="min-w-full w-full table-auto">
        <thead>
            <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                <th class="py-3 px-6 text-left">Nombre</th>
                <th class="py-3 px-6 text-left">Email / Teléfono</th>
                <th class="py-3 px-6 text-center">Plan Actual</th>
                <th class="py-3 px-6 text-center">Estado</th>
                <th class="py-3 px-6 text-center">Acciones</th>
            </tr>
        </thead>
        <tbody class="text-gray-600 text-sm font-light">
            @foreach($members as $member)
            <tr class="border-b border-gray-200 hover:bg-gray-100">
                <td class="py-3 px-6 text-left font-medium">{{ $member->name }}</td>
                <td class="py-3 px-6 text-left">
                    {{ $member->email }}<br>
                    <span class="text-xs text-gray-500">{{ $member->phone }}</span>
                </td>
                <td class="py-3 px-6 text-center">
                    @if($member->plan)
                        <span class="bg-blue-100 text-blue-800 py-1 px-3 rounded-full text-xs font-semibold">
                            {{ $member->plan->name }}
                        </span>
                    @else
                        <span class="text-gray-400 text-xs">Sin Plan</span>
                    @endif
                </td>
                <td class="py-3 px-6 text-center">
                    <span class="{{ $member->status === 'active' ? 'bg-green-200 text-green-600' : 'bg-yellow-200 text-yellow-600' }} py-1 px-3 rounded-full text-xs uppercase">
                        {{ $member->status }}
                    </span>
                </td>
                <td class="py-3 px-6 text-center">
                    <div class="flex item-center justify-center gap-4">
                        <a href="{{ route('members.edit', $member) }}" class="transform hover:text-blue-500 hover:scale-110" title="Editar">
                            <i class="fas fa-edit fa-lg"></i>
                        </a>
                        <form action="{{ route('members.destroy', $member) }}" method="POST" onsubmit="return confirm('¿Eliminar miembro?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="transform hover:text-red-500 hover:scale-110" title="Eliminar">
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