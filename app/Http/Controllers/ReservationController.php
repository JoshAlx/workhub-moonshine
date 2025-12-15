<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Workspace;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    public function index()
    {
        // Listamos las reservas futuras
        $reservations = Reservation::with(['user', 'workspace'])
            ->where('start_time', '>=', now())
            ->orderBy('start_time')
            ->get();
        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        $workspaces = Workspace::where('is_active', true)->get();
        // Para pruebas, pasamos todos los usuarios miembros. 
        // En producción, esto sería Auth::user() si es autoservicio.
        $users = User::where('role', 'member')->get(); 
        return view('reservations.create', compact('workspaces', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'workspace_id' => 'required|exists:workspaces,id',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
        ]);

        $start = Carbon::parse($request->start_time);
        $end = Carbon::parse($request->end_time);
        $hoursRequested = $start->diffInHours($end); // Duración en horas

        // 1. VALIDACIÓN DE DISPONIBILIDAD (Evitar doble reserva)
        $exists = Reservation::where('workspace_id', $request->workspace_id)
            ->where('status', 'confirmed')
            ->where(function ($query) use ($start, $end) {
                $query->whereBetween('start_time', [$start, $end])
                      ->orWhereBetween('end_time', [$start, $end])
                      ->orWhere(function ($q) use ($start, $end) {
                          $q->where('start_time', '<', $start)
                            ->where('end_time', '>', $end);
                      });
            })->exists();

        if ($exists) {
            throw ValidationException::withMessages(['workspace_id' => 'El espacio ya está reservado en este horario.']);
        }

        // 2. VALIDACIÓN DE CRÉDITOS (Regla de Negocio 1)
        $user = User::find($request->user_id);
        
        // Obtenemos créditos del plan
        $planCredits = $user->plan ? $user->plan->meeting_room_credits : 0;

        // Calculamos horas ya usadas este mes
        $hoursUsedThisMonth = Reservation::where('user_id', $user->id)
            ->where('status', 'confirmed')
            ->whereMonth('start_time', now()->month)
            ->get()
            ->sum(function ($res) {
                return $res->start_time->diffInHours($res->end_time);
            });

        // Verificamos si tiene saldo suficiente
        if (($hoursUsedThisMonth + $hoursRequested) > $planCredits) {
             // Deberíamos enviar a flujo de pago, pero por ahora bloqueamos.
             return back()->withErrors(['credits' => "El usuario no tiene créditos suficientes. Plan: $planCredits h. Usado: $hoursUsedThisMonth h. Solicitado: $hoursRequested h."])->withInput();
        }

        // 3. CREAR RESERVA
        Reservation::create([
            'user_id' => $request->user_id,
            'workspace_id' => $request->workspace_id,
            'start_time' => $start,
            'end_time' => $end,
            'status' => 'confirmed'
        ]);

        return redirect()->route('reservations.index')->with('success', 'Reserva confirmada. Créditos descontados.');
    }
    
    // Implementar destroy para cancelar reservas...
    public function destroy(Reservation $reservation)
    {
        $reservation->update(['status' => 'cancelled']); // Soft cancellation
        // O $reservation->delete(); si prefieres borrado físico
        return redirect()->route('reservations.index')->with('success', 'Reserva cancelada');
    }
}