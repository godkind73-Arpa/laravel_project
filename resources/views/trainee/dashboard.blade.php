@extends('layouts.app')

@section('content')
<div class="p-8 bg-slate-50 min-h-screen">
    <!-- Header Section -->
    <div class="mb-8">
        <h1 class="text-4xl font-black text-slate-900 mb-2">Trainee Dashboard</h1>
        <p class="text-slate-500">Track your assigned schedules and transportation information</p>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Assigned Trips -->
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Assigned Trips</p>
                    <h3 class="text-4xl font-black text-slate-900">{{ $todayTrips->count() ?? 0 }}</h3>
                    <p class="text-xs text-slate-400 mt-2">Today's schedule</p>
                </div>
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600">
                    <i class="fas fa-calendar-check text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Upcoming Trips -->
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Upcoming Week</p>
                    <h3 class="text-4xl font-black text-slate-900">8</h3>
                    <p class="text-xs text-slate-400 mt-2">Scheduled trips</p>
                </div>
                <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-600">
                    <i class="fas fa-route text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Views -->
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Views Available</p>
                    <h3 class="text-4xl font-black text-slate-900">✓</h3>
                    <p class="text-xs text-slate-400 mt-2">Full access</p>
                </div>
                <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center text-purple-600">
                    <i class="fas fa-eye text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left: Today's Schedule -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <!-- Header -->
                <div class="p-8 border-b border-slate-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-black text-slate-900">Today's Schedule</h2>
                            <p class="text-sm text-slate-500 mt-1">Your assigned transportation routes</p>
                        </div>
                        <a href="{{ route('my.schedules') }}" class="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition text-sm">
                            <i class="fas fa-list"></i> View All
                        </a>
                    </div>
                </div>

                <!-- Schedule List -->
                <div class="p-8 space-y-4">
                    @forelse($todayTrips as $trip)
                        <div class="group bg-gradient-to-r from-slate-50 to-transparent rounded-2xl p-6 border border-slate-100 hover:border-indigo-200 hover:shadow-md transition-all">
                            <div class="flex items-center justify-between gap-4 mb-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-16 h-16 bg-indigo-100 rounded-2xl flex flex-col items-center justify-center text-indigo-600 font-black">
                                        <span class="text-lg">{{ date('H', strtotime($trip->date_time)) }}</span>
                                        <span class="text-[10px] font-bold">{{ date('i', strtotime($trip->date_time)) }}</span>
                                    </div>
                                    <div>
                                        <h4 class="text-lg font-black text-slate-900">{{ $trip->pickup_location }} → {{ $trip->drop_location }}</h4>
                                        <p class="text-sm text-slate-500 mt-1">
                                            <i class="fas fa-bus mr-2 text-blue-600"></i>
                                            Vehicle: {{ $trip->vehicle->registration_number ?? 'N/A' }}
                                        </p>
                                    </div>
                                </div>
                                <span class="px-4 py-2 bg-emerald-100 text-emerald-700 rounded-xl text-xs font-black uppercase">✓ On Time</span>
                            </div>
                            <div class="flex items-center gap-4 text-sm text-slate-600">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-user-tie text-slate-400"></i>
                                    <span>Driver: <strong>{{ $trip->driver->name ?? 'N/A' }}</strong></span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-info-circle text-slate-400"></i>
                                    <span>{{ $trip->trip_type ?? 'Regular' }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="bg-slate-100 rounded-2xl p-12 text-center">
                            <i class="fas fa-inbox text-4xl text-slate-400 mb-4"></i>
                            <p class="text-slate-600 font-bold text-lg">No schedules today</p>
                            <p class="text-slate-500">Check back for upcoming transportation schedules</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right: Quick Actions -->
        <div class="space-y-6">
            <!-- Live Tracking Card -->
            <div class="bg-gradient-to-br from-indigo-600 to-indigo-700 rounded-3xl shadow-lg overflow-hidden text-white">
                <div class="p-8">
                    <div class="flex items-start justify-between mb-6">
                        <div>
                            <h3 class="text-2xl font-black">Live Tracking</h3>
                            <p class="text-indigo-100 text-sm mt-1">Monitor active routes</p>
                        </div>
                        <i class="fas fa-map-marked-alt text-3xl opacity-20"></i>
                    </div>
                    <a href="{{ route('live.tracking') }}" class="block w-full py-3 bg-white text-indigo-600 rounded-xl font-black text-center hover:bg-indigo-50 transition uppercase text-sm">
                        Open Live Map
                    </a>
                </div>
            </div>

            <!-- Notifications Card -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
                <h3 class="text-lg font-black text-slate-900 mb-6 flex items-center gap-2">
                    <i class="fas fa-bell text-indigo-600"></i>
                    Notifications
                </h3>
                <div class="space-y-3">
                    <div class="p-4 bg-blue-50 border border-blue-100 rounded-2xl">
                        <p class="text-sm font-bold text-blue-900">Next trip in 2 hours</p>
                        <p class="text-xs text-blue-700 mt-1">Dhaka → Gazipur route</p>
                    </div>
                    <div class="p-4 bg-amber-50 border border-amber-100 rounded-2xl">
                        <p class="text-sm font-bold text-amber-900">Schedule update available</p>
                        <p class="text-xs text-amber-700 mt-1">Check your trip details</p>
                    </div>
                </div>
            </div>

            <!-- Emergency Contact Card -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
                <h3 class="text-lg font-black text-slate-900 mb-6 flex items-center gap-2">
                    <i class="fas fa-phone text-red-600"></i>
                    Emergency Help
                </h3>
                <div class="bg-red-50 border-2 border-red-200 rounded-2xl p-4 text-center">
                    <p class="text-xs text-red-600 font-bold uppercase mb-2">Helpline</p>
                    <p class="text-2xl font-black text-red-700 tracking-widest">+88 0170 000000</p>
                </div>
            </div>

            <!-- Account Info -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
                <h3 class="text-lg font-black text-slate-900 mb-4">Account Status</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <span class="text-sm text-slate-600">Role</span>
                        <span class="font-bold text-slate-900">Student Trainee</span>
                    </div>
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <span class="text-sm text-slate-600">Status</span>
                        <span class="inline-flex items-center px-3 py-1 bg-emerald-100 text-emerald-700 rounded-lg text-xs font-black">Active</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-600">Access Level</span>
                        <span class="font-bold text-slate-900">View Only</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection