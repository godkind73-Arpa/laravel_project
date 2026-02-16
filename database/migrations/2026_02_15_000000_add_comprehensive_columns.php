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
        // সকল নতুন কলাম যোগ করা
        
        // Trips টেবিলে vehicle_id এবং passenger_count যোগ করা
        Schema::table('trips', function (Blueprint $table) {
            if (!Schema::hasColumn('trips', 'vehicle_id')) {
                $table->unsignedBigInteger('vehicle_id')->nullable()->after('driver_id');
                $table->foreign('vehicle_id')->references('id')->on('vehicles')->onDelete('set null');
            }
            if (!Schema::hasColumn('trips', 'passenger_count')) {
                $table->integer('passenger_count')->default(0)->after('drop_location');
            }
        });

        // Drivers টেবিলে license_expiry, email, phone, user_id যোগ করা
        Schema::table('drivers', function (Blueprint $table) {
            if (!Schema::hasColumn('drivers', 'license_expiry')) {
                $table->date('license_expiry')->nullable()->after('license');
            }
            if (!Schema::hasColumn('drivers', 'email')) {
                $table->string('email')->nullable()->after('name');
            }
            if (!Schema::hasColumn('drivers', 'phone')) {
                $table->string('phone')->nullable()->after('email');
            }
            if (!Schema::hasColumn('drivers', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->dropForeignKeyIfExists(['vehicle_id']);
            $table->dropColumn(['vehicle_id', 'passenger_count']);
        });

        Schema::table('drivers', function (Blueprint $table) {
            $table->dropForeignKeyIfExists(['user_id']);
            $table->dropColumn(['license_expiry', 'email', 'phone', 'user_id']);
        });
    }
};
