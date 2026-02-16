@extends('layouts.app')

@section('content')
<div class="p-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-black text-slate-900 mb-2">Welcome, {{ auth()->user()->name }}!</h1>
        <p class="text-slate-600">Check your transportation schedules and trip updates</p>
    </div>

    <!-- Stats Cards -->
   <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Today's Trips -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <span class="text-slate-500 text-sm font-bold uppercase">Today's Trips</span>
                <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                    <i class="fas fa-calendar-day text-blue-600 text-lg"></i>
                </div>
            </div>
            <p class="text-2xl font-black text-slate-900">{{ $todayTripsCount ?? 0 }}</p>
            <p class="text-xs text-slate-500 mt-2">Scheduled for today</p>
        </div>

        <!-- Upcoming Trips -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <span class="text-slate-500 text-sm font-bold uppercase">Upcoming</span>
                <div class="w-12 h-12 rounded-full bg-amber-100 flex items-center justify-center">
                    <i class="fas fa-clock text-amber-600 text-lg"></i>
                </div>
            </div>
            <p class="text-2xl font-black text-slate-900">{{ $upcomingTripsCount ?? 0 }}</p>
            <p class="text-xs text-slate-500 mt-2">Next 7 days</p>
        </div>

        <!-- Total Schedules -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <span class="text-slate-500 text-sm font-bold uppercase">All Schedules</span>
                <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600 text-lg"></i>
                </div>
            </div>
            <p class="text-2xl font-black text-slate-900">{{ $totalSchedules ?? 0 }}</p>
            <p class="text-xs text-slate-500 mt-2">Total available</p>
        </div>
    </div>

    <!-- Upcoming Trips Preview -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        @forelse($upcomingTrips ?? [] as $trip)
        <div class="bg-gradient-to-br from-indigo-600 to-indigo-700 rounded-2xl p-6 text-white">
            <div class="mb-4">
                <p class="text-indigo-200 text-xs font-bold uppercase">{{ $trip->trip_type }}</p>
                <h3 class="text-xl font-black mt-1">{{ Str::limit($trip->pickup_location, 20) }} → {{ Str::limit($trip->drop_location, 20) }}</h3>
            </div>
            <div class="space-y-2 text-indigo-100 text-sm">
                <p><i class="fas fa-calendar-alt mr-2"></i>{{ $trip->date_time->format('d M, Y') }}</p>
                <p><i class="fas fa-clock mr-2"></i>{{ $trip->date_time->format('H:i') }}</p>
                @if($trip->driver)
                <p><i class="fas fa-user-tie mr-2"></i>{{ $trip->driver->name }}</p>
                @endif
            </div>
            <a href="{{ route('my.schedules') }}" class="mt-4 inline-block text-white hover:text-indigo-200 font-bold text-sm transition">
                View Details →
            </a>
        </div>
        @empty
        <div class="lg:col-span-3 bg-slate-100 rounded-2xl p-8 text-center">
            <i class="fas fa-calendar-times text-4xl text-slate-400 mb-4"></i>
            <p class="text-slate-600 font-bold">No upcoming trips scheduled</p>
            <p class="text-slate-500 text-sm">Check back soon for new schedules</p>
        </div>
        @endforelse
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <a href="{{ route('my.schedules') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-4 rounded-2xl font-bold transition flex items-center justify-center gap-3">
            <i class="fas fa-list-check"></i>
            View All Schedules
        </a>
        <a href="{{ route('trip.notifications') }}" class="bg-slate-900 hover:bg-slate-800 text-white px-6 py-4 rounded-2xl font-bold transition flex items-center justify-center gap-3 relative">
            <i class="fas fa-bell"></i>
            Trip Notifications
        </a>
    </div>

    <!-- Information Box -->
    <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6">
        <div class="flex items-start gap-4">
            <i class="fas fa-info-circle text-blue-600 text-2xl mt-1"></i>
            <div>
                <h3 class="font-black text-blue-900 mb-2">Important Information</h3>
                <ul class="text-blue-800 text-sm space-y-1">
                    <li>• Please check your schedules regularly for any updates</li>
                    <li>• Arrive at the pickup location 10 minutes early</li>
                    <li>• Report any issues or concerns immediately</li>
                    <li>• Follow all safety guidelines during the trip</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
