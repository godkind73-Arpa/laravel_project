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
        Schema::table('users', function (Blueprint $table) {
            // এই লাইনটি যোগ করুন
            $table->integer('role')->default(3)->after('email'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // এই লাইনটি যোগ করুন যাতে রোলব্যাক করলে কলামটি মুছে যায়
            $table->dropColumn('role');
        });
    }
};