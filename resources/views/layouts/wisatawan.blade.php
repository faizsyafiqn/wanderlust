<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Wanderlust - Pesan Tiket')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            DEFAULT: '#076F82',
                            light: '#0a8ca3',
                            dark: '#05515e',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        body *:not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands):not([class*="fa-"]) {
            font-family: 'Inter', sans-serif !important;
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        /* Premium Card Utilities */
        .premium-card {
            background: white;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            padding: 2rem;
            transition: all 0.3s ease;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

    <!-- Header / Navbar dari Home -->
    <nav class="bg-brand shadow-lg sticky top-0 z-50 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-3 cursor-pointer" onclick="window.location.href='{{ route('home') }}'">
                    <img src="{{ asset('/images/Logos/Wanderlust Logo Circle.png') }}" class="h-12 w-12 border-2 border-white rounded-full bg-white shadow-md" alt="Logo">
                    <span class="text-2xl font-black tracking-tight text-white">Wanderlust</span>
                </div>
                
                <div class="hidden md:flex flex-1 max-w-md mx-8">
                    <form action="{{ route('home') }}" method="GET" class="w-full relative group">
                        <input type="text" name="search" placeholder="Cari destinasi wisata..." 
                               class="w-full pl-11 pr-4 py-2.5 bg-white border-none rounded-full text-gray-800 focus:ring-4 focus:ring-white/20 outline-none transition-all shadow-inner placeholder-gray-400 text-sm font-medium">
                        <i class="fas fa-search absolute left-4 top-3.5 text-brand transition-colors"></i>
                    </form>
                </div>

                <div class="flex items-center gap-8 font-bold text-sm">
                    <a href="{{ url('/') }}" class="hover:text-white/80 transition hidden lg:block tracking-wide">Pesan Tiket</a>
                    <a href="{{ Auth::check() ? route('bookmark.index') : route('login') }}" class="hover:text-white/80 transition hidden lg:block tracking-wide">Favorit</a>
                    
                    @auth
                        <!-- Wallet Pill -->
                        <a href="{{ route('topup.index') }}" class="border border-gray-200 bg-gray-50 rounded-full px-3 py-1.5 flex items-center gap-2 hover:bg-gray-100 transition text-gray-800">
                            <i class="fas fa-wallet text-[#076F82]"></i>
                            <span>Rp {{ number_format(Auth::user()->saldo, 0, ',', '.') }}</span>
                            <i class="fas fa-plus-circle text-[#076F82]"></i>
                        </a>
                        
                        <div x-data="{ open: false }" @click.away="open = false" class="relative">
                            <button @click="open = !open" class="flex items-center gap-3 focus:outline-none group">
                                <div class="w-11 h-11 rounded-full border-2 border-white overflow-hidden bg-gray-100 shadow-md transition group-hover:scale-105">
                                    @if(Auth::user()->foto_profil)
                                        <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" alt="Profile" class="w-full h-full object-cover">
                                    @else
                                        <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=076F82&color=fff" alt="Profile" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <i class="fas fa-chevron-down text-[10px] transition-transform duration-300" :class="open ? 'rotate-180' : ''"></i>
                            </button>

                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95 transform"
                                 x-transition:enter-end="opacity-100 scale-100 transform"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="opacity-100 scale-100 transform"
                                 x-transition:leave-end="opacity-0 scale-95 transform"
                                 class="absolute right-0 mt-4 w-72 bg-white rounded-3xl shadow-2xl py-3 z-50 text-gray-800 border border-gray-100 overflow-hidden">
                                
                                <div class="px-6 py-4 bg-gray-50/50 border-b border-gray-100 mb-2">
                                    <p class="text-[10px] text-brand font-black uppercase tracking-widest mb-1">Akun Wisatawan</p>
                                    <p class="font-extrabold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                                </div>

                                <div class="px-2">
                                    <a href="{{ route('home') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-brand/5 hover:text-brand transition font-bold text-sm">
                                        <i class="fas fa-th-large w-5 text-gray-400"></i> Dashboard Utama
                                    </a>
                                    <a href="{{ route('profil') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-brand/5 hover:text-brand transition font-bold text-sm">
                                        <i class="fas fa-user-cog w-5 text-gray-400"></i> Pengaturan Akun
                                    </a>
                                    <a href="{{ route('transaksi.riwayat') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-brand/5 hover:text-brand transition font-bold text-sm">
                                        <i class="fas fa-receipt w-5 text-gray-400"></i> Riwayat Tiket
                                    </a>
                                    <a href="{{ route('bookmark.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-brand/5 hover:text-brand transition font-bold text-sm">
                                        <i class="fas fa-heart w-5 text-gray-400"></i> Favorit Saya
                                    </a>
                                    <a href="{{ route('penilaian.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-brand/5 hover:text-brand transition font-bold text-sm">
                                        <i class="fas fa-star w-5 text-gray-400"></i> Ulasan Saya
                                    </a>
                                </div>
                                
                                <div class="mt-2 px-2 pt-2 border-t border-gray-100">
                                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
                                       class="flex items-center gap-4 px-4 py-3 rounded-2xl text-red-500 hover:bg-red-50 transition font-black text-sm">
                                        <i class="fas fa-sign-out-alt w-5"></i> Keluar
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="bg-white text-brand px-7 py-2.5 rounded-full hover:bg-gray-50 transition shadow-lg font-extrabold active:scale-95">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow max-w-7xl mx-auto px-4 py-12 w-full">
        @if(session('error') && !View::hasSection('suppress_global_alerts'))
            <div class="mb-8 bg-red-50 border border-red-100 text-red-700 px-6 py-4 rounded-[1.5rem] flex items-center gap-3">
                <i class="fas fa-exclamation-circle"></i>
                <span class="font-bold">{{ session('error') }}</span>
            </div>
        @endif

        @if(session('success') && !View::hasSection('suppress_global_alerts'))
            <div class="mb-8 bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-[1.5rem] flex items-center gap-3">
                <i class="fas fa-check-circle"></i>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer dari Home -->
    <footer class="bg-brand text-white pt-16 pb-8 font-sans mt-auto">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-12 gap-8 mb-12">
            <!-- Column 1 -->
            <div class="md:col-span-5 flex flex-col">
                <div class="flex items-center gap-3 mb-4 flex-nowrap">
                    <img src="{{ asset('/images/Logos/Wanderlust Logo Circle.png') }}" class="h-10 w-10 border border-white/55 rounded-full bg-white shrink-0" alt="Logo">
                    <span class="text-xl font-bold tracking-tight whitespace-nowrap shrink-0">Wanderlust</span>
                </div>
                <p class="text-white/80 text-xs leading-relaxed mb-6 max-w-sm font-normal">
                    Sahabat perjalanan Anda untuk menemukan surga tersembunyi di Indonesia dengan kemudahan pemesanan tiket secara real-time.
                </p>
                <div class="flex gap-3">
                    <a href="#" class="w-8 h-8 rounded-full border border-white/30 flex items-center justify-center hover:bg-white hover:text-brand transition duration-300">
                        <i class="fas fa-share-alt text-xs"></i>
                    </a>
                    <a href="#" class="w-8 h-8 rounded-full border border-white/30 flex items-center justify-center hover:bg-white hover:text-brand transition duration-300">
                        <i class="far fa-envelope text-xs"></i>
                    </a>
                    <a href="#" class="w-8 h-8 rounded-full border border-white/30 flex items-center justify-center hover:bg-white hover:text-brand transition duration-300">
                        <i class="fas fa-globe text-xs"></i>
                    </a>
                </div>
            </div>

            <!-- Column 2 -->
            <div class="md:col-span-2">
                <h4 class="font-bold text-xs mb-4 uppercase tracking-wider text-white">Layanan</h4>
                <ul class="text-white/80 space-y-2.5 text-xs font-normal">
                    <li><a href="#" class="hover:text-white transition">Tiket Wisata Alam</a></li>
                    <li><a href="#" class="hover:text-white transition">Panduan Budaya</a></li>
                    <li><a href="#" class="hover:text-white transition">Paket Edukasi</a></li>
                    <li><a href="#" class="hover:text-white transition">Promo Eksklusif</a></li>
                </ul>
            </div>

            <!-- Column 3 -->
            <div class="md:col-span-2">
                <h4 class="font-bold text-xs mb-4 uppercase tracking-wider text-white">Bantuan</h4>
                <ul class="text-white/80 space-y-2.5 text-xs font-normal">
                    <li><a href="#" class="hover:text-white transition">FAQ / Pusat Bantuan</a></li>
                    <li><a href="#" class="hover:text-white transition">Kebijakan Privasi</a></li>
                    <li><a href="#" class="hover:text-white transition">Syarat & Ketentuan</a></li>
                    <li><a href="#" class="hover:text-white transition">Hubungi Kami</a></li>
                </ul>
            </div>

            <!-- Column 4 -->
            <div class="md:col-span-3">
                <h4 class="font-bold text-xs mb-4 uppercase tracking-wider text-white">Newsletter</h4>
                <p class="text-white/80 text-xs mb-4 leading-relaxed font-normal">Dapatkan info promo spesial langsung di email Anda.</p>
                <form class="space-y-2">
                    <input type="email" placeholder="Email Anda" class="w-full bg-white/10 border border-white/20 rounded-lg px-3.5 py-2 text-xs text-white focus:bg-white focus:text-gray-800 outline-none transition-all placeholder-white/40 border-0">
                    <button type="submit" class="w-full bg-white text-[#076F82] py-2 rounded-lg font-bold hover:bg-gray-50 transition text-xs">SEND</button>
                </form>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 pt-6 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-4 text-[10px] text-white/50 font-normal uppercase tracking-wider">
            <p>&copy; 2026 Wanderlust. All rights reserved.</p>
            <div class="flex gap-4">
                <a href="#" class="hover:text-white transition">Facebook</a>
                <a href="#" class="hover:text-white transition">Instagram</a>
                <a href="#" class="hover:text-white transition">Twitter</a>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
