<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Wanderlust - Admin Dashboard')</title>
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
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        body *:not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands):not([class*="fa-"]) {
            font-family: 'Inter', sans-serif !important;
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        /* Premium Card Utilities - Flat Standard */
        .premium-card {
            background: white;
            border-radius: 0.75rem;
            border: 1px solid #e5e7eb;
            padding: 1.5rem;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen font-sans">
    <div class="flex min-h-screen">
        
        <!-- Admin Sidebar -->
        <aside class="w-64 bg-[#054454] flex flex-col flex-shrink-0 fixed inset-y-0 left-0 z-50">
            <!-- Top Logo Area -->
            <div class="h-24 flex flex-col items-start justify-center px-6 border-b border-white/10 gap-1">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('/images/Logos/Wanderlust Logo Circle.png') }}" class="w-10 h-10 object-contain rounded-full bg-white shadow-sm" alt="Wanderlust Logo">
                    <span class="text-xl font-black tracking-tight text-white">Wanderlust</span>
                </div>
                <span class="text-xs uppercase tracking-wider text-white/60 ml-[52px] font-semibold">ADMIN PORTAL</span>
            </div>
            
            <!-- Navigation Links -->
            <nav class="flex-grow py-6 px-4 space-y-1.5 overflow-y-auto">
                <a href="{{ route('dashboard.admin', ['page' => 'dashboard']) }}" class="flex items-center justify-between px-4 py-3 rounded-xl text-sm transition-all {{ (request()->routeIs('dashboard.admin') && (request()->query('page', 'dashboard') == 'dashboard')) ? 'text-[#076F82] font-bold bg-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3.5">
                        <i class="fas fa-chart-pie w-5 text-center text-base"></i>
                        <span>Dashboard</span>
                    </div>
                </a>

                <a href="{{ route('admin.mitra.verification.index') }}" class="flex items-center justify-between px-4 py-3 rounded-xl text-sm transition-all {{ request()->routeIs('admin.mitra.verification.*') ? 'text-[#076F82] font-bold bg-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3.5">
                        <i class="fas fa-id-card w-5 text-center text-base"></i>
                        <span>Verifikasi Mitra</span>
                    </div>
                    @php
                        $pendingMitraCount = \App\Models\PemilikTempatWisata::where('status_akun', 'pending')->count();
                    @endphp
                    @if($pendingMitraCount > 0)
                        <span class="bg-amber-500 text-slate-900 text-[10px] font-black px-2 py-0.5 rounded-full">{{ $pendingMitraCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.verifikasi-wisata.index') }}" class="flex items-center justify-between px-4 py-3 rounded-xl text-sm transition-all {{ request()->routeIs('admin.verifikasi-wisata.*') ? 'text-[#076F82] font-bold bg-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3.5">
                        <i class="fas fa-map-marked-alt w-5 text-center text-base"></i>
                        <span>Verifikasi Wisata</span>
                    </div>
                    @php
                        $pendingWisataCount = \App\Models\TempatWisata::where('status', 'pending')->count();
                    @endphp
                    @if($pendingWisataCount > 0)
                        <span class="bg-amber-500 text-slate-900 text-[10px] font-black px-2 py-0.5 rounded-full">{{ $pendingWisataCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.pesanan.index') }}" class="flex items-center justify-between px-4 py-3 rounded-xl text-sm transition-all {{ request()->routeIs('admin.pesanan.*') ? 'text-[#076F82] font-bold bg-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3.5">
                        <i class="fas fa-receipt w-5 text-center text-base"></i>
                        <span>Monitoring Transaksi</span>
                    </div>
                </a>

                <a href="{{ route('admin.topup.index') }}" class="flex items-center justify-between px-4 py-3 rounded-xl text-sm transition-all {{ request()->routeIs('admin.topup.*') ? 'text-[#076F82] font-bold bg-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3.5">
                        <i class="fas fa-wallet w-5 text-center text-base"></i>
                        <span>Verifikasi Top-up</span>
                    </div>
                    @php
                        $pendingTopupCount = \App\Models\Topup::where('status', 'pending')->count();
                    @endphp
                    @if($pendingTopupCount > 0)
                        <span class="bg-amber-500 text-slate-900 text-[10px] font-black px-2 py-0.5 rounded-full">{{ $pendingTopupCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.users.index') }}" class="flex items-center justify-between px-4 py-3 rounded-xl text-sm transition-all {{ request()->routeIs('admin.users.*') ? 'text-[#076F82] font-bold bg-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3.5">
                        <i class="fas fa-users w-5 text-center text-base"></i>
                        <span>Kelola User</span>
                    </div>
                </a>

                <a href="{{ route('admin.profil.index') }}" class="flex items-center justify-between px-4 py-3 rounded-xl text-sm transition-all {{ request()->routeIs('admin.profil.*') ? 'text-[#076F82] font-bold bg-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-3.5">
                        <i class="fas fa-user-cog w-5 text-center text-base"></i>
                        <span>Profil &amp; Keamanan</span>
                    </div>
                </a>
            </nav>

            <!-- Bottom Area / Logout -->
            <div class="p-4 border-t border-white/10 bg-black/10">
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center justify-center gap-3 w-full py-3 rounded-xl bg-red-500/10 hover:bg-red-500/20 text-red-400 hover:text-red-300 transition-colors font-bold text-xs uppercase tracking-widest border border-red-500/20">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Keluar</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 ml-64 flex flex-col min-h-screen bg-gray-50">
            <!-- Top Header -->
            <header class="bg-white border-b border-gray-200 h-20 px-8 flex items-center justify-between sticky top-0 z-40">
                <div>
                    <h2 class="text-xs font-bold text-gray-400">Selamat datang kembali,</h2>
                    <p class="text-base font-black text-gray-800">{{ Auth::user()->name ?? 'Administrator' }}</p>
                </div>
                
                <div class="flex items-center gap-6">
                    <span class="text-xs font-bold text-gray-400 bg-gray-100 px-3 py-1.5 rounded-lg">{{ now()->format('l, d F Y') }}</span>
                    
                    @auth
                        <div x-data="{ open: false }" @click.away="open = false" class="relative">
                            <button @click="open = !open" class="flex items-center gap-2 focus:outline-none group">
                                <div class="w-10 h-10 rounded-full border border-gray-200 overflow-hidden bg-[#054454] transition group-hover:scale-105 flex items-center justify-center">
                                    @php
                                        $adminAvatarUrl = \App\Support\MediaUrl::resolveAvatar(Auth::user()->foto_profil);
                                    @endphp
                                    @if($adminAvatarUrl)
                                        <img src="{{ $adminAvatarUrl }}" alt="Profile" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-white font-bold text-sm">
                                            @php
                                                $words = explode(' ', Auth::user()->name ?? 'Admin');
                                                $initials = '';
                                                foreach ($words as $w) {
                                                    $initials .= strtoupper(substr($w, 0, 1));
                                                }
                                                echo substr($initials, 0, 2);
                                            @endphp
                                        </span>
                                    @endif
                                </div>
                                <i class="fas fa-chevron-down text-[10px] text-gray-400 transition-transform duration-300" :class="open ? 'rotate-180' : ''"></i>
                            </button>

                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95 transform"
                                 x-transition:enter-end="opacity-100 scale-100 transform"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="opacity-100 scale-100 transform"
                                 x-transition:leave-end="opacity-0 scale-95 transform"
                                 class="absolute right-0 mt-3 w-60 bg-white rounded-2xl shadow-xl py-2.5 z-50 text-gray-800 border border-gray-100 overflow-hidden">
                                
                                <div class="px-5 py-3 bg-gray-50/50 border-b border-gray-100 mb-1.5">
                                    <p class="text-[9px] text-slate-500 font-black uppercase tracking-widest mb-0.5">Administrator</p>
                                    <p class="font-bold text-gray-800 truncate text-sm">{{ Auth::user()->name ?? 'Admin' }}</p>
                                    <p class="text-xs text-gray-400 truncate">{{ Auth::user()->email ?? 'admin@wanderlust.id' }}</p>
                                </div>

                                <div class="px-2 space-y-1">
                                    <a href="{{ route('dashboard.admin', ['page' => 'dashboard']) }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-gray-50 transition font-bold text-xs text-gray-600 hover:text-gray-900">
                                        <i class="fas fa-chart-pie w-4 text-gray-400"></i> Dashboard
                                    </a>
                                    <a href="{{ route('admin.profil.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-gray-50 transition font-bold text-xs text-gray-600 hover:text-gray-900">
                                        <i class="fas fa-user-cog w-4 text-gray-400"></i> Profil &amp; Keamanan
                                    </a>
                                </div>
                                
                                <div class="mt-1.5 px-2 pt-1.5 border-t border-gray-100">
                                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();" 
                                       class="flex items-center gap-3 px-3 py-2 rounded-xl text-red-500 hover:bg-red-50 transition font-bold text-xs">
                                        <i class="fas fa-sign-out-alt w-4"></i> Keluar
                                    </a>
                                    <form id="logout-form-header" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                                </div>
                            </div>
                        </div>
                    @endauth
                </div>
            </header>

            <!-- Main Content -->
            <main class="flex-grow w-full max-w-7xl mx-auto px-8 py-10">
                @if(session('error') && !View::hasSection('suppress_global_alerts'))
                    <div class="mb-6 bg-red-50 border border-red-100 text-red-700 px-5 py-3.5 rounded-xl flex items-center gap-3 text-sm">
                        <i class="fas fa-exclamation-circle text-base"></i>
                        <span class="font-bold">{{ session('error') }}</span>
                    </div>
                @endif

                @if(session('success') && !View::hasSection('suppress_global_alerts'))
                    <div class="mb-6 bg-emerald-50 border border-emerald-100 text-emerald-700 px-5 py-3.5 rounded-xl flex items-center gap-3 text-sm">
                        <i class="fas fa-check-circle text-base"></i>
                        <span class="font-bold">{{ session('success') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- Minimal Footer -->
            <footer class="py-6 px-8 border-t border-gray-200 bg-white flex justify-between items-center mt-auto">
                <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">&copy; 2026 Wanderlust Project. All rights reserved.</p>
                <div class="flex gap-4">
                    <a href="#" class="text-xs text-gray-400 hover:text-slate-600 font-bold transition"><i class="fas fa-question-circle"></i> Bantuan</a>
                </div>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
