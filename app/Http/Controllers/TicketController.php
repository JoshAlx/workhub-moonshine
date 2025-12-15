<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        // En un escenario real:
        // - Si es Admin/Coordinador: Ve todos los tickets (o los de su sede).
        // - Si es Miembro: Ve solo SUS tickets.
        
        // Por ahora traemos todos para ver el funcionamiento general
        $tickets = Ticket::with(['reporter', 'assignee'])
                    ->orderByRaw("FIELD(status, 'open', 'in_progress', 'resolved')") // Ordenar por urgencia
                    ->orderByDesc('created_at')
                    ->get();
                    
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        // Listamos miembros para simular quién reporta
        $members = User::where('role', 'member')->get();
        return view('tickets.create', compact('members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:100',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high',
        ]);

        Ticket::create([
            'user_id' => $request->user_id,
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'status' => 'open', // Siempre nacen abiertos
            // 'assigned_to' queda null hasta que un Coordinador lo tome (Regla 5)
        ]);

        return redirect()->route('tickets.index')->with('success', 'Ticket de soporte creado correctamente.');
    }

    public function edit(Ticket $ticket)
    {
        // Esta vista será para que el Staff gestione el ticket (cambiar estado/asignar)
        $staff = User::whereIn('role', ['admin', 'coordinator', 'super_admin'])->get();
        return view('tickets.edit', compact('ticket', 'staff'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $request->validate([
            'status' => 'required|in:open,in_progress,resolved',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $ticket->update([
            'status' => $request->status,
            'assigned_to' => $request->assigned_to,
        ]);

        return redirect()->route('tickets.index')->with('success', 'Ticket actualizado.');
    }
    
    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('tickets.index')->with('success', 'Ticket eliminado.');
    }
}