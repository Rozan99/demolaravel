<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->string('trip_id')->unique(); 
            $table->enum('status', ['Active', 'Completed', 'Cancelled'])->default('Active');
            
            // Vehicle & Driver
            $table->string('vehicle'); 
            $table->string('driver');  // John Smith

            // Passengers
            $table->text('passengers')->nullable(); // can be multiplle ,,

            $table->string('purpose');
            $table->string('destination');

            // Timings
            $table->dateTime('start_time');
            $table->dateTime('end_time')->nullable();

            $table->integer('mileage')->nullable(); 

            $table->string('approved_by')->nullable();
            $table->date('approved_date')->nullable();

           //if needed
            $table->text('notes')->nullable();

            // Trip Tracking (progress, status)
            $table->enum('trip_progress', ['Not Started', 'In Progress', 'Completed'])->default('Not Started');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};