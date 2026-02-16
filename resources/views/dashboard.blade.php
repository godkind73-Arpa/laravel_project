@extends('layouts.app')

@section('content')
<div class="p-8 bg-slate-50 min-h-screen">
    <!-- Header Section -->
    <div class="mb-8">
        <h1 class="text-4xl font-black text-slate-900 mb-2">Transport Dashboard</h1>
        <p class="text-slate-500">Overview of your transportation fleet and operations</p>
    </div>
    
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Vehicles -->
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Total Vehicles</p>
                    <h3 class="text-3xl font-black text-slate-900">{{ $totalVehicles ?? 0 }}</h3>
                    <p class="text-xs text-slate-400 mt-2">In fleet</p>
                </div>
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600">
                    <i class="fas fa-truck text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Active Trips -->
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Active Trips</p>
                    <h3 class="text-3xl font-black text-slate-900">{{ $activeTrips ?? 0 }}</h3>
                    <p class="text-xs text-slate-400 mt-2">Currently running</p>
                </div>
                <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-600">
                    <i class="fas fa-route text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Available Drivers -->
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Available Drivers</p>
                    <h3 class="text-3xl font-black text-slate-900">{{ $availableDrivers ?? 0 }}</h3>
                    <p class="text-xs text-slate-400 mt-2">Ready for duty</p>
                </div>
                <div class="w-16 h-16 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600">
                    <i class="fas fa-user-tie text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Trips -->
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Total Trips</p>
                    <h3 class="text-3xl font-black text-slate-900">{{ $totalTrips ?? 0 }}</h3>
                    <p class="text-xs text-slate-400 mt-2">All records</p>
                </div>
                <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center text-purple-600">
                    <i class="fas fa-history text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left Side: Live Tracking Map -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <!-- Header -->
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-black text-slate-900">Live Vehicle Tracking</h2>
                        <p class="text-sm text-slate-500 mt-1">Real-time GPS tracking of all vehicles</p>
                    </div>
                    <div class="flex gap-2">
                        <button class="w-10 h-10 rounded-full bg-slate-100 hover:bg-indigo-600 hover:text-white flex items-center justify-center transition text-slate-600">
                            <i class="fas fa-chevron-left text-sm"></i>
                        </button>
                        <button class="w-10 h-10 rounded-full bg-slate-100 hover:bg-indigo-600 hover:text-white flex items-center justify-center transition text-slate-600">
                            <i class="fas fa-chevron-right text-sm"></i>
                        </button>
                    </div>
                </div>

                <!-- Map Container -->
                <div class="relative h-[500px] bg-gradient-to-br from-slate-100 to-slate-50 overflow-hidden">
                    <!-- Map Placeholder with Leaflet Integration -->
                    <div id="map" class="w-full h-full"></div>
                    
                    <!-- Legend -->
                    <div class="absolute bottom-4 left-4 bg-white rounded-2xl shadow-lg p-4 border border-slate-200">
                        <h4 class="text-sm font-bold text-slate-900 mb-3">Status Legend</h4>
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                <span class="text-xs text-slate-600">On Time</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                                <span class="text-xs text-slate-600">Delayed</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                <span class="text-xs text-slate-600">Issue</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Trips Table -->
                <div class="p-6 border-t border-slate-100">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-slate-900">Recent Trips</h3>
                        <a href="{{ route('planning') }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-700">View All →</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-xs font-bold text-slate-500 uppercase border-b border-slate-100">
                                    <th class="pb-3 text-left">Trip ID</th>
                                    <th class="pb-3 text-left">Vehicle</th>
                                    <th class="pb-3 text-left">Driver</th>
                                    <th class="pb-3 text-left">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentTrips ?? [] as $trip)
                                <tr class="border-b border-slate-50 hover:bg-slate-50 transition">
                                    <td class="py-3 font-bold text-slate-900">#{{ $trip->id }}</td>
                                    <td class="py-3 text-slate-600">
                                        @if($trip->vehicle)
                                            {{ $trip->vehicle->registration_number }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="py-3 text-slate-600">
                                        @if($trip->driver)
                                            {{ $trip->driver->name }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold
                                            {{ $trip->status === 'Completed' ? 'bg-green-100 text-green-700' : 
                                               ($trip->status === 'In Progress' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-700') }}">
                                            {{ $trip->status }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <!-- Sample Trip 1 -->
                                <tr class="border-b border-slate-50 hover:bg-slate-50 transition">
                                    <td class="py-3 font-bold text-slate-900">#10045</td>
                                    <td class="py-3 text-slate-600">GD-6565</td>
                                    <td class="py-3 text-slate-600">Donald Trump</td>
                                    <td class="py-3">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                            Completed
                                        </span>
                                    </td>
                                </tr>
                                <!-- Sample Trip 2 -->
                                <tr class="border-b border-slate-50 hover:bg-slate-50 transition">
                                    <td class="py-3 font-bold text-slate-900">#10046</td>
                                    <td class="py-3 text-slate-600">GD-5567</td>
                                    <td class="py-3 text-slate-600">Sumon</td>
                                    <td class="py-3">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700">
                                            In Progress
                                        </span>
                                    </td>
                                </tr>
                                <!-- Sample Trip 3 -->
                                <tr class="border-b border-slate-50 hover:bg-slate-50 transition">
                                    <td class="py-3 font-bold text-slate-900">#10047</td>
                                    <td class="py-3 text-slate-600">GD-6666</td>
                                    <td class="py-3 text-slate-600">Fatima Khan</td>
                                    <td class="py-3">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                                            Scheduled
                                        </span>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Vehicle Info Cards -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Vehicle Status Overview -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6">
                <h3 class="text-lg font-black text-slate-900 mb-4">Fleet Status</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-2xl border border-green-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                            <span class="text-sm font-bold text-slate-900">On Schedule</span>
                        </div>
                        <span class="text-lg font-black text-green-600">{{ $vehicles->where('status', 'Active')->count() ?? 0 }}</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-2xl border border-yellow-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center">
                                <i class="fas fa-clock text-yellow-600"></i>
                            </div>
                            <span class="text-sm font-bold text-slate-900">Delayed</span>
                        </div>
                        <span class="text-lg font-black text-yellow-600">0</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-red-50 rounded-2xl border border-red-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                                <i class="fas fa-exclamation text-red-600"></i>
                            </div>
                            <span class="text-sm font-bold text-slate-900">Issues</span>
                        </div>
                        <span class="text-lg font-black text-red-600">0</span>
                    </div>
                </div>
            </div>

            <!-- Top Vehicles -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6">
                <h3 class="text-lg font-black text-slate-900 mb-4">Active Vehicles</h3>
                <div class="space-y-3 max-h-96 overflow-y-auto">
                    @forelse($vehicles ?? [] as $vehicle)
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:border-indigo-300 hover:bg-indigo-50 transition cursor-pointer">
                        <div class="flex items-start justify-between mb-2">
                            <div>
                                <p class="font-bold text-slate-900">{{ $vehicle->registration_number }}</p>
                                <p class="text-xs text-slate-500">{{ $vehicle->model }}</p>
                            </div>
                            <span class="px-2 py-1 text-xs font-bold rounded-full 
                                {{ $vehicle->status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700' }}">
                                {{ $vehicle->status }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-600 space-y-1">
                            <p><i class="fas fa-users mr-2 text-indigo-600"></i>Capacity: {{ $vehicle->capacity }} seats</p>
                            <p><i class="fas fa-gas-pump mr-2 text-amber-600"></i>{{ $vehicle->fuel_type }}</p>
                        </div>
                    </div>
                    @empty
                    <!-- Sample Vehicle 1 -->
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:border-indigo-300 hover:bg-indigo-50 transition cursor-pointer">
                        <div class="flex items-start justify-between mb-2">
                            <div>
                                <p class="font-bold text-slate-900">GD-6565</p>
                                <p class="text-xs text-slate-500">Hino Bus 2023</p>
                            </div>
                            <span class="px-2 py-1 text-xs font-bold rounded-full bg-green-100 text-green-700">
                                Active
                            </span>
                        </div>
                        <div class="text-xs text-slate-600 space-y-1">
                            <p><i class="fas fa-users mr-2 text-indigo-600"></i>Capacity: 50 seats</p>
                            <p><i class="fas fa-gas-pump mr-2 text-amber-600"></i>Diesel</p>
                        </div>
                    </div>
                    <!-- Sample Vehicle 2 -->
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:border-indigo-300 hover:bg-indigo-50 transition cursor-pointer">
                        <div class="flex items-start justify-between mb-2">
                            <div>
                                <p class="font-bold text-slate-900">GD-5567</p>
                                <p class="text-xs text-slate-500">Toyota Coaster 2022</p>
                            </div>
                            <span class="px-2 py-1 text-xs font-bold rounded-full bg-green-100 text-green-700">
                                Active
                            </span>
                        </div>
                        <div class="text-xs text-slate-600 space-y-1">
                            <p><i class="fas fa-users mr-2 text-indigo-600"></i>Capacity: 36 seats</p>
                            <p><i class="fas fa-gas-pump mr-2 text-amber-600"></i>Petrol</p>
                        </div>
                    </div>
                    <!-- Sample Vehicle 3 -->
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:border-indigo-300 hover:bg-indigo-50 transition cursor-pointer">
                        <div class="flex items-start justify-between mb-2">
                            <div>
                                <p class="font-bold text-slate-900">GD-6666</p>
                                <p class="text-xs text-slate-500">Isuzu Bus 2024</p>
                            </div>
                            <span class="px-2 py-1 text-xs font-bold rounded-full bg-orange-100 text-orange-700">
                                Maintenance
                            </span>
                        </div>
                        <div class="text-xs text-slate-600 space-y-1">
                            <p><i class="fas fa-users mr-2 text-indigo-600"></i>Capacity: 55 seats</p>
                            <p><i class="fas fa-gas-pump mr-2 text-amber-600"></i>Diesel</p>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Alerts -->
            <div class="bg-gradient-to-br from-indigo-600 to-indigo-700 rounded-3xl shadow-sm p-6 text-white">
                <h3 class="text-lg font-black mb-4">⚠️ Alerts</h3>
                <div class="space-y-3">
                    <div class="p-3 bg-white/20 rounded-xl border border-white/30">
                        <p class="text-sm font-bold">🔧 Maintenance Due</p>
                        <p class="text-xs text-indigo-100 mt-1">Bus GD-5667 next week</p>
                    </div>
                    <div class="p-3 bg-white/20 rounded-xl border border-white/30">
                        <p class="text-sm font-bold">🚨 Low Fuel</p>
                        <p class="text-xs text-indigo-100 mt-1">Vehicle DH-1234 @ 15%</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Leaflet Map Script -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize map centered on Dhaka
    const map = L.map('map').setView([23.8103, 90.4125], 13);
    
    // Add OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19,
        opacity: 0.9
    }).addTo(map);

    // Sample vehicle locations (In production, this would come from your database)
    const vehicles = [
        { name: 'GD-6565', lat: 23.8103, lng: 90.4125, driver: 'Donald Trump', status: 'On Time', time: '2 min ago' },
        { name: 'GD-5567', lat: 23.8200, lng: 90.4200, driver: 'Ahmad Ali', status: 'On Time', time: '5 min ago' },
        { name: 'GD-5566', lat: 23.8000, lng: 90.4000, driver: 'Fatima Khan', status: 'On Time', time: '2 min ago' },
        { name: 'GD-6666', lat: 23.7900, lng: 90.3900, driver: 'John Smith', status: 'Delayed', time: '15 min ago' },
    ];

    // Add vehicle markers
    vehicles.forEach(vehicle => {
        const statusColor = vehicle.status === 'On Time' ? 'green' : 
                          vehicle.status === 'Delayed' ? 'orange' : 'red';
        
        const customIcon = L.divIcon({
            className: 'custom-vehicle-marker',
            html: `
                <div style="background-color: ${statusColor}; width: 35px; height: 35px; border-radius: 50%; 
                     display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;
                     border: 3px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.3);">
                    <i class="fas fa-car" style="font-size: 16px;"></i>
                </div>
            `,
            iconSize: [35, 35],
            className: ''
        });

        const marker = L.marker([vehicle.lat, vehicle.lng], { icon: customIcon })
            .addTo(map)
            .bindPopup(`
                <div style="min-width: 200px; font-family: sans-serif;">
                    <strong style="font-size: 16px; color: #1e293b;">🚌 ${vehicle.name}</strong><br>
                    <small style="color: #64748b;">Driver: ${vehicle.driver}</small><br>
                    <span style="display: inline-block; margin-top: 6px; padding: 4px 8px; 
                        background-color: ${statusColor}; color: white; border-radius: 4px; font-size: 12px; font-weight: bold;">
                        ${vehicle.status}
                    </span><br>
                    <small style="color: #94a3b8;">Updated: ${vehicle.time}</small>
                </div>
            `);
    });
});
</script>
@endsection