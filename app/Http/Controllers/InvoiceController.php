<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('user')->orderByDesc('issue_date')->get();
        return view('invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['items', 'user']);
        return view('invoices.show', compact('invoice'));
    }

    // Método personalizado para registrar pago manual
    public function markAsPaid(Invoice $invoice)
    {
        if($invoice->status !== 'paid') {
            $invoice->update([
                'status' => 'paid',
                'paid_at' => now(),
                'payment_reference' => 'MANUAL-' . rand(1000,9999)
            ]);

            // Reactivar usuario si estaba suspendido
            if($invoice->user->status === 'suspended') {
                // Verificar si tiene OTRAS facturas vencidas antes de activar
                $hasOtherDebt = Invoice::where('user_id', $invoice->user_id)
                                       ->where('id', '!=', $invoice->id)
                                       ->where('status', 'overdue')
                                       ->exists();
                
                if(!$hasOtherDebt) {
                    $invoice->user->update(['status' => 'active']);
                }
            }
        }
        return back()->with('success', 'Factura marcada como pagada.');
    }
}