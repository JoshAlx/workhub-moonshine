<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Carbon\Carbon;

class GenerateMonthlyInvoices extends Command
{
    protected $signature = 'billing:generate-monthly';
    protected $description = 'Genera facturas recurrentes para miembros activos';

    public function handle()
    {
        // Buscamos miembros activos con un plan asignado
        $members = User::where('role', 'member')
                       ->where('status', 'active')
                       ->whereNotNull('current_plan_id')
                       ->with('plan')
                       ->get();

        $count = 0;
        $issueDate = Carbon::now();
        $dueDate = Carbon::now()->addDays(5); // 5 días de gracia según Regla 3

        foreach ($members as $member) {
            // Evitar duplicados: verificar si ya se facturó este mes
            $exists = Invoice::where('user_id', $member->id)
                             ->whereMonth('issue_date', $issueDate->month)
                             ->whereYear('issue_date', $issueDate->year)
                             ->exists();

            if (!$exists) {
                $price = $member->plan->price;
                
                // 1. Crear Cabecera
                $invoice = Invoice::create([
                    'user_id' => $member->id,
                    'issue_date' => $issueDate,
                    'due_date' => $dueDate,
                    'total' => $price,
                    'status' => 'pending',
                ]);

                // 2. Crear Detalle (Membresía base)
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'description' => "Membresía Mensual: " . $member->plan->name,
                    'quantity' => 1,
                    'unit_price' => $price,
                    'subtotal' => $price,
                ]);

                $count++;
            }
        }

        $this->info("Se generaron {$count} facturas correctamente.");
    }
}