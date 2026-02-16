<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - NIYD Transportation System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .glass-box {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="bg-cover bg-center h-screen flex items-center justify-center relative" 
      style="background-image: url('{{ asset('image/login-bg.png') }}');">
      
    <div class="absolute inset-0 bg-black/40"></div>

    <div class="relative z-10 w-full max-w-md p-10 glass-box rounded-[3rem] shadow-2xl mx-4">
        
        <div class="flex justify-center mb-6">
            <img src="{{ asset('image/logo-bg.png') }}" alt="Logo" class="h-20 w-auto object-contain"> 
        </div>

        <h2 class="text-2xl font-bold text-center text-gray-800 mb-10 font-serif">
            NIYD Transportation System
        </h2>

        <form action="{{ route('login.post') }}" method="POST" class="space-y-6">
            @csrf

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded relative text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                    <i class="far fa-user"></i>
                </span>
                <input type="email" name="email" placeholder="Email Address" required
                    class="w-full pl-12 pr-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition duration-200 shadow-sm">
            </div>

            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                    <i class="fas fa-lock"></i>
                </span>
                <input type="password" name="password" placeholder="Password" required
                    class="w-full pl-12 pr-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition duration-200 shadow-sm">
            </div>

            <div class="flex justify-center pt-2">
                <button type="submit" 
                    class="px-12 py-3 bg-[#1e40af] hover:bg-[#1e3a8a] text-white font-bold rounded-xl shadow-lg transform hover:scale-105 transition-all duration-300">
                    Login
                </button>
            </div>
        </form>

        <div class="mt-8 text-center">
            <a href="#" class="text-xs font-semibold text-indigo-700 hover:underline">
                Forgot Password? Contact Support
            </a>
        </div>
    </div>
</body>
</html>