<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    /** @use HasFactory<\Database\Factories\ReservationFactory> */
    use HasFactory;
    protected $casts = [
        'hotel_data' => 'array', // Auto-casts JSON to PHP array
    ];
    protected $fillable = [
        'name', 'age', 'phone', 'hotel_data', 'email', 'nid'
    ];
}
