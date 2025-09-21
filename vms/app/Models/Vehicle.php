<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'number_plate',
        'model',
        'department',
        'fuel_type',
        'status',
        'last_service_date',
        'next_servicing_date',
        'insurance_expiry_date',
        'current_odometer_reading',
        'tax_expiry_date',
        'annual_tax_amount',
        'bluebook_renewal_date',
        'bluebook_number',
        'last_pollution_test_date',
        'pollution_certification_number',
        'pollution_certification_expiry',
    ];
}
