@extends('layout')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Mesa de Ayuda (Tickets)</h2>
    <a href="{{ route('tickets.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Reportar Incidencia
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-red-100 p-4 rounded border-l-4 border-red-500">
        <span class="block text-red-600 font-bold">Abiertos</span>
        <span class="text-2xl">{{ $tickets->where('status', 'open')->count() }}</span>
    </div>
    <div class="bg-yellow-100 p-4 rounded border-l-4 border-yellow-500">
        <span class="block text-yellow-600 font-bold">En Progreso</span>
        <span class="text-2xl">{{ $tickets->where('status', 'in_progress')->count() }}</span>
    </div>
    <div class="bg-green-100 p-4 rounded border-l-4 border-green-500">
        <span class="block text-green-600 font-bold">Resueltos</span>
        <span class="text-2xl">{{ $tickets->where('status', 'resolved')->count() }}</span>
    </div>
</div>

<div class="bg-white shadow rounded overflow-hidden">
    <table class="min-w-full leading-normal">
        <thead>
            <tr class="bg-gray-50 text-gray-600 text-xs uppercase">
                <th class="px-5 py-3 text-left">Prioridad</th>
                <th class="px-5 py-3 text-left">Asunto</th>
                <th class="px-5 py-3 text-left">Reportado Por</th>
                <th class="px-5 py-3 text-left">Asignado A</th>
                <th class="px-5 py-3 text-center">Estado</th>
                <th class="px-5 py-3 text-center">Acción</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tickets as $ticket)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-5 py-4">
                    @if($ticket->priority == 'high')
                        <span class="text-xs font-bold text-red-600 bg-red-100 px-2 py-1 rounded">ALTA</span>
                    @elseif($ticket->priority == 'medium')
                        <span class="text-xs font-bold text-orange-600 bg-orange-100 px-2 py-1 rounded">MEDIA</span>
                    @else
                        <span class="text-xs font-bold text-gray-600 bg-gray-100 px-2 py-1 rounded">BAJA</span>
                    @endif
                </td>
                <td class="px-5 py-4">
                    <p class="font-semibold text-gray-800">{{ $ticket->title }}</p>
                    <p class="text-xs text-gray-500">{{ Str::limit($ticket->description, 40) }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $ticket->created_at->diffForHumans() }}</p>
                </td>
                <td class="px-5 py-4 text-sm">{{ $ticket->reporter->name }}</td>
                <td class="px-5 py-4 text-sm">
                    @if($ticket->assignee)
                        <div class="flex items-center">
                            <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                            {{ $ticket->assignee->name }}
                        </div>
                    @else
                        <span class="text-gray-400 italic">Sin asignar</span>
                    @endif
                </td>
                <td class="px-5 py-4 text-center">
                    @if($ticket->status == 'open')
                        <span class="px-3 py-1 rounded-full text-xs bg-red-200 text-red-800">Abierto</span>
                    @elseif($ticket->status == 'in_progress')
                        <span class="px-3 py-1 rounded-full text-xs bg-yellow-200 text-yellow-800">En Progreso</span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs bg-green-200 text-green-800">Resuelto</span>
                    @endif
                </td>
                <td class="px-5 py-4 text-center">
                    <a href="{{ route('tickets.edit', $ticket) }}" class="text-blue-600 hover:text-blue-900 text-sm font-semibold">Gestionar</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection