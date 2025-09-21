<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('number_plate')->unique();
            $table->string('model');
            $table->string('department');
            $table->string('fuel_type');
            $table->enum('status', ['active', 'inactive', 'under_maintenance']);
            $table->date('last_service_date');
            $table->date('next_servicing_date');
            $table->date('insurance_expiry_date');
            $table->integer('current_odometer_reading');
            $table->date('tax_expiry_date');
            $table->integer('annual_tax_amount');
            $table->date('bluebook_renewal_date');
            $table->string('bluebook_number');
            $table->date('last_pollution_test_date');
            $table->string('pollution_certification_number');
            $table->date('pollution_certification_expiry');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
