@extends('layouts.app')

@section('content')
<div class="p-8 space-y-8">
    <div class="flex justify-between items-end">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 font-timeless">হ্যালো, {{ auth()->user()->name }}!</h1>
            <p class="text-slate-400 text-sm">আপনার আজকের যাতায়াত এবং লাইভ বাস ট্র্যাকিং আপডেট এখানে দেখুন।</p>
        </div>
        <div class="hidden md:block">
            <div class="bg-white px-4 py-2 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-3">
                <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                <span class="text-xs font-bold text-slate-600 uppercase tracking-widest">System Online</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <div class="lg:col-span-8">
            <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-100 h-full">
                <div class="flex justify-between items-center mb-6 px-2">
                    <h2 class="text-lg font-bold text-slate-800">Live Bus Tracking</h2>
                    <div class="flex gap-2">
                        <button class="px-4 py-2 bg-slate-50 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-100 transition">
                            <i class="fas fa-arrows-rotate mr-1"></i> Refresh
                        </button>
                    </div>
                </div>
                
                <div class="h-[500px] bg-slate-50 rounded-[2rem] overflow-hidden border border-slate-100 relative group">
                    <div class="absolute inset-0 flex items-center justify-center bg-slate-200">
                         <p class="text-slate-400 font-medium italic">Loading Live Tracking Map...</p>
                    </div>
                    <div class="absolute top-1/4 left-1/3 bg-white p-2 rounded-xl shadow-lg border border-indigo-100 flex items-center gap-2 transform -translate-y-1/2">
                        <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white text-xs">
                            <i class="fas fa-bus"></i>
                        </div>
                        <div class="pr-2">
                            <p class="text-[10px] font-bold text-slate-800 leading-none">Bus #GD-5667</p>
                            <p class="text-[9px] text-emerald-500 font-bold uppercase">On Route</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-8">
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 h-full">
                <h2 class="text-lg font-bold text-slate-800 mb-8 flex items-center gap-2">
                    <i class="fas fa-bell text-amber-400"></i> Travel Updates
                </h2>
                
                <div class="space-y-6">
                    <div class="flex gap-4 group">
                        <div class="w-10 h-10 shrink-0 bg-amber-50 rounded-xl flex items-center justify-center text-amber-500 group-hover:scale-110 transition">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-800">Bus Delayed</h4>
                            <p class="text-xs text-slate-400 mt-1 leading-relaxed">Route A-10 is delayed by 15 mins due to heavy traffic at Farmgate.</p>
                        </div>
                    </div>

                    <div class="flex gap-4 group">
                        <div class="w-10 h-10 shrink-0 bg-blue-50 rounded-xl flex items-center justify-center text-blue-500 group-hover:scale-110 transition">
                            <i class="fas fa-circle-info"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-800">New Evening Schedule</h4>
                            <p class="text-xs text-slate-400 mt-1 leading-relaxed">Evening shift for trainee batch B will start 30 mins early today.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-12">
                    <button class="w-full py-4 bg-slate-900 text-white rounded-2xl font-bold text-sm hover:bg-slate-800 transition shadow-lg shadow-slate-200">
                        View Full Schedule
                    </button>
                    <p class="text-center mt-4 text-[10px] text-slate-300 uppercase tracking-widest font-bold">Contact Support: 01XXX-XXXXXX</p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection