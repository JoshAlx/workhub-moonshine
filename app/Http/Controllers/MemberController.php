<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Plan;
use App\Http\Requests\StoreMemberRequest;
use App\Http\Requests\UpdateMemberRequest;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    public function index()
    {
        // Filtramos solo los usuarios que tienen rol 'member' y traemos su plan asociado (Eager Loading)
        $members = User::where('role', 'member')->with('plan')->get();
        return view('members.index', compact('members'));
    }

    public function create()
    {
        // Obtenemos solo los planes activos para asignarlos
        $plans = Plan::where('is_active', true)->get();
        return view('members.create', compact('plans'));
    }

    public function store(StoreMemberRequest $request)
    {
        // Creamos el usuario con los datos validados
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('password123'), // Contraseña temporal por defecto
            'role' => 'member', // Forzamos el rol
            'current_plan_id' => $request->current_plan_id,
            'phone' => $request->phone,
            'address' => $request->address,
            'tax_id' => $request->tax_id,
            'status' => 'active', // O 'pending' según regla 4, lo dejaremos activo por ahora
            'billing_cycle_start' => now(), // Empieza a facturar hoy
        ]);

        return redirect()->route('members.index')->with('success', 'Miembro registrado correctamente.');
    }

    public function edit(User $member)
    {
        $plans = Plan::where('is_active', true)->get();
        return view('members.edit', compact('member', 'plans'));
    }

    public function update(UpdateMemberRequest $request, User $member)
    {
        $member->update($request->validated());
        return redirect()->route('members.index')->with('success', 'Datos del miembro actualizados.');
    }

    public function destroy(User $member)
    {
        $member->delete();
        return redirect()->route('members.index')->with('success', 'Miembro eliminado.');
    }
}