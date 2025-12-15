<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Http\Requests\StorePlanRequest;
use App\Http\Requests\UpdatePlanRequest;

class PlanController extends Controller
{
    /**
     * Muestra la lista de planes.
     */
    public function index()
    {
        $plans = Plan::all(); // En un futuro paginaremos: Plan::paginate(10)
        return view('plans.index', compact('plans'));
    }

    /**
     * Muestra el formulario de creación.
     */
    public function create()
    {
        return view('plans.create');
    }

    /**
     * Guarda el nuevo plan en la BD.
     */
    public function store(StorePlanRequest $request)
    {
        Plan::create($request->validated());
        return redirect()->route('plans.index')->with('success', 'Plan creado exitosamente.');
    }

    /**
     * Muestra el formulario de edición.
     */
    public function edit(Plan $plan)
    {
        return view('plans.edit', compact('plan'));
    }

    /**
     * Actualiza el plan existente.
     */
    public function update(UpdatePlanRequest $request, Plan $plan)
    {
        $plan->update($request->validated());
        return redirect()->route('plans.index')->with('success', 'Plan actualizado correctamente.');
    }

    /**
     * Elimina (o desactiva) un plan.
     */
    public function destroy(Plan $plan)
    {
        // Sugerencia: En sistemas de facturación, es mejor desactivar que borrar. Pero haremos el borrado estándar por ahora.
        $plan->delete();
        return redirect()->route('plans.index')->with('success', 'Plan eliminado.');
    }
}