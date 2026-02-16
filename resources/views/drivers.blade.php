@extends('layouts.app')

@section('title', 'Driver Management')

@section('content')
<div class="p-6 bg-white min-h-screen">
    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Drivers</h1>
            <p class="text-slate-500 text-sm mt-1">Manage all drivers</p>
        </div>
        <button onclick="openModal()" class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">
            <i class="fas fa-plus text-sm"></i> Add Driver
        </button>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-50 text-green-700 border border-green-200 rounded-lg text-sm font-semibold flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- Search Bar -->
    <div class="mb-6 relative">
        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
        <input type="search" placeholder="Search by name or license..." class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <!-- Drivers Table -->
    <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200">
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-600 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-600 uppercase">License</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-600 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-600 uppercase">Added</th>
                    <th class="px-6 py-3 text-center text-xs font-bold text-slate-600 uppercase">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($drivers as $driver)
                <tr class="border-b border-slate-200 hover:bg-slate-50 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            @if($driver->image)
                                <img src="{{ asset($driver->image) }}" class="w-10 h-10 rounded-lg object-cover">
                            @else
                                <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-sm">
                                    {{ substr($driver->name, 0, 1) }}
                                </div>
                            @endif
                            <span class="font-semibold text-slate-900 text-sm">{{ $driver->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-600 font-mono">{{ $driver->license }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold
                            {{ $driver->status == 'Active' ? 'bg-green-100 text-green-700' : 
                               ($driver->status == 'On Trip' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-700') }}">
                            {{ $driver->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-600">{{ $driver->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <button onclick="editDriver({{ $driver->id }})" class="w-8 h-8 flex items-center justify-center text-blue-600 hover:bg-blue-50 rounded transition">
                                <i class="fas fa-edit text-sm"></i>
                            </button>
                            <form action="{{ route('driver.destroy', $driver->id) }}" method="POST" onsubmit="return confirm('Delete this driver?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 flex items-center justify-center text-red-600 hover:bg-red-50 rounded transition">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                        <i class="fas fa-user-slash text-4xl text-slate-300 mb-3 block"></i>
                        <p class="text-slate-600 font-semibold">No drivers found</p>
                        <p class="text-slate-500 text-sm mt-1">Click "Add Driver" to create one</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Driver Modal -->
<div id="driverModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/30 backdrop-blur-sm">
    <div class="bg-white w-full max-w-sm rounded-lg shadow-lg p-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-slate-900" id="modalTitle">Add Driver</h2>
            <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>

        <!-- Error Messages -->
        @if ($errors->any())
        <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
            <p class="text-red-700 text-xs font-bold mb-2">Errors:</p>
            <ul class="space-y-1">
                @foreach ($errors->all() as $error)
                    <li class="text-red-600 text-xs">• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Form -->
        <form id="driverForm" method="POST" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <input type="hidden" id="formMethod" name="_method" value="POST">

            <!-- Name -->
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Name *</label>
                <input type="text" name="name" id="driverName" required value="{{ old('name') }}" 
                    class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Driver name">
            </div>

            <!-- License -->
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">License *</label>
                <input type="text" name="license" id="driverLicense" required value="{{ old('license') }}" 
                    class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="DL-XXXX">
            </div>

            <!-- Status -->
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Status *</label>
                <select name="status" id="driverStatus" required 
                    class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Select Status</option>
                    <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="On Trip" {{ old('status') == 'On Trip' ? 'selected' : '' }}>On Trip</option>
                    <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <!-- Photo -->
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Photo</label>
                <input type="file" name="image" id="driver_image" accept="image/*" 
                    class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Buttons -->
            <div class="flex gap-2 pt-2">
                <button type="button" onclick="closeModal()" 
                    class="flex-1 px-3 py-2 bg-slate-100 text-slate-700 rounded font-semibold hover:bg-slate-200 transition text-sm">
                    Cancel
                </button>
                <button type="submit" 
                    class="flex-1 px-3 py-2 bg-blue-600 text-white rounded font-semibold hover:bg-blue-700 transition text-sm">
                    Save
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const driverData = {
        @foreach($drivers as $driver)
            {{ $driver->id }}: {
                name: "{{ $driver->name }}",
                license: "{{ $driver->license }}",
                status: "{{ $driver->status }}"
            },
        @endforeach
    };

    function openModal() {
        document.getElementById('driverModal').classList.remove('hidden');
        document.getElementById('modalTitle').textContent = 'Add Driver';
        document.getElementById('driverForm').setAttribute('action', '{{ route('driver.store') }}');
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('driverForm').reset();
    }
    
    function closeModal() {
        document.getElementById('driverModal').classList.add('hidden');
    }

    function editDriver(driverId) {
        const driver = driverData[driverId];
        if (!driver) return;

        document.getElementById('driverName').value = driver.name;
        document.getElementById('driverLicense').value = driver.license;
        document.getElementById('driverStatus').value = driver.status;
        
        const form = document.getElementById('driverForm');
        form.setAttribute('action', '/driver/' + driverId);
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('modalTitle').textContent = 'Edit Driver';
        
        openModal();
    }

    @if ($errors->any())
        document.addEventListener('DOMContentLoaded', openModal);
    @endif

    document.addEventListener('click', function(e) {
        const modal = document.getElementById('driverModal');
        if (e.target === modal) closeModal();
    });
</script>
@endsection