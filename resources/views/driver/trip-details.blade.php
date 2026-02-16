@extends('layouts.app')

@section('content')
<div class="p-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-black text-slate-900 mb-2">Trip Details</h1>
                <p class="text-slate-600">Trip #{{ $trip->id }}</p>
            </div>
            <a href="{{ route('assigned.trips') }}" class="text-indigo-600 hover:text-indigo-700 font-bold">
                ← Back to Trips
            </a>
        </div>
    </div>

    <!-- Status Alert -->
    <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 mb-6 flex items-start gap-4">
        <i class="fas fa-info-circle text-blue-600 text-xl mt-1"></i>
        <div>
            <p class="font-bold text-blue-900">Current Status: <span class="text-lg">{{ $trip->status }}</span></p>
            <p class="text-sm text-blue-700">Last updated: {{ $trip->updated_at->format('d M, Y H:i') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <!-- Trip Information -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 mb-6">
                <h2 class="text-lg font-black text-slate-900 mb-6">Trip Information</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-xs font-bold text-slate-500 uppercase mb-2 block">Trip Type</label>
                        <p class="text-lg font-bold text-slate-900">{{ $trip->trip_type }}</p>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500 uppercase mb-2 block">Scheduled Date & Time</label>
                        <p class="text-lg font-bold text-slate-900">{{ $trip->date_time->format('d M, Y - H:i') }}</p>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500 uppercase mb-2 block">Pickup Location</label>
                        <p class="text-base text-slate-900 font-bold">
                            <i class="fas fa-map-marker-alt text-red-600 mr-2"></i>
                            {{ $trip->pickup_location }}
                        </p>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500 uppercase mb-2 block">Drop Location</label>
                        <p class="text-base text-slate-900 font-bold">
                            <i class="fas fa-map-pin text-green-600 mr-2"></i>
                            {{ $trip->drop_location }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Vehicle Information -->
            @if($trip->vehicle)
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 mb-6">
                <h2 class="text-lg font-black text-slate-900 mb-6">Vehicle Information</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-xs font-bold text-slate-500 uppercase mb-2 block">Registration Number</label>
                        <p class="text-lg font-bold text-slate-900">{{ $trip->vehicle->registration_number }}</p>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500 uppercase mb-2 block">Model</label>
                        <p class="text-lg font-bold text-slate-900">{{ $trip->vehicle->model }} ({{ $trip->vehicle->year }})</p>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500 uppercase mb-2 block">Capacity</label>
                        <p class="text-lg font-bold text-slate-900">{{ $trip->vehicle->capacity }} Passengers</p>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-500 uppercase mb-2 block">Fuel Type</label>
                        <p class="text-lg font-bold text-slate-900">{{ $trip->vehicle->fuel_type }}</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Report Issue -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                <h2 class="text-lg font-black text-slate-900 mb-4">Report an Issue</h2>
                <form action="{{ route('trip.report.issue', $trip->id) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <textarea name="issue" placeholder="Describe the issue you're facing..." class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="w-full px-4 py-3 bg-red-600 text-white rounded-lg font-bold hover:bg-red-700 transition">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        Report Issue
                    </button>
                </form>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <!-- Quick Status Update -->
            <div class="bg-gradient-to-br from-indigo-600 to-indigo-700 rounded-2xl p-6 text-white mb-6">
                <h3 class="text-lg font-black mb-4">Update Status</h3>
                <form action="{{ route('trip.status.update', $trip->id) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <select name="status" class="w-full px-4 py-2 rounded-lg text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white">
                        <option value="Scheduled" {{ $trip->status === 'Scheduled' ? 'selected' : '' }}>Scheduled</option>
                        <option value="In Progress" {{ $trip->status === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="Completed" {{ $trip->status === 'Completed' ? 'selected' : '' }}>Completed</option>
                        <option value="Cancelled" {{ $trip->status === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <button type="submit" class="w-full px-4 py-2 bg-white text-indigo-600 rounded-lg font-bold hover:bg-indigo-50 transition">
                        Update Status
                    </button>
                </form>
            </div>

            <!-- Trip Summary -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 mb-6">
                <h3 class="text-lg font-black text-slate-900 mb-4">Summary</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                        <span class="text-slate-600">Status</span>
                        <span class="font-bold text-slate-900">{{ $trip->status }}</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                        <span class="text-slate-600">Created</span>
                        <span class="font-bold text-slate-900 text-sm">{{ $trip->created_at->format('d M, Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-600">Last Updated</span>
                        <span class="font-bold text-slate-900 text-sm">{{ $trip->updated_at->format('d M, Y H:i') }}</span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="space-y-3">
                <a href="{{ route('live.tracking') }}" class="w-full px-4 py-3 bg-slate-900 text-white rounded-lg font-bold hover:bg-slate-800 transition flex items-center justify-center gap-2">
                    <i class="fas fa-map-marked-alt"></i>
                    Live Tracking
                </a>
                <a href="{{ route('assigned.trips') }}" class="w-full px-4 py-3 border border-slate-200 text-slate-900 rounded-lg font-bold hover:bg-slate-50 transition flex items-center justify-center gap-2">
                    <i class="fas fa-arrow-left"></i>
                    Back to Trips
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
