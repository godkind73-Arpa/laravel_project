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
        // ১. trips টেবিলে status এবং driver_id কলাম যোগ করা
        Schema::table('trips', function (Blueprint $table) {
            if (!Schema::hasColumn('trips', 'status')) {
                $table->string('status')->default('In Progress')->after('date_time');
            }
            if (!Schema::hasColumn('trips', 'driver_id')) {
                $table->unsignedBigInteger('driver_id')->nullable()->after('id');
            }
        });

        // ২. drivers টেবিলে status কলাম যোগ করা
        Schema::table('drivers', function (Blueprint $table) {
            if (!Schema::hasColumn('drivers', 'status')) {
                $table->string('status')->default('Available')->after('license');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->dropColumn(['status', 'driver_id']);
        });

        Schema::table('drivers', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};