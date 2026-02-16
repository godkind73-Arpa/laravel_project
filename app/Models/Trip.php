<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;

    // ডাটাবেজে যে কলামগুলো সেভ করার অনুমতি দেবেন
    protected $fillable = [
        'trip_type', 
        'pickup_location', 
        'drop_location', 
        'date_time', 
        'driver_id',
        'vehicle_id', 
        'status',
        'passenger_count',
    ];

    protected $casts = [
        'date_time' => 'datetime',
    ];

    /**
     * একটি ট্রিপ একজন ড্রাইভারের অধীনে থাকে
     */
    public function driver()
    {
        // এটি ট্রিপ টেবিলের driver_id এর সাথে Driver টেবিলের সম্পর্ক তৈরি করে
        return $this->belongsTo(Driver::class);
    }

    /**
     * একটি ট্রিপ একটি ভেহিকেল ব্যবহার করে
     */
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}