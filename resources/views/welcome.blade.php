@extends('layout')

@section('content')
<div class="text-center py-10">
    <h1 class="text-4xl font-bold text-gray-800 mb-2">Bienvenido a WorkHub</h1>
    <p class="text-gray-600 text-lg">Plataforma de Gestión de Espacios de Co-working</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">

    <a href="{{ route('plans.index') }}" class="block p-6 bg-white border border-gray-200 rounded-lg shadow hover:bg-gray-50 transition transform hover:-translate-y-1">
        <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">🏢 Planes y Membresías</h5>
        <p class="font-normal text-gray-700">Administra los tipos de suscripción, precios y créditos de horas.</p>
    </a>

    <a href="{{ route('members.index') }}" class="block p-6 bg-white border border-gray-200 rounded-lg shadow hover:bg-gray-50 transition transform hover:-translate-y-1">
        <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">👥 Directorio de Miembros</h5>
        <p class="font-normal text-gray-700">Registra usuarios, asigna planes y gestiona su información.</p>
    </a>

    <a href="{{ route('reservations.index') }}" class="block p-6 bg-white border border-gray-200 rounded-lg shadow hover:bg-gray-50 transition transform hover:-translate-y-1">
        <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">📅 Reservas de Espacios</h5>
        <p class="font-normal text-gray-700">Calendario de salas, validación de créditos y disponibilidad.</p>
    </a>

    <a href="{{ route('tickets.index') }}" class="block p-6 bg-white border border-gray-200 rounded-lg shadow hover:bg-gray-50 transition transform hover:-translate-y-1">
        <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">🆘 Soporte (Tickets)</h5>
        <p class="font-normal text-gray-700">Mesa de ayuda para reportar incidencias y dar seguimiento.</p>
    </a>

    <a href="{{ route('invoices.index') }}" class="block p-6 bg-white border border-gray-200 rounded-lg shadow hover:bg-gray-50 transition transform hover:-translate-y-1">
        <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">💰 Facturación</h5>
        <p class="font-normal text-gray-700">Facturas recurrentes, historial de pagos y control de morosos.</p>
    </a>

    <a href="{{ route('community.index') }}" class="block p-6 bg-white border border-gray-200 rounded-lg shadow hover:bg-gray-50 transition transform hover:-translate-y-1">
        <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">📢 Comunidad y Eventos</h5>
        <p class="font-normal text-gray-700">Noticias, networking y registro a eventos (RSVP).</p>
    </a>

</div>
@endsection