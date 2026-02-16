@extends('layouts.app')

@section('content')
<div class="p-8 bg-slate-50 min-h-screen">
    <!-- Header Section -->
    <div class="mb-8">
        <h1 class="text-4xl font-black text-slate-900 mb-2">My Transportation Schedules</h1>
        <p class="text-slate-500">View all your assigned trips and transportation schedules</p>
    </div>

    <!-- Search & Filter Card -->
    <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm mb-8">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-4 flex-1">
                <div class="flex-1 relative">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="search" placeholder="Search by location..." class="w-full pl-12 pr-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>
            <a href="{{ route('trainee.dashboard') }}" class="flex items-center gap-2 px-6 py-3 text-indigo-600 hover:bg-indigo-50 rounded-xl font-bold transition">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Total Schedules</p>
                    <h3 class="text-3xl font-black text-slate-900">{{ $schedules->count() }}</h3>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600">
                    <i class="fas fa-list text-lg"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Completed</p>
                    <h3 class="text-3xl font-black text-emerald-600">{{ $schedules->where('status', 'Completed')->count() }}</h3>
                </div>
                <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-600">
                    <i class="fas fa-check-circle text-lg"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Upcoming</p>
                    <h3 class="text-3xl font-black text-amber-600">{{ $schedules->where('status', 'Scheduled')->count() }}</h3>
                </div>
                <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center text-amber-600">
                    <i class="fas fa-clock text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Schedules List -->
    <div class="space-y-4">
        @forelse($schedules as $schedule)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-lg transition p-6">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <!-- Header with badges -->
                    <div class="flex items-center gap-3 mb-4 flex-wrap">
                        <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700">
                            <i class="fas fa-tag mr-2"></i>{{ $schedule->trip_type }}
                        </span>
                        <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                            <i class="fas fa-calendar-alt mr-2"></i>{{ $schedule->date_time->format('M d, Y') }}
                        </span>
                        <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                            <i class="fas fa-clock mr-2"></i>{{ $schedule->date_time->format('H:i') }}
                        </span>
                    </div>
                    
                    <!-- Route -->
                    <h3 class="text-xl font-black text-slate-900 mb-4">
                        <i class="fas fa-map-marker-alt text-red-600 mr-2"></i>{{ $schedule->pickup_location }} 
                        <i class="fas fa-arrow-right text-indigo-600 mx-2"></i>
                        <i class="fas fa-map-pin text-green-600 mr-2"></i>{{ $schedule->drop_location }}
                    </h3>
                    
                    <!-- Details Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <span class="text-slate-600 text-xs font-bold uppercase">Pickup Time</span>
                            <p class="font-black text-slate-900 text-lg mt-1">{{ $schedule->date_time->format('H:i') }}</p>
                        </div>
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <span class="text-slate-600 text-xs font-bold uppercase">Driver</span>
                            <p class="font-black text-slate-900 text-lg mt-1">
                                @if($schedule->driver)
                                    {{ $schedule->driver->name }}
                                @else
                                    <span class="text-slate-400">Not assigned</span>
                                @endif
                            </p>
                        </div>
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <span class="text-slate-600 text-xs font-bold uppercase">Vehicle</span>
                            <p class="font-black text-slate-900 text-lg mt-1">
                                @if($schedule->vehicle)
                                    {{ $schedule->vehicle->registration_number }}
                                @else
                                    <span class="text-slate-400">Not assigned</span>
                                @endif
                            </p>
                        </div>
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <span class="text-slate-600 text-xs font-bold uppercase">Capacity</span>
                            <p class="font-black text-slate-900 text-lg mt-1">
                                @if($schedule->vehicle)
                                    {{ $schedule->vehicle->capacity }} seats
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Status Badge -->
                <div class="ml-4 flex flex-col items-end gap-2">
                    <div class="text-right">
                        <p class="text-xs text-slate-500 uppercase font-bold mb-2">Status</p>
                        <span class="inline-flex items-center px-4 py-2 rounded-full text-xs font-bold 
                            {{ $schedule->status === 'Completed' ? 'bg-emerald-100 text-emerald-700' : 
                               ($schedule->status === 'In Progress' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                            @if($schedule->status === 'Completed')
                                <i class="fas fa-check-circle mr-1"></i> Completed
                            @elseif($schedule->status === 'In Progress')
                                <i class="fas fa-spinner animate-spin mr-1"></i> In Progress
                            @else
                                <i class="fas fa-calendar-check mr-1"></i> Scheduled
                            @endif
                        </span>
                    </div>
                    <a href="#" class="text-indigo-600 hover:text-indigo-700 font-bold text-sm flex items-center gap-1 mt-2">
                        View Details <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-slate-100 rounded-2xl p-16 text-center border-2 border-dashed border-slate-200">
            <i class="fas fa-inbox text-5xl text-slate-400 mb-4"></i>
            <p class="text-slate-600 font-black text-lg">No schedules yet</p>
            <p class="text-slate-500 mt-2">Check back soon for assigned transportation schedules</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($schedules->hasPages())
    <div class="mt-8 flex justify-center">
        {{ $schedules->links() }}
    </div>
    @endif
</div>
@endsection
