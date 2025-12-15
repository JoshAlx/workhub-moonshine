<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'user_id', 
        'assigned_to', 
        'title', 
        'description', 
        'priority', 
        'status'
    ];

    // El miembro que creó el ticket
    public function reporter()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // El staff (Coordinador/Admin) asignado
    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
