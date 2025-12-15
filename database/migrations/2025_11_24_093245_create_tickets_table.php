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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            // Quién reporta el problema (Miembro)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Quién atiende el problema (Coordinador/Admin). Nullable porque al inicio nadie lo tiene.
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            
            $table->string('title'); // Ej: "Falla en impresora"
            $table->text('description');
            
            // Niveles de urgencia
            $table->enum('priority', ['low', 'medium', 'high'])->default('low');
            
            // Ciclo de vida del ticket (Source: 26)
            $table->enum('status', ['open', 'in_progress', 'resolved'])->default('open');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
