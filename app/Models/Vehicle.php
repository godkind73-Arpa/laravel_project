<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_number',
        'model',
        'year',
        'capacity',
        'fuel_type',
        'mileage',
        'insurance_expiry',
        'license_expiry',
        'status',
        'last_maintenance',
    ];

    protected $casts = [
        'insurance_expiry' => 'date',
        'license_expiry' => 'date',
        'last_maintenance' => 'date',
    ];

    /**
     * একটি গাড়ির অনেকগুলো ট্রিপ থাকতে পারে
     */
    public function trips()
    {
        return $this->hasMany(Trip::class);
    }
}
