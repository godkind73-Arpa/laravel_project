<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Disable foreign key checks to allow table drop
        Schema::disableForeignKeyConstraints();

        // Drop and recreate vehicles table with proper columns
        Schema::dropIfExists('vehicles');
        
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number')->unique(); // যেমন: GD-6565
            $table->string('model'); // যেমন: Hino Bus
            $table->integer('year'); // 2023
            $table->integer('capacity'); // 50 passengers
            $table->string('fuel_type'); // Diesel, Petrol, CNG
            $table->decimal('mileage', 10, 2)->default(0); // Current mileage
            $table->date('insurance_expiry')->nullable();
            $table->date('license_expiry')->nullable();
            $table->date('last_maintenance')->nullable();
            $table->string('status')->default('Active'); // Active, Maintenance, Inactive
            $table->timestamps();
        });

        // Re-enable foreign key checks
        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
        
        // Recreate old table structure
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('vehicle_number');
            $table->string('model')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });
    }
};
