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
    Schema::table('trips', function (Blueprint $table) {
        // driver_id কলাম যোগ করা হচ্ছে, যা users টেবিলের id-র সাথে যুক্ত হবে
        $table->unsignedBigInteger('driver_id')->nullable()->after('id');
        
        // রিলেশনশিপ সেট করা (ঐচ্ছিক কিন্তু ভালো প্র্যাকটিস)
        $table->foreign('driver_id')->references('id')->on('users')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::table('trips', function (Blueprint $table) {
        $table->dropForeign(['driver_id']);
        $table->dropColumn('driver_id');
    });
}
};
