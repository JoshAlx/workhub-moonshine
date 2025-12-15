@extends('layout')

@section('content')
<h2 class="text-2xl font-bold mb-6">Calendario de Reservas</h2>
<a href="{{ route('reservations.create') }}" class="bg-indigo-500 text-white px-4 py-2 rounded hover:bg-indigo-700">Nueva Reserva</a>

<div class="mt-6 bg-white shadow rounded overflow-hidden">
    <table class="min-w-full leading-normal">
        <thead>
            <tr class="bg-gray-100 text-gray-600 uppercase text-sm">
                <th class="px-5 py-3 border-b-2 text-left">Sala</th>
                <th class="px-5 py-3 border-b-2 text-left">Miembro</th>
                <th class="px-5 py-3 border-b-2 text-left">Horario</th>
                <th class="px-5 py-3 border-b-2 text-left">Duración</th>
                <th class="px-5 py-3 border-b-2 text-center">Acción</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reservations as $res)
            <tr>
                <td class="px-5 py-5 border-b">{{ $res->workspace->name }}</td>
                <td class="px-5 py-5 border-b">{{ $res->user->name }}</td>
                <td class="px-5 py-5 border-b">
                    {{ $res->start_time->format('d/m H:i') }} <br> 
                    a {{ $res->end_time->format('H:i') }}
                </td>
                <td class="px-5 py-5 border-b font-bold">
                    {{ $res->start_time->diffInHours($res->end_time) }} hrs
                </td>
                <td class="px-5 py-5 border-b text-center">
                    <form action="{{ route('reservations.destroy', $res) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:text-red-900"><i class="fas fa-times-circle"></i> Cancelar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection