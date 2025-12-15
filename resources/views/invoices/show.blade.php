@extends('layout')

@section('content')
<div class="max-w-2xl mx-auto bg-white shadow rounded p-8">
    <div class="flex justify-between border-b pb-4 mb-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Factura</h1>
            <p class="text-gray-500">#{{ str_pad($invoice->id, 5, '0', STR_PAD_LEFT) }}</p>
        </div>
        <div class="text-right">
            @if($invoice->status == 'paid')
                <h2 class="text-2xl font-bold text-green-600">PAGADO</h2>
                <p class="text-sm">{{ $invoice->paid_at->format('d/m/Y') }}</p>
            @elseif($invoice->status == 'overdue')
                <h2 class="text-2xl font-bold text-red-600">VENCIDO</h2>
            @else
                <h2 class="text-2xl font-bold text-yellow-600">PENDIENTE</h2>
            @endif
        </div>
    </div>

    <div class="mb-8">
        <h3 class="font-bold text-gray-700">Facturar a:</h3>
        <p>{{ $invoice->user->name }}</p>
        <p>{{ $invoice->user->email }}</p>
        <p class="text-sm text-gray-500">RUT/NIT: {{ $invoice->user->tax_id ?? 'N/A' }}</p>
    </div>

    <table class="w-full mb-8">
        <thead>
            <tr class="border-b-2 border-gray-300 text-left">
                <th class="py-2">Descripción</th>
                <th class="py-2 text-right">Precio</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $item)
            <tr class="border-b border-gray-200">
                <td class="py-2">{{ $item->description }}</td>
                <td class="py-2 text-right">${{ number_format($item->subtotal, 2) }}</td>
            </tr>
            @endforeach
            <tr>
                <td class="py-4 font-bold text-right">TOTAL</td>
                <td class="py-4 font-bold text-right text-xl">${{ number_format($invoice->total, 2) }}</td>
            </tr>
        </tbody>
    </table>

    @if($invoice->status !== 'paid')
        <div class="bg-gray-100 p-4 rounded text-center">
            <p class="mb-2 text-sm text-gray-600">Simulación de pago en caja (Admin/Coordinador)</p>
            <form action="{{ route('invoices.pay', $invoice) }}" method="POST">
                @csrf
                <button type="submit" class="bg-green-600 text-white font-bold py-2 px-6 rounded hover:bg-green-700 w-full">
                    Registrar Pago en Efectivo/Transferencia
                </button>
            </form>
        </div>
    @endif
</div>
@endsection