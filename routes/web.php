<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\CommunityController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas para gestión de Planes
//  Solo el SuperAdmin debería acceder aquí, 
// agregaremos el middleware de seguridad más adelante.
Route::resource('plans', PlanController::class);

Route::resource('members', MemberController::class);

Route::resource('reservations', ReservationController::class);

Route::resource('tickets', TicketController::class);

Route::resource('invoices', InvoiceController::class)->only(['index', 'show']);

Route::post('invoices/{invoice}/pay', [InvoiceController::class, 'markAsPaid'])->name('invoices.pay');

// Vista principal
Route::get('/community', [CommunityController::class, 'index'])->name('community.index');

// Acciones de Noticias
Route::get('/community/posts/create', [CommunityController::class, 'createPost'])->name('posts.create');
Route::post('/community/posts', [CommunityController::class, 'storePost'])->name('posts.store');

// Acciones de Eventos
Route::get('/community/events/create', [CommunityController::class, 'createEvent'])->name('events.create');
Route::post('/community/events', [CommunityController::class, 'storeEvent'])->name('events.store');

// RSVP
Route::post('/community/events/{event}/rsvp', [CommunityController::class, 'rsvp'])->name('events.rsvp');
