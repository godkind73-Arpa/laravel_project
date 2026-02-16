@extends('layouts.app')
@section('title', 'Reports & Analytics')
@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-10">
        <h1 class="text-4xl font-black text-slate-900 tracking-tight">Analytics & Reports</h1>
        <p class="text-slate-600 mt-2">Track transportation metrics, driver performance, and cost analysis</p>
    </div>

    <!-- Key Metrics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <!-- Total Trips Card -->
        <div class="bg-gradient-to-br from-blue-50 to-blue-100/50 rounded-[2rem] p-8 border border-blue-200 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-4">
                <div class="w-16 h-16 bg-blue-500 rounded-2xl flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-route text-2xl"></i>
                </div>
                <span class="text-xs font-bold text-blue-600 bg-white px-3 py-1 rounded-full">+12% vs last month</span>
            </div>
            <h3 class="text-slate-600 text-sm font-bold uppercase tracking-widest mb-1">Total Trips</h3>
            <p class="text-4xl font-black text-slate-900">248</p>
            <p class="text-xs text-slate-500 mt-3">This month</p>
        </div>

        <!-- Completed Trips Card -->
        <div class="bg-gradient-to-br from-emerald-50 to-emerald-100/50 rounded-[2rem] p-8 border border-emerald-200 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-4">
                <div class="w-16 h-16 bg-emerald-500 rounded-2xl flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-check-circle text-2xl"></i>
                </div>
                <span class="text-xs font-bold text-emerald-600 bg-white px-3 py-1 rounded-full">98.5%</span>
            </div>
            <h3 class="text-slate-600 text-sm font-bold uppercase tracking-widest mb-1">Completed</h3>
            <p class="text-4xl font-black text-slate-900">244</p>
            <p class="text-xs text-slate-500 mt-3">On-time completion rate</p>
        </div>

        <!-- Active Drivers Card -->
        <div class="bg-gradient-to-br from-purple-50 to-purple-100/50 rounded-[2rem] p-8 border border-purple-200 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-4">
                <div class="w-16 h-16 bg-purple-500 rounded-2xl flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-user-tie text-2xl"></i>
                </div>
                <span class="text-xs font-bold text-purple-600 bg-white px-3 py-1 rounded-full">8 on duty</span>
            </div>
            <h3 class="text-slate-600 text-sm font-bold uppercase tracking-widest mb-1">Active Drivers</h3>
            <p class="text-4xl font-black text-slate-900">12</p>
            <p class="text-xs text-slate-500 mt-3">Out of 15 total</p>
        </div>

        <!-- Active Vehicles Card -->
        <div class="bg-gradient-to-br from-amber-50 to-amber-100/50 rounded-[2rem] p-8 border border-amber-200 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between mb-4">
                <div class="w-16 h-16 bg-amber-500 rounded-2xl flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-bus text-2xl"></i>
                </div>
                <span class="text-xs font-bold text-amber-600 bg-white px-3 py-1 rounded-full">10 active</span>
            </div>
            <h3 class="text-slate-600 text-sm font-bold uppercase tracking-widest mb-1">Active Vehicles</h3>
            <p class="text-4xl font-black text-slate-900">10</p>
            <p class="text-xs text-slate-500 mt-3">Out of 12 total</p>
        </div>
    </div>

    <!-- Tab Navigation -->
    <div class="mb-8">
        <div class="flex items-center gap-8 border-b-2 border-slate-200 bg-white rounded-t-[2rem] p-6">
            <button onclick="showTab('trips')" id="trips-tab" class="pb-4 text-slate-600 hover:text-slate-900 font-bold transition-all px-4 py-2 relative group">
                <i class="fas fa-chart-bar mr-2"></i>Trip Report
                <div class="absolute bottom-0 left-4 right-0 h-1 bg-indigo-600 rounded-full scale-x-0 group-hover:scale-x-100 transition-transform"></div>
            </button>
            <button onclick="showTab('performance')" id="performance-tab" class="pb-4 text-slate-600 hover:text-slate-900 font-bold transition-all px-4 py-2 relative group">
                <i class="fas fa-star mr-2"></i>Driver Performance
                <div class="absolute bottom-0 left-4 right-0 h-1 bg-indigo-600 rounded-full scale-x-0 group-hover:scale-x-100 transition-transform"></div>
            </button>
            <button onclick="showTab('cost')" id="cost-tab" class="pb-4 text-slate-600 hover:text-slate-900 font-bold transition-all px-4 py-2 relative group">
                <i class="fas fa-money-bill-wave mr-2"></i>Cost Analysis
                <div class="absolute bottom-0 left-4 right-0 h-1 bg-indigo-600 rounded-full scale-x-0 group-hover:scale-x-100 transition-transform"></div>
            </button>
        </div>
    </div>

    <!-- Tab Contents -->
    
    <!-- Trip Report Tab -->
    <div id="trips-content" class="tab-content space-y-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Vehicle Usage Chart -->
            <div class="bg-white p-10 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-lg transition-all">
                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h3 class="text-xl font-black text-slate-900">Vehicle Usage (Weekly)</h3>
                        <p class="text-sm text-slate-500 mt-1">Last 4 weeks performance</p>
                    </div>
                    <span class="text-lg font-bold text-indigo-600">📈 +15%</span>
                </div>
                <div class="h-80 bg-gradient-to-b from-indigo-50 to-indigo-100/30 rounded-2xl flex items-end justify-around px-6 py-8 border-2 border-dashed border-indigo-200">
                    <div class="flex flex-col items-center gap-2">
                        <div class="h-32 w-12 bg-indigo-500 rounded-t-lg shadow-lg hover:shadow-xl transition-shadow"></div>
                        <p class="text-xs font-bold text-slate-600">Week 1</p>
                    </div>
                    <div class="flex flex-col items-center gap-2">
                        <div class="h-40 w-12 bg-indigo-600 rounded-t-lg shadow-lg hover:shadow-xl transition-shadow"></div>
                        <p class="text-xs font-bold text-slate-600">Week 2</p>
                    </div>
                    <div class="flex flex-col items-center gap-2">
                        <div class="h-36 w-12 bg-indigo-500 rounded-t-lg shadow-lg hover:shadow-xl transition-shadow"></div>
                        <p class="text-xs font-bold text-slate-600">Week 3</p>
                    </div>
                    <div class="flex flex-col items-center gap-2">
                        <div class="h-44 w-12 bg-indigo-700 rounded-t-lg shadow-lg hover:shadow-xl transition-shadow"></div>
                        <p class="text-xs font-bold text-slate-600">Week 4</p>
                    </div>
                </div>
            </div>

            <!-- Trip Status Breakdown -->
            <div class="bg-white p-10 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-lg transition-all">
                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h3 class="text-xl font-black text-slate-900">Trip Status Breakdown</h3>
                        <p class="text-sm text-slate-500 mt-1">Distribution of trip statuses</p>
                    </div>
                </div>
                <div class="space-y-6">
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="font-bold text-slate-700 flex items-center gap-2">
                                <span class="w-3 h-3 bg-emerald-500 rounded-full"></span>Completed
                            </span>
                            <span class="font-black text-slate-900">244 (98.5%)</span>
                        </div>
                        <div class="w-full bg-slate-200 rounded-full h-3 overflow-hidden">
                            <div class="bg-emerald-500 h-full rounded-full" style="width: 98.5%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="font-bold text-slate-700 flex items-center gap-2">
                                <span class="w-3 h-3 bg-yellow-500 rounded-full"></span>In Progress
                            </span>
                            <span class="font-black text-slate-900">2 (0.8%)</span>
                        </div>
                        <div class="w-full bg-slate-200 rounded-full h-3 overflow-hidden">
                            <div class="bg-yellow-500 h-full rounded-full" style="width: 0.8%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="font-bold text-slate-700 flex items-center gap-2">
                                <span class="w-3 h-3 bg-red-500 rounded-full"></span>Cancelled
                            </span>
                            <span class="font-black text-slate-900">2 (0.7%)</span>
                        </div>
                        <div class="w-full bg-slate-200 rounded-full h-3 overflow-hidden">
                            <div class="bg-red-500 h-full rounded-full" style="width: 0.7%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Trips Table -->
        <div class="bg-white p-10 rounded-[2rem] shadow-sm border border-slate-100">
            <h3 class="text-xl font-black text-slate-900 mb-6">Recent Trips</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b-2 border-slate-200">
                            <th class="text-left py-4 px-4 font-black text-slate-600 uppercase tracking-wider">Trip ID</th>
                            <th class="text-left py-4 px-4 font-black text-slate-600 uppercase tracking-wider">Driver</th>
                            <th class="text-left py-4 px-4 font-black text-slate-600 uppercase tracking-wider">Vehicle</th>
                            <th class="text-left py-4 px-4 font-black text-slate-600 uppercase tracking-wider">From → To</th>
                            <th class="text-center py-4 px-4 font-black text-slate-600 uppercase tracking-wider">Status</th>
                            <th class="text-right py-4 px-4 font-black text-slate-600 uppercase tracking-wider">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                            <td class="py-4 px-4 font-bold text-slate-900">#TR001</td>
                            <td class="py-4 px-4 text-slate-700">Mohammad Karim</td>
                            <td class="py-4 px-4 text-slate-700">BA-2334</td>
                            <td class="py-4 px-4 text-slate-700">Dhaka → Gazipur</td>
                            <td class="py-4 px-4 text-center"><span class="inline-flex items-center px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-bold">✓ Completed</span></td>
                            <td class="py-4 px-4 text-right text-slate-600">Feb 15, 2026</td>
                        </tr>
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                            <td class="py-4 px-4 font-bold text-slate-900">#TR002</td>
                            <td class="py-4 px-4 text-slate-700">Rahim Khan</td>
                            <td class="py-4 px-4 text-slate-700">CHA-1123</td>
                            <td class="py-4 px-4 text-slate-700">Mirpur → Banani</td>
                            <td class="py-4 px-4 text-center"><span class="inline-flex items-center px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-bold">⏳ In Progress</span></td>
                            <td class="py-4 px-4 text-right text-slate-600">Feb 15, 2026</td>
                        </tr>
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                            <td class="py-4 px-4 font-bold text-slate-900">#TR003</td>
                            <td class="py-4 px-4 text-slate-700">Hassan Ali</td>
                            <td class="py-4 px-4 text-slate-700">KA-5566</td>
                            <td class="py-4 px-4 text-slate-700">Farmgate → Motijheel</td>
                            <td class="py-4 px-4 text-center"><span class="inline-flex items-center px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-bold">✓ Completed</span></td>
                            <td class="py-4 px-4 text-right text-slate-600">Feb 14, 2026</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Driver Performance Tab -->
    <div id="performance-content" class="tab-content hidden space-y-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Top Drivers -->
            <div class="lg:col-span-2 bg-white p-10 rounded-[2rem] shadow-sm border border-slate-100">
                <h3 class="text-xl font-black text-slate-900 mb-8">Top Performing Drivers</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-5 bg-gradient-to-r from-amber-50 to-transparent rounded-2xl border border-amber-100">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-amber-500 flex items-center justify-center text-white font-black text-lg">🥇</div>
                            <div>
                                <p class="font-black text-slate-900">Mohammad Karim</p>
                                <p class="text-sm text-slate-500">48 completed trips</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-black text-amber-600 text-lg">★ 4.8</p>
                            <p class="text-xs text-slate-500">Rating</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between p-5 bg-gradient-to-r from-slate-100 to-transparent rounded-2xl border border-slate-200">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-slate-400 flex items-center justify-center text-white font-black text-lg">🥈</div>
                            <div>
                                <p class="font-black text-slate-900">Rahim Khan</p>
                                <p class="text-sm text-slate-500">42 completed trips</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-black text-slate-600 text-lg">★ 4.6</p>
                            <p class="text-xs text-slate-500">Rating</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between p-5 bg-gradient-to-r from-orange-50 to-transparent rounded-2xl border border-orange-100">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-orange-600 flex items-center justify-center text-white font-black text-lg">🥉</div>
                            <div>
                                <p class="font-black text-slate-900">Hassan Ali</p>
                                <p class="text-sm text-slate-500">38 completed trips</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-black text-orange-600 text-lg">★ 4.5</p>
                            <p class="text-xs text-slate-500">Rating</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Performance Stats -->
            <div class="bg-white p-10 rounded-[2rem] shadow-sm border border-slate-100">
                <h3 class="text-xl font-black text-slate-900 mb-8">Average Metrics</h3>
                <div class="space-y-6">
                    <div class="text-center">
                        <p class="text-4xl font-black text-indigo-600">4.7</p>
                        <p class="text-sm text-slate-600 font-bold mt-2">Average Rating</p>
                    </div>
                    <div class="text-center">
                        <p class="text-4xl font-black text-emerald-600">98.5%</p>
                        <p class="text-sm text-slate-600 font-bold mt-2">On-Time Rate</p>
                    </div>
                    <div class="text-center">
                        <p class="text-4xl font-black text-blue-600">42</p>
                        <p class="text-sm text-slate-600 font-bold mt-2">Avg Trips/Month</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cost Analysis Tab -->
    <div id="cost-content" class="tab-content hidden space-y-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Expense Breakdown -->
            <div class="bg-white p-10 rounded-[2rem] shadow-sm border border-slate-100">
                <h3 class="text-xl font-black text-slate-900 mb-8">Expense Breakdown</h3>
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-4 h-4 rounded-full bg-blue-500"></div>
                            <span class="font-bold text-slate-700">Fuel Costs</span>
                        </div>
                        <div class="text-right">
                            <p class="font-black text-slate-900">৳ 125,000</p>
                            <p class="text-xs text-slate-500">48%</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-4 h-4 rounded-full bg-yellow-500"></div>
                            <span class="font-bold text-slate-700">Maintenance</span>
                        </div>
                        <div class="text-right">
                            <p class="font-black text-slate-900">৳ 85,750</p>
                            <p class="text-xs text-slate-500">33%</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-4 h-4 rounded-full bg-purple-500"></div>
                            <span class="font-bold text-slate-700">Driver Salary</span>
                        </div>
                        <div class="text-right">
                            <p class="font-black text-slate-900">৳ 32,800</p>
                            <p class="text-xs text-slate-500">13%</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-4 h-4 rounded-full bg-indigo-500"></div>
                            <span class="font-bold text-slate-700">Other</span>
                        </div>
                        <div class="text-right">
                            <p class="font-black text-slate-900">৳ 17,450</p>
                            <p class="text-xs text-slate-500">6%</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Monthly Cost Trend -->
            <div class="bg-white p-10 rounded-[2rem] shadow-sm border border-slate-100">
                <h3 class="text-xl font-black text-slate-900 mb-8">Monthly Cost Trend</h3>
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-bold text-slate-700">Jan</span>
                            <span class="text-sm font-bold text-slate-900">৳ 245,000</span>
                        </div>
                        <div class="w-full bg-slate-200 rounded-full h-4 overflow-hidden">
                            <div class="bg-indigo-500 h-full rounded-full" style="width: 85%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-bold text-slate-700">Feb</span>
                            <span class="text-sm font-bold text-slate-900">৳ 261,000</span>
                        </div>
                        <div class="w-full bg-slate-200 rounded-full h-4 overflow-hidden">
                            <div class="bg-indigo-600 h-full rounded-full" style="width: 90%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function showTab(tabName) {
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
        
        // Remove active state from all tab buttons
        document.querySelectorAll('[id$="-tab"]').forEach(btn => {
            btn.classList.remove('text-indigo-600', 'border-b-2', 'border-indigo-600');
            btn.classList.add('text-slate-600');
        });
        
        // Show selected tab
        document.getElementById(tabName + '-content').classList.remove('hidden');
        
        // Add active state to clicked button
        const tabBtn = document.getElementById(tabName + '-tab');
        tabBtn.classList.remove('text-slate-600');
        tabBtn.classList.add('text-indigo-600', 'border-b-2', 'border-indigo-600');
    }

    // Set Trip tab as active on page load
    window.addEventListener('DOMContentLoaded', () => {
        showTab('trips');
    });
</script>
@endsection