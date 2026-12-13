<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Wanderlust - Partner Dashboard')</title>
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
                        sans: ['"Inter"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        /* Premium Card Utilities */
        .premium-card {
            background: white;
            border-radius: 2.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: 1px solid #f9fafb;
            padding: 2rem;
            transition: all 0.3s ease;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen font-sans">
    <div class="flex min-h-screen">
        
        <!-- Sidebar -->
        <aside class="w-64 bg-[#076F82] flex flex-col flex-shrink-0 fixed inset-y-0 left-0 z-50">
            <!-- Top Logo Area -->
            <div class="h-24 flex flex-col items-start justify-center px-6 border-b border-white/10 gap-1">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('/images/Logos/Wanderlust Logo Circle.png') }}" class="w-10 h-10 object-contain rounded-full bg-white shadow-md border-2 border-white/20" alt="Wanderlust Logo">
                    <span class="text-2xl font-black tracking-tight text-white">Wanderlust</span>
                </div>
                <span class="text-[10px] uppercase tracking-widest text-white/60 ml-[52px]">PARTNER PORTAL</span>
            </div>
            
            <!-- Navigation Links -->
            <nav class="flex-grow py-8 px-4 space-y-2 overflow-y-auto">
                <a href="{{ route('dashboard.ptw') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('dashboard.ptw') ? 'text-[#076F82] bg-white shadow-lg shadow-black/5' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-home w-5 text-center text-lg"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('properties.ptw') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('properties.ptw') || request()->routeIs('ptw.wisata.*') ? 'text-[#076F82] bg-white shadow-lg shadow-black/5' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-map-marker-alt w-5 text-center text-lg"></i>
                    <span>Kelola Wisata</span>
                </a>
                @php
                    $sidebarPtw = Auth::check() ? \App\Models\PemilikTempatWisata::where('id_user', Auth::id())->first() : null;
                    $ptwPendingTransactionsCount = 0;
                    if ($sidebarPtw) {
                        $sidebarVenueIds = \App\Models\TempatWisata::where('pemilik_id', $sidebarPtw->id)->pluck('id');
                        $ptwPendingTransactionsCount = \App\Models\Transaksi::whereHas('tiket', function ($q) use ($sidebarVenueIds) {
                            $q->whereIn('tempat_wisata_id', $sidebarVenueIds);
                        })->where('status_transaksi', 'menunggu_verifikasi')->count();
                    }
                @endphp
                <a href="{{ route('ptw.transaksi.index') }}" class="flex items-center justify-between px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('ptw.transaksi.*') ? 'text-[#076F82] bg-white shadow-lg shadow-black/5' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <div class="flex items-center gap-4">
                        <i class="fas fa-receipt w-5 text-center text-lg"></i>
                        <span>Verifikasi Transaksi</span>
                    </div>
                    @if($ptwPendingTransactionsCount > 0)
                        <span class="bg-amber-400 text-slate-900 text-[10px] font-black px-2 py-0.5 rounded-full">{{ $ptwPendingTransactionsCount }}</span>
                    @endif
                </a>
                <a href="{{ route('ptw.scan.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('ptw.scan.*') ? 'text-[#076F82] bg-white shadow-lg shadow-black/5' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-qrcode w-5 text-center text-lg"></i>
                    <span>Scan Tiket</span>
                </a>
                <a href="{{ route('ptw.analitik.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('ptw.analitik.*') ? 'text-[#076F82] bg-white shadow-lg shadow-black/5' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-chart-line w-5 text-center text-lg"></i>
                    <span>Analitik Penjualan</span>
                </a>
                <a href="{{ route('ptw.profil.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('ptw.profil.*') ? 'text-[#076F82] bg-white shadow-lg shadow-black/5' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-user-cog w-5 text-center text-lg"></i>
                    <span>Profil &amp; Keamanan</span>
                </a>
            </nav>

            <!-- Bottom Area / User + Logout -->
            <div class="p-4 border-t border-white/10 bg-black/10 space-y-3">
                {{-- User identity block --}}
                @php
                    $sidebarAvatar = Auth::user()->foto_profil;
                    if ($sidebarAvatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($sidebarAvatar)) {
                        $sidebarAvatarUrl = asset('storage/' . ltrim($sidebarAvatar, '/'));
                    } elseif ($sidebarAvatar && file_exists(public_path($sidebarAvatar))) {
                        $sidebarAvatarUrl = asset(ltrim($sidebarAvatar, '/'));
                    } else {
                        $sidebarAvatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=0a8ca3&color=fff&bold=true';
                    }
                @endphp
                <div class="flex items-center gap-3 px-2 py-2">
                    <img src="{{ $sidebarAvatarUrl }}"
                         class="w-9 h-9 rounded-full object-cover border-2 border-white/20 flex-shrink-0" alt="Avatar">
                    <div class="overflow-hidden">
                        <p class="text-white text-xs font-bold truncate leading-tight">{{ Auth::user()->name }}</p>
                        <p class="text-white/50 text-[10px] font-medium truncate">Partner Portal</p>
                    </div>
                </div>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center justify-center gap-3 w-full py-3 rounded-xl bg-red-500/10 hover:bg-red-500/20 text-red-200 hover:text-red-100 transition-colors font-bold text-xs uppercase tracking-widest border border-red-500/20">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 ml-64 flex flex-col min-h-screen">
            
            <main class="flex-grow w-full max-w-7xl mx-auto px-8 sm:px-12 py-12">
                @if(session('error') && !View::hasSection('suppress_global_alerts'))
                    <div class="mb-8 bg-red-50 border border-red-100 text-red-700 px-6 py-4 rounded-2xl flex items-center gap-3 shadow-sm">
                        <i class="fas fa-exclamation-circle text-lg"></i>
                        <span class="font-bold">{{ session('error') }}</span>
                    </div>
                @endif

                @if(session('success') && !View::hasSection('suppress_global_alerts'))
                    <div class="mb-8 bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-2xl flex items-center gap-3 shadow-sm">
                        <i class="fas fa-check-circle text-lg"></i>
                        <span class="font-bold">{{ session('success') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
            
            <!-- Minimal Footer -->
            <footer class="py-8 px-12 border-t border-gray-200 bg-white/50 backdrop-blur-sm flex justify-between items-center mt-auto">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">&copy; 2026 Wanderlust Project.</p>
                <div class="flex gap-4">
                    <a href="#" class="text-gray-400 hover:text-brand transition"><i class="fas fa-question-circle"></i> Bantuan</a>
                </div>
            </footer>
        </div>
        
    </div>

    @stack('scripts')
</body>
</html>
