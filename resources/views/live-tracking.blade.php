@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<div class="p-4 bg-[#F8FAFC] min-h-screen font-sans">
    
    <div class="flex items-center gap-6 mb-6 px-4">
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span>
            <span class="text-xs font-bold text-slate-600">On Time</span>
        </div>
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-yellow-400"></span>
            <span class="text-xs font-bold text-slate-600">Delayed</span>
        </div>
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
            <span class="text-xs font-bold text-slate-600">Issue</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <div class="lg:col-span-8 bg-white p-2 rounded-[2rem] border border-slate-100 shadow-sm relative overflow-hidden">
            <div id="map" class="w-full h-[650px] rounded-[1.8rem]"></div>
            
            <div class="absolute top-8 left-8 z-[1000] bg-white/90 backdrop-blur-md p-4 rounded-3xl border border-white shadow-xl min-w-[200px]">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white shadow-lg">
                        <i class="fas fa-bus text-sm"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Selected Vehicle</p>
                        <p class="text-sm font-black text-slate-800" id="selected-bus">GD-5567</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-6">
            
            <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden transition-all duration-500">
                <div class="p-6 border-b border-slate-50 flex justify-between items-center">
                    <h3 class="text-sm font-black text-slate-800 uppercase tracking-tight">Vehicle Info</h3>
                    <div class="flex gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-200"></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                        <i class="fas fa-chevron-right text-[10px] ml-2 text-slate-300"></i>
                    </div>
                </div>

                <div class="p-8">
                    <div class="flex items-start justify-between mb-6">
                        <div class="flex items-center gap-4">
                            <i class="fas fa-bus-alt text-3xl text-indigo-600/20"></i>
                            <div>
                                <h2 class="text-2xl font-black text-slate-800 tracking-tighter" id="detail-id">GD-6565</h2>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    <span class="text-[10px] font-black text-emerald-500 uppercase">On Time</span>
                                </div>
                            </div>
                        </div>
                        <span class="px-5 py-1.5 bg-emerald-100 text-emerald-700 text-[10px] font-black rounded-full uppercase">On Time</span>
                    </div>

                    <div class="space-y-4 mb-8">
                        <div>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-1">Assigned Pilot</p>
                            <p class="text-md font-black text-slate-700" id="detail-driver">Donald Trump</p>
                        </div>
                        <div class="h-[1px] bg-slate-50"></div>
                        <div class="flex justify-between items-center">
                            <span class="text-[10px] font-bold text-slate-400 uppercase">Last Sync</span>
                            <span class="text-[10px] font-black text-slate-600">2 minit ago</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
                <div class="max-h-[300px] overflow-y-auto custom-scrollbar p-3 space-y-2">
                    
                    <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl border border-transparent hover:border-indigo-100 cursor-pointer transition-all group">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-bus text-xs text-slate-400 group-hover:text-indigo-500"></i>
                            <div>
                                <p class="text-xs font-black text-slate-800">GD-6565</p>
                                <p class="text-[8px] font-bold text-slate-400 uppercase">Last updated: 2 min ago</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 bg-emerald-100 text-emerald-600 text-[8px] font-black rounded-lg uppercase">On Time</span>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-white rounded-2xl border border-slate-50 hover:border-yellow-200 cursor-pointer transition-all opacity-80 hover:opacity-100">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-bus text-xs text-yellow-400"></i>
                            <div>
                                <p class="text-xs font-black text-slate-700">GD-6565</p>
                                <p class="text-[8px] font-bold text-slate-400 uppercase">Delayed by 15 min</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 bg-yellow-50 text-yellow-600 text-[8px] font-black rounded-lg uppercase">Delayed</span>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-white rounded-2xl border border-slate-50 hover:border-rose-200 cursor-pointer transition-all opacity-80 hover:opacity-100">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-bus text-xs text-rose-500"></i>
                            <div>
                                <p class="text-xs font-black text-slate-700">GD-6565</p>
                                <p class="text-[8px] font-bold text-slate-400 uppercase">Engine Issue Detected</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 bg-rose-50 text-rose-600 text-[8px] font-black rounded-lg uppercase">Issue</span>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Map
        var map = L.map('map').setView([23.8103, 90.4125], 13); // Dhaka Location

        // Set Slim/Light Map Style
        L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);

        // Custom Bus Icon (Sleek)
        var busIcon = L.divIcon({
            className: 'custom-icon',
            html: `<div style="background:#4F46E5; padding:8px; border-radius:12px; border:2px solid white; box-shadow:0 4px 15px rgba(79,70,229,0.3)">
                    <i class="fas fa-bus text-white text-[10px]"></i>
                   </div>`,
            iconSize: [30, 30]
        });

        // Add Example Marker
        L.marker([23.8103, 90.4125], {icon: busIcon}).addTo(map)
            .bindPopup("<b class='font-black'>GD-5567</b><br>Driver: Moni Mia")
            .openPopup();
    });
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #F1F5F9; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #6366F1; }
    #map { z-index: 1 !important; }
    .leaflet-container { font-family: 'Inter', sans-serif !important; }
</style>
@endsection