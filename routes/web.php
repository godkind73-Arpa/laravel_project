<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

// পাবলিক রুট
Route::get('/', function () { return view('login'); })->name('login');
Route::post('/login-check', [AuthController::class, 'login'])->name('login.post');

// লগইন করা ইউজারদের জন্য
Route::middleware(['auth'])->group(function () {
    
    // মেইন ড্যাশবোর্ড
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // লাইভ ট্র্যাকিং (সবার জন্য)
    Route::get('/live-tracking', [DashboardController::class, 'liveTracking'])->name('live.tracking');
    
    // বাস সিডিউল (সবার জন্য)
    Route::get('/vehicle', [DashboardController::class, 'vehicle'])->name('vehicle');
    Route::get('/bus-schedule', [DashboardController::class, 'busSchedule'])->name('bus.schedule');
    
    // TEST: My Trips (temporary - no auth required)
    Route::get('/my-trips', [DashboardController::class, 'myTrips'])->name('my.trips');

    // ম্যানেজমেন্ট - Transport Manager (Role 1)
    Route::middleware(['role:1'])->group(function () {
        // ভেহিকেল ম্যানেজমেন্ট
        Route::get('/vehicle-form', function () { return view('vehicle-form'); })->name('vehicle.form');
        Route::get('/vehicles', [DashboardController::class, 'manageVehicles'])->name('vehicles.index');
        Route::get('/api/vehicles/{id}', [DashboardController::class, 'getVehicle'])->name('vehicles.get');
        Route::get('/vehicles/store', function () { return redirect()->route('vehicles.index'); });
        Route::post('/vehicles/store', [DashboardController::class, 'storeVehicle'])->name('vehicles.store');
        Route::put('/vehicles/{id}', [DashboardController::class, 'updateVehicle'])->name('vehicles.update');
        Route::delete('/vehicles/{id}', [DashboardController::class, 'deleteVehicle'])->name('vehicles.destroy');
        
        // ড্রাইভার ম্যানেজমেন্ট
        Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
        Route::get('/driver', [DashboardController::class, 'driver'])->name('driver');
        Route::get('/driver/{id}/edit', [DashboardController::class, 'editDriver'])->name('driver.edit');
        Route::get('/driver/store', function () { return redirect()->route('driver'); });
        Route::post('/driver/store', [DashboardController::class, 'store'])->name('driver.store');
        Route::put('/driver/{id}', [DashboardController::class, 'updateDriver'])->name('driver.update');
        Route::delete('/driver/{id}', [DashboardController::class, 'destroy'])->name('driver.destroy');
        
        // ট্রিপ প্ল্যানিং
        Route::get('/planning', [DashboardController::class, 'planning'])->name('planning');
        Route::get('/trip/store', function () { return redirect()->route('planning'); });
        Route::post('/trip/store', [DashboardController::class, 'storeTrip'])->name('trip.store');
        Route::put('/trip/{id}', [DashboardController::class, 'updateTrip'])->name('trip.update');
        Route::delete('/trip/{id}', [DashboardController::class, 'destroyTrip'])->name('trip.destroy');
    });

    // ড্রাইভার (Role 2)
    Route::middleware(['role:2'])->group(function () {
        Route::get('/driver-dashboard', [DashboardController::class, 'driverDashboard'])->name('driver.dashboard');
        Route::get('/assigned-trips', [DashboardController::class, 'assignedTrips'])->name('assigned.trips');
        Route::put('/trip/{id}/status', [DashboardController::class, 'updateTripStatus'])->name('trip.status.update');
        Route::get('/trip/{id}/details', [DashboardController::class, 'tripDetails'])->name('trip.details');
        Route::post('/trip/{id}/report-issue', [DashboardController::class, 'reportIssue'])->name('trip.report.issue');
    });

    // ট্রেইনি (Role 3)
    Route::middleware(['role:3'])->group(function () {
        Route::get('/trainee/dashboard', [DashboardController::class, 'traineeDashboard'])->name('trainee.dashboard');
        Route::get('/my-schedules', [DashboardController::class, 'mySchedules'])->name('my.schedules');
        Route::get('/trip-notifications', [DashboardController::class, 'tripNotifications'])->name('trip.notifications');
    });
});