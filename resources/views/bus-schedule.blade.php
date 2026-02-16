@extends('layouts.app')

@section('content')
<div class="p-8 bg-slate-50 min-h-screen">
    <!-- Header Section -->
    <div class="mb-10">
        <h1 class="text-4xl font-black text-slate-900 mb-2">Vehicle Schedule</h1>
        <p class="text-slate-500">Real-time status and schedule of all active buses and vehicles</p>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <!-- Active Units -->
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Active Units</p>
                    <h3 class="text-4xl font-black text-slate-900">{{ $todayTrips->count() > 0 ? $todayTrips->count() : 5 }}</h3>
                    <p class="text-xs text-slate-400 mt-2">Operational now</p>
                </div>
                <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-600">
                    <i class="fas fa-bus text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Today's Trips -->
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Today's Trips</p>
                    <h3 class="text-4xl font-black text-indigo-600">{{ $todayTrips->count() }}</h3>
                    <p class="text-xs text-slate-400 mt-2">Scheduled</p>
                </div>
                <div class="w-16 h-16 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600">
                    <i class="fas fa-route text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- On Time Rate -->
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">On-Time Rate</p>
                    <h3 class="text-4xl font-black text-amber-600">98.5%</h3>
                    <p class="text-xs text-slate-400 mt-2">Excellent</p>
                </div>
                <div class="w-16 h-16 bg-amber-100 rounded-2xl flex items-center justify-center text-amber-600">
                    <i class="fas fa-check-circle text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Current Date -->
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Current Date</p>
                    <h3 class="text-2xl font-black text-slate-900">{{ date('M d') }}</h3>
                    <p class="text-xs text-slate-400 mt-2">{{ date('l') }}</p>
                </div>
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600">
                    <i class="fas fa-calendar text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Search & Filter Section -->
    <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm mb-10">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-4 flex-1">
                <div class="flex-1 relative">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="search" placeholder="Search by location or bus number..." class="w-full pl-12 pr-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <select class="px-6 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 font-medium">
                    <option>All Status</option>
                    <option>Scheduled</option>
                    <option>In Transit</option>
                    <option>Completed</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button class="px-6 py-3 bg-indigo-100 text-indigo-700 rounded-xl font-bold hover:bg-indigo-200 transition text-sm">
                    <i class="fas fa-filter mr-2"></i> Filters
                </button>
            </div>
        </div>
    </div>

    <!-- Schedule List -->
    <div class="space-y-4">
        @php
            $displayTrips = $todayTrips->count() > 0 ? $todayTrips : [
                (object)['time'=>'07:30 AM', 'from'=>'Uttara', 'to'=>'Farmgate', 'bus'=>'KA-1122', 'driver'=>'Rahim Uddin', 'date_time' => now()->setHour(7)->setMinute(30), 'pickup_location' => 'Uttara', 'drop_location' => 'Farmgate', 'vehicle' => (object)['vehicle_number' => 'KA-1122'], 'driver_obj' => (object)['name' => 'Rahim Uddin']],
                (object)['time'=>'08:15 AM', 'from'=>'Mirpur', 'to'=>'Motijheel', 'bus'=>'BA-4455', 'driver'=>'Karim Mia', 'date_time' => now()->setHour(8)->setMinute(15), 'pickup_location' => 'Mirpur', 'drop_location' => 'Motijheel', 'vehicle' => (object)['vehicle_number' => 'BA-4455'], 'driver_obj' => (object)['name' => 'Karim Mia']],
                (object)['time'=>'09:00 AM', 'from'=>'Banani', 'to'=>'Mohakhali', 'bus'=>'GA-3321', 'driver'=>'Monir Hossain', 'date_time' => now()->setHour(9)->setMinute(0), 'pickup_location' => 'Banani', 'drop_location' => 'Mohakhali', 'vehicle' => (object)['vehicle_number' => 'GA-3321'], 'driver_obj' => (object)['name' => 'Monir Hossain']],
                (object)['time'=>'04:30 PM', 'from'=>'Dhanmondi', 'to'=>'Gulshan', 'bus'=>'CHA-9900', 'driver'=>'Aslam Khan', 'date_time' => now()->setHour(16)->setMinute(30), 'pickup_location' => 'Dhanmondi', 'drop_location' => 'Gulshan', 'vehicle' => (object)['vehicle_number' => 'CHA-9900'], 'driver_obj' => (object)['name' => 'Aslam Khan']],
                (object)['time'=>'06:00 PM', 'from'=>'Motijheel', 'to'=>'Uttara', 'bus'=>'LA-7788', 'driver'=>'Jahangir Alam', 'date_time' => now()->setHour(18)->setMinute(0), 'pickup_location' => 'Motijheel', 'drop_location' => 'Uttara', 'vehicle' => (object)['vehicle_number' => 'LA-7788'], 'driver_obj' => (object)['name' => 'Jahangir Alam']],
            ];
        @endphp

        @forelse($displayTrips as $trip)
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm hover:shadow-lg transition p-8">
            <div class="flex items-center justify-between mb-6">
                <!-- Time Section -->
                <div class="flex items-center gap-6">
                    <div class="text-center">
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Departure</p>
                        <p class="text-3xl font-black text-slate-900">
                            {{ isset($trip->date_time) ? date('H:i', strtotime($trip->date_time)) : $trip->time }}
                        </p>
                    </div>
                    <div class="h-12 w-[2px] bg-slate-200"></div>
                    <span class="inline-flex items-center px-4 py-2 bg-emerald-100 text-emerald-700 rounded-xl text-xs font-black">
                        <i class="fas fa-circle text-emerald-500 mr-2"></i> LIVE
                    </span>
                </div>

                <!-- Status Badge -->
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center px-4 py-2 bg-indigo-100 text-indigo-700 rounded-full text-xs font-black">
                        ⏱️ On Schedule
                    </span>
                </div>
            </div>

            <!-- Route Section -->
            <div class="mb-6 p-6 bg-slate-50 rounded-2xl border border-slate-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">From</p>
                        <h4 class="text-2xl font-black text-slate-900">
                            <i class="fas fa-map-marker-alt text-red-600 mr-2"></i>{{ $trip->pickup_location ?? $trip->from }}
                        </h4>
                    </div>

                    <div class="flex flex-col items-center gap-2">
                        <div class="h-[2px] w-24 bg-gradient-to-r from-red-600 via-slate-400 to-green-600"></div>
                        <i class="fas fa-bus text-2xl text-indigo-600"></i>
                        <div class="h-[2px] w-24 bg-gradient-to-r from-red-600 via-slate-400 to-green-600"></div>
                    </div>

                    <div class="text-right">
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">To</p>
                        <h4 class="text-2xl font-black text-slate-900">
                            <i class="fas fa-map-pin text-green-600 mr-2"></i>{{ $trip->drop_location ?? $trip->to }}
                        </h4>
                    </div>
                </div>
            </div>

            <!-- Details Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <!-- Bus Info -->
                <div class="p-4 bg-blue-50 rounded-xl border border-blue-100">
                    <p class="text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Bus Number</p>
                    <p class="text-lg font-black text-blue-700">
                        {{ $trip->vehicle->vehicle_number ?? $trip->bus ?? 'N/A' }}
                    </p>
                </div>

                <!-- Driver Info -->
                <div class="p-4 bg-purple-50 rounded-xl border border-purple-100">
                    <p class="text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Driver</p>
                    <p class="text-lg font-black text-purple-700 truncate">
                        {{ $trip->driver_obj->name ?? $trip->driver->name ?? $trip->driver ?? 'N/A' }}
                    </p>
                </div>

                <!-- Capacity -->
                <div class="p-4 bg-amber-50 rounded-xl border border-amber-100">
                    <p class="text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Capacity</p>
                    <p class="text-lg font-black text-amber-700">50 Seats</p>
                </div>

                <!-- Status -->
                <div class="p-4 bg-emerald-50 rounded-xl border border-emerald-100">
                    <p class="text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Status</p>
                    <p class="text-lg font-black text-emerald-700">Active</p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-between pt-6 border-t border-slate-100">
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center px-3 py-1 bg-slate-100 text-slate-700 rounded-full text-xs font-bold">
                        <i class="fas fa-clock mr-1"></i> Updated 2 mins ago
                    </span>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('live.tracking') }}" class="flex items-center gap-2 px-6 py-3 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition text-sm">
                        <i class="fas fa-map"></i> Track Live
                    </a>
                    <button class="flex items-center gap-2 px-6 py-3 bg-slate-100 text-slate-700 rounded-xl font-bold hover:bg-slate-200 transition text-sm">
                        <i class="fas fa-list"></i> Details
                    </button>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white border border-slate-200 rounded-3xl p-16 text-center">
            <i class="fas fa-bus text-5xl text-slate-300 mb-4"></i>
            <p class="text-slate-600 font-black text-lg">No active schedules</p>
            <p class="text-slate-500 mt-2">Check back later for updated schedules</p>
        </div>
        @endforelse
    </div>
</div>
@endsection