<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vehicle_id'); // relation with vehicles table
            $table->string('maintenance_type');
            $table->date('due_date');
            $table->enum('priority', ['Low', 'Medium', 'High'])->default('Medium');
            $table->unsignedBigInteger('assigned_to'); // user/mechanic/technician
            $table->text('additional_notes')->nullable();
            $table->enum('status', ['Scheduled', 'Overdue', 'Completed'])->default('Scheduled');
            $table->timestamps();

            $table->foreign('vehicle_id')->references('id')->on('vehicles')->onDelete('cascade');
            $table->foreign('assigned_to')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};
