@extends('layouts.app')

@section('content')
<div class="p-6 bg-white">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">My Trips</h1>
        <p class="text-slate-500 text-sm mt-1">Your assigned trips</p>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-slate-50 border border-slate-200 rounded-lg p-4">
            <p class="text-xs font-bold text-slate-500 mb-1">Total Trips</p>
            <h3 class="text-2xl font-bold text-slate-900">{{ count($trips) }}</h3>
        </div>
        <div class="bg-slate-50 border border-slate-200 rounded-lg p-4">
            <p class="text-xs font-bold text-slate-500 mb-1">Completed</p>
            <h3 class="text-2xl font-bold text-emerald-600">
                @php
                    $completedCount = 0;
                    foreach($trips as $trip) {
                        if($trip->status == 'Completed') $completedCount++;
                    }
                @endphp
                {{ $completedCount }}
            </h3>
        </div>
        <div class="bg-slate-50 border border-slate-200 rounded-lg p-4">
            <p class="text-xs font-bold text-slate-500 mb-1">In Progress</p>
            <h3 class="text-2xl font-bold text-amber-600">
                @php
                    $inProgressCount = 0;
                    foreach($trips as $trip) {
                        if($trip->status == 'In Progress') $inProgressCount++;
                    }
                @endphp
                {{ $inProgressCount }}
            </h3>
        </div>
        <div class="bg-slate-50 border border-slate-200 rounded-lg p-4">
            <p class="text-xs font-bold text-slate-500 mb-1">Upcoming</p>
            <h3 class="text-2xl font-bold text-blue-600">
                @php
                    $scheduledCount = 0;
                    foreach($trips as $trip) {
                        if($trip->status == 'Scheduled') $scheduledCount++;
                    }
                @endphp
                {{ $scheduledCount }}
            </h3>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="mb-6 flex items-center gap-3">
        <div class="flex-1 relative">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
            <input type="search" placeholder="Search by location..." class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <select class="px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-semibold text-slate-600">
            <option value="">All Status</option>
            <option value="Scheduled">Scheduled</option>
            <option value="In Progress">In Progress</option>
            <option value="Completed">Completed</option>
            <option value="Cancelled">Cancelled</option>
        </select>
    </div>

    <!-- Trips List -->
    <div class="space-y-3">
        @if($trips->count() > 0)
            @foreach($trips as $trip)
            <div class="bg-slate-50 border border-slate-200 rounded-lg overflow-hidden hover:border-blue-300 transition">
                <div class="p-4">
                    <div class="flex items-start justify-between">
                        <!-- Trip Info -->
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-xs font-bold bg-blue-100 text-blue-700 px-2 py-1 rounded">Trip #{{ $trip->id }}</span>
                                <span class="text-xs font-bold bg-slate-200 text-slate-700 px-2 py-1 rounded">{{ $trip->trip_type }}</span>
                            </div>
                            
                            <!-- Route -->
                            <div class="flex items-center gap-2 mb-3 text-sm">
                                <span class="font-semibold text-slate-900">{{ $trip->pickup_location }}</span>
                                <span class="text-slate-400">→</span>
                                <span class="font-semibold text-slate-900">{{ $trip->drop_location }}</span>
                            </div>

                            <!-- Details -->
                            <div class="grid grid-cols-4 gap-2 text-xs">
                                <div>
                                    <p class="text-slate-500 font-bold">Date</p>
                                    <p class="font-semibold">{{ \Carbon\Carbon::parse($trip->date_time)->format('M d') }}</p>
                                </div>
                                <div>
                                    <p class="text-slate-500 font-bold">Time</p>
                                    <p class="font-semibold">{{ \Carbon\Carbon::parse($trip->date_time)->format('g:i A') }}</p>
                                </div>
                                <div>
                                    <p class="text-slate-500 font-bold">Vehicle</p>
                                    <p class="font-semibold">{{ $trip->vehicle->registration_number ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <p class="text-slate-500 font-bold">Seat(s)</p>
                                    <p class="font-semibold">{{ $trip->vehicle->capacity ?? '0' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Status & Actions -->
                        <div class="ml-4 flex flex-col items-end gap-2">
                            <span class="text-xs font-bold px-3 py-1 rounded-full
                                {{ $trip->status == 'Completed' ? 'bg-emerald-100 text-emerald-700' :
                                   ($trip->status == 'In Progress' ? 'bg-amber-100 text-amber-700' :
                                   ($trip->status == 'Scheduled' ? 'bg-blue-100 text-blue-700' : 'bg-red-100 text-red-700')) }}">
                                {{ $trip->status }}
                            </span>
                            
                            <div class="flex gap-2">
                                @if($trip->status == 'Scheduled')
                                    <button class="text-xs px-3 py-1 bg-green-600 text-white rounded font-semibold hover:bg-green-700">Start</button>
                                @elseif($trip->status == 'In Progress')
                                    <button class="text-xs px-3 py-1 bg-blue-600 text-white rounded font-semibold hover:bg-blue-700">Map</button>
                                    <button class="text-xs px-3 py-1 bg-indigo-600 text-white rounded font-semibold hover:bg-indigo-700">Complete</button>
                                @endif
                                <button class="text-xs px-3 py-1 bg-slate-200 text-slate-700 rounded font-semibold hover:bg-slate-300">Details</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        @else
        <!-- Empty State -->
        <div class="bg-slate-50 border-2 border-dashed border-slate-300 rounded-lg p-12 text-center">
            <i class="fas fa-inbox text-4xl text-slate-300 mb-3 block"></i>
            <p class="text-slate-600 font-semibold">No trips assigned yet</p>
            <p class="text-slate-500 text-sm mt-1">Check back soon for new assignments!</p>
        </div>
        @endif
    </div>

    <!-- Pagination -->
    @if(method_exists($trips, 'hasPages') && $trips->hasPages())
        <div class="mt-6 flex justify-center">
            {{ $trips->links() }}
        </div>
    @endif
</div>
