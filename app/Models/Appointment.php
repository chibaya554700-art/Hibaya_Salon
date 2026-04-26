<?php

namespace App\Models;
use App\Models\Service;
use App\Models\Payment;


use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{


    protected $fillable = [
        'customer_name',
        'customer_contact',
        'service_id',
        'appointment_date',
        'appointment_time',
        'price',
        'status',
    ];

    protected $casts = [
        'appointment_date' => 'date',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}