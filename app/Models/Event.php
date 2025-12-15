<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title', 
        'description', 
        'start_time', 
        'end_time', 
        'location', 
        'capacity'
    ];
    
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    // Usuarios que asistirán (RSVP)
    public function attendees()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }
    
    // Helper para saber si hay cupo
    public function hasSpotsLeft()
    {
        if (is_null($this->capacity)) return true;
        return $this->attendees()->count() < $this->capacity;
    }
}
