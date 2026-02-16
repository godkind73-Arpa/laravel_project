@extends('layouts.app')
@section('title', 'Trip Planning')
@section('content')
<style>
    /* ফন্ট ইম্পোর্ট */
    @font-face {
        font-family: 'TimelessMemories';
        src: url('/fonts/Timeless-Memories.ttf') format('truetype');
    }

    .font-timeless { font-family: 'TimelessMemories', sans-serif; font-weight: normal; }
    .regular-text { font-weight: 400; color: #334155; }
    
    .minimal-input {
        width: 100%;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 14px;
        color: #1e293b;
        transition: all 0.3s ease;
    }
    .minimal-input:focus {
        border-color: #94a3b8;
        outline: none;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }

    .soft-card {
        background: #ffffff;
        border-radius: 24px;
        border: 1px solid rgba(241, 245, 249, 1);
        box-shadow: 0 10px 40px -10px rgba(0,0,0,0.02);
        display: flex;
        flex-direction: column;
        height: 100%; /* উচ্চতা সমান করার জন্য */
    }

    .btn-dark {
        background: #1e293b;
        color: #ffffff;
        padding: 14px;
        border-radius: 12px;
        font-size: 13px;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-top: auto; /* বাটনকে নিচে পুশ করার জন্য */
    }
    .btn-dark:hover {
        background: #0f172a;
        transform: translateY(-1px);
    }

    /* হাইলাইটেড টেবিল হেডার */
    .highlight-th {
        color: #1e293b !important;
        background: #f8fafc;
        font-weight: 700 !important;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* মেসেজ এনিমেশন */
    .alert-box {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        padding: 1rem 1.5rem;
        border-radius: 1rem;
        color: white;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        animation: slideIn 0.5s ease-out;
    }

    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
</style>

<div class="w-full px-4 py-4 space-y-10">
    
    @if(session('success'))
        <div class="alert-box bg-emerald-500">
            <i class="fas fa-check-circle text-lg"></i>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('delete'))
        <div class="alert-box bg-rose-500">
            <i class="fas fa-trash-alt text-lg"></i>
            <span class="text-sm font-medium">{{ session('delete') }}</span>
        </div>
    @endif

    <div class="flex justify-between items-end border-b border-gray-100 pb-2">
        <div>
            <h1 class="text-4xl text-slate-900 font-timeless">Trip Planning</h1>
            <p class="text-sm text-slate-400 mt-1 regular-text">Education Logistics & Transport Management</p>
        </div>
    </div>

    @if(empty($drivers) || count($drivers) === 0 || empty($vehicles) || count($vehicles) === 0)
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 flex items-start gap-3">
        <i class="fas fa-info-circle text-blue-600 text-lg mt-1 flex-shrink-0"></i>
        <div>
            <p class="text-blue-900 font-bold text-sm">Setup Required</p>
            <p class="text-blue-700 text-xs mt-1">Before scheduling trips, make sure you have:</p>
            <div class="text-xs text-blue-700 mt-2 space-y-1">
                @if(empty($drivers) || count($drivers) === 0)
                    <div>❌ <strong>Drivers</strong> - <a href="{{ route('driver') }}" class="underline font-bold hover:text-blue-900">Add drivers here</a></div>
                @else
                    <div>✅ <strong>Drivers</strong> - {{ count($drivers) }} driver(s) available</div>
                @endif
                @if(empty($vehicles) || count($vehicles) === 0)
                    <div>❌ <strong>Vehicles</strong> - <a href="{{ route('vehicle.form') }}" class="underline font-bold hover:text-blue-900">Add vehicles here</a></div>
                @else
                    <div>✅ <strong>Vehicles</strong> - {{ count($vehicles) }} vehicle(s) available</div>
                @endif
            </div>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-stretch">
        
        <div class="lg:col-span-4">
            <div class="soft-card p-8">
                <h2 class="text-lg text-slate-800 font-timeless mb-6">Schedule Trip</h2>
                
                <form action="{{ route('trip.store') }}" method="POST" class="flex flex-col h-full space-y-5">
                    @csrf
                    
                    <div class="space-y-2">
                        <label class="text-xs text-slate-400 uppercase tracking-wider ml-1 flex items-center gap-2">
                            <i class="fas fa-list-ul text-[10px]"></i> Service Type
                        </label>
                        <select name="trip_type" required class="minimal-input regular-text">
                            <option value="" disabled selected>Select Category</option>
                            <option value="Student Shuttle">Student Shuttle</option>
                            <option value="Teacher/Staff Transit">Teacher & Staff Transit</option>
                            <option value="Educational Field Trip">Educational Field Trip</option>
                            <option value="Exam Center Duty">Exam Center Duty</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="text-xs text-slate-400 uppercase tracking-wider ml-1 flex items-center gap-2">
                                <i class="fas fa-user-tie text-[10px]"></i> Driver
                            </label>
                            <select name="driver_id" required class="minimal-input regular-text">
                                <option value="" disabled selected>Select Driver</option>
                                @forelse($drivers ?? [] as $driver)
                                    <option value="{{ $driver->id }}">{{ $driver->name }} ({{ $driver->license }})</option>
                                @empty
                                    <option value="" disabled style="color: #ef5350; font-weight: bold;">❌ No drivers available</option>
                                    <option value="" disabled style="color: #666; font-size: 12px;">━━━━━━━━━━━━━━━━━━━━━</option>
                                    <option value="" disabled style="color: #666;">👉 Go to Drivers menu to add drivers</option>
                                @endforelse
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs text-slate-400 uppercase tracking-wider ml-1 flex items-center gap-2">
                                <i class="fas fa-bus text-[10px]"></i> Vehicle
                            </label>
                            <select name="vehicle_id" required class="minimal-input regular-text">
                                <option value="" disabled selected>Select Vehicle</option>
                                @forelse($vehicles ?? [] as $vehicle)
                                    <option value="{{ $vehicle->id }}">{{ $vehicle->registration_number }} ({{ $vehicle->model }})</option>
                                @empty
                                    <option value="" disabled style="color: #ef5350; font-weight: bold;">❌ No vehicles available</option>
                                    <option value="" disabled style="color: #666; font-size: 12px;">━━━━━━━━━━━━━━━━━━━━━</option>
                                    <option value="" disabled style="color: #666;">👉 Go to Vehicles menu to add vehicles</option>
                                @endforelse
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="text-xs text-slate-400 uppercase tracking-wider ml-1 flex items-center gap-2">
                                <i class="fas fa-map-pin text-[10px]"></i> Pickup
                            </label>
                            <input type="text" name="pickup_location" required class="minimal-input" placeholder="Point A">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs text-slate-400 uppercase tracking-wider ml-1 flex items-center gap-2">
                                <i class="fas fa-location-arrow text-[10px]"></i> Destination
                            </label>
                            <input type="text" name="drop_location" required class="minimal-input" placeholder="Point B">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs text-slate-400 uppercase tracking-wider ml-1 flex items-center gap-2">
                            <i class="fas fa-calendar-alt text-[10px]"></i> Departure Time
                        </label>
                        <input type="datetime-local" name="date_time" required class="minimal-input">
                    </div>

                    <button type="submit" class="w-full btn-dark uppercase font-medium">
                        <i class="fas fa-plus-circle"></i> Confirm Schedule
                    </button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-8">
            <div class="soft-card p-2 overflow-hidden min-h-[500px]">
                <div class="w-full h-full rounded-[20px] overflow-hidden">
                    <iframe 
                        width="100%" height="100%" frameborder="0" 
                        src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d116833.83181892143!2d90.4192704!3d23.7808875!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sbd!4v17000000000000"
                        style="border:0; filter: grayscale(0.2) contrast(1.1); min-height: 500px;" 
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
        </div>
    </div>

    <div class="soft-card overflow-hidden">
        <div class="px-8 py-6 border-b border-gray-50 flex justify-between items-center bg-gray-50/30">
            <h3 class="text-xl text-slate-800 font-timeless">Ongoing Operations</h3>
            <div class="text-[11px] text-slate-400 font-medium uppercase tracking-widest">Live Updates</div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[11px] uppercase tracking-widest border-b border-gray-100">
                        <th class="px-8 py-5 highlight-th">Category</th>
                        <th class="px-8 py-5 highlight-th">Transit Route</th>
                        <th class="px-8 py-5 highlight-th">Schedule</th>
                        <th class="px-8 py-5 text-right highlight-th">Management</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($trips as $trip)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-8 py-6">
                            <span class="text-sm text-slate-700 regular-text">{{ $trip->trip_type }}</span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center text-sm text-slate-600 regular-text">
                                <span class="bg-slate-50 px-2 py-1 rounded">{{ $trip->pickup_location }}</span>
                                <i class="fas fa-arrow-right mx-3 text-slate-300 text-[10px]"></i> 
                                <span class="bg-slate-50 px-2 py-1 rounded">{{ $trip->drop_location }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-sm text-slate-500 regular-text">
                            <i class="far fa-clock mr-2 text-slate-300"></i>{{ $trip->date_time }}
                        </td>
                        <td class="px-8 py-6 text-right">
                            <form action="{{ route('trip.destroy', $trip->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf @method('DELETE')
                                <button class="w-8 h-8 rounded-full text-slate-300 hover:bg-rose-50 hover:text-rose-500 transition-all">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-20 text-center text-slate-300 text-xs uppercase tracking-[0.2em]">No operational data available</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // ৪ সেকেন্ড পর মেসেজ হাইড করা
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert-box');
        alerts.forEach(alert => {
            alert.style.transition = "opacity 0.5s ease";
            alert.style.opacity = "0";
            setTimeout(() => alert.remove(), 500);
        });
    }, 4000);
</script>
@endsection