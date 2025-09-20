<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Doctor;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = ['doctor_id', 'appointment_at'];

    protected $casts = [
        'appointment_at' => 'datetime',
    ];

    
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($appointment) {
            $appointment->user_id = auth()->id();
        });
    }

    /** La cita pertenece a un doctor */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }
}
