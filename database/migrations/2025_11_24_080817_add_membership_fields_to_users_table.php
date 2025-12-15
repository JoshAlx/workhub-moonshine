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
        Schema::table('users', function (Blueprint $table) {
        // Relación con el Plan actual 
        $table->foreignId('current_plan_id')->nullable()->constrained('plans')->onDelete('set null');
        
        // Estado del ciclo de vida: Activo, Pendiente, Suspendido
        $table->enum('status', ['pending', 'active', 'suspended', 'cancelled'])->default('pending');
        
        // Datos de facturación 
        $table->string('phone')->nullable();
        $table->string('tax_id')->nullable(); // RUT, NIT, RFC según país
        $table->string('address')->nullable();
        
        // Fecha de inicio de facturación (para la Regla 2)
        $table->date('billing_cycle_start')->nullable();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
