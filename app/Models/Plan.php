<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    // Definimos los campos que creamos en la migración anterior
    protected $fillable = [
        'name',
        'price',
        'meeting_room_credits', // Sistema de créditos de reserva
        'description',          // Beneficios y limitaciones
        'is_active'
    ];
}