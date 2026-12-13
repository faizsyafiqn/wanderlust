@extends('layouts.admin')

@section('content')

    {{-- PAGE DASHBOARD --}}
    @if($page == 'dashboard')
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-2xl font-black text-gray-800 tracking-tight">Dashboard Ringkasan</h1>
                <p class="text-xs text-gray-500 font-medium mt-1">Pantau performa platform dan kelola antrean verifikasi.</p>
            </div>
        </div>
        
        <!-- 1. Master Stat Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Card 1: Total Wisatawan -->
            <div class="bg-white border border-gray-200 rounded-xl p-6">
                <div class="flex justify-between items-start mb-4">
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-wider">Total Wisatawan</p>
                    <div class="bg-indigo-50 border border-indigo-150 p-2.5 rounded-xl text-indigo-600">
                        <i class="fas fa-users text-lg"></i>
                    </div>
                </div>
                <h3 class="text-3xl font-black text-gray-800">{{ \App\Models\Wisatawan::count() }}</h3>
            </div>

            <!-- Card 2: Total Mitra PTW -->
            <div class="bg-white border border-gray-200 rounded-xl p-6">
                <div class="flex justify-between items-start mb-4">
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-wider">Total Mitra PTW</p>
                    <div class="bg-purple-50 border border-purple-150 p-2.5 rounded-xl text-purple-600">
                        <i class="fas fa-user-shield text-lg"></i>
                    </div>
                </div>
                <h3 class="text-3xl font-black text-gray-800">{{ \App\Models\PemilikTempatWisata::count() }}</h3>
            </div>

            <!-- Card 3: Total Destinasi -->
            <div class="bg-white border border-gray-200 rounded-xl p-6">
                <div class="flex justify-between items-start mb-4">
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-wider">Total Destinasi</p>
                    <div class="bg-emerald-50 border border-emerald-150 p-2.5 rounded-xl text-emerald-600">
                        <i class="fas fa-map-marked-alt text-lg"></i>
                    </div>
                </div>
                <h3 class="text-3xl font-black text-gray-800">{{ \App\Models\TempatWisata::count() }}</h3>
            </div>

            <!-- Card 4: Total Transaksi -->
            <div class="bg-white border border-gray-200 rounded-xl p-6">
                <div class="flex justify-between items-start mb-4">
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-wider">Total Transaksi</p>
                    <div class="bg-amber-50 border border-amber-150 p-2.5 rounded-xl text-amber-600">
                        <i class="fas fa-ticket-alt text-lg"></i>
                    </div>
                </div>
                <h3 class="text-3xl font-black text-gray-800">{{ \App\Models\Transaksi::count() }}</h3>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
            <!-- Left Grid (Graph & Logs) -->
            <div class="lg:col-span-2 space-y-8">
                <!-- 4. Grafik Pertumbuhan Pengguna -->
                <div class="bg-white border border-gray-200 rounded-xl p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h4 class="text-base font-bold text-gray-800 flex items-center gap-2.5">
                            <i class="fas fa-chart-line text-[#076F82]"></i> Grafik Pertumbuhan Pengguna
                        </h4>
                        <span class="text-xs text-gray-400 font-medium bg-gray-50 border border-gray-150 px-2.5 py-1 rounded-md">6 Bulan Terakhir</span>
                    </div>
                    <div class="h-72 w-full relative">
                        <canvas id="userGrowthChart"></canvas>
                    </div>
                </div>

                <!-- 5. Log Aktivitas Terbaru -->
                @php
                    $activities = collect();

                    // Fetch latest transactions
                    try {
                        $latestTransactions = \App\Models\Transaksi::with(['wisatawan', 'tiket.tempatWisata'])->latest()->take(5)->get();
                        foreach($latestTransactions as $t) {
                            $activities->push((object)[
                                'type' => 'Transaksi',
                                'title' => 'Transaksi Baru ' . ($t->kode_transaksi ?? '#' . $t->id),
                                'description' => ($t->wisatawan->nama ?? 'Wisatawan') . ' membeli tiket ' . ($t->tiket->tempatWisata->nama_tempat ?? 'Destinasi'),
                                'amount' => 'Rp ' . number_format($t->total_harga, 0, ',', '.'),
                                'status' => $t->status_transaksi,
                                'time' => $t->created_at
                            ]);
                        }
                    } catch(\Exception $e) {}

                    // Fetch latest Wisatawan
                    try {
                        $latestWisatawan = \App\Models\Wisatawan::latest()->take(5)->get();
                        foreach($latestWisatawan as $w) {
                            $activities->push((object)[
                                'type' => 'Wisatawan',
                                'title' => 'Pendaftaran Wisatawan Baru',
                                'description' => $w->nama . ' (' . $w->email . ') bergabung sebagai wisatawan',
                                'amount' => '-',
                                'status' => 'aktif',
                                'time' => $w->created_at
                            ]);
                        }
                    } catch(\Exception $e) {}

                    // Fetch latest Mitra
                    try {
                        $latestMitra = \App\Models\PemilikTempatWisata::with('user')->latest()->take(5)->get();
                        foreach($latestMitra as $m) {
                            $activities->push((object)[
                                'type' => 'Mitra',
                                'title' => 'Pengajuan Kemitraan PTW',
                                'description' => ($m->user->name ?? 'Mitra') . ' mendaftarkan organisasi ' . ($m->nama_organisasi ?? '-'),
                                'amount' => '-',
                                'status' => $m->status_akun,
                                'time' => $m->created_at
                            ]);
                        }
                    } catch(\Exception $e) {}

                    // Sort by time
                    $activities = $activities->sortByDesc('time')->take(5);

                    // Fallback if empty
                    if($activities->isEmpty()) {
                        $activities = collect([
                            (object)[
                                'type' => 'Transaksi',
                                'title' => 'Transaksi Baru #TRX-9981',
                                'description' => 'Budi Santoso membeli tiket Pantai Indah Kapuk',
                                'amount' => 'Rp 150.000',
                                'status' => 'berhasil',
                                'time' => now()->subMinutes(15)
                            ],
                            (object)[
                                'type' => 'Wisatawan',
                                'title' => 'Pendaftaran Wisatawan Baru',
                                'description' => 'Ahmad Fauzi (ahmad@fauzi.com) bergabung sebagai wisatawan',
                                'amount' => '-',
                                'status' => 'aktif',
                                'time' => now()->subHour()
                            ],
                            (object)[
                                'type' => 'Mitra',
                                'title' => 'Pengajuan Kemitraan PTW',
                                'description' => 'Siti Aminah mendaftarkan organisasi CV Travelindo',
                                'amount' => '-',
                                'status' => 'pending',
                                'time' => now()->subHours(3)
                            ],
                            (object)[
                                'type' => 'Destinasi',
                                'title' => 'Destinasi Wisata Baru Terdaftar',
                                'description' => 'PT Wisata Nusantara mendaftarkan Wisata Danau Toba',
                                'amount' => '-',
                                'status' => 'approved',
                                'time' => now()->subDays(1)
                            ]
                        ]);
                    }
                @endphp

                <div class="bg-white border border-gray-200 rounded-xl p-6">
                    <h4 class="text-base font-bold text-gray-800 mb-6 flex items-center gap-2.5">
                        <i class="fas fa-history text-[#076F82]"></i> Log Aktivitas Terbaru
                    </h4>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50 border-b border-gray-150 text-gray-400 text-[10px] uppercase font-black tracking-widest">
                                <tr>
                                    <th class="px-6 py-4">Aktivitas</th>
                                    <th class="px-6 py-4">Detail</th>
                                    <th class="px-6 py-4">Nilai</th>
                                    <th class="px-6 py-4">Waktu</th>
                                    <th class="px-6 py-4">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-xs">
                                @foreach($activities as $act)
                                    <tr class="hover:bg-gray-50/50 transition-colors">
                                        <td class="px-6 py-4 font-bold text-gray-800">
                                            <span class="inline-flex items-center gap-2 font-semibold">
                                                @if($act->type == 'Transaksi')
                                                    <i class="fas fa-receipt text-amber-500"></i>
                                                @elseif($act->type == 'Wisatawan')
                                                    <i class="fas fa-user-plus text-indigo-500"></i>
                                                @elseif($act->type == 'Mitra')
                                                    <i class="fas fa-user-shield text-purple-500"></i>
                                                @else
                                                    <i class="fas fa-map-pin text-emerald-500"></i>
                                                @endif
                                                {{ $act->title }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-gray-600 font-medium">{{ $act->description }}</td>
                                        <td class="px-6 py-4 font-bold text-gray-700">{{ $act->amount }}</td>
                                        <td class="px-6 py-4 text-gray-400 font-medium">
                                            {{ is_string($act->time) ? $act->time : ($act->time ? $act->time->diffForHumans() : '-') }}
                                        </td>
                                        <td class="px-6 py-4">
                                            @php
                                                $statusStr = strtolower($act->status);
                                            @endphp
                                            @if(in_array($statusStr, ['success', 'berhasil', 'aktif', 'approved']))
                                                <span class="bg-emerald-50 text-emerald-600 border border-emerald-100 px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider">
                                                    {{ $act->status }}
                                                </span>
                                            @elseif(in_array($statusStr, ['pending', 'menunggu_verifikasi']))
                                                <span class="bg-amber-50 text-amber-600 border border-amber-100 px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider">
                                                    {{ $act->status }}
                                                </span>
                                            @else
                                                <span class="bg-gray-50 text-gray-600 border border-gray-150 px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider">
                                                    {{ $act->status }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Grid (Verifications & Complaints) -->
            <div class="space-y-8">
                <!-- 2. Notifikasi Verifikasi Pending -->
                @php
                    $pendingMitras = \App\Models\PemilikTempatWisata::with('user')->where('status_akun', 'pending')->latest()->take(5)->get();
                @endphp
                <div class="bg-amber-50/60 border border-amber-200 rounded-xl p-6">
                    <div class="flex items-center gap-2 mb-4 text-amber-800">
                        <i class="fas fa-exclamation-triangle text-lg"></i>
                        <h4 class="font-bold text-xs uppercase tracking-wider">Verifikasi Pending (Mitra)</h4>
                    </div>
                    @if($pendingMitras->isEmpty())
                        <p class="text-xs text-amber-700 font-medium">Semua dokumen legalitas mitra telah diverifikasi. Antrean kosong.</p>
                    @else
                        <div class="space-y-3">
                            @foreach($pendingMitras as $pm)
                                <div class="flex flex-col p-3 bg-white border border-amber-100 rounded-lg gap-2">
                                    <div>
                                        <p class="font-bold text-gray-800 text-xs">{{ $pm->user->name ?? 'N/A' }}</p>
                                        <p class="text-[10px] text-gray-500 font-medium mt-0.5">{{ $pm->nama_organisasi ?? 'Nama Organisasi N/A' }}</p>
                                    </div>
                                    <div class="flex justify-end mt-1">
                                        <a href="{{ route('admin.mitra.verification.index') }}" class="inline-flex items-center text-[10px] font-black text-amber-750 hover:text-amber-850 uppercase tracking-widest bg-amber-100/80 px-2.5 py-1.5 rounded border border-amber-250 hover:bg-amber-200 transition-colors">
                                            Review <i class="fas fa-chevron-right ml-1 text-[8px]"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- 3. Ringkasan Pengaduan [NEW] -->
                <div class="bg-white border border-gray-200 rounded-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2 text-rose-600">
                            <i class="fas fa-exclamation-circle text-lg animate-pulse"></i>
                            <h4 class="font-bold text-xs uppercase tracking-wider">Moderasi Pengaduan</h4>
                        </div>
                        <span class="bg-rose-50 text-rose-600 border border-rose-100 text-[9px] font-black px-2 py-0.5 rounded-full uppercase tracking-wider">3 Pending</span>
                    </div>
                    
                    <p class="text-xs text-gray-500 font-medium mb-4 leading-relaxed">
                        Terdapat laporan dari pengguna terkait konten atau ulasan yang memerlukan moderasi segera untuk menjaga kepatuhan platform.
                    </p>
                    
                    <div class="divide-y divide-gray-100">
                        <div class="py-2.5 flex justify-between items-center text-xs">
                            <span class="text-gray-600 font-medium">Ulasan Tidak Pantas (Destinasi Wisata)</span>
                            <span class="font-bold text-gray-800">2 Laporan</span>
                        </div>
                        <div class="py-2.5 flex justify-between items-center text-xs">
                            <span class="text-gray-600 font-medium">Informasi Destinasi Tidak Valid</span>
                            <span class="font-bold text-gray-800">1 Laporan</span>
                        </div>
                    </div>
                    
                    <button class="w-full mt-4 bg-gray-50 hover:bg-gray-100 text-gray-750 font-bold text-[10px] uppercase tracking-widest py-2.5 rounded-lg border border-gray-200 transition-colors">
                        Kelola Antrean Pengaduan
                    </button>
                </div>
            </div>
        </div>

    {{-- PAGE KELOLA USER --}}
    @elseif($page == 'users')
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-2xl font-black text-gray-800 tracking-tight">Kelola Wisatawan</h1>
                <p class="text-gray-500 font-medium text-xs mt-1">Daftar semua member yang terdaftar di platform.</p>
            </div>
            <a href="{{ route('dashboard.admin', ['page' => 'tambah_user']) }}" class="bg-[#076F82] hover:bg-[#05515e] text-white px-5 py-3 rounded-xl text-xs font-bold transition-all uppercase tracking-wider">
                <i class="fas fa-user-plus mr-2"></i> Tambah Wisatawan
            </a>
        </div>
        
        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50/50 border-b border-gray-100 text-gray-400 text-[10px] uppercase font-black tracking-widest">
                        <tr>
                            <th class="px-8 py-5">ID</th>
                            <th class="px-8 py-5">Informasi Akun</th>
                            <th class="px-8 py-5 text-center">Status</th>
                            <th class="px-8 py-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($users as $u)
                        <tr class="hover:bg-gray-50/50 transition-colors group">
                            <td class="px-8 py-5 text-xs font-bold text-gray-400">#00{{ $u->id_wisatawan ?? $u->id }}</td>
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-9 h-9 rounded-lg bg-brand/10 flex items-center justify-center text-[#076F82] font-black text-sm">
                                        {{ substr($u->nama, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-extrabold text-gray-800 text-sm">{{ $u->nama }}</p>
                                        <p class="text-xs text-gray-400 font-medium mt-0.5">{{ $u->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5 text-center">
                                <span class="px-2.5 py-1 rounded text-[9px] font-black tracking-widest uppercase {{ strtolower($u->status ?? 'aktif') == 'aktif' ? 'bg-green-50 text-green-600 border border-green-100' : 'bg-red-50 text-red-600 border border-red-100' }}">
                                    {{ $u->status ?? 'AKTIF' }}
                                </span>
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex justify-end gap-2">
                                    <form action="{{ route('admin.toggle', $u->id_wisatawan ?? $u->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="bg-white border border-gray-200 text-gray-600 w-9 h-9 rounded-lg flex items-center justify-center hover:bg-gray-50 hover:text-brand transition-colors" title="Ubah Status">
                                            <i class="fas fa-sync-alt text-xs"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.destroy', $u->id_wisatawan ?? $u->id) }}" method="POST" onsubmit="return confirm('Hapus wisatawan ini secara permanen?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="bg-white border border-red-100 text-red-500 w-9 h-9 rounded-lg flex items-center justify-center hover:bg-red-50 hover:text-red-600 transition-colors" title="Hapus">
                                            <i class="fas fa-trash-alt text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="p-16 text-center text-gray-400 font-medium">Belum ada data wisatawan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    {{-- PAGE TAMBAH USER --}}
    @elseif($page == 'tambah_user')
        <div class="max-w-xl mx-auto bg-white border border-gray-200 rounded-xl p-6">
            <div class="mb-6 border-b border-gray-150 pb-6 flex items-center gap-4">
                <a href="{{ route('dashboard.admin', ['page' => 'users']) }}" class="w-9 h-9 rounded-lg bg-gray-50 border border-gray-200 text-gray-400 flex items-center justify-center hover:bg-[#076F82] hover:text-white transition-colors">
                    <i class="fas fa-arrow-left text-xs"></i>
                </a>
                <div>
                    <h2 class="text-xl font-bold text-gray-800 tracking-tight">Tambah Wisatawan</h2>
                    <p class="text-xs text-gray-500 mt-0.5 font-medium">Masukkan data lengkap member baru.</p>
                </div>
            </div>
            
            <form action="{{ route('admin.storeUser') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-2">Nama Lengkap</label>
                    <input type="text" name="nama" class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 outline-none font-bold text-gray-800 focus:ring-4 focus:ring-brand/20 transition-shadow placeholder-gray-400 text-sm" placeholder="Cth: Budi Santoso" required>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-2">Alamat Email</label>
                    <input type="email" name="email" class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 outline-none font-bold text-gray-800 focus:ring-4 focus:ring-brand/20 transition-shadow placeholder-gray-400 text-sm" placeholder="budi@email.com" required>
                </div>
                
                <div class="bg-blue-50 text-blue-700 p-4 rounded-xl flex items-start gap-3 text-xs font-medium border border-blue-100">
                    <i class="fas fa-info-circle mt-0.5"></i>
                    <p>Password akan otomatis diset ke <strong>password123</strong>. Wisatawan dapat mengubahnya nanti.</p>
                </div>
                
                <button type="submit" class="w-full bg-[#076F82] hover:bg-[#05515e] text-white py-3.5 rounded-xl font-bold text-xs uppercase tracking-widest mt-6 transition-colors">
                    Simpan Data
                </button>
            </form>
        </div>

    @elseif($page == 'wisata')
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-2xl font-black text-gray-800 tracking-tight">Semua Tempat Wisata</h2>
                <p class="text-gray-500 font-medium text-xs mt-1">Daftar lengkap destinasi di platform Wanderlust.</p>
            </div>
        </div>
        
        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50/50 border-b border-gray-100 text-gray-400 text-[10px] uppercase font-black tracking-widest">
                        <tr>
                            <th class="px-8 py-5">Nama Tempat</th>
                            <th class="px-8 py-5">Lokasi</th>
                            <th class="px-8 py-5 text-center">Status</th>
                            <th class="px-8 py-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($wisatas as $w)
                        <tr class="hover:bg-gray-50/50 transition-colors group">
                            <td class="px-8 py-5">
                                <p class="font-extrabold text-gray-800 text-sm">{{ $w->nama_tempat }}</p>
                                <p class="text-xs text-gray-400 font-medium mt-1">{{ $w->kategori }} &bull; {{ $w->pemilik ? $w->pemilik->nama_organisasi : 'Unknown' }}</p>
                            </td>
                            <td class="px-8 py-5 text-xs font-medium text-gray-600">{{ $w->lokasi_kota }}</td>
                            <td class="px-8 py-5 text-center">
                                @if($w->status == 'pending')
                                    <span class="bg-orange-50 border border-orange-100 text-orange-600 px-2.5 py-1 rounded text-[9px] font-black uppercase tracking-widest">Pending</span>
                                @elseif($w->status == 'approved')
                                    <span class="bg-emerald-50 border border-emerald-100 text-emerald-600 px-2.5 py-1 rounded text-[9px] font-black uppercase tracking-widest">Approved</span>
                                @else
                                    <span class="bg-red-50 border border-red-100 text-red-600 px-2.5 py-1 rounded text-[9px] font-black uppercase tracking-widest">Rejected</span>
                                @endif
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex justify-end">
                                    <form action="{{ route('wisata.delete', $w->id) }}" method="POST" onsubmit="return confirm('Hapus tempat wisata ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="bg-white border border-red-100 text-red-500 w-9 h-9 rounded-lg flex items-center justify-center hover:bg-red-50 hover:text-red-600 transition-colors">
                                            <i class="fas fa-trash-alt text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="p-16 text-center text-gray-400 font-medium">Belum ada data destinasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @endif

@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('userGrowthChart');
        if(ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                    datasets: [{ 
                        label: 'Pertumbuhan Pengguna Baru', 
                        data: [45, 70, 55, 90, 130, 110], 
                        borderColor: '#076F82', 
                        backgroundColor: 'rgba(7, 111, 130, 0.05)',
                        borderWidth: 2,
                        pointBackgroundColor: '#076F82',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 1.5,
                        pointRadius: 4,
                        fill: true, 
                        tension: 0.35
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { 
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1E293B',
                            padding: 10,
                            titleFont: { family: 'Inter', size: 12, weight: 'bold' },
                            bodyFont: { family: 'Inter', size: 11 },
                            cornerRadius: 6,
                            displayColors: false
                        }
                    },
                    scales: { 
                        y: { 
                            beginAtZero: true,
                            grid: { color: 'rgba(0,0,0,0.03)', drawBorder: false },
                            ticks: {
                                font: { family: 'Inter', size: 10 }
                            }
                        },
                        x: {
                            grid: { display: false, drawBorder: false },
                            ticks: {
                                font: { family: 'Inter', size: 10 }
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush