<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Wanderlust</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: '#076F82',
                        brandHover: '#055666',
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        /* Smooth transition for inputs */
        input:focus, select:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(7, 111, 130, 0.3);
        }
    </style>
</head>
<body class="antialiased min-h-screen flex bg-gray-50 font-sans">

    <!-- Left Column (Image Side) - Hidden on Mobile -->
    <div class="hidden lg:flex lg:w-1/2 relative items-center justify-center overflow-hidden">
        <!-- Layer 1: Image -->
        <img src="{{ asset('images/Images/auth-bg.jpg') }}" class="absolute inset-0 w-full h-full object-cover" alt="Wanderlust Destination">
        
        <!-- Layer 2: Overlay -->
        <div class="absolute inset-0 bg-gray-900/50"></div>
        
        <!-- Layer 3: Text -->
        <div class="relative z-10 text-center px-8 text-white flex flex-col items-center justify-center">
            <h2 class="text-5xl font-extrabold tracking-widest mb-3">WANDERLUST</h2>
            <p class="text-2xl font-serif italic text-gray-200">Wanderings For Wonders</p>
        </div>
    </div>

    <!-- Right Column (Form Side) -->
    <div class="w-full lg:w-1/2 flex items-center justify-center bg-white px-6 sm:px-12 py-12 relative min-h-screen overflow-y-auto">
        <!-- Centered Container -->
        <div class="w-full max-w-md">
            <!-- Logo -->
            <div class="flex justify-center lg:justify-start mb-8">
                <img src="{{ asset('images/Logos/Wanderlust Logo Full.png') }}" alt="Wanderlust" class="h-12 object-contain">
            </div>

            <!-- Welcome Header -->
            <div class="text-center lg:text-left mb-8">
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-2">Ready to explore again?</h1>
                <p class="text-gray-500 font-medium">Let's continue your journey</p>
            </div>

            @if (session('status') || session('success'))
                <div role="alert" class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium">
                    {{ session('status') ?? session('success') }}
                </div>
            @endif

            @if (session('warning'))
                <div role="alert" class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-sm font-medium">
                    {{ session('warning') }}
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 text-red-600 text-sm font-medium">
                    {{ $errors->first('email') ?: $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.auth') }}" class="space-y-5">
                @csrf
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email Address</label>
                    <div class="relative">
                        <input type="email" name="email" autocomplete="email" required value="{{ old('email') }}"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/30 transition-all text-gray-900 placeholder-gray-400 font-medium" 
                            placeholder="Enter your email">
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1.5">
                        <label class="block text-sm font-semibold text-gray-700">Password</label>
                        <a href="{{ route('password.request') }}" class="text-sm text-brand hover:text-brandHover font-bold transition-colors">Forgot password?</a>
                    </div>
                    <div class="relative">
                        <input type="password" id="password" name="password" autocomplete="current-password" required 
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/30 transition-all text-gray-900 placeholder-gray-400 pr-12 font-medium" 
                            placeholder="Enter your password">
                        <button type="button" onclick="togglePassword('password')" class="absolute inset-y-0 right-0 px-4 flex items-center text-gray-400 hover:text-brand transition-colors focus:outline-none">
                            <svg id="eye-icon-password" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3.5 px-4 bg-[#076F82] hover:bg-brandHover text-white font-bold rounded-xl shadow-lg shadow-brand/20 hover:shadow-brand/40 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300">
                        Sign In
                    </button>
                </div>
            </form>

            <p class="mt-8 text-center lg:text-left text-gray-600 text-sm font-medium">
                Don't have an account? 
                <a href="{{ route('register') }}" class="text-brand font-extrabold hover:text-brandHover hover:underline transition-all">Sign up now</a>
            </p>
        </div>
    </div>

    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById('eye-icon-' + inputId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />';
            } else {
                input.type = 'password';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />';
            }
        }
    </script>
</body>
</html>