@extends('layouts.app')

@section('content')
<div class="p-8 bg-slate-50 min-h-screen">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-black text-slate-900 mb-2">My Assigned Trips</h1>
        <p class="text-slate-500">Manage and track all your transportation assignments</p>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Total Trips</p>
                    <h3 class="text-3xl font-black text-slate-900">{{ $trips->count() }}</h3>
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
                    <h3 class="text-3xl font-black text-emerald-600">{{ $trips->where('status', 'Completed')->count() }}</h3>
                </div>
                <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-600">
                    <i class="fas fa-check-circle text-lg"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">In Progress</p>
                    <h3 class="text-3xl font-black text-blue-600">{{ $trips->where('status', 'In Progress')->count() }}</h3>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600">
                    <i class="fas fa-spinner text-lg"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Scheduled</p>
                    <h3 class="text-3xl font-black text-amber-600">{{ $trips->where('status', 'Scheduled')->count() }}</h3>
                </div>
                <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center text-amber-600">
                    <i class="fas fa-calendar text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters & Actions -->
    <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm mb-8">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-4 flex-1">
                <div class="flex-1 relative">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="search" placeholder="Search trips by location..." class="w-full pl-12 pr-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <select class="px-6 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 font-medium">
                    <option>All Statuses</option>
                    <option>Scheduled</option>
                    <option>In Progress</option>
                    <option>Completed</option>
                    <option>Cancelled</option>
                </select>
            </div>
            <a href="{{ route('driver.dashboard') }}" class="flex items-center gap-2 px-6 py-3 text-indigo-600 hover:bg-indigo-50 rounded-xl font-bold transition">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Trips List -->
    <div class="space-y-4">
        @forelse($trips as $trip)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-lg transition p-6">
            <div class="flex items-start justify-between">
                <!-- Left Content -->
                <div class="flex-1">
                    <!-- Header with badges -->
                    <div class="flex items-center gap-3 mb-4 flex-wrap">
                        <span class="inline-flex items-center px-4 py-1.5 bg-indigo-100 text-indigo-700 rounded-full text-xs font-black">
                            <i class="fas fa-tag mr-2"></i>{{ $trip->trip_type }}
                        </span>
                        <span class="inline-flex items-center px-4 py-1.5 bg-slate-100 text-slate-700 rounded-full text-xs font-black">
                            <i class="fas fa-calendar-alt mr-2"></i>{{ $trip->date_time->format('M d, Y') }}
                        </span>
                        <span class="inline-flex items-center px-4 py-1.5 bg-slate-100 text-slate-700 rounded-full text-xs font-black">
                            <i class="fas fa-clock mr-2"></i>{{ $trip->date_time->format('H:i') }}
                        </span>
                    </div>

                    <!-- Route -->
                    <h3 class="text-lg font-black text-slate-900 mb-4">
                        <i class="fas fa-map-marker-alt text-red-600 mr-2"></i>{{ $trip->pickup_location }}
                        <i class="fas fa-arrow-right text-indigo-600 mx-2"></i>
                        <i class="fas fa-map-pin text-green-600 mr-2"></i>{{ $trip->drop_location }}
                    </h3>

                    <!-- Details Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                            <p class="text-xs text-slate-600 font-bold uppercase mb-1">Trip ID</p>
                            <p class="font-black text-slate-900">#{{ $trip->id }}</p>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                            <p class="text-xs text-slate-600 font-bold uppercase mb-1">Vehicle</p>
                            <p class="font-black text-slate-900">
                                @if($trip->vehicle)
                                    {{ $trip->vehicle->registration_number }}
                                @else
                                    <span class="text-slate-400">Not assigned</span>
                                @endif
                            </p>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                            <p class="text-xs text-slate-600 font-bold uppercase mb-1">Capacity</p>
                            <p class="font-black text-slate-900">
                                @if($trip->vehicle)
                                    {{ $trip->vehicle->capacity }} seats
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </p>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                            <p class="text-xs text-slate-600 font-bold uppercase mb-1">Distance</p>
                            <p class="font-black text-slate-900">— km</p>
                        </div>
                    </div>
                </div>

                <!-- Right Actions -->
                <div class="ml-4 flex flex-col items-end gap-2">
                    <!-- Status Badge -->
                    <span class="inline-flex items-center px-4 py-2 rounded-full text-xs font-bold 
                        {{ $trip->status === 'Completed' ? 'bg-emerald-100 text-emerald-700' : 
                           ($trip->status === 'In Progress' ? 'bg-blue-100 text-blue-700' : 
                           ($trip->status === 'Cancelled' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700')) }}">
                        @if($trip->status === 'Completed')
                            <i class="fas fa-check-circle mr-1"></i> Completed
                        @elseif($trip->status === 'In Progress')
                            <i class="fas fa-spinner animate-spin mr-1"></i> In Progress
                        @elseif($trip->status === 'Cancelled')
                            <i class="fas fa-times-circle mr-1"></i> Cancelled
                        @else
                            <i class="fas fa-calendar-check mr-1"></i> Scheduled
                        @endif
                    </span>

                    <!-- Action Buttons -->
                    <div class="flex gap-2 mt-2">
                        <a href="{{ route('trip.details', $trip->id) }}" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-xl hover:bg-slate-200 transition text-sm font-bold flex items-center gap-1">
                            <i class="fas fa-eye"></i> View
                        </a>
                        @if($trip->status !== 'Completed' && $trip->status !== 'Cancelled')
                        <button onclick="updateStatus({{ $trip->id }})" class="px-4 py-2 bg-indigo-100 text-indigo-700 rounded-xl hover:bg-indigo-200 transition text-sm font-bold flex items-center gap-1">
                            <i class="fas fa-edit"></i> Update
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white border border-slate-200 rounded-2xl p-16 text-center">
            <i class="fas fa-inbox text-5xl text-slate-300 mb-4"></i>
            <p class="text-slate-600 font-black text-lg">No trips assigned yet</p>
            <p class="text-slate-500 mt-2">Check back later for new trip assignments</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($trips->hasPages())
    <div class="mt-8 flex justify-center">
        {{ $trips->links() }}
    </div>
    @endif
</div>

<!-- Update Status Modal -->
<div id="statusModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-3xl p-8 max-w-md w-full shadow-2xl">
        <h2 class="text-2xl font-black text-slate-900 mb-6">Update Trip Status</h2>
        <form id="statusForm" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-6">
                <label class="block text-sm font-black text-slate-700 uppercase mb-3">New Status</label>
                <select name="status" class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 font-bold">
                    <option value="Scheduled">Scheduled</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Completed">Completed</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="closeModal()" class="flex-1 px-4 py-3 border border-slate-200 rounded-xl font-black text-slate-700 hover:bg-slate-50 transition">
                    Cancel
                </button>
                <button type="submit" class="flex-1 px-4 py-3 bg-indigo-600 text-white rounded-xl font-black hover:bg-indigo-700 transition">
                    Update Status
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function updateStatus(tripId) {
    const modal = document.getElementById('statusModal');
    const form = document.getElementById('statusForm');
    form.action = `/trip/${tripId}/status`;
    modal.classList.remove('hidden');
}

function closeModal() {
    document.getElementById('statusModal').classList.add('hidden');
}

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    const modal = document.getElementById('statusModal');
    if (event.target === modal) {
        closeModal();
    }
});
</script>
@endsection
