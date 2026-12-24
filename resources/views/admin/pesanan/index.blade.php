@extends('layouts.admin')

@section('title', 'Monitoring Transaksi Global - Wanderlust Admin')

@push('styles')
<style>
    .filter-btn {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        color: #4b5563;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }
    .filter-btn:hover {
        background: #f9fafb;
        border-color: #d1d5db;
        color: #111827;
    }
    .filter-btn.active[data-filter="all"] {
        background: #076F82;
        border-color: #076F82;
        color: #ffffff;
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
    .destination-scroll::-webkit-scrollbar {
        width: 6px;
    }
    .destination-scroll::-webkit-scrollbar-track {
        background: #f3f4f6;
        border-radius: 9999px;
    }
    .destination-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 9999px;
    }
    .destination-scroll::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
    .zoom-wrapper:hover .zoom-image {
        transform: scale(1.16);
    }
    .modal-in {
        animation: modalIn 0.2s ease-out both;
    }
    @keyframes modalIn {
        from { opacity: 0; transform: scale(0.98) translateY(8px); }
        to   { opacity: 1; transform: scale(1) translateY(0); }
    }
</style>
@endpush

@section('content')
@php
    $feePercent = $monitoringSummary['service_fee_percent'] ?? 10;
    $netPercent = $monitoringSummary['net_partner_percent'] ?? 90;
    $selectedDestinationId = (string) ($selectedDestinationId ?? 'all');
    $destinations = $destinations ?? collect();
    $selectedDestinationItem = $selectedDestinationId !== 'all'
        ? $destinations->first(fn ($dest) => (string) ($dest['id'] ?? '') === $selectedDestinationId)
        : null;
    $activeDestinationName = $selectedDestinationItem['nama_tempat'] ?? 'Semua Destinasi';
    $isAllDestinationSelected = $selectedDestinationId === 'all';
@endphp

<div class="space-y-6">

    {{-- Header Banner Card --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-cyan-50 text-[#076F82] border border-cyan-200 text-[10px] font-bold uppercase tracking-wider">
                        <i class="fas fa-eye"></i> Monitoring Read-Only
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gray-100 text-gray-600 border border-gray-200 text-[10px] font-semibold uppercase tracking-wider">
                        <i class="fas fa-shield-alt text-[#076F82]"></i> Verifikasi Dikelola Mitra PTW
                    </span>
                </div>
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Monitoring Transaksi Global</h1>
                <p class="text-sm text-gray-500 max-w-3xl">
                    Dashboard pemantauan read-only untuk seluruh transaksi tiket lintas destinasi dan mitra PTW, dilengkapi kalkulasi monitoring biaya layanan platform ({{ $feePercent }}%). Persetujuan atau penolakan pembayaran dilakukan langsung oleh masing-masing Mitra PTW.
                </p>
            </div>
            <div class="shrink-0 flex items-center gap-4 bg-gray-50 border border-gray-200 px-5 py-3.5 rounded-xl">
                <div class="w-10 h-10 bg-[#076F82]/10 text-[#076F82] flex items-center justify-center rounded-xl text-base shrink-0">
                    <i class="fas fa-globe"></i>
                </div>
                <div>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider leading-none mb-1">Total Transaksi Global</p>
                    <p class="text-xl font-bold tracking-tight text-gray-800 leading-tight">{{ $monitoringSummary['total_count'] }} Transaksi</p>
                    <p class="text-xs font-medium text-gray-500 mt-0.5">
                        {{ $monitoringSummary['partner_count'] }} Mitra PTW &bull; {{ $monitoringSummary['destination_count'] }} Destinasi
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Khusus Tempat Wisata (Radio Button Scrollable) --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-5">
        <div class="flex flex-wrap items-center justify-between gap-3 pb-3.5 mb-3.5 border-b border-gray-100">
            <div>
                <h2 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-map-marker-alt text-[#076F82]"></i>
                    <span>Filter Tempat Wisata</span>
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">Pilih satu destinasi wisata untuk melihat ringkasan kalkulasi {{ $feePercent }}%/{{ $netPercent }}% dan transaksi khusus destinasi tersebut.</p>
            </div>
            <div class="flex items-center gap-2">
                <span id="active-destination-pill" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-cyan-50 text-[#076F82] border border-cyan-200 text-xs font-semibold">
                    <i class="fas fa-filter text-[10px]"></i>
                    <span id="active-destination-pill-text">{{ $activeDestinationName }}</span>
                </span>
                <button type="button"
                        id="reset-destination-btn"
                        onclick="selectDestination('all')"
                        class="{{ $isAllDestinationSelected ? 'hidden ' : '' }}inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold text-gray-500 hover:text-[#076F82] hover:bg-gray-100 transition-colors cursor-pointer">
                    <i class="fas fa-rotate-left text-[10px]"></i>
                    <span>Reset</span>
                </button>
            </div>
        </div>

        <div class="destination-scroll max-h-52 overflow-y-auto pr-1">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2" role="radiogroup" aria-label="Filter Tempat Wisata">
                {{-- Option 1: Semua Destinasi --}}
                <label data-destination-card="all"
                       class="destination-option flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl border transition-colors cursor-pointer select-none {{ $isAllDestinationSelected ? 'border-[#076F82] bg-cyan-50/50' : 'border-gray-200 bg-white hover:bg-gray-50 hover:border-gray-300' }}">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <input type="radio"
                               name="destination_filter"
                               value="all"
                               data-destination-name="Semua Destinasi"
                               @checked($isAllDestinationSelected)
                               onchange="handleDestinationChange(this)"
                               class="h-4 w-4 accent-[#076F82] text-[#076F82] border-gray-300 focus:ring-[#076F82] shrink-0 cursor-pointer">
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-gray-800 truncate">Semua Destinasi</p>
                            <p class="text-[11px] text-gray-500 truncate">Seluruh destinasi &amp; mitra PTW</p>
                        </div>
                    </div>
                    <span data-destination-count="all"
                          class="px-2 py-0.5 rounded-full text-[11px] font-semibold tabular-nums shrink-0 {{ $isAllDestinationSelected ? 'bg-[#076F82]/10 text-[#076F82]' : 'bg-gray-100 text-gray-600' }}">
                        {{ $monitoringSummary['total_count'] }}
                    </span>
                </label>

                {{-- Option List: Per Tempat Wisata --}}
                @foreach($destinations as $dest)
                    @php
                        $destIdStr = (string) $dest['id'];
                        $isDestSelected = $selectedDestinationId === $destIdStr;
                    @endphp
                    <label data-destination-card="{{ $destIdStr }}"
                           class="destination-option flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl border transition-colors cursor-pointer select-none {{ $isDestSelected ? 'border-[#076F82] bg-cyan-50/50' : 'border-gray-200 bg-white hover:bg-gray-50 hover:border-gray-300' }}">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <input type="radio"
                                   name="destination_filter"
                                   value="{{ $destIdStr }}"
                                   data-destination-name="{{ $dest['nama_tempat'] }}"
                                   @checked($isDestSelected)
                                   onchange="handleDestinationChange(this)"
                                   class="h-4 w-4 accent-[#076F82] text-[#076F82] border-gray-300 focus:ring-[#076F82] shrink-0 cursor-pointer">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-gray-800 truncate" title="{{ $dest['nama_tempat'] }}">{{ $dest['nama_tempat'] }}</p>
                                <p class="text-[11px] text-gray-500 truncate" title="{{ $dest['nama_mitra'] }}">{{ $dest['nama_mitra'] }}</p>
                            </div>
                        </div>
                        <span data-destination-count="{{ $destIdStr }}"
                              class="px-2 py-0.5 rounded-full text-[11px] font-semibold tabular-nums shrink-0 {{ $isDestSelected ? 'bg-[#076F82]/10 text-[#076F82]' : 'bg-gray-100 text-gray-600' }}">
                            {{ $dest['transaction_count'] }}
                        </span>
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Platform Service Fee (Biaya Layanan) Dynamic Monitoring Summary --}}
    <div class="space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-1">
            <h2 class="text-xs font-bold uppercase tracking-wider text-gray-500 flex items-center gap-2">
                <i class="fas fa-calculator text-[#076F82]"></i>
                <span>Ringkasan Kalkulasi Biaya Layanan ({{ $feePercent }}%)</span>
            </h2>
            <div class="flex flex-wrap items-center gap-2">
                <span id="summary-scope-label" class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-white border border-gray-200 text-xs font-semibold text-gray-700">
                    Cakupan: {{ $isAllDestinationSelected ? 'Semua Destinasi (Global)' : $activeDestinationName }}
                </span>
                <span class="text-[11px] font-medium text-gray-400">
                    Angka utama dari transaksi Berhasil
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- Card 1: Volume Transaksi Bruto --}}
            <div class="bg-white border border-gray-200 rounded-2xl p-5 flex flex-col justify-between">
                <div class="flex items-start justify-between gap-3 mb-3">
                    <div>
                        <p class="text-[11px] text-gray-500 font-bold uppercase tracking-wider">Volume Transaksi Bruto</p>
                        <p class="text-[11px] text-gray-400 font-medium mt-0.5">Gross Transaction Volume</p>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-cyan-50 border border-cyan-100 text-[#076F82] flex items-center justify-center shrink-0">
                        <i class="fas fa-coins text-sm"></i>
                    </div>
                </div>
                <div>
                    <p id="summary-gross-berhasil" class="text-2xl font-bold text-gray-900 tracking-tight tabular-nums">Rp {{ number_format($monitoringSummary['gross_berhasil'], 0, ',', '.') }}</p>
                    <p id="summary-berhasil-count-text" class="text-xs font-semibold text-emerald-700 mt-1.5">
                        {{ $monitoringSummary['berhasil_count'] }} transaksi berhasil
                    </p>
                    <p id="summary-gross-pending" class="text-[11px] font-medium text-gray-500 mt-0.5 tabular-nums">
                        Pending PTW: Rp {{ number_format($monitoringSummary['gross_pending'], 0, ',', '.') }}
                    </p>
                </div>
            </div>

            {{-- Card 2: Estimasi Biaya Layanan (10%) --}}
            <div class="bg-white border border-gray-200 rounded-2xl p-5 flex flex-col justify-between">
                <div class="flex items-start justify-between gap-3 mb-3">
                    <div>
                        <p class="text-[11px] text-emerald-700 font-bold uppercase tracking-wider">Estimasi Biaya Layanan ({{ $feePercent }}%)</p>
                        <p class="text-[11px] text-gray-400 font-medium mt-0.5">Platform Fee &middot; Kalkulasi Monitoring</p>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0">
                        <i class="fas fa-percent text-sm"></i>
                    </div>
                </div>
                <div>
                    <p id="summary-fee-berhasil" class="text-2xl font-bold text-emerald-700 tracking-tight tabular-nums">Rp {{ number_format($monitoringSummary['service_fee_berhasil'], 0, ',', '.') }}</p>
                    <p class="text-xs font-medium text-gray-600 mt-1.5">
                        {{ $feePercent }}% dari volume bruto berhasil
                    </p>
                    <p id="summary-fee-pending" class="text-[11px] font-medium text-amber-700 mt-0.5 tabular-nums">
                        Potensi pending: Rp {{ number_format($monitoringSummary['service_fee_pending'], 0, ',', '.') }}
                    </p>
                </div>
            </div>

            {{-- Card 3: Nilai Bersih Mitra (90%) --}}
            <div class="bg-white border border-gray-200 rounded-2xl p-5 flex flex-col justify-between">
                <div class="flex items-start justify-between gap-3 mb-3">
                    <div>
                        <p class="text-[11px] text-gray-500 font-bold uppercase tracking-wider">Nilai Bersih Mitra ({{ $netPercent }}%)</p>
                        <p class="text-[11px] text-gray-400 font-medium mt-0.5">Net Partner Value (Gross &minus; {{ $feePercent }}%)</p>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-slate-100 border border-slate-200 text-[#054454] flex items-center justify-center shrink-0">
                        <i class="fas fa-hand-holding-usd text-sm"></i>
                    </div>
                </div>
                <div>
                    <p id="summary-net-berhasil" class="text-2xl font-bold text-gray-900 tracking-tight tabular-nums">Rp {{ number_format($monitoringSummary['net_partner_berhasil'], 0, ',', '.') }}</p>
                    <p class="text-xs font-semibold text-[#076F82] mt-1.5">
                        Estimasi hak bersih mitra PTW
                    </p>
                    <p id="summary-net-pending" class="text-[11px] font-medium text-gray-500 mt-0.5 tabular-nums">
                        Potensi pending: Rp {{ number_format($monitoringSummary['net_partner_pending'], 0, ',', '.') }}
                    </p>
                </div>
            </div>

            {{-- Card 4: Distribusi Status --}}
            <div class="bg-white border border-gray-200 rounded-2xl p-5 flex flex-col justify-between">
                <div class="flex items-start justify-between gap-3 mb-3">
                    <div class="min-w-0">
                        <p class="text-[11px] text-gray-500 font-bold uppercase tracking-wider">Distribusi Status</p>
                        <p id="summary-dist-scope" class="text-[11px] text-gray-400 font-medium mt-0.5 truncate">
                            {{ $isAllDestinationSelected ? 'Seluruh Mitra & Destinasi' : $activeDestinationName }}
                        </p>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center shrink-0">
                        <i class="fas fa-chart-pie text-sm"></i>
                    </div>
                </div>
                <div class="space-y-2 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-1.5 font-medium text-gray-600">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Berhasil
                        </span>
                        <span id="summary-dist-berhasil" class="font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full text-[11px] tabular-nums">
                            {{ $monitoringSummary['berhasil_count'] }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-1.5 font-medium text-gray-600">
                            <span class="w-2 h-2 rounded-full bg-amber-400"></span> Pending PTW
                        </span>
                        <span id="summary-dist-pending" class="font-bold text-amber-700 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded-full text-[11px] tabular-nums">
                            {{ $monitoringSummary['pending_count'] }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-1.5 font-medium text-gray-600">
                            <span class="w-2 h-2 rounded-full bg-rose-500"></span> Gagal
                        </span>
                        <span id="summary-dist-gagal" class="font-bold text-rose-700 bg-rose-50 border border-rose-200 px-2 py-0.5 rounded-full text-[11px] tabular-nums">
                            {{ $monitoringSummary['gagal_count'] }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Monitoring Calculation Disclaimer --}}
        <div class="bg-cyan-50/50 border border-cyan-200/80 rounded-xl px-4 py-3 flex items-start gap-3 text-xs text-slate-700">
            <i class="fas fa-info-circle text-[#076F82] mt-0.5 shrink-0"></i>
            <p class="leading-relaxed">
                <strong class="font-semibold text-slate-800">Catatan Kalkulasi Monitoring:</strong>
                Perhitungan <strong>Biaya Layanan Platform ({{ $feePercent }}%)</strong> dan <strong>Nilai Bersih Mitra ({{ $netPercent }}%)</strong> merupakan kalkulasi monitoring read-only pada panel Admin (tidak mengubah data transaksi). Nilai realisasi dihitung dari transaksi <strong>Berhasil</strong>, transaksi <strong>Pending</strong> ditampilkan sebagai estimasi menunggu verifikasi Mitra PTW, sedangkan transaksi <strong>Gagal</strong> tidak dikenakan biaya layanan (Rp 0).
            </p>
        </div>
    </div>

    {{-- Search & Status Filter Bar --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-5">
        <div class="flex flex-col lg:flex-row gap-4 lg:items-center justify-between">
            <div class="relative flex-1 w-full lg:max-w-md">
                <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none"></i>
                <input type="text"
                       oninput="applyFilters(false)"
                       id="searchInput"
                       class="w-full pl-10 pr-9 py-2.5 bg-gray-50 rounded-xl border border-gray-200 outline-none font-medium text-gray-700 focus:bg-white focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] transition placeholder-gray-400 text-sm"
                       placeholder="Cari kode transaksi atau nama wisatawan...">
                <button type="button"
                        id="clear-search-btn"
                        onclick="clearSearchInput()"
                        aria-label="Hapus pencarian"
                        class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 w-6 h-6 rounded-md text-gray-400 hover:text-gray-700 hover:bg-gray-200/70 flex items-center justify-center transition-colors cursor-pointer">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>
            <div class="flex flex-wrap gap-2 w-full lg:w-auto">
                <button type="button" onclick="filterByStatus('all')" class="filter-btn active px-3.5 py-2 rounded-full text-xs font-semibold cursor-pointer" data-filter="all">
                    Semua (<span id="pill-count-all">{{ $monitoringSummary['total_count'] }}</span>)
                </button>
                <button type="button" onclick="filterByStatus('pending')" class="filter-btn px-3.5 py-2 rounded-full text-xs font-semibold inline-flex items-center gap-1.5 cursor-pointer" data-filter="pending">
                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                    <span>Pending (<span id="pill-count-pending">{{ $monitoringSummary['pending_count'] }}</span>)</span>
                </button>
                <button type="button" onclick="filterByStatus('berhasil')" class="filter-btn px-3.5 py-2 rounded-full text-xs font-semibold inline-flex items-center gap-1.5 cursor-pointer" data-filter="berhasil">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Berhasil (<span id="pill-count-berhasil">{{ $monitoringSummary['berhasil_count'] }}</span>)</span>
                </button>
                <button type="button" onclick="filterByStatus('gagal')" class="filter-btn px-3.5 py-2 rounded-full text-xs font-semibold inline-flex items-center gap-1.5 cursor-pointer" data-filter="gagal">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                    <span>Gagal (<span id="pill-count-gagal">{{ $monitoringSummary['gagal_count'] }}</span>)</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Central Read-Only Monitoring Table Card --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 bg-gray-50/50">
            <h2 class="text-base font-bold text-gray-800 flex items-center gap-2.5">
                <i class="fas fa-list-ul text-[#076F82]"></i>
                <span>Daftar Transaksi Global</span>
            </h2>
            <span class="bg-white text-gray-600 border border-gray-200 px-3 py-1 rounded-full text-[11px] font-semibold w-fit">
                Mode Pantau (Read-Only) &bull; Menampilkan <span id="visible-count" class="text-[#076F82] font-bold tabular-nums">{{ $monitoringSummary['total_count'] }}</span> dari <span id="scoped-total-count" class="text-gray-800 font-bold tabular-nums">{{ $monitoringSummary['total_count'] }}</span>
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/75 text-gray-400 text-[10px] uppercase font-bold tracking-wider border-b border-gray-200">
                    <tr>
                        <th class="px-3.5 py-3.5 leading-snug">ID Transaksi / Wisatawan</th>
                        <th class="px-3.5 py-3.5 leading-snug">Destinasi &amp; Mitra PTW</th>
                        <th class="px-3.5 py-3.5 leading-snug">Total Bayar</th>
                        <th class="px-3.5 py-3.5 leading-snug">Biaya Layanan ({{ $feePercent }}%)</th>
                        <th class="px-3.5 py-3.5 leading-snug">Nilai Bersih ({{ $netPercent }}%)</th>
                        <th class="px-3.5 py-3.5 leading-snug">Metode &amp; Status</th>
                        <th class="px-3.5 py-3.5 text-right leading-snug">Bukti</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                    @forelse($pesanan_masuk as $trx)
                        @php
                            $bukti = $trx->pembayaran?->bukti_pembayaran;
                            $buktiUrl = \App\Support\MediaUrl::payment($bukti);
                            $metode = $trx->pembayaran?->metode_pembayaran ?? '-';
                            $namaWisatawan = $trx->wisatawan?->user?->name ?? 'Wisatawan';
                            $namaTempat = $trx->tiket?->tempatWisata?->nama_tempat ?? '-';
                            $destinationId = $trx->tiket?->tempat_wisata_id ?? '';
                            $namaMitra = \App\Http\Controllers\Admin\AdminTransactionController::resolvePartnerName($trx->tiket?->tempatWisata?->pemilik);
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
                            $statusLabel = $isPending ? 'Pending PTW' : ($isBerhasil ? 'Berhasil' : 'Gagal');
                            $filterStatusKey = $isPending ? 'menunggu_verifikasi' : ($isBerhasil ? 'berhasil' : 'gagal');
                        @endphp
                        <tr class="transaksi-row hover:bg-gray-50/60 transition-colors"
                            data-destination-id="{{ $destinationId }}"
                            data-destination-name="{{ $namaTempat }}"
                            data-status="{{ $filterStatusKey }}"
                            data-search="{{ strtolower(trim($trx->kode_transaksi . ' ' . $namaWisatawan)) }}"
                            data-gross="{{ $grossAmount }}"
                            data-fee="{{ $serviceFeeAmount }}"
                            data-net="{{ $netPartnerAmount }}">
                            <td class="px-3.5 py-3.5 align-top max-w-[165px]">
                                <div class="font-bold text-gray-900 text-xs tracking-wide whitespace-nowrap">{{ $trx->kode_transaksi }}</div>
                                <div class="text-gray-600 font-medium text-xs flex items-center gap-1.5 mt-1 min-w-0">
                                    <i class="fas fa-user-circle text-[#076F82]/60 shrink-0"></i>
                                    <span class="truncate" title="{{ $namaWisatawan }}">{{ $namaWisatawan }}</span>
                                </div>
                                <div class="text-[11px] text-gray-400 font-medium mt-1 whitespace-nowrap">
                                    {{ $trx->tanggal_transaksi ? \Carbon\Carbon::parse($trx->tanggal_transaksi)->translatedFormat('d M Y') : '-' }}
                                </div>
                            </td>
                            <td class="px-3.5 py-3.5 align-top max-w-[210px]">
                                <div class="font-semibold text-gray-800 text-[13px] leading-snug break-words">{{ $namaTempat }}</div>
                                <div class="text-xs text-[#076F82] font-medium flex items-center gap-1.5 mt-0.5 min-w-0">
                                    <i class="fas fa-building text-[10px] shrink-0"></i>
                                    <span class="truncate" title="{{ $namaMitra }}">{{ $namaMitra }}</span>
                                </div>
                                <div class="text-[10px] leading-snug text-gray-600 font-semibold uppercase tracking-wide bg-gray-100 inline-block max-w-full px-2 py-0.5 rounded-md border border-gray-200/70 mt-1.5 break-words">
                                    {{ $trx->jumlah_tiket }} Pax &middot; {{ $namaTiket }}
                                </div>
                            </td>
                            <td class="px-3.5 py-3.5 align-top whitespace-nowrap tabular-nums">
                                <div class="font-bold text-[13px] {{ $isGagal ? 'text-gray-400 line-through' : 'text-gray-900' }}">
                                    {{ $grossFormatted }}
                                </div>
                                <div class="text-[11px] text-gray-400 font-medium mt-0.5">
                                    {{ $isGagal ? 'Transaksi gagal' : 'Nominal bruto' }}
                                </div>
                            </td>
                            <td class="px-3.5 py-3.5 align-top whitespace-nowrap tabular-nums">
                                @if($isBerhasil)
                                    <div class="font-bold text-emerald-700 text-[13px]">{{ $serviceFeeFormatted }}</div>
                                    <div class="text-[11px] text-emerald-600 font-medium mt-0.5">{{ $feePercent }}% &bull; Realisasi</div>
                                @elseif($isPending)
                                    <div class="font-bold text-amber-700 text-[13px]">{{ $serviceFeeFormatted }}</div>
                                    <div class="text-[11px] text-amber-600 font-medium mt-0.5">{{ $feePercent }}% &bull; Estimasi</div>
                                @else
                                    <div class="font-semibold text-gray-400 text-[13px]">Rp 0</div>
                                    <div class="text-[11px] text-gray-400 font-medium mt-0.5">Tidak dikenakan</div>
                                @endif
                            </td>
                            <td class="px-3.5 py-3.5 align-top whitespace-nowrap tabular-nums">
                                @if($isBerhasil)
                                    <div class="font-bold text-[#076F82] text-[13px]">{{ $netPartnerFormatted }}</div>
                                    <div class="text-[11px] text-gray-500 font-medium mt-0.5">{{ $netPercent }}% &bull; Hak Mitra</div>
                                @elseif($isPending)
                                    <div class="font-semibold text-gray-700 text-[13px]">{{ $netPartnerFormatted }}</div>
                                    <div class="text-[11px] text-amber-600 font-medium mt-0.5">{{ $netPercent }}% &bull; Estimasi</div>
                                @else
                                    <div class="font-semibold text-gray-400 text-[13px]">Rp 0</div>
                                    <div class="text-[11px] text-gray-400 font-medium mt-0.5">&mdash;</div>
                                @endif
                            </td>
                            <td class="px-3.5 py-3.5 align-top">
                                <div class="flex flex-col items-start gap-1.5">
                                    @if($metode === 'QRIS')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wide whitespace-nowrap bg-teal-50 text-teal-700 border border-teal-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                                            QRIS
                                        </span>
                                    @elseif($metode === 'E-Wallet')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wide whitespace-nowrap bg-slate-100 text-slate-700 border border-slate-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>
                                            E-Wallet
                                        </span>
                                    @elseif($metode === 'Transfer Bank')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wide whitespace-nowrap bg-sky-50 text-sky-700 border border-sky-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                                            Bank Transfer
                                        </span>
                                    @elseif($metode === 'Cash')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wide whitespace-nowrap bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            Cash
                                        </span>
                                    @elseif($metode === 'Wanderlust Pay')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wide whitespace-nowrap bg-cyan-50 text-[#076F82] border border-cyan-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#076F82]"></span>
                                            Wanderlust Pay
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wide whitespace-nowrap bg-gray-50 text-gray-600 border border-gray-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                            {{ $metode }}
                                        </span>
                                    @endif

                                    @if($isPending)
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wide whitespace-nowrap bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            Pending PTW
                                        </span>
                                    @elseif($isBerhasil)
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wide whitespace-nowrap bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Berhasil
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wide whitespace-nowrap bg-rose-50 text-rose-700 border border-rose-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            Gagal
                                        </span>
                                        @if(!empty($trx->catatan_transaksi))
                                            <p class="text-[11px] text-rose-600/80 max-w-[130px] truncate" title="{{ $trx->catatan_transaksi }}">
                                                {{ $trx->catatan_transaksi }}
                                            </p>
                                        @endif
                                    @endif
                                </div>
                            </td>
                            <td class="px-3.5 py-3.5 align-top text-right whitespace-nowrap">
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
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-white border border-gray-200 text-gray-700 hover:border-[#076F82] hover:text-[#076F82] rounded-lg text-[11px] font-semibold transition-colors cursor-pointer">
                                        <i class="fas fa-eye text-[#076F82]"></i>
                                        <span>Detail Bukti</span>
                                    </button>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-gray-50 border border-gray-100 text-[11px] text-gray-400 font-medium">
                                        <i class="fas fa-minus-circle text-[10px]"></i> Tanpa Bukti
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="w-12 h-12 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400 mx-auto mb-3 border border-gray-200">
                                    <i class="fas fa-folder-open text-[#076F82]/40 text-xl"></i>
                                </div>
                                <h3 class="text-sm font-bold text-gray-800 mb-1">Belum Ada Data Transaksi</h3>
                                <p class="text-gray-500 text-xs max-w-sm mx-auto">Seluruh transaksi tiket dari wisatawan lintas destinasi akan muncul secara otomatis di sini untuk pemantauan.</p>
                            </td>
                        </tr>
                    @endforelse

                    @if($pesanan_masuk->isNotEmpty())
                        <tr id="no-filter-results-row" class="hidden">
                            <td colspan="7" class="px-6 py-14 text-center">
                                <div class="w-12 h-12 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400 mx-auto mb-3 border border-gray-200">
                                    <i class="fas fa-search text-[#076F82]/40 text-lg"></i>
                                </div>
                                <h3 class="text-sm font-bold text-gray-800 mb-1">Tidak Ada Transaksi yang Cocok</h3>
                                <p id="no-filter-results-caption" class="text-gray-500 text-xs max-w-md mx-auto">Belum ada transaksi yang sesuai dengan destinasi, status, atau kata kunci pencarian yang dipilih.</p>
                                <button type="button"
                                        onclick="resetAllFilters()"
                                        class="inline-flex items-center gap-1.5 mt-4 px-3.5 py-2 rounded-xl border border-gray-200 bg-white text-xs font-semibold text-gray-700 hover:border-[#076F82] hover:text-[#076F82] transition-colors cursor-pointer">
                                    <i class="fas fa-rotate-left text-[11px]"></i>
                                    <span>Tampilkan Semua Transaksi</span>
                                </button>
                            </td>
                        </tr>
                    @endif
                </tbody>

                @if($pesanan_masuk->isNotEmpty())
                    <tfoot class="bg-gray-50/80 border-t border-gray-200 text-xs">
                        <tr>
                            <td colspan="2" class="px-3.5 py-3.5">
                                <div class="font-bold text-gray-800 uppercase tracking-wider text-[11px]">Total Baris Ditampilkan</div>
                                <div id="tfoot-caption" class="text-[11px] font-medium text-gray-500 mt-0.5">
                                    Kalkulasi monitoring ({{ $feePercent }}% biaya layanan &middot; transaksi gagal Rp 0)
                                </div>
                            </td>
                            <td class="px-3.5 py-3.5 whitespace-nowrap tabular-nums">
                                <div class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Total Gross</div>
                                <div id="tfoot-gross" class="font-bold text-gray-900 text-[13px] mt-0.5">
                                    Rp {{ number_format($monitoringSummary['gross_all'], 0, ',', '.') }}
                                </div>
                            </td>
                            <td class="px-3.5 py-3.5 whitespace-nowrap tabular-nums">
                                <div class="text-[10px] font-semibold text-emerald-700 uppercase tracking-wider">Biaya ({{ $feePercent }}%)</div>
                                <div id="tfoot-fee" class="font-bold text-emerald-700 text-[13px] mt-0.5">
                                    Rp {{ number_format($monitoringSummary['service_fee_all_applicable'], 0, ',', '.') }}
                                </div>
                            </td>
                            <td class="px-3.5 py-3.5 whitespace-nowrap tabular-nums">
                                <div class="text-[10px] font-semibold text-[#076F82] uppercase tracking-wider">Bersih ({{ $netPercent }}%)</div>
                                <div id="tfoot-net" class="font-bold text-[#076F82] text-[13px] mt-0.5">
                                    Rp {{ number_format($monitoringSummary['net_partner_all_applicable'], 0, ',', '.') }}
                                </div>
                            </td>
                            <td colspan="2" class="px-3.5 py-3.5 text-right whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-cyan-50 text-[#076F82] border border-cyan-200 text-[10px] font-semibold uppercase tracking-wider">
                                    <i class="fas fa-lock text-[9px]"></i> Read-Only
                                </span>
                            </td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

{{-- Read-Only Payment Proof Preview Modal --}}
<div id="bukti-modal" class="fixed inset-0 z-[999] flex items-center justify-center p-4 md:p-6 hidden" onclick="closeBuktiModal(event)">
    <div id="bukti-modal-backdrop" class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity duration-200"></div>

    <div class="relative z-10 bg-white border border-gray-200 rounded-2xl max-w-4xl w-full overflow-hidden modal-in flex flex-col md:flex-row items-stretch max-h-[88vh]">

        {{-- Left Column: Read-Only Transaction & Fee Metadata --}}
        <div class="w-full md:w-5/12 p-6 flex flex-col justify-between border-b md:border-b-0 md:border-r border-gray-200 bg-gray-50/50 overflow-y-auto">
            <div>
                <div class="flex items-center gap-3 pb-4 border-b border-gray-200 mb-4">
                    <div class="w-9 h-9 bg-[#076F82]/10 text-[#076F82] rounded-xl flex items-center justify-center text-base shrink-0">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 text-base leading-tight">Detail Bukti Transaksi</h3>
                        <p class="text-[10px] text-[#076F82] font-semibold uppercase mt-0.5 tracking-wider">Pratinjau Monitoring (Read-Only)</p>
                    </div>
                </div>

                <div class="space-y-3.5">
                    <div class="p-3.5 bg-white rounded-xl border border-gray-200 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mb-1">Referensi Booking</p>
                            <p id="modal-kode-trx" class="text-sm font-bold text-[#076F82] tracking-wider leading-none truncate"></p>
                        </div>
                        <span id="modal-status-badge" class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-semibold uppercase tracking-wider border whitespace-nowrap shrink-0"></span>
                    </div>

                    <div class="grid grid-cols-1 gap-3">
                        <div>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mb-0.5">Nama Wisatawan</p>
                            <p id="modal-nama-wisatawan" class="font-semibold text-gray-800 text-sm leading-snug"></p>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mb-0.5">Destinasi &amp; Mitra PTW</p>
                            <p id="modal-nama-tempat" class="font-semibold text-gray-800 text-sm leading-snug"></p>
                            <p id="modal-nama-mitra" class="text-xs font-medium text-[#076F82] mt-0.5"></p>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mb-1">Jumlah &amp; Kelas Tiket</p>
                            <p id="modal-detail-tiket" class="text-xs font-semibold text-gray-700 bg-gray-100 border border-gray-200 inline-block px-2.5 py-1 rounded-lg"></p>
                        </div>
                    </div>

                    <div class="p-3.5 bg-white rounded-xl border border-gray-200 space-y-2">
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Kalkulasi Monitoring ({{ $feePercent }}% Fee)</p>
                        <div class="flex items-center justify-between text-xs tabular-nums">
                            <span class="text-gray-500 font-medium">Total Pembayaran (Gross)</span>
                            <span id="modal-total-harga" class="font-bold text-gray-900"></span>
                        </div>
                        <div class="flex items-center justify-between text-xs tabular-nums">
                            <span class="text-emerald-700 font-medium">Biaya Layanan ({{ $feePercent }}%)</span>
                            <span id="modal-service-fee" class="font-bold text-emerald-700"></span>
                        </div>
                        <div class="flex items-center justify-between text-xs pt-2 border-t border-gray-100 tabular-nums">
                            <span class="text-[#076F82] font-semibold">Nilai Bersih Mitra ({{ $netPercent }}%)</span>
                            <span id="modal-net-partner" class="font-bold text-[#076F82]"></span>
                        </div>
                        <p id="modal-fee-note" class="text-[11px] text-gray-400 font-medium pt-0.5"></p>
                    </div>
                </div>
            </div>

            {{-- Read-Only Footer --}}
            <div class="mt-5 pt-4 border-t border-gray-200 space-y-3">
                <div class="flex items-start gap-2 text-[11px] text-gray-500 bg-gray-100/80 border border-gray-200 rounded-xl px-3 py-2.5 leading-relaxed">
                    <i class="fas fa-lock text-[#076F82] mt-0.5 shrink-0"></i>
                    <span>Mode pemantauan read-only. Verifikasi pembayaran dilakukan secara eksklusif oleh Mitra PTW pemilik destinasi.</span>
                </div>

                <button type="button" onclick="closeBuktiModalBtn()" class="w-full py-2.5 bg-[#076F82] hover:bg-[#05515e] text-white rounded-xl font-semibold text-xs uppercase tracking-wider flex justify-center items-center gap-2 cursor-pointer transition-colors">
                    Tutup Pratinjau
                </button>
            </div>
        </div>

        {{-- Right Column: Payment Proof Image Panel (Matches Left Height Flexibly) --}}
        <div class="w-full md:w-7/12 flex flex-col bg-slate-900 relative overflow-hidden min-h-[420px] md:min-h-[520px]">
            <div class="absolute top-4 left-4 right-4 z-20 flex justify-between items-center pointer-events-none">
                <span class="px-3 py-1.5 rounded-lg bg-black/60 text-[10px] font-semibold uppercase tracking-wider text-white border border-white/10 inline-flex items-center gap-2 leading-none">
                    <i class="fas fa-image text-cyan-400"></i> Bukti Pembayaran
                </span>

                <button type="button" onclick="closeBuktiModalBtn()" aria-label="Tutup pratinjau" class="pointer-events-auto w-8 h-8 rounded-lg bg-black/60 text-white hover:bg-rose-600 border border-white/10 flex items-center justify-center transition-colors font-bold text-lg cursor-pointer">
                    &times;
                </button>
            </div>

            <div class="flex-1 min-h-0 flex items-center justify-center px-6 pt-14 pb-16 zoom-wrapper overflow-hidden cursor-zoom-in relative">
                <img id="bukti-img" src="" alt="Bukti Pembayaran"
                     class="max-h-full max-w-full object-contain rounded-lg border border-white/10 zoom-image transition-transform duration-300">
            </div>

            <div class="absolute bottom-4 left-4 right-4 z-20 flex justify-between items-center gap-2 pointer-events-none">
                <span class="text-[10px] text-white/60 font-medium px-3 py-1.5 bg-black/60 rounded-lg border border-white/10">
                    <i class="fas fa-info-circle mr-1"></i> Arahkan kursor untuk zoom
                </span>
                <a id="bukti-open-link" href="#" target="_blank" rel="noopener noreferrer"
                   class="pointer-events-auto inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-[10px] font-semibold uppercase tracking-wider text-cyan-300 bg-cyan-500/15 hover:bg-[#076F82] hover:text-white border border-cyan-400/25 transition-colors cursor-pointer">
                    <i class="fas fa-external-link-alt"></i> Buka Tab Baru
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let currentFilter = 'all';
    let currentDestination = @json($selectedDestinationId);
    let currentDestinationName = @json($activeDestinationName);

    function formatRupiah(amount) {
        const numericValue = Number(amount) || 0;
        return 'Rp ' + numericValue.toLocaleString('id-ID');
    }

    function syncDestinationQueryParam(destinationId) {
        if (!window.history || typeof window.history.replaceState !== 'function') {
            return;
        }
        try {
            const url = new URL(window.location.href);
            if (destinationId && destinationId !== 'all') {
                url.searchParams.set('destinasi', destinationId);
            } else {
                url.searchParams.delete('destinasi');
            }
            window.history.replaceState({}, '', url.toString());
        } catch (err) {
            // Ignore URL sync failure on unsupported origins
        }
    }

    function updateDestinationRadioStyles() {
        document.querySelectorAll('.destination-option').forEach(card => {
            const cardId = card.dataset.destinationCard || 'all';
            const isSelected = cardId === currentDestination;

            card.classList.toggle('border-[#076F82]', isSelected);
            card.classList.toggle('bg-cyan-50/50', isSelected);
            card.classList.toggle('border-gray-200', !isSelected);
            card.classList.toggle('bg-white', !isSelected);
            card.classList.toggle('hover:bg-gray-50', !isSelected);
            card.classList.toggle('hover:border-gray-300', !isSelected);

            const badge = card.querySelector('[data-destination-count]');
            if (badge) {
                badge.classList.toggle('bg-[#076F82]/10', isSelected);
                badge.classList.toggle('text-[#076F82]', isSelected);
                badge.classList.toggle('bg-gray-100', !isSelected);
                badge.classList.toggle('text-gray-600', !isSelected);
            }
        });

        const activePillText = document.getElementById('active-destination-pill-text');
        if (activePillText) {
            activePillText.innerText = currentDestination === 'all' ? 'Semua Destinasi' : currentDestinationName;
        }

        const resetBtn = document.getElementById('reset-destination-btn');
        if (resetBtn) {
            resetBtn.classList.toggle('hidden', currentDestination === 'all');
        }
    }

    function handleDestinationChange(radioEl) {
        if (!radioEl) return;
        currentDestination = String(radioEl.value || 'all');
        currentDestinationName = radioEl.dataset.destinationName || 'Semua Destinasi';
        applyFilters(true);
    }

    function selectDestination(destinationId) {
        const targetVal = String(destinationId || 'all');
        const targetRadio = Array.from(document.querySelectorAll('input[name="destination_filter"]'))
            .find(el => el.value === targetVal);
        if (targetRadio) {
            targetRadio.checked = true;
            handleDestinationChange(targetRadio);
            return;
        }
        currentDestination = 'all';
        currentDestinationName = 'Semua Destinasi';
        applyFilters(true);
    }

    function filterByStatus(status) {
        currentFilter = status;
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.filter === status);
        });
        applyFilters(false);
    }

    function clearSearchInput() {
        const searchEl = document.getElementById('searchInput');
        if (searchEl) {
            searchEl.value = '';
            searchEl.focus();
        }
        applyFilters(false);
    }

    function resetAllFilters() {
        const searchEl = document.getElementById('searchInput');
        if (searchEl) {
            searchEl.value = '';
        }
        currentFilter = 'all';
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.filter === 'all');
        });
        selectDestination('all');
    }

    function applyFilters(shouldSyncUrl = false) {
        const searchEl = document.getElementById('searchInput');
        const search = searchEl ? searchEl.value.toLowerCase().trim() : '';
        const clearSearchBtn = document.getElementById('clear-search-btn');
        if (clearSearchBtn) {
            clearSearchBtn.classList.toggle('hidden', search === '');
        }

        const rows = document.querySelectorAll('.transaksi-row');

        // Scoped summary accumulators (for currently selected destination)
        let scopedTotal = 0;
        let scopedBerhasilCount = 0;
        let scopedPendingCount = 0;
        let scopedGagalCount = 0;
        let scopedGrossBerhasil = 0;
        let scopedFeeBerhasil = 0;
        let scopedNetBerhasil = 0;
        let scopedGrossPending = 0;
        let scopedFeePending = 0;
        let scopedNetPending = 0;

        // Visible table row accumulators (destination + status + search)
        let visibleCount = 0;
        let visibleGross = 0;
        let visibleFee = 0;
        let visibleNet = 0;

        rows.forEach(row => {
            const destId = String(row.dataset.destinationId || '');
            const status = row.dataset.status || '';
            const text = row.dataset.search || '';
            const gross = Number(row.dataset.gross || 0);
            const fee = Number(row.dataset.fee || 0);
            const net = Number(row.dataset.net || 0);

            const matchesDestination = currentDestination === 'all' || destId === currentDestination;

            if (matchesDestination) {
                scopedTotal++;
                if (status === 'berhasil') {
                    scopedBerhasilCount++;
                    scopedGrossBerhasil += gross;
                    scopedFeeBerhasil += fee;
                    scopedNetBerhasil += net;
                } else if (status === 'menunggu_verifikasi') {
                    scopedPendingCount++;
                    scopedGrossPending += gross;
                    scopedFeePending += fee;
                    scopedNetPending += net;
                } else {
                    scopedGagalCount++;
                }
            }

            const matchesStatus = currentFilter === 'all' ||
                (currentFilter === 'pending' && status === 'menunggu_verifikasi') ||
                (currentFilter === 'berhasil' && status === 'berhasil') ||
                (currentFilter === 'gagal' && status === 'gagal');
            const matchesSearch = search === '' || text.includes(search);
            const isVisible = matchesDestination && matchesStatus && matchesSearch;

            row.style.display = isVisible ? '' : 'none';

            if (isVisible) {
                visibleCount++;
                visibleGross += gross;
                visibleFee += fee;
                visibleNet += net;
            }
        });

        // 1. Update destination radio visual state & header pill
        updateDestinationRadioStyles();

        // 2. Update 4 dynamic calculation summary cards & scope labels
        const setElText = (id, value) => {
            const el = document.getElementById(id);
            if (el) el.innerText = value;
        };

        setElText('summary-scope-label', currentDestination === 'all'
            ? 'Cakupan: Semua Destinasi (Global)'
            : 'Cakupan: ' + currentDestinationName);
        setElText('summary-dist-scope', currentDestination === 'all'
            ? 'Seluruh Mitra & Destinasi'
            : currentDestinationName);

        setElText('summary-gross-berhasil', formatRupiah(scopedGrossBerhasil));
        setElText('summary-berhasil-count-text', scopedBerhasilCount + ' transaksi berhasil');
        setElText('summary-gross-pending', 'Pending PTW: ' + formatRupiah(scopedGrossPending));

        setElText('summary-fee-berhasil', formatRupiah(scopedFeeBerhasil));
        setElText('summary-fee-pending', 'Potensi pending: ' + formatRupiah(scopedFeePending));

        setElText('summary-net-berhasil', formatRupiah(scopedNetBerhasil));
        setElText('summary-net-pending', 'Potensi pending: ' + formatRupiah(scopedNetPending));

        setElText('summary-dist-berhasil', scopedBerhasilCount);
        setElText('summary-dist-pending', scopedPendingCount);
        setElText('summary-dist-gagal', scopedGagalCount);

        // 3. Update status filter pill counts for the active destination
        setElText('pill-count-all', scopedTotal);
        setElText('pill-count-pending', scopedPendingCount);
        setElText('pill-count-berhasil', scopedBerhasilCount);
        setElText('pill-count-gagal', scopedGagalCount);

        // 4. Update table header counter, empty state, and footer totals
        setElText('visible-count', visibleCount);
        setElText('scoped-total-count', scopedTotal);

        const noResultsRow = document.getElementById('no-filter-results-row');
        if (noResultsRow) {
            noResultsRow.classList.toggle('hidden', visibleCount > 0);
            const captionEl = document.getElementById('no-filter-results-caption');
            if (captionEl && visibleCount === 0) {
                if (currentDestination !== 'all' && scopedTotal === 0) {
                    captionEl.innerText = 'Destinasi "' + currentDestinationName + '" belum memiliki transaksi tercatat.';
                } else {
                    captionEl.innerText = 'Belum ada transaksi yang sesuai dengan destinasi, status, atau kata kunci pencarian yang dipilih.';
                }
            }
        }

        setElText('tfoot-gross', formatRupiah(visibleGross));
        setElText('tfoot-fee', formatRupiah(visibleFee));
        setElText('tfoot-net', formatRupiah(visibleNet));

        const tfootCaption = document.getElementById('tfoot-caption');
        if (tfootCaption) {
            const scopeSuffix = currentDestination === 'all' ? '' : ' · ' + currentDestinationName;
            if (currentFilter === 'berhasil') {
                tfootCaption.innerText = 'Realisasi kalkulasi monitoring untuk transaksi berhasil' + scopeSuffix;
            } else if (currentFilter === 'pending') {
                tfootCaption.innerText = 'Estimasi potensial (menunggu verifikasi Mitra PTW)' + scopeSuffix;
            } else if (currentFilter === 'gagal') {
                tfootCaption.innerText = 'Transaksi gagal tidak dikenakan biaya layanan (Rp 0)' + scopeSuffix;
            } else {
                tfootCaption.innerText = 'Kalkulasi monitoring ({{ $feePercent }}% biaya layanan · transaksi gagal Rp 0)' + scopeSuffix;
            }
        }

        if (shouldSyncUrl) {
            syncDestinationQueryParam(currentDestination);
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
        statusBadge.className = 'inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-semibold uppercase tracking-wider border whitespace-nowrap shrink-0 ';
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

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeBuktiModalBtn();
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        const checkedRadio = document.querySelector('input[name="destination_filter"]:checked');
        if (checkedRadio) {
            currentDestination = String(checkedRadio.value || 'all');
            currentDestinationName = checkedRadio.dataset.destinationName || 'Semua Destinasi';
        }
        applyFilters(false);
    });
</script>
@endpush
@endsection
