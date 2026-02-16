@extends('layouts.app')

@section('content')
<div class="p-8 bg-slate-50 min-h-screen">
    <!-- Header Section -->
    <div class="mb-8">
        <h1 class="text-4xl font-black text-slate-900 mb-2">Trip Notifications</h1>
        <p class="text-slate-500">Stay updated on your upcoming trips and important announcements</p>
    </div>

    <!-- Alert Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Active Notifications</p>
                    <h3 class="text-3xl font-black text-blue-600">{{ count($notifications ?? []) }}</h3>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600">
                    <i class="fas fa-bell text-lg"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Upcoming Trips</p>
                    <h3 class="text-3xl font-black text-indigo-600">{{ count($upcomingTrips ?? []) }}</h3>
                </div>
                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center text-indigo-600">
                    <i class="fas fa-route text-lg"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Status</p>
                    <h3 class="text-3xl font-black text-emerald-600">All Clear</h3>
                </div>
                <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-600">
                    <i class="fas fa-check-circle text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Notifications Section -->
    <div class="mb-10">
        <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center gap-2">
            <i class="fas fa-bell text-indigo-600"></i>
            Urgent Notifications
        </h2>

        <div class="space-y-4">
            @forelse($notifications as $notification)
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-2xl p-6 flex items-start gap-5 hover:shadow-lg transition-all">
                <div class="w-14 h-14 rounded-full bg-blue-600 flex items-center justify-center text-white flex-shrink-0 shadow-lg">
                    <i class="fas fa-bell text-xl"></i>
                </div>
                <div class="flex-1">
                    <div class="flex items-start justify-between mb-2">
                        <h3 class="font-black text-slate-900 text-lg">{{ $notification['trip']->trip_type }} - Upcoming Soon</h3>
                        <span class="inline-flex items-center px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-bold">
                            <i class="fas fa-exclamation-circle mr-1"></i>Attention
                        </span>
                    </div>
                    <p class="text-slate-700 mb-4 font-semibold">{{ $notification['message'] }}</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-5">
                        <div class="bg-white/60 backdrop-blur p-3 rounded-xl border border-blue-100">
                            <p class="text-xs text-slate-600 font-bold uppercase mb-1">From</p>
                            <p class="font-black text-slate-900">
                                <i class="fas fa-map-marker-alt text-red-600 mr-2"></i>{{ $notification['trip']->pickup_location }}
                            </p>
                        </div>
                        <div class="bg-white/60 backdrop-blur p-3 rounded-xl border border-blue-100">
                            <p class="text-xs text-slate-600 font-bold uppercase mb-1">To</p>
                            <p class="font-black text-slate-900">
                                <i class="fas fa-map-pin text-green-600 mr-2"></i>{{ $notification['trip']->drop_location }}
                            </p>
                        </div>
                        <div class="bg-white/60 backdrop-blur p-3 rounded-xl border border-blue-100">
                            <p class="text-xs text-slate-600 font-bold uppercase mb-1">Schedule</p>
                            <p class="font-black text-slate-900">
                                <i class="fas fa-calendar text-blue-600 mr-2"></i>{{ $notification['trip']->date_time->format('M d, H:i') }}
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('my.schedules') }}" class="inline-flex items-center gap-2 px-6 py-2 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition text-sm shadow-lg">
                        View Full Schedule <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            @empty
            <div class="bg-white border border-slate-200 rounded-2xl p-12 text-center">
                <i class="fas fa-bell text-5xl text-slate-300 mb-4"></i>
                <p class="text-slate-600 font-black text-lg">No urgent notifications</p>
                <p class="text-slate-500 mt-2">You're all caught up! Check back soon for updates</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Upcoming Trips Section -->
    <div>
        <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center gap-2">
            <i class="fas fa-calendar-alt text-indigo-600"></i>
            All Upcoming Trips
        </h2>

        <div class="space-y-4">
            @forelse($upcomingTrips as $trip)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-lg transition p-6 flex items-center justify-between">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="inline-flex items-center px-4 py-1.5 bg-indigo-100 text-indigo-700 rounded-full text-xs font-bold">
                            <i class="fas fa-tag mr-2"></i>{{ $trip->trip_type }}
                        </span>
                        <span class="inline-flex items-center px-4 py-1.5 bg-slate-100 text-slate-700 rounded-full text-xs font-bold">
                            <i class="fas fa-clock mr-2"></i>{{ $trip->date_time->format('M d, H:i') }}
                        </span>
                    </div>
                    
                    <p class="text-lg font-black text-slate-900 mb-2">
                        <i class="fas fa-map-marker-alt text-red-600 mr-2"></i>{{ $trip->pickup_location }} 
                        <i class="fas fa-arrow-right text-slate-400 mx-2"></i>
                        <i class="fas fa-map-pin text-green-600 mr-2"></i>{{ $trip->drop_location }}
                    </p>

                    <div class="flex flex-wrap gap-3 text-sm">
                        @if($trip->driver)
                        <div class="flex items-center gap-2 text-slate-600">
                            <i class="fas fa-user-tie text-slate-400"></i>
                            <span>Driver: <strong>{{ $trip->driver->name }}</strong></span>
                        </div>
                        @endif

                        @if($trip->vehicle)
                        <div class="flex items-center gap-2 text-slate-600">
                            <i class="fas fa-bus text-slate-400"></i>
                            <span>Vehicle: <strong>{{ $trip->vehicle->registration_number }}</strong></span>
                        </div>
                        @endif

                        <div class="flex items-center gap-2 text-slate-600">
                            <i class="fas fa-users text-slate-400"></i>
                            <span>Capacity: <strong>{{ $trip->vehicle->capacity ?? '-' }} seats</strong></span>
                        </div>
                    </div>
                </div>

                <div class="ml-4 flex flex-col gap-2">
                    <a href="{{ route('my.schedules') }}" class="px-6 py-2 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition text-sm whitespace-nowrap flex items-center gap-2">
                        View Details <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="{{ route('live.tracking') }}" class="px-6 py-2 bg-slate-100 text-slate-700 rounded-xl font-bold hover:bg-slate-200 transition text-sm whitespace-nowrap flex items-center gap-2">
                        <i class="fas fa-map"></i> Track
                    </a>
                </div>
            </div>
            @empty
            <div class="bg-white border border-slate-200 rounded-2xl p-12 text-center">
                <i class="fas fa-calendar text-5xl text-slate-300 mb-4"></i>
                <p class="text-slate-600 font-black text-lg">No upcoming trips</p>
                <p class="text-slate-500 mt-2">You have no scheduled trips at the moment</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
