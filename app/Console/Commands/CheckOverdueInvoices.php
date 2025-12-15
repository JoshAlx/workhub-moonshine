<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Invoice;
use App\Models\User;
use Carbon\Carbon;

class CheckOverdueInvoices extends Command
{
    protected $signature = 'billing:check-overdue';
    protected $description = 'Suspende usuarios con facturas vencidas';

    public function handle()
    {
        // Buscar facturas pendientes cuya fecha de vencimiento ya pasó
        $overdueInvoices = Invoice::where('status', 'pending')
                                  ->where('due_date', '<', Carbon::now())
                                  ->get();

        $suspendedCount = 0;

        foreach ($overdueInvoices as $invoice) {
            // Marcar factura como vencida
            $invoice->update(['status' => 'overdue']);

            // Suspender al usuario
            $user = $invoice->user;
            if ($user->status !== 'suspended') {
                $user->update(['status' => 'suspended']);
                $this->info("Usuario {$user->name} suspendido por falta de pago.");
                $suspendedCount++;
            }
        }
        
        $this->info("Proceso finalizado. {$suspendedCount} usuarios suspendidos.");
    }
}