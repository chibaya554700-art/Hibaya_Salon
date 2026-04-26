<?php

namespace App\Models;
use App\Models\Appointment;


use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{


    protected $fillable = [
        'appointment_id',
        'amount',
        'status',
        'payment_method',
        'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}