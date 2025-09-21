<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_id',
        'status',
        'vehicle',
        'driver',
        'passengers',
        'purpose',
        'destination',
        'start_time',
        'end_time',
        'mileage',
        'approved_by',
        'approved_date',
        'notes',
        'trip_progress',
    ];
}