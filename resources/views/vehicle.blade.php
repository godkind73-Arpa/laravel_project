@extends('layouts.app')

@section('title', 'Vehicle Management')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex items-center space-x-5">
        <div class="bg-blue-50 p-4 rounded-2xl">
            <i class="fas fa-bus text-blue-500 text-2xl"></i>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-semibold">Total Vehicles</p>
            <h3 class="text-3xl font-bold text-gray-800">20</h3>
        </div>
    </div>

    <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex items-center space-x-5">
        <div class="bg-green-50 p-4 rounded-2xl">
            <i class="fas fa-route text-green-500 text-2xl"></i>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-semibold">Active Trips</p>
            <h3 class="text-3xl font-bold text-gray-800">30</h3>
        </div>
    </div>

    <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex items-center space-x-5">
        <div class="bg-purple-50 p-4 rounded-2xl">
            <i class="fas fa-user-tie text-purple-500 text-2xl"></i>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-semibold">Drivers Available</p>
            <h3 class="text-3xl font-bold text-gray-800">40</h3>
        </div>
    </div>
</div>

<div class="bg-white p-6 rounded-[2rem] shadow-md border border-gray-100 relative overflow-hidden">
    <div class="flex justify-between items-center mb-6">
        <h4 class="text-lg font-bold text-gray-700">Live Vehicle Tracking</h4>
        <div class="flex items-center space-x-2 text-gray-400">
            <span class="w-2 h-2 bg-gray-300 rounded-full"></span>
            <span class="w-2 h-2 bg-gray-300 rounded-full"></span>
            <i class="fas fa-chevron-right text-sm"></i>
        </div>
    </div>

    <div class="relative w-full h-[500px] bg-gray-100 rounded-[1.5rem] overflow-hidden border border-gray-200 shadow-inner">
        <img src="https://images.unsplash.com/photo-1526778548025-fa2f459cd5c1?q=80&w=2050" 
             class="w-full h-full object-cover opacity-60 grayscale" alt="Map Placeholder">

        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-white px-4 py-2 rounded-lg shadow-xl border flex items-center space-x-3">
            <i class="fas fa-bus text-green-500"></i>
            <div>
                <p class="text-[10px] font-bold text-gray-800">GD-5567 - Driver: John Doe</p>
            </div>
        </div>

        <div class="absolute bottom-6 right-6 flex flex-col space-y-2">
            <button class="bg-white p-2 rounded-md shadow text-gray-600 font-bold">+</button>
            <button class="bg-white p-2 rounded-md shadow text-gray-600 font-bold">-</button>
        </div>
        
        <div class="absolute top-6 right-6">
            <button class="bg-white p-2 rounded-md shadow text-gray-600">
                <i class="fas fa-sync-alt"></i>
            </button>
        </div>
    </div>
</div>
@endsection