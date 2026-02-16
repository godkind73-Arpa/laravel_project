<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NIYD- Transportation Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-50 font-sans">
    <!-- Fixed Sidebar -->
    <aside class="fixed left-0 top-0 h-screen w-72 bg-[#1e293b] text-slate-300 flex flex-col z-40 overflow-hidden">
        <div class="p-6">
            <div class="flex items-center gap-3">
                <img src="{{ asset('image/logo-bg.png') }}" class="w-10 h-10 rounded-lg bg-white p-1" alt="Logo">
                <div>
                    <h1 class="text-white font-bold text-lg">NIYD</h1>
                    
                </div>
            </div>
        </div>

        <nav class="flex-1 px-3 space-y-1 overflow-y-auto">
            <p class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-3 mt-2">Main Menu</p>
            
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->is('dashboard*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }} transition">
                <i class="fas fa-th-large text-sm w-5"></i>
                <span class="font-semibold text-sm">Overview</span>
            </a>

            @if(auth()->user()->role == 1) 
                <p class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2 mt-4">Management</p>
                <a href="{{ route('vehicle.form') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->is('vehicle-form*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }} transition">
                    <i class="fas fa-bus text-sm w-5"></i>
                    <span class="font-semibold text-sm">Vehicles</span>
                </a>
                <a href="{{ route('planning') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->is('planning*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }} transition">
                    <i class="fas fa-route text-sm w-5"></i>
                    <span class="font-semibold text-sm">Trip Planning</span>
                </a>
                <a href="{{ route('driver') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->is('driver*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }} transition">
                    <i class="fas fa-user-tie text-sm w-5"></i>
                    <span class="font-semibold text-sm">Drivers</span>
                </a>
                <a href="{{ route('reports') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->is('reports*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }} transition">
                    <i class="fas fa-chart-line text-sm w-5"></i>
                    <span class="font-semibold text-sm">Reports</span>
                </a>
            @endif

            @if(auth()->user()->role == 2) 
                <p class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2 mt-4">Driver</p>
                <a href="{{ route('my.trips') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->is('my-trips*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }} transition">
                    <i class="fas fa-route text-sm w-5"></i>
                    <span class="font-semibold text-sm">My Trips</span>
                </a>
                <a href="{{ route('live.tracking') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->is('live-tracking*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }} transition">
                    <i class="fas fa-map text-sm w-5"></i>
                    <span class="font-semibold text-sm">Live Tracking</span>
                </a>
            @endif

            @if(auth()->user()->role == 3) 
                <p class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2 mt-4">Student</p>
                <a href="{{ route('live.tracking') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->is('live-tracking*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }} transition">
                    <i class="fas fa-map text-sm w-5"></i>
                    <span class="font-semibold text-sm">Bus Tracking</span>
                </a>
                <a href="{{ route('vehicle') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->is('vehicle*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }} transition">
                    <i class="fas fa-clock text-sm w-5"></i>
                    <span class="font-semibold text-sm">Schedule</span>
                </a>
            @endif
        </nav>

        <div class="p-3 border-t border-slate-700">
            <div class="bg-slate-800 p-3 rounded-lg flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-indigo-500 flex items-center justify-center text-white text-xs font-bold shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="overflow-hidden min-w-0">
                    <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] text-slate-400 truncate">
                        {{ auth()->user()->role == 1 ? 'Manager' : (auth()->user()->role == 2 ? 'Driver' : 'Student') }}
                    </p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col ml-72 h-screen">
        <header class="sticky top-0 h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 shrink-0 z-30">
            <div class="flex-1 max-w-sm">
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                    <input type="text" placeholder="Search..." class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>
            
            <div class="flex items-center gap-4 ml-auto">
                <button class="text-slate-500 hover:text-indigo-600">
                    <i class="fas fa-bell text-lg"></i>
                </button>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-slate-500 hover:text-red-600">
                        <i class="fas fa-sign-out-alt text-lg"></i>
                    </button>
                </form>
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=6366f1&color=fff" class="w-9 h-9 rounded-lg" alt="Avatar">
            </div>
        </header>

        <main class="flex-1 overflow-y-auto bg-white">
            @yield('content')
        </main>
    </div>
</body>
</html>