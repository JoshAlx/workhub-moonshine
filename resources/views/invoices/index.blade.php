@extends('layout')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Gestión de Facturación</h2>
    <form action="#" method="POST" onsubmit="alert('Para probar esto, ejecuta en terminal: php artisan billing:generate-monthly'); return false;">
        <button class="bg-gray-700 text-white px-4 py-2 rounded text-sm">
            <i class="fas fa-sync"></i> Simular Ciclo Mensual
        </button>
    </form>
</div>

<div class="bg-white shadow rounded overflow-hidden">
    <table class="min-w-full leading-normal">
        <thead>
            <tr class="bg-gray-100 text-gray-600 uppercase text-sm">
                <th class="px-5 py-3 text-left">Folio</th>
                <th class="px-5 py-3 text-left">Miembro</th>
                <th class="px-5 py-3 text-left">Total</th>
                <th class="px-5 py-3 text-left">Vencimiento</th>
                <th class="px-5 py-3 text-center">Estado</th>
                <th class="px-5 py-3 text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoices as $invoice)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-5 py-4 font-bold">#{{ str_pad($invoice->id, 5, '0', STR_PAD_LEFT) }}</td>
                <td class="px-5 py-4">{{ $invoice->user->name }}</td>
                <td class="px-5 py-4">${{ number_format($invoice->total, 2) }}</td>
                <td class="px-5 py-4 {{ $invoice->due_date < now() && $invoice->status != 'paid' ? 'text-red-600 font-bold' : '' }}">
                    {{ $invoice->due_date->format('d/m/Y') }}
                </td>
                <td class="px-5 py-4 text-center">
                    @if($invoice->status == 'paid')
                        <span class="bg-green-200 text-green-800 py-1 px-3 rounded-full text-xs">Pagado</span>
                    @elseif($invoice->status == 'overdue')
                        <span class="bg-red-200 text-red-800 py-1 px-3 rounded-full text-xs">Vencido</span>
                    @else
                        <span class="bg-yellow-200 text-yellow-800 py-1 px-3 rounded-full text-xs">Pendiente</span>
                    @endif
                </td>
                <td class="px-5 py-4 text-center">
                    <a href="{{ route('invoices.show', $invoice) }}" class="text-blue-600 hover:underline text-sm">Ver Detalles</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection