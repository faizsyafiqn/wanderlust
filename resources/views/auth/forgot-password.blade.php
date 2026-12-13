<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Wanderlust</title>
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
                <a href="{{ route('login') }}">
                    <img src="{{ asset('images/Logos/Wanderlust Logo Full.png') }}" alt="Wanderlust" class="h-12 object-contain">
                </a>
            </div>

            <!-- Header -->
            <div class="text-center lg:text-left mb-8">
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-2">Forgot your password?</h1>
                <p class="text-gray-500 font-medium">Masukkan email akun Wanderlust Anda untuk menerima tautan reset password.</p>
            </div>

            @if (session('status'))
                <div class="mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('mail_log_hint'))
                <div class="mb-6 p-4 rounded-xl bg-[#076F82]/10 border border-[#076F82]/20 text-[#055666] text-xs font-medium leading-relaxed">
                    <span class="font-bold">Info Mailer Log:</span> {{ session('mail_log_hint') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 text-red-600 text-sm">
                    @if ($errors->count() === 1)
                        {{ $errors->first() }}
                    @else
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">Email Address</label>
                    <div class="relative">
                        <input type="email" id="email" name="email" required autofocus value="{{ old('email') }}"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-brand focus:ring-2 focus:ring-brand/30 transition-all text-gray-900 placeholder-gray-400 font-medium"
                            placeholder="Enter your registered email">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3.5 px-4 bg-[#076F82] hover:bg-brandHover text-white font-bold rounded-xl shadow-lg shadow-brand/20 hover:shadow-brand/40 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300">
                        Send Reset Link
                    </button>
                </div>
            </form>

            <p class="mt-8 text-center lg:text-left text-gray-600 text-sm font-medium">
                Remember your password?
                <a href="{{ route('login') }}" class="text-brand font-extrabold hover:text-brandHover hover:underline transition-all">Back to Sign In</a>
            </p>
        </div>
    </div>
</body>
</html>
