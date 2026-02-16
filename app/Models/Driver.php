<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;

    /**
     * একজন ড্রাইভার একজন ইউজার হতে পারে
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ডাটাবেজে যে কলামগুলো সেভ করার অনুমতি দেওয়া হয়েছে
    protected $fillable = [
        'name',
        'license',
        'license_expiry',
        'status',
        'image',
        'phone',
        'email',
        'user_id',
    ];
    protected $casts = [
        'license_expiry' => 'date',
    ];
    /**
     * একজন ড্রাইভারের অনেকগুলো ট্রিপ থাকতে পারে (One-to-Many Relationship)
     */
    public function trips()
    {
        // এটি Driver টেবিলের সাথে Trip টেবিলের সম্পর্ক তৈরি করে
        return $this->hasMany(Trip::class, 'driver_id');
    }
}