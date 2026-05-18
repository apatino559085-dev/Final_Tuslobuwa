<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'customer_name',
        'customer_phone',
        'booking_time',
        'pax',
        'order_details',
        'total_amount',
        'status',
        'reference_code',
        'notes',
    ];

    protected $casts = [
        'booking_time' => 'datetime',
    ];
}
