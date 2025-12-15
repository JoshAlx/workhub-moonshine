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
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Ej: Hot Desk, Oficina Privada 
            $table->decimal('price', 10, 2); // Precio mensual
            $table->integer('meeting_room_credits')->default(0); // Créditos para reservas
            $table->text('description')->nullable(); // Beneficios y limitaciones 
            $table->boolean('is_active')->default(true); // Para ocultar planes antiguos
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
