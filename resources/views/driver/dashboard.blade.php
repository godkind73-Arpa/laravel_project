@extends('layouts.app')

@section('content')
<div class="p-8 bg-slate-50 min-h-screen">
    <!-- Header Section -->
    <div class="mb-8">
        <h1 class="text-4xl font-black text-slate-900 mb-2">Driver Dashboard</h1>
        <p class="text-slate-500">Monitor your trips and vehicle status</p>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Today's Trips -->
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Today's Trips</p>
                    <h3 class="text-4xl font-black text-slate-900">{{ $trips->count() ?? 0 }}</h3>
                    <p class="text-xs text-slate-400 mt-2">Assigned</p>
                </div>
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600">
                    <i class="fas fa-route text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Status -->
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Current Status</p>
                    <h3 class="text-2xl font-black text-emerald-600">Available</h3>
                    <p class="text-xs text-slate-400 mt-2">Ready for duty</p>
                </div>
                <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-600">
                    <i class="fas fa-check-circle text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Distance -->
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Distance Today</p>
                    <h3 class="text-4xl font-black text-slate-900">0 km</h3>
                    <p class="text-xs text-slate-400 mt-2">Traveled</p>
                </div>
                <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center text-purple-600">
                    <i class="fas fa-map-marked-alt text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Rating -->
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Your Rating</p>
                    <h3 class="text-4xl font-black text-amber-600">★ 4.8</h3>
                    <p class="text-xs text-slate-400 mt-2">Excellent</p>
                </div>
                <div class="w-16 h-16 bg-amber-100 rounded-2xl flex items-center justify-center text-amber-600">
                    <i class="fas fa-star text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left: Today's Trips -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <!-- Header -->
                <div class="p-8 border-b border-slate-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-black text-slate-900">Today's Assigned Trips</h2>
                            <p class="text-sm text-slate-500 mt-1">Trips scheduled for you today</p>
                        </div>
                        <a href="{{ route('assigned.trips') }}" class="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition text-sm">
                            <i class="fas fa-list"></i> View All
                        </a>
                    </div>
                </div>

                <!-- Trips Grid -->
                <div class="p-8 space-y-4">
                    @forelse($trips as $trip)
                        <div class="group bg-gradient-to-r from-slate-50 to-transparent rounded-2xl p-6 border border-slate-100 hover:border-indigo-200 hover:shadow-md transition-all">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <!-- Trip Type & Time -->
                                    <div class="flex items-center gap-3 mb-3">
                                        <span class="inline-flex items-center px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-black">
                                            {{ $trip->trip_type }}
                                        </span>
                                        <span class="text-sm font-bold text-slate-600">
                                            <i class="fas fa-clock mr-1 text-indigo-600"></i>{{ date('H:i', strtotime($trip->date_time)) }}
                                        </span>
                                    </div>

                                    <!-- Route -->
                                    <div class="space-y-2">
                                        <div class="flex items-center gap-3">
                                            <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                                            <p class="font-black text-slate-900">{{ $trip->pickup_location }}</p>
                                        </div>
                                        <div class="flex items-center gap-3 border-l-2 border-dashed border-slate-200 ml-1 pl-4">
                                            <i class="fas fa-ellipsis-v text-slate-300 text-xs"></i>
                                            <p class="text-xs text-slate-400">{{ date('H:i', strtotime($trip->date_time)) }}</p>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <div class="w-2 h-2 rounded-full bg-red-500"></div>
                                            <p class="font-black text-slate-900">{{ $trip->drop_location }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Status Badge -->
                                <div class="ml-4">
                                    <span class="inline-flex items-center px-4 py-2 rounded-full text-xs font-bold bg-blue-100 text-blue-700">
                                        ⏳ Scheduled
                                    </span>
                                </div>
                            </div>

                            <!-- Vehicle & Driver Info -->
                            <div class="flex items-center gap-4 py-3 border-t border-slate-100 text-sm text-slate-600">
                                @if($trip->vehicle)
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-bus text-slate-400"></i>
                                    <span>Vehicle: <strong>{{ $trip->vehicle->registration_number }}</strong></span>
                                </div>
                                @endif
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-users text-slate-400"></i>
                                    <span>Capacity: <strong>{{ $trip->vehicle->capacity ?? '-' }} seats</strong></span>
                                </div>
                            </div>

                            <!-- Action Button -->
                            <button class="w-full mt-4 py-3 bg-slate-900 text-white text-sm font-bold rounded-xl hover:bg-black transition-all flex items-center justify-center gap-2">
                                <i class="fas fa-play"></i> START TRIP
                            </button>
                        </div>
                    @empty
                        <div class="bg-slate-100 rounded-2xl p-12 text-center border-2 border-dashed border-slate-200">
                            <i class="fas fa-inbox text-5xl text-slate-300 mb-4"></i>
                            <p class="text-slate-600 font-black text-lg">No trips assigned today</p>
                            <p class="text-slate-500 mt-2">Check back later for new trip assignments</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Sidebar -->
        <div class="space-y-6">
            <!-- Vehicle Info Card -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
                <h3 class="text-lg font-black text-slate-900 mb-6 flex items-center gap-2">
                    <i class="fas fa-bus text-indigo-600"></i>
                    Assigned Vehicle
                </h3>
                <div class="space-y-4">
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                        <p class="text-xs text-slate-600 font-bold uppercase mb-1">Registration</p>
                        <p class="text-lg font-black text-slate-900">BA-2345</p>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                        <p class="text-xs text-slate-600 font-bold uppercase mb-1">Model</p>
                        <p class="text-lg font-black text-slate-900">Hino 500</p>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                        <p class="text-xs text-slate-600 font-bold uppercase mb-1">Status</p>
                        <span class="inline-flex items-center px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-black">
                            ✓ Operational
                        </span>
                    </div>
                </div>
            </div>

            <!-- Performance Info -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
                <h3 class="text-lg font-black text-slate-900 mb-6 flex items-center gap-2">
                    <i class="fas fa-chart-line text-green-600"></i>
                    Performance
                </h3>
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-bold text-slate-600">On-Time Rate</span>
                            <span class="font-black text-slate-900">98.5%</span>
                        </div>
                        <div class="w-full bg-slate-200 rounded-full h-2">
                            <div class="bg-emerald-500 h-2 rounded-full" style="width: 98.5%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-bold text-slate-600">Safety Score</span>
                            <span class="font-black text-slate-900">96%</span>
                        </div>
                        <div class="w-full bg-slate-200 rounded-full h-2">
                            <div class="bg-blue-500 h-2 rounded-full" style="width: 96%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-gradient-to-br from-indigo-600 to-indigo-700 rounded-3xl shadow-lg overflow-hidden text-white">
                <div class="p-8">
                    <h3 class="text-lg font-black mb-6">Need Help?</h3>
                    <div class="space-y-3">
                        <a href="#" class="block py-2 px-3 bg-white/20 hover:bg-white/30 rounded-lg text-center font-bold transition text-sm">
                            📞 Emergency Support
                        </a>
                        <a href="{{ route('live.tracking') }}" class="block py-2 px-3 bg-white/20 hover:bg-white/30 rounded-lg text-center font-bold transition text-sm">
                            📍 Live GPS Location
                        </a>
                        <a href="#" class="block py-2 px-3 bg-white/20 hover:bg-white/30 rounded-lg text-center font-bold transition text-sm">
                            📋 Report Issue
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection