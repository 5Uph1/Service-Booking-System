<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'customer_name',
        'phone_number',
        'package',
        'booking_date',
        'booking_time',
        'status',
    ];
}
