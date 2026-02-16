@extends('layouts.app')

@section('content')
<div class="p-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-black text-slate-900 mb-2">Vehicle Management Form</h1>
        <p class="text-slate-600">Add or edit vehicle information</p>
    </div>

    <!-- Form Container -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8 max-w-4xl">
        <form id="vehicleForm" method="POST" action="{{ route('vehicles.store') }}">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <!-- Registration Number -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Registration Number *</label>
                    <input type="text" name="registration_number" class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition" placeholder="e.g., DH-1234" required>
                    @error('registration_number')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Model -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Model *</label>
                    <input type="text" name="model" class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition" placeholder="e.g., Hino Bus" required>
                    @error('model')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Year -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Year *</label>
                    <input type="number" name="year" class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition" placeholder="2023" required>
                    @error('year')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Capacity -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Capacity (Passengers) *</label>
                    <input type="number" name="capacity" class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition" placeholder="50" required>
                    @error('capacity')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Fuel Type -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Fuel Type *</label>
                    <select name="fuel_type" class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition" required>
                        <option value="">Select Fuel Type</option>
                        <option value="Diesel">Diesel</option>
                        <option value="Petrol">Petrol</option>
                        <option value="CNG">CNG</option>
                        <option value="Electric">Electric</option>
                    </select>
                    @error('fuel_type')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Status *</label>
                    <select name="status" class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition" required>
                        <option value="">Select Status</option>
                        <option value="Active">Active</option>
                        <option value="Maintenance">Maintenance</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                    @error('status')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Mileage -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Current Mileage</label>
                    <input type="number" name="mileage" class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition" placeholder="0">
                    @error('mileage')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Insurance Expiry -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Insurance Expiry</label>
                    <input type="date" name="insurance_expiry" class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                    @error('insurance_expiry')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- License Expiry -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">License Expiry</label>
                    <input type="date" name="license_expiry" class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                    @error('license_expiry')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Last Maintenance -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Last Maintenance</label>
                    <input type="date" name="last_maintenance" class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                    @error('last_maintenance')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex gap-4 pt-6 border-t border-slate-200">
                <a href="{{ route('vehicles.index') }}" class="flex-1 px-6 py-3 border border-slate-200 rounded-lg font-bold text-slate-700 hover:bg-slate-50 transition text-center">
                    <i class="fas fa-arrow-left mr-2"></i>Back
                </a>
                <button type="submit" class="flex-1 px-6 py-3 bg-indigo-600 text-white rounded-lg font-bold hover:bg-indigo-700 transition">
                    <i class="fas fa-save mr-2"></i>Save Vehicle
                </button>
            </div>
        </form>
    </div>

    <!-- Info Section -->
    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-2xl p-6 max-w-4xl">
        <h3 class="font-bold text-blue-900 mb-3">
            <i class="fas fa-info-circle mr-2"></i>Instructions
        </h3>
        <ul class="text-sm text-blue-800 space-y-2">
            <li>✓ <strong>Registration Number</strong> must be unique (e.g., DH-1234, GD-5555)</li>
            <li>✓ <strong>Model</strong> is the vehicle type (e.g., Hino Bus, Mercedes Sprinter)</li>
            <li>✓ <strong>Capacity</strong> is the number of passengers it can carry</li>
            <li>✓ <strong>All required fields are marked with *</strong></li>
            <li>✓ <strong>Optional fields</strong> (dates, mileage) can be left empty</li>
        </ul>
    </div>
</div>

@endsection
