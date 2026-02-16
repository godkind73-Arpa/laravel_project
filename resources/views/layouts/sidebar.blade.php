<aside class="w-72 bg-[#1e293b] ..."> <nav class="flex-1 px-4 space-y-2 mt-4">
        <p class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] mb-4">Main Menu</p>
        
        <a href="{{ route('dashboard') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl bg-indigo-600 text-white shadow-lg shadow-indigo-900/20">
            <i class="fas fa-th-large text-lg"></i>
            <span class="font-bold text-sm">Overview</span>
        </a>

        @if(auth()->user()->role == 1)
            <p class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] pt-6 mb-4">Management</p>
            
            <a href="{{ route('vehicle') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-slate-800 transition">
                <i class="fas fa-bus text-lg"></i>
                <span class="font-bold text-sm">Manage Vehicles</span>
            </a>
            <a href="{{ route('planning') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-slate-800 transition">
                <i class="fas fa-route text-lg"></i>
                <span class="font-bold text-sm">Trip Planning</span>
            </a>
            <a href="{{ route('driver') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-slate-800 transition">
                <i class="fas fa-user-tie text-lg"></i>
                <span class="font-bold text-sm">Driver Profiles</span>
            </a>

        @elseif(auth()->user()->role == 3)
            <p class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] pt-6 mb-4">Student Services</p>
            
            <a href="{{ route('live.tracking') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-slate-800 transition">
                <i class="fas fa-map-marked-alt text-lg"></i>
                <span class="font-bold text-sm">Live Bus Tracking</span>
            </a>
            <a href="{{ route('vehicle') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-slate-800 transition">
                <i class="fas fa-clock text-lg"></i>
                <span class="font-bold text-sm">Bus Schedule</span>
            </a>
        @endif

        <a href="{{ route('reports') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-slate-800 transition">
            <i class="fas fa-chart-line text-lg"></i>
            <span class="font-bold text-sm">Analytics & Reports</span>
        </a>
    </nav>
</aside>