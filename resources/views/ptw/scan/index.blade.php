@extends('layouts.ptw')

@section('title', 'Scan Tiket — Wanderlust Partner')

@push('styles')
<style>
    body { font-family: 'Inter', sans-serif !important; }
    body *:not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands):not([class*="fa-"]) {
        font-family: 'Inter', sans-serif !important;
    }
    #qr-reader video {
        width: 100% !important;
        border-radius: 0.75rem;
        object-fit: cover;
    }
    #qr-reader__dashboard_section_csr button {
        border-radius: 0.5rem;
    }
</style>
@endpush

@section('content')
@php
    $tone = $scanResult['tone'] ?? null;
    $resultStatus = $scanResult['status'] ?? null;
    $canCheckIn = (bool) ($scanResult['can_checkin'] ?? false);

    $bannerConfig = match ($tone) {
        'success' => [
            'wrapper' => 'bg-emerald-50 border-emerald-200',
            'iconBg' => 'bg-emerald-600 text-white',
            'icon' => 'fa-circle-check',
            'badgeBg' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'badgeText' => 'CHECK-IN BERHASIL',
            'titleColor' => 'text-emerald-900',
            'msgColor' => 'text-emerald-800/90',
        ],
        'ready' => [
            'wrapper' => 'bg-teal-50 border-teal-200',
            'iconBg' => 'bg-[#076F82] text-white',
            'icon' => 'fa-ticket-alt',
            'badgeBg' => 'bg-white text-[#076F82] border-teal-200',
            'badgeText' => 'TIKET VALID — SIAP CHECK-IN',
            'titleColor' => 'text-teal-950',
            'msgColor' => 'text-teal-900/90',
        ],
        'used' => [
            'wrapper' => 'bg-orange-50 border-orange-200',
            'iconBg' => 'bg-orange-600 text-white',
            'icon' => 'fa-ban',
            'badgeBg' => 'bg-orange-100 text-orange-800 border-orange-200',
            'badgeText' => 'SUDAH DIGUNAKAN (1X KUNJUNGAN)',
            'titleColor' => 'text-orange-950',
            'msgColor' => 'text-orange-900/90',
        ],
        'warning' => [
            'wrapper' => 'bg-amber-50 border-amber-200',
            'iconBg' => 'bg-amber-500 text-white',
            'icon' => 'fa-clock',
            'badgeBg' => 'bg-amber-100 text-amber-800 border-amber-200',
            'badgeText' => 'BELUM DIVERIFIKASI',
            'titleColor' => 'text-amber-950',
            'msgColor' => 'text-amber-900/90',
        ],
        default => [
            'wrapper' => 'bg-rose-50 border-rose-200',
            'iconBg' => 'bg-rose-600 text-white',
            'icon' => 'fa-circle-xmark',
            'badgeBg' => 'bg-rose-100 text-rose-800 border-rose-200',
            'badgeText' => 'VALIDASI DITOLAK',
            'titleColor' => 'text-rose-950',
            'msgColor' => 'text-rose-900/90',
        ],
    };
@endphp

<div class="max-w-7xl mx-auto space-y-6">

    <!-- Page Header -->
    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-cyan-50 text-[#076F82] border border-cyan-200 text-[10px] font-black uppercase tracking-wider">
                    <i class="fas fa-qrcode"></i> Validasi Gerbang Masuk
                </span>
                <h1 class="text-2xl font-black text-gray-800 tracking-tight">Scan &amp; Validasi E-Ticket</h1>
                <p class="text-sm text-gray-500 max-w-2xl">
                    Verifikasi kode booking atau pindai QR Code E-Ticket pengunjung sebelum memasuki destinasi wisata milik Anda. Setiap tiket hanya berlaku untuk <strong>1x kunjungan</strong>.
                </p>
            </div>
            <div class="shrink-0 flex items-center gap-4 bg-gray-50 border border-gray-200 px-5 py-3.5 rounded-xl">
                <div class="w-11 h-11 bg-[#076F82]/10 text-[#076F82] flex items-center justify-center rounded-xl text-lg">
                    <i class="fas fa-user-check"></i>
                </div>
                <div>
                    <p class="text-[9px] text-gray-400 font-black uppercase tracking-widest leading-none mb-1">Check-In Hari Ini</p>
                    <p class="text-xl font-black tracking-tight text-gray-800">{{ number_format($scannedTodayCount, 0, ',', '.') }} Tiket</p>
                    <p class="text-[11px] font-semibold text-gray-500 mt-0.5">{{ number_format($scannedTodayPax, 0, ',', '.') }} Pengunjung Masuk</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary KPI Strip -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white border border-gray-200 rounded-xl p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center text-lg flex-shrink-0">
                <i class="fas fa-ticket-alt"></i>
            </div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Tiket Siap Digunakan</p>
                <p class="text-2xl font-black text-gray-900 mt-0.5">{{ number_format($readyToScanCount, 0, ',', '.') }}</p>
                <p class="text-[11px] font-medium text-gray-500">Status lunas &amp; belum check-in</p>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-cyan-50 text-[#076F82] border border-cyan-100 flex items-center justify-center text-lg flex-shrink-0">
                <i class="fas fa-qrcode"></i>
            </div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Check-In Hari Ini</p>
                <p class="text-2xl font-black text-gray-900 mt-0.5">{{ number_format($scannedTodayCount, 0, ',', '.') }} <span class="text-xs font-bold text-gray-400">({{ number_format($scannedTodayPax, 0, ',', '.') }} Pax)</span></p>
                <p class="text-[11px] font-medium text-gray-500">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}</p>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center text-lg flex-shrink-0">
                <i class="fas fa-clipboard-check"></i>
            </div>
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Total Tiket Terpakai</p>
                <p class="text-2xl font-black text-gray-900 mt-0.5">{{ number_format($totalScannedCount, 0, ',', '.') }}</p>
                <p class="text-[11px] font-medium text-gray-500">Seluruh destinasi milik Anda</p>
            </div>
        </div>
    </div>

    <!-- Main Two-Column Scanner & Validation Workspace -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Column: Input & Optional Camera Scanner -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-5">
                <div class="flex items-center gap-3 pb-4 border-b border-gray-100">
                    <div class="w-10 h-10 rounded-xl bg-[#076F82] text-white flex items-center justify-center text-base flex-shrink-0">
                        <i class="fas fa-barcode"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-black text-gray-800">Input Kode Booking</h2>
                        <p class="text-xs text-gray-500 font-medium">Ketik manual atau pindai QR Code E-Ticket</p>
                    </div>
                </div>

                @if($errors->any())
                    <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs font-bold flex items-start gap-2.5">
                        <i class="fas fa-exclamation-circle text-sm mt-0.5 flex-shrink-0"></i>
                        <div>
                            @foreach($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form id="scan-ticket-form" action="{{ route('ptw.scan.validate') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="kode_transaksi" class="block text-[11px] font-black text-gray-500 uppercase tracking-widest mb-2">
                            Kode Transaksi / Booking <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <i class="fas fa-ticket-alt absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                            <input
                                type="text"
                                id="kode_transaksi"
                                name="kode_transaksi"
                                value="{{ old('kode_transaksi', $scanResult['kode_input'] ?? '') }}"
                                placeholder="Contoh: TRX-AB12CD34"
                                autocomplete="off"
                                autocapitalize="characters"
                                spellcheck="false"
                                required
                                autofocus
                                class="w-full pl-11 pr-10 py-3.5 bg-gray-50 border border-gray-300 rounded-xl text-base font-black font-mono tracking-wider text-gray-900 uppercase outline-none focus:bg-white focus:border-[#076F82] focus:ring-2 focus:ring-[#076F82]/20 transition placeholder:font-sans placeholder:font-medium placeholder:tracking-normal placeholder:normal-case placeholder:text-gray-400"
                            >
                            <button
                                type="button"
                                id="clear-code-btn"
                                title="Bersihkan kode"
                                class="hidden absolute right-3 top-1/2 -translate-y-1/2 w-7 h-7 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-200/70 flex items-center justify-center transition"
                            >
                                <i class="fas fa-times text-xs"></i>
                            </button>
                        </div>
                        <p class="text-[11px] text-gray-400 font-medium mt-1.5">
                            Spasi berlebih &amp; huruf besar/kecil dinormalisasi otomatis saat validasi.
                        </p>
                    </div>

                    <label for="auto_checkin" class="flex items-start gap-3 p-3.5 rounded-xl bg-gray-50 border border-gray-200 cursor-pointer hover:border-[#076F82]/40 transition">
                        <input
                            type="checkbox"
                            id="auto_checkin"
                            name="auto_checkin"
                            value="1"
                            {{ old('auto_checkin') ? 'checked' : '' }}
                            class="mt-0.5 h-4 w-4 rounded border-gray-300 text-[#076F82] focus:ring-[#076F82]"
                        >
                        <span class="text-xs leading-snug">
                            <span class="font-bold text-gray-800 block">Mode Auto Check-In (1 Langkah)</span>
                            <span class="text-gray-500 font-medium">Langsung tandai tiket sebagai digunakan jika kode valid &amp; lunas.</span>
                        </span>
                    </label>

                    <button
                        type="submit"
                        id="submit-validate-btn"
                        class="w-full py-3.5 px-5 bg-[#076F82] hover:bg-[#05515e] text-white rounded-xl font-black text-xs uppercase tracking-widest transition-all flex items-center justify-center gap-2.5 shadow-sm active:scale-[0.99] cursor-pointer"
                    >
                        <i class="fas fa-search"></i>
                        <span>Cek / Validasi Tiket</span>
                    </button>
                </form>

                <!-- Divider -->
                <div class="relative py-1">
                    <div class="absolute inset-0 flex items-center" aria-hidden="true">
                        <div class="w-full border-t border-gray-200"></div>
                    </div>
                    <div class="relative flex justify-center">
                        <span class="bg-white px-3 text-[10px] font-black uppercase tracking-widest text-gray-400">
                            Atau Pindai Kamera QR
                        </span>
                    </div>
                </div>

                <!-- Browser Camera QR Scanner -->
                <div class="space-y-3">
                    <button
                        type="button"
                        id="toggle-camera-btn"
                        class="w-full py-3 px-4 bg-white hover:bg-gray-50 text-[#076F82] border border-[#076F82]/40 hover:border-[#076F82] rounded-xl font-bold text-xs uppercase tracking-wider transition-all flex items-center justify-center gap-2 cursor-pointer"
                    >
                        <i class="fas fa-camera" id="toggle-camera-icon"></i>
                        <span id="toggle-camera-label">Aktifkan Kamera QR</span>
                    </button>

                    <div id="camera-feedback" class="hidden rounded-xl border px-4 py-3 text-xs font-semibold flex items-start gap-2.5">
                        <i class="fas fa-info-circle mt-0.5 flex-shrink-0" id="camera-feedback-icon"></i>
                        <div id="camera-feedback-text"></div>
                    </div>

                    <div id="qr-reader-wrapper" class="hidden space-y-2.5">
                        <div class="flex items-center justify-between text-[11px] font-bold text-[#076F82] bg-cyan-50 border border-cyan-100 rounded-xl px-3.5 py-2">
                            <span class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                Arahkan kamera ke QR Code E-Ticket
                            </span>
                            <button type="button" id="stop-camera-inline-btn" title="Matikan kamera" aria-label="Matikan kamera" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-bold text-[10px] shadow-sm cursor-pointer transition focus:outline-none focus:ring-2 focus:ring-rose-300">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                Tutup Kamera
                            </button>
                        </div>
                        <div id="qr-reader" class="w-full overflow-hidden rounded-xl border border-gray-200 bg-gray-900 min-h-[240px]"></div>
                    </div>
                </div>

                <!-- Owned Destinations Scope Indicator -->
                <div class="pt-4 border-t border-gray-100">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 flex items-center gap-1.5">
                        <i class="fas fa-shield-alt text-[#076F82]"></i> Cakupan Destinasi Anda
                    </p>
                    @if($ownedVenues->isNotEmpty())
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($ownedVenues as $venue)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-gray-50 border border-gray-200 text-[11px] font-bold text-gray-700">
                                    <i class="fas fa-map-marker-alt text-[#076F82] text-[10px]"></i>
                                    {{ $venue->nama_tempat }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2 font-semibold">
                            Anda belum memiliki destinasi terdaftar. Tambahkan destinasi di menu Kelola Wisata.
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column: Validation Result & Ticket Details -->
        <div class="lg:col-span-7">
            @if(is_array($scanResult))
                <div class="bg-white border border-gray-200 rounded-xl overflow-hidden" id="scan-result-card" data-scan-status="{{ $resultStatus }}">
                    <!-- Status Banner -->
                    <div class="p-6 border-b {{ $bannerConfig['wrapper'] }}">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl {{ $bannerConfig['iconBg'] }} flex items-center justify-center text-xl flex-shrink-0 shadow-sm">
                                <i class="fas {{ $bannerConfig['icon'] }}"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full border text-[10px] font-black uppercase tracking-wider mb-2 {{ $bannerConfig['badgeBg'] }}">
                                    {{ $bannerConfig['badgeText'] }}
                                </span>
                                <h2 class="text-lg font-black leading-snug {{ $bannerConfig['titleColor'] }}">
                                    {{ $scanResult['title'] ?? 'Hasil Validasi Tiket' }}
                                </h2>
                                <p class="text-sm font-medium mt-1 leading-relaxed {{ $bannerConfig['msgColor'] }}">
                                    {{ $scanResult['message'] ?? '' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    @if($scannedTransaction)
                        @php
                            $trxStatus = strtolower(trim((string) $scannedTransaction->status_transaksi));
                            $visitDate = $scannedTransaction->tanggal_transaksi ? \Carbon\Carbon::parse($scannedTransaction->tanggal_transaksi) : null;
                            $isVisitToday = $visitDate ? $visitDate->isToday() : false;
                            $isVisitPast = $visitDate ? ($visitDate->isPast() && !$visitDate->isToday()) : false;
                            $isVisitFuture = $visitDate ? $visitDate->isFuture() : false;
                            $metodePembayaran = $scannedTransaction->pembayaran?->metode_pembayaran ?? '-';
                            $namaWisatawan = $scannedTransaction->wisatawan?->user?->name ?? 'Wisatawan';
                            $emailWisatawan = $scannedTransaction->wisatawan?->user?->email ?? null;
                            $namaDestinasi = $scannedTransaction->tiket?->tempatWisata?->nama_tempat ?? '-';
                            $kotaDestinasi = $scannedTransaction->tiket?->tempatWisata?->lokasi_kota ?? null;
                            $namaPaketTiket = $scannedTransaction->tiket?->nama_tiket ?? '-';
                        @endphp

                        <!-- Detailed Ticket & Visitor Info -->
                        <div class="p-6 space-y-6">
                            <!-- Highlight Row: Booking Code & Pax -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-xl bg-gray-50 border border-gray-200">
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Kode Booking</p>
                                    <p class="text-xl font-black font-mono tracking-wider text-[#076F82]">{{ $scannedTransaction->kode_transaksi }}</p>
                                </div>
                                <div class="flex flex-wrap items-center gap-2">
                                    @if(in_array($trxStatus, ['berhasil', 'paid', 'success'], true))
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Status: Berhasil (Lunas)
                                        </span>
                                    @elseif(in_array($trxStatus, ['menunggu_verifikasi', 'pending'], true))
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            Status: Menunggu Verifikasi
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            Status: {{ ucfirst(str_replace('_', ' ', $trxStatus ?: 'Gagal')) }}
                                        </span>
                                    @endif

                                    @if($scannedTransaction->isUsed())
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-orange-50 text-orange-700 border border-orange-200">
                                            <i class="fas fa-check-double text-[9px]"></i>
                                            Sudah Digunakan
                                        </span>
                                    @elseif(in_array($trxStatus, ['berhasil', 'paid', 'success'], true))
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-cyan-50 text-[#076F82] border border-cyan-200">
                                            <i class="fas fa-door-open text-[9px]"></i>
                                            Belum Digunakan (1x Kunjungan)
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Details Grid -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="p-4 rounded-xl border border-gray-100 bg-white">
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Nama Wisatawan</p>
                                    <p class="text-sm font-extrabold text-gray-900">{{ $namaWisatawan }}</p>
                                    @if($emailWisatawan)
                                        <p class="text-xs text-gray-500 font-medium mt-0.5">{{ $emailWisatawan }}</p>
                                    @endif
                                </div>

                                <div class="p-4 rounded-xl border border-gray-100 bg-white">
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Destinasi Wisata</p>
                                    <p class="text-sm font-extrabold text-gray-900">{{ $namaDestinasi }}</p>
                                    @if($kotaDestinasi)
                                        <p class="text-xs text-gray-500 font-medium mt-0.5"><i class="fas fa-map-marker-alt text-[#076F82] mr-1"></i>{{ $kotaDestinasi }}</p>
                                    @endif
                                </div>

                                <div class="p-4 rounded-xl border border-gray-100 bg-white">
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Nama Paket Tiket</p>
                                    <p class="text-sm font-extrabold text-gray-900">{{ $namaPaketTiket }}</p>
                                </div>

                                <div class="p-4 rounded-xl border border-gray-100 bg-white">
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Jumlah Pengunjung (Pax)</p>
                                    <p class="text-sm font-extrabold text-[#076F82]">{{ $scannedTransaction->jumlah_tiket }} Orang (Pax)</p>
                                </div>

                                <div class="p-4 rounded-xl border border-gray-100 bg-white">
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Tanggal Kunjungan / Transaksi</p>
                                    <p class="text-sm font-extrabold text-gray-900">
                                        {{ $visitDate ? $visitDate->copy()->locale('id')->translatedFormat('d F Y') : '-' }}
                                    </p>
                                    @if($visitDate)
                                        @if($isVisitToday)
                                            <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Jadwal Hari Ini</span>
                                        @elseif($isVisitFuture)
                                            <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">Jadwal Mendatang</span>
                                        @elseif($isVisitPast)
                                            <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-600 border border-gray-200" title="Informasi saja, bukan alasan penolakan tiket">Info Tanggal Lampau</span>
                                        @endif
                                    @endif
                                </div>

                                <div class="p-4 rounded-xl border border-gray-100 bg-white">
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Metode &amp; Total Pembayaran</p>
                                    <p class="text-sm font-extrabold text-gray-900">{{ $metodePembayaran }}</p>
                                    <p class="text-xs font-bold text-[#076F82] mt-0.5">Rp {{ number_format($scannedTransaction->total_harga, 0, ',', '.') }}</p>
                                </div>
                            </div>

                            @if($scannedTransaction->isUsed())
                                <div class="p-4 rounded-xl bg-orange-50/70 border border-orange-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="flex items-start gap-3">
                                        <i class="fas fa-history text-orange-600 mt-0.5"></i>
                                        <div>
                                            <p class="text-[10px] font-black uppercase tracking-widest text-orange-700">Riwayat Pemakaian Tiket</p>
                                            <p class="text-xs font-bold text-orange-950 mt-0.5">
                                                Check-in tercatat pada
                                                {{ $scannedTransaction->scanned_at ? $scannedTransaction->scanned_at->copy()->locale('id')->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}
                                            </p>
                                            @if($scannedTransaction->scanner)
                                                <p class="text-[11px] font-medium text-orange-800 mt-0.5">
                                                    Petugas: {{ $scannedTransaction->scanner->name }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-white border border-orange-200 text-orange-700 text-[10px] font-black uppercase tracking-wider self-start sm:self-center">
                                        1x Kunjungan Terpakai
                                    </span>
                                </div>
                            @endif

                            <!-- Action Footer -->
                            <div class="pt-4 border-t border-gray-100 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                                @if($canCheckIn)
                                    <form action="{{ route('ptw.scan.checkin', $scannedTransaction->id) }}" method="POST" class="flex-1">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="w-full py-3.5 px-6 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-black text-xs uppercase tracking-widest transition-all flex items-center justify-center gap-2.5 shadow-sm cursor-pointer active:scale-[0.99]"
                                        >
                                            <i class="fas fa-user-check text-sm"></i>
                                            <span>Konfirmasi Masuk / Tandai Tiket Digunakan</span>
                                        </button>
                                    </form>
                                    <a href="{{ route('ptw.scan.index') }}" class="py-3.5 px-5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-bold text-xs uppercase tracking-wider text-center transition">
                                        Scan Lain
                                    </a>
                                @elseif($resultStatus === 'pending_payment')
                                    <a href="{{ route('ptw.transaksi.index') }}" class="flex-1 py-3 px-5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl font-black text-xs uppercase tracking-widest text-center transition flex items-center justify-center gap-2">
                                        <i class="fas fa-receipt"></i>
                                        <span>Buka Verifikasi Transaksi</span>
                                    </a>
                                    <button type="button" onclick="resetForNextScan()" class="py-3 px-5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-bold text-xs uppercase tracking-wider transition cursor-pointer">
                                        Scan Kode Lain
                                    </button>
                                @else
                                    <button type="button" onclick="resetForNextScan()" class="py-3 px-6 bg-[#076F82] hover:bg-[#05515e] text-white rounded-xl font-black text-xs uppercase tracking-widest transition flex items-center justify-center gap-2 cursor-pointer">
                                        <i class="fas fa-qrcode"></i>
                                        <span>Scan Tiket Berikutnya</span>
                                    </button>
                                    <a href="{{ route('ptw.scan.index') }}" class="py-3 px-5 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl font-bold text-xs uppercase tracking-wider text-center transition">
                                        Reset Tampilan
                                    </a>
                                @endif
                            </div>
                        </div>
                    @else
                        <!-- Rejected without Ticket Details (not_found or forbidden_venue) -->
                        <div class="p-6 space-y-4">
                            <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Kode yang Diperiksa</p>
                                    <p class="text-base font-black font-mono text-gray-900">{{ $scanResult['kode_input'] ?? '-' }}</p>
                                </div>
                                <span class="px-3 py-1 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-black uppercase tracking-wider">
                                    Ditolak
                                </span>
                            </div>

                            <div class="text-xs text-gray-600 space-y-1.5 bg-gray-50/60 border border-gray-100 rounded-xl p-4">
                                <p class="font-bold text-gray-800">Langkah Pengecekan:</p>
                                <ul class="list-disc list-inside space-y-1">
                                    <li>Pastikan pengunjung menunjukkan E-Ticket resmi Wanderlust untuk destinasi milik Anda.</li>
                                    <li>Periksa kembali penulisan kode booking (contoh: <span class="font-mono font-bold">TRX-XXXXXXXX</span>).</li>
                                    <li>Jika pengunjung baru saja membayar manual, cek menu <a href="{{ route('ptw.transaksi.index') }}" class="text-[#076F82] font-bold underline">Verifikasi Transaksi</a>.</li>
                                </ul>
                            </div>

                            <div class="flex items-center gap-3 pt-2">
                                <button type="button" onclick="resetForNextScan()" class="py-3 px-5 bg-[#076F82] hover:bg-[#05515e] text-white rounded-xl font-black text-xs uppercase tracking-widest transition flex items-center gap-2 cursor-pointer">
                                    <i class="fas fa-redo"></i>
                                    <span>Coba Kode Lain</span>
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            @else
                <!-- Initial Empty / Guide State -->
                <div class="bg-white border border-gray-200 rounded-xl p-8 space-y-6">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 pb-6 border-b border-gray-100">
                        <div class="w-14 h-14 rounded-2xl bg-[#076F82]/10 text-[#076F82] flex items-center justify-center text-2xl flex-shrink-0">
                            <i class="fas fa-qrcode"></i>
                        </div>
                        <div>
                            <h2 class="text-lg font-black text-gray-800">Siap Memvalidasi E-Ticket</h2>
                            <p class="text-sm text-gray-500 mt-1">
                                Masukkan kode booking di panel kiri atau aktifkan kamera QR untuk memeriksa keaslian tiket pengunjung secara instan.
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="p-4 rounded-xl bg-gray-50 border border-gray-100 space-y-2">
                            <div class="w-8 h-8 rounded-lg bg-[#076F82] text-white flex items-center justify-center text-xs font-black">1</div>
                            <h3 class="text-xs font-black text-gray-800 uppercase tracking-wider">Cek Kepemilikan</h3>
                            <p class="text-xs text-gray-500 leading-relaxed">Sistem hanya menerima E-Ticket yang terdaftar untuk destinasi wisata milik Anda.</p>
                        </div>

                        <div class="p-4 rounded-xl bg-gray-50 border border-gray-100 space-y-2">
                            <div class="w-8 h-8 rounded-lg bg-[#076F82] text-white flex items-center justify-center text-xs font-black">2</div>
                            <h3 class="text-xs font-black text-gray-800 uppercase tracking-wider">Verifikasi Status</h3>
                            <p class="text-xs text-gray-500 leading-relaxed">Hanya transaksi berstatus <strong>Berhasil (Lunas)</strong> yang dapat diizinkan masuk.</p>
                        </div>

                        <div class="p-4 rounded-xl bg-gray-50 border border-gray-100 space-y-2">
                            <div class="w-8 h-8 rounded-lg bg-[#076F82] text-white flex items-center justify-center text-xs font-black">3</div>
                            <h3 class="text-xs font-black text-gray-800 uppercase tracking-wider">1x Kunjungan</h3>
                            <p class="text-xs text-gray-500 leading-relaxed">Tiket yang sudah di-check-in otomatis terkunci agar tidak bisa dipakai dua kali.</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Recent Check-In History Table -->
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div class="p-6 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-gray-50/50">
            <div>
                <h2 class="text-base font-black text-gray-800 flex items-center gap-2.5">
                    <i class="fas fa-clock-rotate-left text-[#076F82]"></i> Riwayat Check-In Terbaru
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">Daftar E-Ticket terbaru yang sudah divalidasi &amp; digunakan di destinasi wisata milik Anda.</p>
            </div>
            <span class="bg-cyan-50 text-[#076F82] border border-cyan-200 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider w-fit">
                {{ $recentScans->count() }} Terbaru
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/75 text-gray-400 text-[10px] uppercase font-black tracking-widest border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4">Kode Booking / Wisatawan</th>
                        <th class="px-6 py-4">Destinasi &amp; Paket</th>
                        <th class="px-6 py-4">Tanggal Kunjungan</th>
                        <th class="px-6 py-4">Metode</th>
                        <th class="px-6 py-4">Waktu Check-In</th>
                        <th class="px-6 py-4 text-right">Status Tiket</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm font-medium text-gray-700">
                    @forelse($recentScans as $scan)
                        <tr class="hover:bg-gray-50/60 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-black font-mono text-gray-900 text-sm tracking-wide">{{ $scan->kode_transaksi }}</div>
                                <div class="text-xs font-bold text-gray-500 mt-0.5 flex items-center gap-1.5">
                                    <i class="fas fa-user-circle text-[#076F82]/60"></i>
                                    {{ $scan->wisatawan?->user?->name ?? 'Wisatawan' }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-800 text-sm">{{ $scan->tiket?->tempatWisata?->nama_tempat ?? '-' }}</div>
                                <div class="text-[10px] text-gray-500 font-black uppercase tracking-wider bg-gray-100 inline-block px-2 py-0.5 rounded border border-gray-200/70 mt-1">
                                    {{ $scan->jumlah_tiket }} Pax &bull; {{ $scan->tiket?->nama_tiket ?? '-' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs font-bold text-gray-700">
                                {{ $scan->tanggal_transaksi ? \Carbon\Carbon::parse($scan->tanggal_transaksi)->locale('id')->translatedFormat('d M Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-xs font-bold text-gray-600">
                                {{ $scan->pembayaran?->metode_pembayaran ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs font-bold text-gray-800">
                                    {{ $scan->scanned_at ? $scan->scanned_at->copy()->locale('id')->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}
                                </div>
                                @if($scan->scanner)
                                    <div class="text-[11px] text-gray-400 font-medium mt-0.5">Oleh {{ $scan->scanner->name }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <i class="fas fa-check-circle"></i>
                                    Sudah Digunakan
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center">
                                <div class="w-14 h-14 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mx-auto mb-3 border border-gray-200">
                                    <i class="fas fa-qrcode text-[#076F82]/30 text-xl"></i>
                                </div>
                                <h3 class="text-base font-black text-gray-800 mb-1">Belum Ada Riwayat Check-In</h3>
                                <p class="text-gray-400 text-xs font-semibold max-w-sm mx-auto">
                                    Tiket pengunjung yang telah divalidasi dan ditandai digunakan akan tercatat otomatis di sini.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    const codeInput = document.getElementById('kode_transaksi');
    const clearCodeBtn = document.getElementById('clear-code-btn');
    const scanForm = document.getElementById('scan-ticket-form');
    const toggleCameraBtn = document.getElementById('toggle-camera-btn');
    const toggleCameraIcon = document.getElementById('toggle-camera-icon');
    const toggleCameraLabel = document.getElementById('toggle-camera-label');
    const stopCameraInlineBtn = document.getElementById('stop-camera-inline-btn');
    const qrReaderWrapper = document.getElementById('qr-reader-wrapper');
    const cameraFeedback = document.getElementById('camera-feedback');
    const cameraFeedbackIcon = document.getElementById('camera-feedback-icon');
    const cameraFeedbackText = document.getElementById('camera-feedback-text');

    let html5QrCode = null;
    let isCameraActive = false;
    let isScanSubmitting = false;

    function updateClearBtnVisibility() {
        if (!codeInput || !clearCodeBtn) return;
        clearCodeBtn.classList.toggle('hidden', codeInput.value.trim().length === 0);
    }

    function normalizeCodeField() {
        if (!codeInput) return '';
        const normalized = codeInput.value.trim().toUpperCase();
        codeInput.value = normalized;
        updateClearBtnVisibility();
        return normalized;
    }

    function resetForNextScan() {
        if (codeInput) {
            codeInput.value = '';
            updateClearBtnVisibility();
            codeInput.focus();
            codeInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    function showCameraFeedback(message, type = 'warning') {
        if (!cameraFeedback || !cameraFeedbackText || !cameraFeedbackIcon) return;
        cameraFeedback.classList.remove(
            'hidden',
            'bg-amber-50', 'border-amber-200', 'text-amber-800',
            'bg-rose-50', 'border-rose-200', 'text-rose-800',
            'bg-emerald-50', 'border-emerald-200', 'text-emerald-800'
        );

        if (type === 'error') {
            cameraFeedback.classList.add('bg-rose-50', 'border-rose-200', 'text-rose-800');
            cameraFeedbackIcon.className = 'fas fa-exclamation-triangle mt-0.5 flex-shrink-0';
        } else if (type === 'success') {
            cameraFeedback.classList.add('bg-emerald-50', 'border-emerald-200', 'text-emerald-800');
            cameraFeedbackIcon.className = 'fas fa-check-circle mt-0.5 flex-shrink-0';
        } else {
            cameraFeedback.classList.add('bg-amber-50', 'border-amber-200', 'text-amber-800');
            cameraFeedbackIcon.className = 'fas fa-info-circle mt-0.5 flex-shrink-0';
        }

        cameraFeedbackText.textContent = message;
    }

    function hideCameraFeedback() {
        if (cameraFeedback) {
            cameraFeedback.classList.add('hidden');
        }
    }

    function setCameraButtonState(active) {
        isCameraActive = active;
        if (!toggleCameraBtn || !toggleCameraIcon || !toggleCameraLabel) return;

        if (active) {
            toggleCameraIcon.className = 'fas fa-video-slash';
            toggleCameraLabel.textContent = 'Hentikan Kamera QR';
            toggleCameraBtn.classList.remove('text-[#076F82]', 'border-[#076F82]/40', 'hover:border-[#076F82]');
            toggleCameraBtn.classList.add('text-rose-700', 'border-rose-300', 'bg-rose-50', 'hover:bg-rose-100');
        } else {
            toggleCameraIcon.className = 'fas fa-camera';
            toggleCameraLabel.textContent = 'Aktifkan Kamera QR';
            toggleCameraBtn.classList.remove('text-rose-700', 'border-rose-300', 'bg-rose-50', 'hover:bg-rose-100');
            toggleCameraBtn.classList.add('text-[#076F82]', 'border-[#076F82]/40', 'hover:border-[#076F82]');
        }
    }

    async function stopQrScanner() {
        if (html5QrCode) {
            try {
                if (html5QrCode.isScanning) {
                    await html5QrCode.stop();
                }
                html5QrCode.clear();
            } catch (e) {
                // Ignore cleanup errors if camera was already stopped
            }
            html5QrCode = null;
        }
        if (qrReaderWrapper) {
            qrReaderWrapper.classList.add('hidden');
        }
        setCameraButtonState(false);
    }

    async function startQrScanner() {
        hideCameraFeedback();

        if (typeof Html5Qrcode === 'undefined') {
            showCameraFeedback(
                'Library pemindai QR belum termuat (periksa koneksi internet). Silakan masukkan kode booking secara manual di kolom atas.',
                'warning'
            );
            codeInput?.focus();
            return;
        }

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            showCameraFeedback(
                'Kamera browser tidak tersedia pada perangkat atau koneksi ini (pastikan akses menggunakan HTTPS/localhost). Gunakan input manual kode booking di atas.',
                'warning'
            );
            codeInput?.focus();
            return;
        }

        qrReaderWrapper?.classList.remove('hidden');
        setCameraButtonState(true);
        isScanSubmitting = false;

        try {
            html5QrCode = new Html5Qrcode('qr-reader');

            const qrConfig = {
                fps: 10,
                qrbox: { width: 220, height: 220 },
                aspectRatio: 1.0,
            };

            const onScanSuccess = async (decodedText) => {
                if (isScanSubmitting) return;
                const cleaned = String(decodedText || '').trim().toUpperCase();
                if (!cleaned) return;

                isScanSubmitting = true;
                if (codeInput) {
                    codeInput.value = cleaned;
                    updateClearBtnVisibility();
                }

                showCameraFeedback('QR terdeteksi: ' + cleaned + '. Memvalidasi tiket...', 'success');
                await stopQrScanner();
                scanForm?.submit();
            };

            const onScanFailure = () => {
                // Ignore per-frame decode misses while aiming camera
            };

            try {
                await html5QrCode.start(
                    { facingMode: 'environment' },
                    qrConfig,
                    onScanSuccess,
                    onScanFailure
                );
            } catch (envError) {
                // Fallback to first available camera (e.g. laptop webcam)
                const devices = await Html5Qrcode.getCameras();
                if (devices && devices.length > 0) {
                    await html5QrCode.start(
                        devices[0].id,
                        qrConfig,
                        onScanSuccess,
                        onScanFailure
                    );
                } else {
                    throw envError;
                }
            }
        } catch (err) {
            await stopQrScanner();

            const errName = err?.name || '';
            const errMsg = String(err?.message || err || '');

            if (errName === 'NotAllowedError' || errMsg.toLowerCase().includes('permission')) {
                showCameraFeedback(
                    'Izin akses kamera ditolak oleh browser. Izinkan kamera di pengaturan browser atau gunakan input manual kode booking di atas.',
                    'error'
                );
            } else if (errName === 'NotFoundError' || errMsg.toLowerCase().includes('not found') || errMsg.toLowerCase().includes('no camera')) {
                showCameraFeedback(
                    'Perangkat kamera tidak ditemukan. Silakan ketik kode booking E-Ticket secara manual di kolom input.',
                    'warning'
                );
            } else {
                showCameraFeedback(
                    'Kamera tidak dapat dijalankan saat ini. Silakan gunakan input manual kode booking pada form di atas.',
                    'warning'
                );
            }

            codeInput?.focus();
        }
    }

    if (codeInput) {
        updateClearBtnVisibility();

        codeInput.addEventListener('input', () => {
            updateClearBtnVisibility();
        });

        codeInput.addEventListener('paste', () => {
            setTimeout(() => normalizeCodeField(), 0);
        });
    }

    if (clearCodeBtn) {
        clearCodeBtn.addEventListener('click', () => {
            resetForNextScan();
        });
    }

    if (scanForm) {
        scanForm.addEventListener('submit', () => {
            normalizeCodeField();
        });
    }

    if (toggleCameraBtn) {
        toggleCameraBtn.addEventListener('click', () => {
            if (isCameraActive) {
                stopQrScanner();
            } else {
                startQrScanner();
            }
        });
    }

    if (stopCameraInlineBtn) {
        stopCameraInlineBtn.addEventListener('click', () => {
            stopQrScanner();
        });
    }

    window.addEventListener('beforeunload', () => {
        if (html5QrCode && html5QrCode.isScanning) {
            html5QrCode.stop().catch(() => {});
        }
    });
</script>
@endpush
