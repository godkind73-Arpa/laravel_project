<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ১. ম্যানেজার (Role 1)
        User::create([
            'name' => 'Admin Manager',
            'email' => 'manager@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 1,
        ]);

        // ২. ড্রাইভার (Role 2)
        User::create([
            'name' => 'Bus Driver',
            'email' => 'driver@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 2,
        ]);

        // ৩. ট্রেইনি/শিক্ষার্থী (Role 3)
        User::create([
            'name' => 'Student Trainee',
            'email' => 'student@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 3,
        ]);
    }
}