<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wanderlust - Partner Dashboard</title>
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
    </style>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen antialiased">
    <div class="flex h-screen bg-gray-50 font-inter overflow-hidden">
        
        <!-- Left Sidebar Panel -->
        <aside class="w-64 bg-[#076F82] flex flex-col flex-shrink-0">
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
                <a href="{{ route('dashboard.ptw') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-bold text-[#076F82] bg-white transition-all shadow-lg shadow-black/5">
                    <i class="fas fa-home w-5 text-center text-lg"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('properties.ptw') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-bold text-white/80 hover:bg-white/10 hover:text-white transition-all">
                    <i class="fas fa-map-marker-alt w-5 text-center text-lg"></i>
                    <span>Kelola Wisata</span>
                </a>
                <a href="{{ route('ptw.transaksi.index') }}" class="flex items-center justify-between px-4 py-3 rounded-xl text-sm font-bold text-white/80 hover:bg-white/10 hover:text-white transition-all">
                    <div class="flex items-center gap-4">
                        <i class="fas fa-receipt w-5 text-center text-lg"></i>
                        <span>Verifikasi Transaksi</span>
                    </div>
                    @if(($pendingVerifikasiCount ?? 0) > 0)
                        <span class="bg-amber-400 text-slate-900 text-[10px] font-black px-2 py-0.5 rounded-full">{{ $pendingVerifikasiCount }}</span>
                    @endif
                </a>
                <a href="{{ route('ptw.scan.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-bold text-white/80 hover:bg-white/10 hover:text-white transition-all">
                    <i class="fas fa-qrcode w-5 text-center text-lg"></i>
                    <span>Scan Tiket</span>
                </a>
                <a href="{{ route('ptw.analitik.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-bold text-white/80 hover:bg-white/10 hover:text-white transition-all">
                    <i class="fas fa-chart-line w-5 text-center text-lg"></i>
                    <span>Analitik Penjualan</span>
                </a>
                <a href="{{ route('ptw.profil.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-bold text-white/80 hover:bg-white/10 hover:text-white transition-all">
                    <i class="fas fa-user-cog w-5 text-center text-lg"></i>
                    <span>Profil &amp; Keamanan</span>
                </a>
            </nav>

            <!-- Bottom Area / Logout -->
            <div class="p-4 border-t border-white/10 bg-black/10">
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center justify-center gap-3 w-full py-3 rounded-xl bg-red-500/10 hover:bg-red-500/20 text-red-200 hover:text-red-100 transition-colors font-bold text-xs uppercase tracking-widest border border-red-500/20">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
            </div>
        </aside>

        <!-- Right Content Area -->
        <div class="flex-1 flex flex-col overflow-y-auto">
            <!-- Top Navbar -->
            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8 flex-shrink-0">
                <div class="text-sm text-gray-500 font-medium">
                    <i class="far fa-calendar mr-2"></i>{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
                </div>
                <div class="relative inline-block text-left">
                    <button id="profileDropdownBtn" class="focus:outline-none flex items-center gap-3 cursor-pointer">
                        <span class="text-sm font-semibold text-gray-700">{{ $user->name }}</span>
                        <img src="{{ \App\Support\MediaUrl::avatar($user->foto_profil, $user->name) }}"
                             class="h-8 w-8 rounded-full object-cover border border-gray-200" alt="Avatar">
                        <i class="fas fa-chevron-down text-gray-500 text-xs ml-1"></i>
                    </button>
                    <!-- Dropdown Panel -->
                    <div id="profileDropdownMenu" class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-xl p-2 hidden z-50">
                        <div class="py-1" role="none">
                            <a href="{{ route('ptw.profil.index') }}" class="text-gray-700 block px-4 py-2 text-sm hover:bg-gray-50 rounded-lg transition-colors font-medium"><i class="fas fa-user-cog w-4 mr-2 text-gray-400"></i>Profil &amp; Keamanan</a>
                            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-red-600 block px-4 py-2 text-sm hover:bg-red-50 rounded-lg transition-colors font-medium"><i class="fas fa-sign-out-alt w-4 mr-2 text-red-400"></i>Logout</a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main content container -->
            <main class="p-8 space-y-6">
                @if(session('success'))
                    <div role="alert" class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-xl flex items-center gap-3 text-sm font-medium">
                        <i class="fas fa-check-circle text-emerald-600 text-base"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('warning'))
                    <div role="alert" class="bg-amber-50 border border-amber-200 text-amber-800 px-5 py-4 rounded-xl flex items-center gap-3 text-sm font-medium">
                        <i class="fas fa-exclamation-triangle text-amber-600 text-base"></i>
                        <span>{{ session('warning') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div role="alert" class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-4 rounded-xl flex items-center gap-3 text-sm font-medium">
                        <i class="fas fa-exclamation-circle text-rose-600 text-base"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <!-- Welcome block -->
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-gray-200 pb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Ringkasan Dashboard</h1>
                        <p class="text-gray-500 font-medium mt-1">Selamat datang kembali, <span class="text-brand font-bold">{{ $user->name }}</span>. Berikut apa yang terjadi hari ini.</p>
                    </div>
                    <div>
                        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 border rounded-full text-xs font-semibold {{ $statusInfo['class'] }}">
                            <i class="fas {{ $statusInfo['icon'] }}"></i>
                            <span>Status Mitra: {{ $statusInfo['label'] }}</span>
                        </span>
                    </div>
                </div>

                @if($statusInfo['key'] === 'ditolak')
                    <div role="alert" class="bg-rose-50 border border-rose-200 text-rose-900 rounded-2xl p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex items-start gap-3">
                            <i class="fas fa-times-circle text-rose-600 text-xl mt-0.5 flex-shrink-0"></i>
                            <div class="text-sm space-y-1">
                                <p class="font-bold">Verifikasi Mitra Ditolak</p>
                                @if($alasanPenolakan !== '')
                                    <p class="text-rose-800"><span class="font-semibold">Alasan:</span> {{ $alasanPenolakan }}</p>
                                @endif
                                <p class="text-rose-700">
                                    Anda tetap dapat mengakses Dashboard dan Profil &amp; Keamanan. Silakan lengkapi nama organisasi dan alamat bisnis Anda di halaman Profil &amp; Keamanan untuk mengajukan verifikasi ulang sebelum mempublikasikan destinasi wisata baru.
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('ptw.profil.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold whitespace-nowrap transition-colors">
                            <i class="fas fa-user-edit"></i>
                            <span>Lengkapi Profil &amp; Ajukan Ulang</span>
                        </a>
                    </div>
                @elseif($statusInfo['key'] === 'pending')
                    <div role="alert" class="bg-amber-50 border border-amber-200 text-amber-900 rounded-2xl p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex items-start gap-3">
                            <i class="fas fa-clock text-amber-600 text-xl mt-0.5 flex-shrink-0"></i>
                            <div class="text-sm space-y-1">
                                <p class="font-bold">Akun Mitra Menunggu Verifikasi</p>
                                <p class="text-amber-800">
                                    @if($isProfileIncomplete)
                                        Data organisasi/instansi Anda belum lengkap. Lengkapi nama tempat wisata dan alamat bisnis agar admin dapat memverifikasi akun mitra Anda.
                                    @else
                                        Pengajuan mitra Anda sedang ditinjau oleh admin. Fitur publikasi destinasi baru akan aktif setelah verifikasi disetujui.
                                    @endif
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('ptw.profil.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold whitespace-nowrap transition-colors">
                            <i class="fas fa-user-cog"></i>
                            <span>Lengkapi Profil Mitra</span>
                        </a>
                    </div>
                @endif

                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white border border-gray-200 rounded-xl p-6 flex items-center gap-6 transition-all cursor-pointer">
                        <div class="w-16 h-16 rounded-2xl bg-brand/10 text-brand flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Destinasi</p>
                            <p class="text-3xl font-black text-gray-900">{{ $totalProperties }}</p>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-xl p-6 flex items-center gap-6 transition-all cursor-pointer">
                        <div class="w-16 h-16 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Tiket Terjual</p>
                            <p class="text-3xl font-black text-gray-900">{{ number_format($totalTiket, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-xl p-6 flex items-center gap-6 transition-all cursor-pointer">
                        <div class="w-16 h-16 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Pendapatan</p>
                            <p class="text-2xl font-black text-gray-900 mt-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-xl p-6 flex items-center gap-6 transition-all cursor-pointer">
                        <div class="w-16 h-16 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Jumlah Pengunjung</p>
                            <p class="text-3xl font-black text-gray-900">{{ number_format($totalPengunjung, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Lower Layout Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Quick Actions Card -->
                    <div class="lg:col-span-1">
                        <div class="bg-white border border-gray-200 rounded-xl p-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-6 border-b border-gray-100 pb-4"><i class="fas fa-bolt text-brand mr-2"></i> Akses Cepat</h2>
                            <div class="grid grid-cols-2 gap-4">
                                <a href="{{ route('ptw.transaksi.index') }}" class="col-span-2 flex items-center justify-between gap-3 p-4 rounded-xl bg-[#076F82]/5 border border-[#076F82]/20 text-gray-800 hover:border-[#076F82] hover:bg-[#076F82]/10 transition-all">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-[#076F82] text-white flex items-center justify-center text-base flex-shrink-0">
                                            <i class="fas fa-receipt"></i>
                                        </div>
                                        <div>
                                            <span class="text-xs font-bold block text-gray-900">Verifikasi Transaksi</span>
                                            <span class="text-[11px] text-gray-500">Tinjau bukti pembayaran wisatawan</span>
                                        </div>
                                    </div>
                                    @if(($pendingVerifikasiCount ?? 0) > 0)
                                        <span class="bg-amber-400 text-slate-900 text-[10px] font-black px-2.5 py-1 rounded-full flex-shrink-0">{{ $pendingVerifikasiCount }} Pending</span>
                                    @else
                                        <i class="fas fa-chevron-right text-xs text-[#076F82]"></i>
                                    @endif
                                </a>
                                <a href="{{ route('ptw.wisata.create') }}" class="flex flex-col items-center justify-center gap-3 p-5 rounded-xl bg-white border border-gray-200 text-gray-700 hover:border-[#076F82] hover:text-[#076F82] hover:bg-gray-50 transition-all">
                                    <i class="fas fa-plus text-2xl text-[#076F82]"></i>
                                    <span class="text-xs font-bold text-center">Kelola Wisata</span>
                                </a>
                                <a href="{{ route('ptw.scan.index') }}" class="flex flex-col items-center justify-center gap-3 p-5 rounded-xl bg-white border border-gray-200 text-gray-700 hover:border-[#076F82] hover:text-[#076F82] hover:bg-gray-50 transition-all">
                                    <i class="fas fa-qrcode text-2xl text-[#076F82]"></i>
                                    <span class="text-xs font-bold text-center">Scan Tiket</span>
                                </a>
                                <a href="{{ route('ptw.analitik.index') }}" class="flex flex-col items-center justify-center gap-3 p-5 rounded-xl bg-white border border-gray-200 text-gray-700 hover:border-[#076F82] hover:text-[#076F82] hover:bg-gray-50 transition-all">
                                    <i class="fas fa-chart-line text-2xl text-[#076F82]"></i>
                                    <span class="text-xs font-bold text-center">Analitik Penjualan</span>
                                </a>
                                <a href="#" class="flex flex-col items-center justify-center gap-3 p-5 rounded-xl bg-white border border-gray-200 text-gray-700 hover:border-[#076F82] hover:text-[#076F82] hover:bg-gray-50 transition-all">
                                    <i class="fas fa-question-circle text-2xl text-[#076F82]"></i>
                                    <span class="text-xs font-bold text-center">Help Center</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity Placeholder -->
                    <div class="lg:col-span-2">
                        <div class="bg-white border border-gray-200 rounded-xl p-6 flex flex-col h-full">
                            <h2 class="text-xl font-bold text-gray-900 mb-6 border-b border-gray-100 pb-4"><i class="fas fa-clock-rotate-left text-brand mr-2"></i> Transaksi Terbaru</h2>
                            <div class="flex-grow flex flex-col items-start py-4">
                                <ul class="w-full space-y-2 divide-y divide-gray-100">
                                    @if(isset($recentTransactions) && count($recentTransactions) > 0)
                                        @foreach($recentTransactions as $tx)
                                        <li class="flex justify-between items-center p-3 rounded-lg">
                                            <span class="font-medium text-gray-800">{{ $tx->buyer_name }}</span>
                                            <span class="text-sm text-gray-600">{{ $tx->ticket_type }}</span>
                                            <span class="px-2 py-1 bg-{{ $tx->status == 'Berhasil' ? 'green' : 'red' }}-100 text-{{ $tx->status == 'Berhasil' ? 'green' : 'red' }}-800 rounded-full text-xs font-medium">{{ $tx->status }}</span>
                                        </li>
                                        @endforeach
                                    @else
                                        <p class="text-sm text-gray-500 italic py-2">Belum ada transaksi terbaru masuk hari ini.</p>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sales Chart Card -->
                <div class="grid grid-cols-1 gap-8">
                    <div class="bg-white border border-gray-200 rounded-xl p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2"><i class="fas fa-chart-bar text-brand mr-2"></i> Grafik Penjualan</h2>
                        <div class="relative w-full h-72"><canvas id="salesChart"></canvas></div>
                    </div>
                </div>
            </main>
        </div>
        
    </div>

    <script>
        const ctx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                datasets: [{
                    label: 'Penjualan (IDR)',
                    data: [1200000, 1500000, 800000, 1700000, 1300000, 900000, 1100000],
                    backgroundColor: 'rgba(7, 111, 130, 0.6)',
                    borderColor: '#076F82',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

        // Dropdown Toggle Mechanics
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('profileDropdownBtn');
            const menu = document.getElementById('profileDropdownMenu');

            if (btn && menu) {
                // Toggle menu visibility upon clicking the profile trigger elements
                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    menu.classList.toggle('hidden');
                });

                // Secure Click-Outside UX Guard: close the panel if clicking anywhere else
                document.addEventListener('click', function (e) {
                    if (!btn.contains(e.target) && !menu.contains(e.target)) {
                        menu.classList.add('hidden');
                    }
                });
            }
        });
    </script>
</body>
</html>
