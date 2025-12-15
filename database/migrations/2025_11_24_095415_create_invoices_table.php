<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
        
            $table->date('issue_date'); // Fecha emisión
            $table->date('due_date');   // Fecha vencimiento
            
            $table->decimal('total', 10, 2);
            $table->decimal('tax', 10, 2)->default(0);
            
            // Estado de la factura
            $table->enum('status', ['pending', 'paid', 'overdue', 'cancelled'])->default('pending');
            
            // Referencia de pago (simulada por ahora)
            $table->string('payment_reference')->nullable();
            $table->dateTime('paid_at')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
