@extends('layouts.admin')

@section('title', 'Monitoring Transaksi Global - Wanderlust Admin')

@push('styles')
<style>
    body { font-family: 'Inter', sans-serif !important; }
    body *:not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands):not([class*="fa-"]) {
        font-family: 'Inter', sans-serif !important;
    }
    .filter-btn {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        color: #4b5563;
        transition: all 0.2s;
    }
    .filter-btn:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
        color: #111827;
    }
    .filter-btn.active[data-filter="all"] {
        background: #076F82;
        border-color: #076F82;
        color: white;
    }
    .filter-btn.active[data-filter="pending"] {
        background-color: #fffbeb;
        border-color: #fde68a;
        color: #b45309;
    }
    .filter-btn.active[data-filter="berhasil"] {
        background-color: #ecfdf5;
        border-color: #a7f3d0;
        color: #047857;
    }
    .filter-btn.active[data-filter="gagal"] {
        background-color: #fff1f2;
        border-color: #fecdd3;
        color: #be123c;
    }
    .zoom-wrapper:hover .zoom-image {
        transform: scale(1.18);
    }
    .modal-in {
        animation: modalIn 0.35s cubic-bezier(0.34, 1.56, 0.64, 1) both;
    }
    @keyframes modalIn {
        from { opacity: 0; transform: scale(0.95) translateY(20px); }
        to   { opacity: 1; transform: scale(1) translateY(0); }
    }
</style>
@endpush

@section('content')
@php
    $feePercent = $monitoringSummary['service_fee_percent'] ?? 10;
    $netPercent = $monitoringSummary['net_partner_percent'] ?? 90;
@endphp

<div class="max-w-7xl mx-auto space-y-6">

    <!-- Flat Dashboard Header -->
    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-cyan-50 text-[#076F82] border border-cyan-200 text-[10px] font-black uppercase tracking-wider">
                        <i class="fas fa-eye"></i> Monitoring Read-Only
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gray-100 text-gray-600 border border-gray-200 text-[10px] font-bold uppercase tracking-wider">
                        <i class="fas fa-shield-alt text-[#076F82]"></i> Verifikasi Dikelola Mitra PTW
                    </span>
                </div>
                <h1 class="text-2xl font-black text-gray-800 tracking-tight">Monitoring Transaksi Global</h1>
                <p class="text-sm text-gray-500 max-w-3xl">
                    Dashboard pemantauan read-only untuk seluruh transaksi tiket lintas destinasi dan mitra PTW, dilengkapi kalkulasi monitoring biaya layanan platform ({{ $feePercent }}%). Persetujuan atau penolakan pembayaran dilakukan langsung oleh masing-masing Mitra PTW.
                </p>
            </div>
            <div class="shrink-0 flex items-center gap-4 bg-gray-50 border border-gray-200 px-5 py-3.5 rounded-xl">
                <div class="w-11 h-11 bg-[#076F82]/10 text-[#076F82] flex items-center justify-center rounded-xl text-lg">
                    <i class="fas fa-globe"></i>
                </div>
                <div>
                    <p class="text-[9px] text-gray-400 font-black uppercase tracking-widest leading-none mb-1">Total Transaksi Global</p>
                    <p class="text-xl font-black tracking-tight text-gray-800">{{ $monitoringSummary['total_count'] }} Transaksi</p>
                    <p class="text-[11px] font-semibold text-gray-500 mt-0.5">
                        {{ $monitoringSummary['partner_count'] }} Mitra PTW &bull; {{ $monitoringSummary['destination_count'] }} Destinasi
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Platform Service Fee (Biaya Layanan) Monitoring Summary -->
    <div class="space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-1">
            <h2 class="text-xs font-black uppercase tracking-widest text-gray-500 flex items-center gap-2">
                <i class="fas fa-calculator text-[#076F82]"></i>
                Ringkasan Kalkulasi Biaya Layanan Platform (Monitoring · {{ $feePercent }}%)
            </h2>
            <span class="text-[11px] font-semibold text-gray-400">
                Angka utama dihitung dari transaksi berstatus Berhasil
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Card 1: Gross Transaction Volume -->
            <div class="bg-white border border-gray-200 rounded-xl p-5 flex flex-col justify-between">
                <div class="flex items-start justify-between gap-3 mb-3">
                    <div>
                        <p class="text-[10px] text-gray-400 font-black uppercase tracking-wider">Volume Transaksi Bruto</p>
                        <p class="text-[10px] text-gray-500 font-semibold mt-0.5">Gross Transaction Volume</p>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-cyan-50 border border-cyan-100 text-[#076F82] flex items-center justify-center shrink-0">
                        <i class="fas fa-coins text-sm"></i>
                    </div>
                </div>
                <div>
                    <p class="text-2xl font-black text-gray-900 tracking-tight">Rp {{ number_format($monitoringSummary['gross_berhasil'], 0, ',', '.') }}</p>
                    <p class="text-[11px] font-semibold text-emerald-700 mt-1.5">
                        {{ $monitoringSummary['berhasil_count'] }} transaksi berhasil
                    </p>
                    <p class="text-[10px] font-medium text-gray-400 mt-0.5">
                        Pending PTW: Rp {{ number_format($monitoringSummary['gross_pending'], 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <!-- Card 2: Estimated Platform Service Fee (10%) -->
            <div class="bg-white border border-emerald-200 rounded-xl p-5 flex flex-col justify-between bg-emerald-50/20">
                <div class="flex items-start justify-between gap-3 mb-3">
                    <div>
                        <p class="text-[10px] text-emerald-700 font-black uppercase tracking-wider">Estimasi Biaya Layanan ({{ $feePercent }}%)</p>
                        <p class="text-[10px] text-gray-500 font-semibold mt-0.5">Platform Fee · Kalkulasi Monitoring</p>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center shrink-0">
                        <i class="fas fa-percent text-sm"></i>
                    </div>
                </div>
                <div>
                    <p class="text-2xl font-black text-emerald-700 tracking-tight">Rp {{ number_format($monitoringSummary['service_fee_berhasil'], 0, ',', '.') }}</p>
                    <p class="text-[11px] font-semibold text-gray-600 mt-1.5">
                        {{ $feePercent }}% dari volume bruto berhasil
                    </p>
                    <p class="text-[10px] font-medium text-amber-700 mt-0.5">
                        Potensi pending: Rp {{ number_format($monitoringSummary['service_fee_pending'], 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <!-- Card 3: Net Partner Value (90%) -->
            <div class="bg-white border border-gray-200 rounded-xl p-5 flex flex-col justify-between">
                <div class="flex items-start justify-between gap-3 mb-3">
                    <div>
                        <p class="text-[10px] text-gray-400 font-black uppercase tracking-wider">Nilai Bersih Mitra ({{ $netPercent }}%)</p>
                        <p class="text-[10px] text-gray-500 font-semibold mt-0.5">Net Partner Value (Gross &minus; {{ $feePercent }}%)</p>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                        <i class="fas fa-hand-holding-usd text-sm"></i>
                    </div>
                </div>
                <div>
                    <p class="text-2xl font-black text-gray-900 tracking-tight">Rp {{ number_format($monitoringSummary['net_partner_berhasil'], 0, ',', '.') }}</p>
                    <p class="text-[11px] font-semibold text-indigo-700 mt-1.5">
                        Estimasi hak bersih mitra PTW
                    </p>
                    <p class="text-[10px] font-medium text-gray-400 mt-0.5">
                        Potensi pending: Rp {{ number_format($monitoringSummary['net_partner_pending'], 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <!-- Card 4: Global Status Distribution -->
            <div class="bg-white border border-gray-200 rounded-xl p-5 flex flex-col justify-between">
                <div class="flex items-start justify-between gap-3 mb-3">
                    <div>
                        <p class="text-[10px] text-gray-400 font-black uppercase tracking-wider">Distribusi Status Global</p>
                        <p class="text-[10px] text-gray-500 font-semibold mt-0.5">Seluruh Mitra &amp; Destinasi</p>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                        <i class="fas fa-chart-pie text-sm"></i>
                    </div>
                </div>
                <div class="space-y-2 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-1.5 font-semibold text-gray-600">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Berhasil
                        </span>
                        <span class="font-black text-emerald-700 bg-emerald-50 border border-emerald-100 px-2 py-0.5 rounded-full text-[11px]">
                            {{ $monitoringSummary['berhasil_count'] }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-1.5 font-semibold text-gray-600">
                            <span class="w-2 h-2 rounded-full bg-amber-400"></span> Pending PTW
                        </span>
                        <span class="font-black text-amber-700 bg-amber-50 border border-amber-100 px-2 py-0.5 rounded-full text-[11px]">
                            {{ $monitoringSummary['pending_count'] }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-1.5 font-semibold text-gray-600">
                            <span class="w-2 h-2 rounded-full bg-rose-500"></span> Gagal
                        </span>
                        <span class="font-black text-rose-700 bg-rose-50 border border-rose-100 px-2 py-0.5 rounded-full text-[11px]">
                            {{ $monitoringSummary['gagal_count'] }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monitoring Calculation Disclaimer -->
        <div class="bg-cyan-50/60 border border-cyan-200/80 rounded-xl px-4 py-3 flex items-start gap-3 text-xs text-slate-700">
            <i class="fas fa-info-circle text-[#076F82] mt-0.5 shrink-0"></i>
            <p class="leading-relaxed">
                <strong class="font-bold text-slate-800">Catatan Kalkulasi Monitoring:</strong>
                Perhitungan <strong>Biaya Layanan Platform ({{ $feePercent }}%)</strong> dan <strong>Nilai Bersih Mitra ({{ $netPercent }}%)</strong> merupakan kalkulasi monitoring read-only pada panel Admin (tidak mengubah data transaksi). Nilai realisasi dihitung dari transaksi <strong>Berhasil</strong>, transaksi <strong>Pending</strong> ditampilkan sebagai estimasi menunggu verifikasi Mitra PTW, sedangkan transaksi <strong>Gagal</strong> tidak dikenakan biaya layanan (Rp 0).
            </p>
        </div>
    </div>

    <!-- Search & Status Filter Bar -->
    <div class="bg-white border border-gray-200 rounded-xl p-5">
        <div class="flex flex-col md:flex-row gap-4 items-center">
            <div class="relative flex-1 w-full">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" oninput="applyFilters()" id="searchInput"
                       class="w-full pl-11 pr-4 py-2.5 bg-gray-50 rounded-xl border border-gray-200 outline-none font-semibold text-gray-700 focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] transition placeholder-gray-400 text-sm"
                       placeholder="Cari ID transaksi, wisatawan, destinasi, mitra PTW, atau metode...">
            </div>
            <div class="flex flex-wrap gap-2 w-full md:w-auto">
                <button type="button" onclick="filterByStatus('all')" class="filter-btn active px-4 py-1.5 rounded-full text-xs font-medium uppercase tracking-wider" data-filter="all">
                    Semua ({{ $monitoringSummary['total_count'] }})
                </button>
                <button type="button" onclick="filterByStatus('pending')" class="filter-btn px-4 py-1.5 rounded-full text-xs font-medium uppercase tracking-wider flex items-center gap-1.5" data-filter="pending">
                    <span class="w-2 h-2 rounded-full bg-amber-400"></span> Pending ({{ $monitoringSummary['pending_count'] }})
                </button>
                <button type="button" onclick="filterByStatus('berhasil')" class="filter-btn px-4 py-1.5 rounded-full text-xs font-medium uppercase tracking-wider flex items-center gap-1.5" data-filter="berhasil">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span> Berhasil ({{ $monitoringSummary['berhasil_count'] }})
                </button>
                <button type="button" onclick="filterByStatus('gagal')" class="filter-btn px-4 py-1.5 rounded-full text-xs font-medium uppercase tracking-wider flex items-center gap-1.5" data-filter="gagal">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span> Gagal ({{ $monitoringSummary['gagal_count'] }})
                </button>
            </div>
        </div>
    </div>

    <!-- Central Read-Only Monitoring Table Container -->
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div class="p-6 border-b border-gray-200 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 bg-gray-50/50">
            <h2 class="text-base font-black text-gray-800 flex items-center gap-2.5">
                <i class="fas fa-list-ul text-[#076F82]"></i> Daftar Transaksi Global
            </h2>
            <span class="bg-white text-gray-600 border border-gray-200 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider w-fit">
                Mode Pantau (Read-Only) &bull; Menampilkan <span id="visible-count" class="text-[#076F82] font-black">{{ $monitoringSummary['total_count'] }}</span> dari {{ $monitoringSummary['total_count'] }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/75 text-gray-400 text-[10px] uppercase font-black tracking-widest border-b border-gray-200">
                    <tr>
                        <th class="px-5 py-4">ID Transaksi / Wisatawan</th>
                        <th class="px-5 py-4">Destinasi &amp; Mitra PTW</th>
                        <th class="px-5 py-4">Total Bayar (Gross)</th>
                        <th class="px-5 py-4">Biaya Layanan ({{ $feePercent }}%)</th>
                        <th class="px-5 py-4">Nilai Bersih Mitra ({{ $netPercent }}%)</th>
                        <th class="px-5 py-4">Metode &amp; Status</th>
                        <th class="px-5 py-4 text-right">Bukti</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm font-medium text-gray-700">
                    @forelse($pesanan_masuk as $trx)
                        @php
                            $bukti = $trx->pembayaran?->bukti_pembayaran;
                            $buktiUrl = $bukti
                                ? (str_starts_with($bukti, 'http://') || str_starts_with($bukti, 'https://')
                                    ? $bukti
                                    : asset('storage/' . $bukti))
                                : null;
                            $metode = $trx->pembayaran?->metode_pembayaran ?? '-';
                            $namaWisatawan = $trx->wisatawan?->user?->name ?? 'Wisatawan';
                            $namaTempat = $trx->tiket?->tempatWisata?->nama_tempat ?? '-';
                            $namaMitra = collect([
                                $trx->tiket?->tempatWisata?->pemilik?->nama_organisasi,
                                $trx->tiket?->tempatWisata?->pemilik?->user?->name,
                            ])->map(fn ($v) => trim((string) $v))->first(fn ($v) => $v !== '' && $v !== '-') ?: 'Mitra PTW';
                            $namaTiket = $trx->tiket?->nama_tiket ?? '-';
                            $normalizedStatus = strtolower((string) $trx->status_transaksi);
                            $isPending = in_array($normalizedStatus, ['menunggu_verifikasi', 'pending'], true);
                            $isBerhasil = in_array($normalizedStatus, ['berhasil', 'paid'], true);
                            $isGagal = !$isPending && !$isBerhasil;

                            $grossAmount = (int) ($trx->monitoring_gross ?? $trx->total_harga ?? 0);
                            $serviceFeeAmount = (int) ($trx->monitoring_service_fee ?? 0);
                            $netPartnerAmount = (int) ($trx->monitoring_net_partner ?? 0);
                            $isFeeEstimated = (bool) ($trx->monitoring_fee_estimated ?? $isPending);

                            $grossFormatted = 'Rp ' . number_format($grossAmount, 0, ',', '.');
                            $serviceFeeFormatted = 'Rp ' . number_format($serviceFeeAmount, 0, ',', '.');
                            $netPartnerFormatted = 'Rp ' . number_format($netPartnerAmount, 0, ',', '.');
                            $statusLabel = $isPending ? 'Pending Verifikasi PTW' : ($isBerhasil ? 'Berhasil' : 'Gagal');
                            $filterStatusKey = $isPending ? 'menunggu_verifikasi' : ($isBerhasil ? 'berhasil' : 'gagal');
                        @endphp
                        <tr class="transaksi-row hover:bg-gray-50/50 transition-colors"
                            data-status="{{ $filterStatusKey }}"
                            data-search="{{ strtolower($trx->kode_transaksi . ' ' . $namaWisatawan . ' ' . $namaTempat . ' ' . $namaMitra . ' ' . $metode) }}"
                            data-gross="{{ $grossAmount }}"
                            data-fee="{{ $serviceFeeAmount }}"
                            data-net="{{ $netPartnerAmount }}">
                            <td class="px-5 py-4 align-top">
                                <div class="font-black text-gray-900 text-sm mb-0.5 tracking-wide">{{ $trx->kode_transaksi }}</div>
                                <div class="text-gray-500 font-bold text-xs flex items-center gap-1.5">
                                    <i class="fas fa-user-circle text-[#076F82]/60"></i> {{ $namaWisatawan }}
                                </div>
                                <div class="text-[10px] text-gray-400 font-semibold mt-1">
                                    {{ $trx->tanggal_transaksi ? \Carbon\Carbon::parse($trx->tanggal_transaksi)->translatedFormat('d M Y') : '-' }}
                                </div>
                            </td>
                            <td class="px-5 py-4 align-top min-w-[260px] lg:min-w-[300px]">
                                <div class="font-bold text-gray-800 text-sm mb-0.5">{{ $namaTempat }}</div>
                                <div class="text-xs text-[#076F82] font-semibold flex items-center gap-1.5 mb-1.5">
                                    <i class="fas fa-building text-[10px]"></i> {{ $namaMitra }}
                                </div>
                                <div class="text-[10px] leading-snug text-gray-600 font-black uppercase tracking-wider bg-gray-100 inline-flex items-center gap-1.5 max-w-full px-2.5 py-1 rounded-md border border-gray-200/60">
                                    {{ $trx->jumlah_tiket }} Pax - {{ $namaTiket }}
                                </div>
                            </td>
                            <td class="px-5 py-4 align-top whitespace-nowrap">
                                <div class="font-black text-sm {{ $isGagal ? 'text-gray-400 line-through' : 'text-gray-900' }}">
                                    {{ $grossFormatted }}
                                </div>
                                <div class="text-[10px] text-gray-400 font-semibold mt-0.5">
                                    {{ $isGagal ? 'Transaksi gagal' : 'Nominal bruto' }}
                                </div>
                            </td>
                            <td class="px-5 py-4 align-top whitespace-nowrap">
                                @if($isBerhasil)
                                    <div class="font-black text-emerald-700 text-sm">{{ $serviceFeeFormatted }}</div>
                                    <div class="text-[10px] text-emerald-600/80 font-bold mt-0.5">{{ $feePercent }}% &bull; Realisasi</div>
                                @elseif($isPending)
                                    <div class="font-black text-amber-700 text-sm">{{ $serviceFeeFormatted }}</div>
                                    <div class="text-[10px] text-amber-600 font-bold mt-0.5">{{ $feePercent }}% &bull; Estimasi</div>
                                @else
                                    <div class="font-bold text-gray-400 text-sm">Rp 0</div>
                                    <div class="text-[10px] text-gray-400 font-semibold mt-0.5">Tidak dikenakan</div>
                                @endif
                            </td>
                            <td class="px-5 py-4 align-top whitespace-nowrap">
                                @if($isBerhasil)
                                    <div class="font-black text-[#076F82] text-sm">{{ $netPartnerFormatted }}</div>
                                    <div class="text-[10px] text-gray-500 font-semibold mt-0.5">{{ $netPercent }}% &bull; Hak Mitra</div>
                                @elseif($isPending)
                                    <div class="font-bold text-gray-700 text-sm">{{ $netPartnerFormatted }}</div>
                                    <div class="text-[10px] text-amber-600 font-semibold mt-0.5">{{ $netPercent }}% &bull; Estimasi</div>
                                @else
                                    <div class="font-bold text-gray-400 text-sm">Rp 0</div>
                                    <div class="text-[10px] text-gray-400 font-semibold mt-0.5">&mdash;</div>
                                @endif
                            </td>
                            <td class="px-5 py-4 align-top">
                                <div class="flex flex-col items-start gap-1.5">
                                    @if($metode === 'QRIS')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-teal-50 text-teal-700 border border-teal-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                                            QRIS
                                        </span>
                                    @elseif($metode === 'E-Wallet')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-purple-50 text-purple-700 border border-purple-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                            E-Wallet
                                        </span>
                                    @elseif($metode === 'Transfer Bank')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                                            Bank Transfer
                                        </span>
                                    @elseif($metode === 'Cash')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            Cash
                                        </span>
                                    @elseif($metode === 'Wanderlust Pay')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-cyan-50 text-cyan-700 border border-cyan-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#076F82]"></span>
                                            Wanderlust Pay
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-gray-50 text-gray-500 border border-gray-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                            {{ $metode }}
                                        </span>
                                    @endif

                                    @if($isPending)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            Pending PTW
                                        </span>
                                    @elseif($isBerhasil)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Berhasil
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            Gagal
                                        </span>
                                        @if(!empty($trx->catatan_transaksi))
                                            <p class="text-[11px] text-rose-600/80 max-w-[180px] truncate" title="{{ $trx->catatan_transaksi }}">
                                                {{ $trx->catatan_transaksi }}
                                            </p>
                                        @endif
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-4 align-top text-right whitespace-nowrap">
                                @if($buktiUrl)
                                    <button type="button"
                                            data-bukti-url="{{ $buktiUrl }}"
                                            data-kode-trx="{{ $trx->kode_transaksi }}"
                                            data-nama-wisatawan="{{ $namaWisatawan }}"
                                            data-nama-tempat="{{ $namaTempat }}"
                                            data-nama-mitra="{{ $namaMitra }}"
                                            data-nama-tiket="{{ $namaTiket }}"
                                            data-jumlah-tiket="{{ $trx->jumlah_tiket }}"
                                            data-total-harga="{{ $grossFormatted }}"
                                            data-service-fee="{{ $serviceFeeFormatted }}"
                                            data-net-partner="{{ $netPartnerFormatted }}"
                                            data-status-label="{{ $statusLabel }}"
                                            data-status-key="{{ $filterStatusKey }}"
                                            data-fee-note="{{ $isGagal ? 'Tidak dikenakan (transaksi gagal)' : ($isFeeEstimated ? 'Estimasi ' . $feePercent . '% (menunggu PTW)' : 'Realisasi ' . $feePercent . '% (transaksi berhasil)') }}"
                                            onclick="openBuktiModal(this)"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-50 border border-gray-200 text-gray-600 hover:bg-gray-100 hover:border-gray-300 rounded-lg text-[10px] font-black uppercase tracking-wider transition-all cursor-pointer">
                                        <i class="fas fa-eye text-[#076F82]"></i> {{ $isPending ? 'Bukti' : 'Detail Bukti' }}
                                    </button>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-gray-50 border border-gray-100 text-[10px] text-gray-400 font-semibold">
                                        <i class="fas fa-minus-circle text-[9px]"></i> Tanpa Bukti
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mx-auto mb-4 border border-gray-200">
                                    <i class="fas fa-folder-open text-[#076F82]/30 text-2xl"></i>
                                </div>
                                <h3 class="text-lg font-black text-gray-800 mb-1">Belum Ada Data Transaksi</h3>
                                <p class="text-gray-400 text-xs font-semibold max-w-sm mx-auto">Seluruh transaksi tiket dari wisatawan lintas destinasi akan muncul secara otomatis di sini untuk pemantauan.</p>
                            </td>
                        </tr>
                    @endforelse

                    @if($pesanan_masuk->isNotEmpty())
                        <tr id="no-filter-results-row" class="hidden">
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mx-auto mb-3 border border-gray-200">
                                    <i class="fas fa-search text-[#076F82]/40 text-lg"></i>
                                </div>
                                <h3 class="text-sm font-black text-gray-800 mb-1">Tidak Ada Transaksi yang Cocok</h3>
                                <p class="text-gray-400 text-xs font-medium">Coba ubah kata kunci pencarian atau pilih filter status lainnya.</p>
                            </td>
                        </tr>
                    @endif
                </tbody>

                @if($pesanan_masuk->isNotEmpty())
                    <tfoot class="bg-gray-50 border-t-2 border-gray-200 text-xs">
                        <tr>
                            <td colspan="2" class="px-5 py-4">
                                <div class="font-black text-gray-800 uppercase tracking-wider">Total Baris Ditampilkan</div>
                                <div id="tfoot-caption" class="text-[11px] font-medium text-gray-500 mt-0.5">
                                    Kalkulasi monitoring ({{ $feePercent }}% biaya layanan · transaksi gagal Rp 0)
                                </div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total Gross</div>
                                <div id="tfoot-gross" class="font-black text-gray-900 text-sm">
                                    Rp {{ number_format($monitoringSummary['gross_all'], 0, ',', '.') }}
                                </div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider">Biaya Layanan ({{ $feePercent }}%)</div>
                                <div id="tfoot-fee" class="font-black text-emerald-700 text-sm">
                                    Rp {{ number_format($monitoringSummary['service_fee_all_applicable'], 0, ',', '.') }}
                                </div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="text-[10px] font-bold text-[#076F82] uppercase tracking-wider">Nilai Bersih Mitra ({{ $netPercent }}%)</div>
                                <div id="tfoot-net" class="font-black text-[#076F82] text-sm">
                                    Rp {{ number_format($monitoringSummary['net_partner_all_applicable'], 0, ',', '.') }}
                                </div>
                            </td>
                            <td colspan="2" class="px-5 py-4 text-right">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-cyan-50 text-[#076F82] border border-cyan-200 text-[10px] font-black uppercase tracking-wider">
                                    <i class="fas fa-lock text-[9px]"></i> Read-Only Monitoring
                                </span>
                            </td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

<!-- Read-Only Payment Proof Preview Modal -->
<div id="bukti-modal" class="fixed inset-0 z-[999] flex items-center justify-center p-4 md:p-6 lg:p-8 hidden" onclick="closeBuktiModal(event)">
    <!-- Dark Glass Backdrop -->
    <div id="bukti-modal-backdrop" class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm transition-all duration-300"></div>

    <!-- Modal Card Wrapper -->
    <div class="relative z-10 bg-white border border-gray-200 rounded-xl max-w-4xl w-full overflow-hidden modal-in flex flex-col md:flex-row h-auto max-h-[90vh]">

        <!-- Left Column: Read-Only Transaction & Fee Metadata Card -->
        <div class="w-full md:w-5/12 p-7 flex flex-col justify-between border-b md:border-b-0 md:border-r border-gray-200 bg-gray-50/50 overflow-y-auto">
            <div>
                <!-- Modal Header -->
                <div class="flex items-center justify-between pb-5 border-b border-gray-200 mb-5">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-[#076F82]/10 text-[#076F82] rounded-xl flex items-center justify-center text-lg">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        <div>
                            <h3 class="font-black text-gray-800 text-base leading-none">Detail Bukti Transaksi</h3>
                            <p class="text-[9px] text-[#076F82] font-black uppercase mt-1 tracking-wider">Pratinjau Monitoring (Read-Only)</p>
                        </div>
                    </div>
                </div>

                <!-- Transaction Metadata Detail -->
                <div class="space-y-4">
                    <div class="p-3.5 bg-white rounded-xl border border-gray-200 flex items-center justify-between gap-2">
                        <div>
                            <p class="text-[9px] text-gray-400 font-black uppercase tracking-wider mb-1">Referensi Booking</p>
                            <p id="modal-kode-trx" class="text-base font-black text-[#076F82] tracking-widest leading-none"></p>
                        </div>
                        <span id="modal-status-badge" class="inline-flex items-center px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-wider border"></span>
                    </div>

                    <div class="grid grid-cols-1 gap-3">
                        <div>
                            <p class="text-[9px] text-gray-400 font-black uppercase tracking-wider mb-0.5">Nama Wisatawan</p>
                            <p id="modal-nama-wisatawan" class="font-extrabold text-gray-800 leading-normal text-sm"></p>
                        </div>
                        <div>
                            <p class="text-[9px] text-gray-400 font-black uppercase tracking-wider mb-0.5">Destinasi &amp; Mitra PTW</p>
                            <p id="modal-nama-tempat" class="font-extrabold text-gray-800 leading-normal text-sm"></p>
                            <p id="modal-nama-mitra" class="text-xs font-semibold text-[#076F82] mt-0.5"></p>
                        </div>
                        <div>
                            <p class="text-[9px] text-gray-400 font-black uppercase tracking-wider mb-1">Jumlah &amp; Kelas Tiket</p>
                            <p id="modal-detail-tiket" class="text-xs font-black text-gray-600 bg-gray-100 border border-gray-200 inline-block px-2.5 py-1.5 rounded-lg"></p>
                        </div>
                    </div>

                    <!-- Monitoring Service Fee Breakdown inside Modal -->
                    <div class="p-4 bg-white rounded-xl border border-gray-200 space-y-2.5">
                        <p class="text-[9px] text-gray-400 font-black uppercase tracking-wider">Kalkulasi Monitoring ({{ $feePercent }}% Fee)</p>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-500 font-semibold">Total Pembayaran (Gross)</span>
                            <span id="modal-total-harga" class="font-black text-gray-900"></span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-emerald-700 font-semibold">Biaya Layanan ({{ $feePercent }}%)</span>
                            <span id="modal-service-fee" class="font-black text-emerald-700"></span>
                        </div>
                        <div class="flex items-center justify-between text-xs pt-2 border-t border-gray-100">
                            <span class="text-[#076F82] font-bold">Nilai Bersih Mitra ({{ $netPercent }}%)</span>
                            <span id="modal-net-partner" class="font-black text-[#076F82]"></span>
                        </div>
                        <p id="modal-fee-note" class="text-[10px] text-gray-400 font-medium pt-1"></p>
                    </div>
                </div>
            </div>

            <!-- Read-Only Footer (No Verify/Reject Controls) -->
            <div class="mt-6 pt-5 border-t border-gray-200 space-y-3">
                <div class="flex items-start gap-2 text-[11px] text-gray-500 bg-gray-100/80 border border-gray-200 rounded-xl px-3.5 py-2.5">
                    <i class="fas fa-lock text-[#076F82] mt-0.5 shrink-0"></i>
                    <span>Mode pemantauan read-only. Verifikasi pembayaran dilakukan secara eksklusif oleh Mitra PTW pemilik destinasi.</span>
                </div>

                <button type="button" onclick="closeBuktiModalBtn()" class="w-full py-3 bg-[#076F82] hover:bg-[#05515e] text-white rounded-xl font-bold text-xs uppercase tracking-widest flex justify-center items-center gap-2 cursor-pointer transition-all">
                    Tutup Pratinjau
                </button>
            </div>
        </div>

        <!-- Right Column: Interactive Payment Proof Wrapper -->
        <div class="w-full md:w-7/12 flex flex-col bg-gray-900 relative overflow-hidden h-[450px] md:h-[640px]">
            <!-- Top Floating Header -->
            <div class="absolute top-4 left-4 right-4 z-20 flex justify-between items-center pointer-events-none">
                <span class="px-3.5 py-1.5 rounded-lg bg-black/60 text-[9px] font-black uppercase tracking-widest text-white border border-white/10 flex items-center gap-2 leading-none">
                    <i class="fas fa-image text-cyan-400"></i> Bukti Pembayaran
                </span>

                <!-- Close Button -->
                <button type="button" onclick="closeBuktiModalBtn()" class="pointer-events-auto w-8 h-8 rounded-lg bg-black/60 text-white hover:bg-red-500/80 hover:text-white border border-white/10 flex items-center justify-center transition font-bold text-lg cursor-pointer">
                    &times;
                </button>
            </div>

            <!-- Image Canvas -->
            <div class="flex-grow flex items-center justify-center p-6 zoom-wrapper overflow-hidden cursor-zoom-in relative">
                <img id="bukti-img" src="" alt="Payment Receipt"
                     class="max-h-[75vh] max-w-full object-contain rounded-lg border border-white/5 zoom-image transition-transform duration-300">
            </div>

            <!-- Bottom Floating Action Bar -->
            <div class="absolute bottom-4 left-4 right-4 z-20 flex justify-between items-center pointer-events-none">
                <span class="text-[9px] text-white/50 font-medium px-3.5 py-2 bg-black/60 rounded-lg border border-white/5"><i class="fas fa-info-circle mr-1"></i> Arahkan kursor untuk zoom</span>
                <a id="bukti-open-link" href="#" target="_blank" rel="noopener noreferrer"
                   class="pointer-events-auto inline-flex items-center gap-2 px-4 py-2.5 rounded-lg text-[9px] font-black uppercase tracking-widest text-cyan-400 bg-cyan-400/10 hover:bg-cyan-500 hover:text-white border border-cyan-400/20 transition cursor-pointer">
                    <i class="fas fa-external-link-alt"></i> Buka Tab Baru
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let currentFilter = 'all';

    function formatRupiah(amount) {
        const numericValue = Number(amount) || 0;
        return 'Rp ' + numericValue.toLocaleString('id-ID');
    }

    function filterByStatus(status) {
        currentFilter = status;
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.filter === status);
        });
        applyFilters();
    }

    function applyFilters() {
        const searchEl = document.getElementById('searchInput');
        const search = searchEl ? searchEl.value.toLowerCase().trim() : '';
        const rows = document.querySelectorAll('.transaksi-row');

        let visibleCount = 0;
        let visibleGross = 0;
        let visibleFee = 0;
        let visibleNet = 0;

        rows.forEach(row => {
            const status = row.dataset.status;
            const text = row.dataset.search || '';
            const matchesStatus = currentFilter === 'all' ||
                (currentFilter === 'pending' && status === 'menunggu_verifikasi') ||
                (currentFilter === 'berhasil' && status === 'berhasil') ||
                (currentFilter === 'gagal' && status === 'gagal');
            const matchesSearch = search === '' || text.includes(search);
            const isVisible = matchesStatus && matchesSearch;

            row.style.display = isVisible ? '' : 'none';

            if (isVisible) {
                visibleCount++;
                visibleGross += Number(row.dataset.gross || 0);
                visibleFee += Number(row.dataset.fee || 0);
                visibleNet += Number(row.dataset.net || 0);
            }
        });

        const visibleCountEl = document.getElementById('visible-count');
        if (visibleCountEl) {
            visibleCountEl.innerText = visibleCount;
        }

        const noResultsRow = document.getElementById('no-filter-results-row');
        if (noResultsRow) {
            noResultsRow.classList.toggle('hidden', visibleCount > 0);
        }

        const tfootGross = document.getElementById('tfoot-gross');
        const tfootFee = document.getElementById('tfoot-fee');
        const tfootNet = document.getElementById('tfoot-net');
        const tfootCaption = document.getElementById('tfoot-caption');

        if (tfootGross) tfootGross.innerText = formatRupiah(visibleGross);
        if (tfootFee) tfootFee.innerText = formatRupiah(visibleFee);
        if (tfootNet) tfootNet.innerText = formatRupiah(visibleNet);

        if (tfootCaption) {
            if (currentFilter === 'berhasil') {
                tfootCaption.innerText = 'Realisasi kalkulasi monitoring untuk transaksi berhasil';
            } else if (currentFilter === 'pending') {
                tfootCaption.innerText = 'Estimasi potensial (menunggu verifikasi Mitra PTW)';
            } else if (currentFilter === 'gagal') {
                tfootCaption.innerText = 'Transaksi gagal tidak dikenakan biaya layanan (Rp 0)';
            } else {
                tfootCaption.innerText = 'Kalkulasi monitoring ({{ $feePercent }}% biaya layanan · transaksi gagal Rp 0)';
            }
        }
    }

    function openBuktiModal(button) {
        const data = button.dataset;

        document.getElementById('bukti-img').src = data.buktiUrl || '';
        document.getElementById('bukti-open-link').href = data.buktiUrl || '#';

        document.getElementById('modal-kode-trx').innerText = data.kodeTrx || '-';
        document.getElementById('modal-nama-wisatawan').innerText = data.namaWisatawan || '-';
        document.getElementById('modal-nama-tempat').innerText = data.namaTempat || '-';
        document.getElementById('modal-nama-mitra').innerText = data.namaMitra ? 'Mitra PTW: ' + data.namaMitra : '';
        document.getElementById('modal-detail-tiket').innerText = (data.jumlahTiket || '0') + ' Pax - ' + (data.namaTiket || '-');
        document.getElementById('modal-total-harga').innerText = data.totalHarga || 'Rp 0';
        document.getElementById('modal-service-fee').innerText = data.serviceFee || 'Rp 0';
        document.getElementById('modal-net-partner').innerText = data.netPartner || 'Rp 0';
        document.getElementById('modal-fee-note').innerText = data.feeNote || '';

        const statusBadge = document.getElementById('modal-status-badge');
        statusBadge.innerText = data.statusLabel || '-';
        statusBadge.className = 'inline-flex items-center px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-wider border ';
        if (data.statusKey === 'berhasil') {
            statusBadge.className += 'bg-emerald-50 text-emerald-700 border-emerald-200';
        } else if (data.statusKey === 'menunggu_verifikasi') {
            statusBadge.className += 'bg-amber-50 text-amber-700 border-amber-200';
        } else {
            statusBadge.className += 'bg-rose-50 text-rose-700 border-rose-200';
        }

        document.getElementById('bukti-modal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeBuktiModalBtn() {
        document.getElementById('bukti-modal').classList.add('hidden');
        document.getElementById('bukti-img').src = '';
        document.getElementById('bukti-open-link').href = '#';
        document.body.style.overflow = '';
    }

    function closeBuktiModal(event) {
        if (
            event.target === document.getElementById('bukti-modal') ||
            event.target === document.getElementById('bukti-modal-backdrop')
        ) {
            closeBuktiModalBtn();
        }
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeBuktiModalBtn();
        }
    });
</script>
@endpush
@endsection
