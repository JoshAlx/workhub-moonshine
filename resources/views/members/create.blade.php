@extends('layout')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded shadow">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Registrar Nuevo Miembro</h2>

    <form action="{{ route('members.store') }}" method="POST">
        @csrf
        
        <h3 class="text-lg font-semibold text-gray-600 mb-4 border-b pb-2">Información Personal</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Nombre Completo</label>
                <input type="text" name="name" class="shadow border rounded w-full py-2 px-3 text-gray-700" required>
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input type="email" name="email" class="shadow border rounded w-full py-2 px-3 text-gray-700" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Teléfono</label>
            <input type="text" name="phone" class="shadow border rounded w-full py-2 px-3 text-gray-700">
        </div>

        <h3 class="text-lg font-semibold text-gray-600 mb-4 border-b pb-2 mt-6">Plan y Facturación</h3>
        
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Asignar Plan de Membresía</label>
            <div class="relative">
                <select name="current_plan_id" class="block appearance-none w-full bg-white border border-gray-400 hover:border-gray-500 px-4 py-2 pr-8 rounded shadow leading-tight focus:outline-none focus:shadow-outline" required>
                    <option value="">-- Selecciona un Plan --</option>
                    @foreach($plans as $plan)
                        <option value="{{ $plan->id }}">
                            {{ $plan->name }} - ${{ number_format($plan->price, 2) }}/mes
                        </option>
                    @endforeach
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-1">El usuario tendrá acceso a los créditos de reserva de este plan.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Dirección Fiscal</label>
                <input type="text" name="address" class="shadow border rounded w-full py-2 px-3 text-gray-700">
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">ID Fiscal (RUT/NIT)</label>
                <input type="text" name="tax_id" class="shadow border rounded w-full py-2 px-3 text-gray-700">
            </div>
        </div>

        <div class="flex items-center justify-end">
            <button type="submit" class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 px-6 rounded focus:outline-none focus:shadow-outline transition duration-150">
                Registrar Miembro
            </button>
        </div>
    </form>
</div>
@endsection