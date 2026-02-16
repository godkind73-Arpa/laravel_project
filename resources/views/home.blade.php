@extends('layouts.app')

@section('title', 'Driver Management')

@section('content')
<style>
    @font-face {
        font-family: 'Goodtimes';
        src: url('/fonts/goodtimes.ttf') format('truetype');
    }

    .font-goodtimes {
        font-family: 'Goodtimes', sans-serif;
        letter-spacing: 2px;
    }

    body {
        background-color: #f3f4f9; /* আরও হালকা এবং ফ্রেশ ব্যাকগ্রাউন্ড */
    }

    /* Glass Effect Card */
    .glass-card {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.03);
    }

    /* Soft Neon Gradient Button */
    .btn-neon {
        background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .btn-neon:hover {
        box-shadow: 0 15px 30px rgba(99, 102, 241, 0.4);
        transform: translateY(-3px);
    }

    /* Input Styling */
    .custom-input {
        background: #f8fafc;
        border: 2px solid #f1f5f9;
        transition: all 0.3s ease;
    }

    .custom-input:focus {
        background: #ffffff;
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }
</style>

<div class="max-w-7xl mx-auto px-6 py-12">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between mb-16 gap-6">
        <div class="space-y-2">
            <h1 class="text-5xl font-goodtimes text-transparent bg-clip-text bg-gradient-to-r from-slate-800 to-slate-500">
                DRIVERS
            </h1>
            <div class="flex items-center space-x-3">
                <span class="h-1 w-12 bg-indigo-500 rounded-full"></span>
                <p class="text-slate-400 font-bold text-[10px] tracking-[0.4em] uppercase">Fleet Intelligence System</p>
            </div>
        </div>
        
        <button onclick="openModal()" class="btn-neon text-white px-12 py-5 rounded-2xl font-goodtimes text-[10px] flex items-center group">
            <i class="fas fa-plus mr-3 group-hover:rotate-90 transition-transform"></i>
            Add New Unit
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-2 gap-10">
        @forelse($drivers as $driver)
        <div class="glass-card rounded-[3.5rem] p-4 transition-all duration-500 hover:shadow-3xl group">
            <div class="bg-white rounded-[3rem] p-8 relative overflow-hidden">
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-indigo-50 rounded-full blur-3xl opacity-60"></div>

                <div class="flex flex-col sm:flex-row items-center sm:items-start gap-8 relative z-10">
                    <div class="relative">
                        @if($driver->image)
                            <img src="{{ asset($driver->image) }}" class="w-32 h-32 rounded-[2.5rem] object-cover shadow-2xl ring-4 ring-white">
                        @else
                            <div class="w-32 h-32 rounded-[2.5rem] bg-slate-50 flex items-center justify-center text-slate-300 font-goodtimes text-3xl shadow-inner border border-slate-100">
                                {{ substr($driver->name, 0, 1) }}
                            </div>
                        @endif
                        <div class="absolute -bottom-2 -right-2 bg-white p-2 rounded-2xl shadow-lg">
                            <div class="w-4 h-4 rounded-full {{ $driver->status == 'Active' ? 'bg-emerald-500' : 'bg-amber-400' }}"></div>
                        </div>
                    </div>

                    <div class="flex-1 text-center sm:text-left">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <h3 class="text-2xl font-goodtimes text-slate-700 tracking-tight">{{ $driver->name }}</h3>
                            <span class="text-[9px] font-goodtimes px-4 py-2 rounded-xl border border-slate-100 bg-slate-50 text-slate-500 tracking-widest">
                                {{ $driver->status }}
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-400 font-black mt-2 tracking-widest uppercase">ID: {{ $driver->license }}</p>
                        
                        <div class="flex items-center justify-center sm:justify-start gap-3 mt-6">
                            <span class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-500 flex items-center justify-center text-xs"><i class="fas fa-route"></i></span>
                            <span class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-500 flex items-center justify-center text-xs"><i class="fas fa-shield-check"></i></span>
                            <span class="w-10 h-10 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center text-xs"><i class="fas fa-map-marker-alt"></i></span>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-slate-50 flex items-center justify-between">
                    <span class="text-[10px] text-slate-300 font-bold uppercase tracking-tighter">Registered: {{ $driver->created_at->format('M d, Y') }}</span>
                    
                    <div class="flex items-center gap-3">
                        <button class="bg-slate-900 text-white px-8 py-3 rounded-2xl font-goodtimes text-[8px] hover:bg-indigo-600 transition-colors shadow-lg shadow-indigo-100">
                            CALL UNIT
                        </button>
                        <form action="{{ route('driver.destroy', $driver->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-500 hover:bg-rose-500 hover:text-white transition-all flex items-center justify-center border border-rose-100">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-24 text-center glass-card rounded-[4rem]">
            <div class="text-slate-200 text-7xl mb-6 font-goodtimes">EMPTY</div>
            <p class="text-slate-400 font-bold uppercase tracking-[0.3em] text-xs italic">No operational units detected in the database</p>
        </div>
        @endforelse
    </div>
</div>

<div id="driverModal" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-6 bg-slate-900/60 backdrop-blur-2xl transition-all">
    <div class="relative bg-white w-full max-w-xl rounded-[4rem] shadow-2xl overflow-hidden border border-white/50">
        
        <div class="absolute top-0 right-0 p-8">
            <button onclick="closeModal()" class="w-14 h-14 flex items-center justify-center rounded-3xl bg-slate-50 text-slate-400 hover:bg-rose-50 hover:text-rose-500 transition-all shadow-inner">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <div class="p-12">
            <div class="mb-10">
                <h3 class="text-3xl font-goodtimes text-slate-800">IDENTITY</h3>
                <p class="text-[10px] text-indigo-500 font-black uppercase tracking-[0.4em] mt-1">Registry New Asset</p>
            </div>

            <form action="{{ route('driver.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                
                <div class="space-y-3 group">
                    <label class="block text-[10px] font-goodtimes text-slate-400 tracking-widest ml-1 transition-colors group-focus-within:text-indigo-500">Official Name</label>
                    <input type="text" name="name" required class="custom-input w-full rounded-2xl px-7 py-5 text-sm font-bold outline-none" placeholder="ENTER NAME">
                </div>
                
                <div class="grid grid-cols-2 gap-8">
                    <div class="space-y-3 group">
                        <label class="block text-[10px] font-goodtimes text-slate-400 tracking-widest ml-1 group-focus-within:text-indigo-500">License ID</label>
                        <input type="text" name="license" required class="custom-input w-full rounded-2xl px-7 py-5 text-sm font-bold outline-none" placeholder="DL-XXXX">
                    </div>
                    <div class="space-y-3">
                        <label class="block text-[10px] font-goodtimes text-slate-400 tracking-widest ml-1">Status</label>
                        <select name="status" class="custom-input w-full rounded-2xl px-7 py-5 text-sm font-bold text-slate-600 outline-none appearance-none cursor-pointer">
                            <option value="Active">ACTIVE UNIT</option>
                            <option value="On Trip">ON TRIP</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="block text-[10px] font-goodtimes text-slate-400 tracking-widest ml-1">Asset Visualization</label>
                    <div id="image-preview-container" onclick="document.getElementById('driver_image').click()" 
                        class="relative border-2 border-dashed border-slate-200 rounded-[2.5rem] p-12 text-center cursor-pointer hover:bg-slate-50 hover:border-indigo-400 transition-all overflow-hidden group">
                        
                        <div id="upload-placeholder" class="group-hover:scale-110 transition-transform">
                            <i class="fas fa-qrcode text-4xl text-indigo-400 mb-4"></i>
                            <p class="text-[9px] font-goodtimes text-slate-400 tracking-widest">Scan & Upload Image</p>
                        </div>
                        <img id="preview-img" class="hidden absolute inset-0 w-full h-full object-cover rounded-[2.5rem]">
                    </div>
                    <input type="file" id="driver_image" name="image" class="hidden" accept="image/*" onchange="previewImage(this)">
                </div>

                <button type="submit" class="w-full btn-neon text-white py-6 rounded-[2rem] font-goodtimes text-[11px] tracking-[0.2em]">
                    AUTHORIZE ASSET
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function openModal() { document.getElementById('driverModal').classList.remove('hidden'); }
    function closeModal() { document.getElementById('driverModal').classList.add('hidden'); }

    function previewImage(input) {
        const preview = document.getElementById('preview-img');
        const placeholder = document.getElementById('upload-placeholder');
        const container = document.getElementById('image-preview-container');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
                container.classList.add('p-0');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection