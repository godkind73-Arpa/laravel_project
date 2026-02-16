<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-cover bg-center relative" 
         style="background-image: url('https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&q=80&w=2069');">
        
        <div class="absolute inset-0 bg-black/40 backdrop-blur-[2px]"></div>

        <div class="relative z-10 w-full max-w-md p-8 bg-white/80 backdrop-blur-xl rounded-[2rem] shadow-2xl border border-white/30">
            
            <div class="flex flex-col items-center mb-10">
                <div class="bg-white p-3 rounded-full shadow-lg mb-4">
                    <img src="your-logo-url.png" alt="NIYD Logo" class="h-16 w-16">
                </div>
                <h1 class="text-2xl font-extrabold text-gray-800 tracking-tight text-center">
                    NIYD Transportation System
                </h1>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div class="relative">
                    <input type="email" name="email" placeholder="Username/ID" required
                        class="w-full pl-5 pr-4 py-4 bg-white/50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-purple-600 focus:bg-white outline-none transition-all">
                </div>

                <div class="relative">
                    <input type="password" name="password" placeholder="Password" required
                        class="w-full pl-5 pr-4 py-4 bg-white/50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-purple-600 focus:bg-white outline-none transition-all">
                </div>

                <button type="submit" 
                    class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-2xl shadow-lg transform hover:scale-[1.02] active:scale-[0.98] transition-all">
                    Login
                </button>
            </form>

            <div class="mt-8 text-center">
                <a href="#" class="text-sm font-semibold text-indigo-700 hover:text-indigo-900 transition-colors">
                    Forgot Password? Contact Support
                </a>
            </div>
        </div>
    </div>
</x-guest-layout>