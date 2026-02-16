@extends('layouts.app')

@section('content')
<div class="p-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-black text-slate-900 mb-2">Manage Vehicles</h1>
            <p class="text-slate-600">Add, edit, and manage all transportation vehicles</p>
        </div>
        <button onclick="openAddModal()" class="px-6 py-3 bg-indigo-600 text-white rounded-2xl font-bold hover:bg-indigo-700 transition">
            <i class="fas fa-plus mr-2"></i>
            Add Vehicle
        </button>
    </div>

    <!-- Filters -->
    <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm mb-6">
        <input type="search" id="searchVehicles" placeholder="Search by registration number..." class="w-full px-4 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
    </div>

    <!-- Vehicles Table -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-bold text-slate-600 uppercase">Registration #</th>
                        <th class="text-left px-6 py-3 text-xs font-bold text-slate-600 uppercase">Model / Year</th>
                        <th class="text-left px-6 py-3 text-xs font-bold text-slate-600 uppercase">Capacity</th>
                        <th class="text-left px-6 py-3 text-xs font-bold text-slate-600 uppercase">Fuel Type</th>
                        <th class="text-left px-6 py-3 text-xs font-bold text-slate-600 uppercase">Insurance</th>
                        <th class="text-left px-6 py-3 text-xs font-bold text-slate-600 uppercase">Status</th>
                        <th class="text-left px-6 py-3 text-xs font-bold text-slate-600 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicles as $vehicle)
                    <tr class="border-b border-slate-100 hover:bg-slate-50 transition vehicle-row" data-registration="{{ strtolower($vehicle->registration_number) }}">
                        <td class="px-6 py-4 text-sm font-bold text-slate-900">{{ $vehicle->registration_number }}</td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $vehicle->model }} ({{ $vehicle->year }})</td>
                        <td class="px-6 py-4 text-sm font-bold text-slate-900">{{ $vehicle->capacity }} Passengers</td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $vehicle->fuel_type }}</td>
                        <td class="px-6 py-4 text-sm text-slate-600">
                            @if($vehicle->insurance_expiry)
                                <span class="{{ $vehicle->insurance_expiry < now() ? 'text-red-600 font-bold' : 'text-green-600' }}">
                                    {{ $vehicle->insurance_expiry->format('d M, Y') }}
                                </span>
                            @else
                                <span class="text-slate-500">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $vehicle->status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700' }}">
                                {{ $vehicle->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm space-x-2">
                            <button onclick="editVehicle({{ $vehicle->id }})" class="text-indigo-600 hover:text-indigo-700 font-bold">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="deleteVehicle({{ $vehicle->id }})" class="text-red-600 hover:text-red-700 font-bold">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                            <i class="fas fa-truck text-4xl mb-4 opacity-50"></i>
                            <p class="font-bold">No vehicles added yet</p>
                            <p class="text-sm">Click "Add Vehicle" to get started</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add/Edit Vehicle Modal -->
<div id="vehicleModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <h2 id="modalTitle" class="text-2xl font-black text-slate-900 mb-6">Add New Vehicle</h2>
        
        <form id="vehicleForm" method="POST" action="{{ route('vehicles.store') }}">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Registration Number *</label>
                    <input type="text" name="registration_number" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="e.g., DH-1234" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Model *</label>
                    <input type="text" name="model" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="e.g., Hino Bus" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Year *</label>
                    <input type="number" name="year" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="2020" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Capacity (Passengers) *</label>
                    <input type="number" name="capacity" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="50" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Fuel Type *</label>
                    <select name="fuel_type" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                        <option value="">Select Fuel Type</option>
                        <option value="Diesel">Diesel</option>
                        <option value="Petrol">Petrol</option>
                        <option value="CNG">CNG</option>
                        <option value="Electric">Electric</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Status *</label>
                    <select name="status" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                        <option value="Active">Active</option>
                        <option value="Maintenance">Maintenance</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Current Mileage</label>
                    <input type="number" name="mileage" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="0">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Insurance Expiry</label>
                    <input type="date" name="insurance_expiry" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">License Expiry</label>
                    <input type="date" name="license_expiry" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Last Maintenance</label>
                    <input type="date" name="last_maintenance" class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="flex gap-3">
                <button type="button" onclick="closeModal()" class="flex-1 px-4 py-2 border border-slate-200 rounded-lg font-bold text-slate-700 hover:bg-slate-50 transition">
                    Cancel
                </button>
                <button type="submit" class="flex-1 px-4 py-2 bg-indigo-600 text-white rounded-lg font-bold hover:bg-indigo-700 transition">
                    Save Vehicle
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Store original form state
const originalFormHTML = document.getElementById('vehicleForm').innerHTML;

function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Add New Vehicle';
    document.getElementById('vehicleForm').action = '{{ route("vehicles.store") }}';
    document.getElementById('vehicleForm').method = 'POST';
    
    // Reset form to original state without method field
    document.getElementById('vehicleForm').innerHTML = originalFormHTML;
    
    // Clear all inputs
    document.querySelectorAll('#vehicleForm input, #vehicleForm select').forEach(el => {
        if (el.name !== '_token') {
            el.value = '';
        }
    });
    
    document.getElementById('vehicleModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('vehicleModal').classList.add('hidden');
}

function editVehicle(id) {
    document.getElementById('modalTitle').textContent = 'Edit Vehicle';
    document.getElementById('vehicleForm').action = `/vehicles/${id}`;
    document.getElementById('vehicleForm').method = 'POST';
    
    // Reset to original HTML first
    document.getElementById('vehicleForm').innerHTML = originalFormHTML;
    
    // Add method field for PUT
    const methodField = document.createElement('input');
    methodField.type = 'hidden';
    methodField.name = '_method';
    methodField.value = 'PUT';
    document.getElementById('vehicleForm').appendChild(methodField);
    
    // Fetch vehicle data and populate form
    fetch(`/api/vehicles/${id}`)
        .then(res => res.json())
        .then(data => {
            document.querySelector('input[name="registration_number"]').value = data.registration_number;
            document.querySelector('input[name="model"]').value = data.model;
            document.querySelector('input[name="year"]').value = data.year;
            document.querySelector('input[name="capacity"]').value = data.capacity;
            document.querySelector('select[name="fuel_type"]').value = data.fuel_type;
            document.querySelector('select[name="status"]').value = data.status;
            document.querySelector('input[name="mileage"]').value = data.mileage || '';
            document.querySelector('input[name="insurance_expiry"]').value = data.insurance_expiry || '';
            document.querySelector('input[name="license_expiry"]').value = data.license_expiry || '';
            document.querySelector('input[name="last_maintenance"]').value = data.last_maintenance || '';
        })
        .catch(err => {
            alert('Error loading vehicle data');
            console.error(err);
        });
    
    document.getElementById('vehicleModal').classList.remove('hidden');
}

function deleteVehicle(id) {
    if (confirm('Are you sure you want to delete this vehicle?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/vehicles/${id}`;
        
        // Add CSRF token
        const token = document.querySelector('input[name="_token"]').value;
        const tokenField = document.createElement('input');
        tokenField.type = 'hidden';
        tokenField.name = '_token';
        tokenField.value = token;
        
        // Add method field
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        
        form.appendChild(tokenField);
        form.appendChild(methodField);
        document.body.appendChild(form);
        form.submit();
    }
}

// Search functionality
document.getElementById('searchVehicles')?.addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    document.querySelectorAll('.vehicle-row').forEach(row => {
        const registration = row.dataset.registration;
        row.style.display = registration.includes(searchTerm) ? '' : 'none';
    });
});
</script>

function closeModal() {
    document.getElementById('vehicleModal').classList.add('hidden');
}

// Filter vehicles by search
document.getElementById('searchVehicles').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    document.querySelectorAll('.vehicle-row').forEach(row => {
        const registration = row.dataset.registration;
        row.style.display = registration.includes(searchTerm) ? '' : 'none';
    });
});
</script>
@endsection
