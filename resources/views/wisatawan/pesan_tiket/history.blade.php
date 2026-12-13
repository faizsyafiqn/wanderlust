@extends('layouts.wisatawan')

@section('title', 'Riwayat Transaksi')

@section('suppress_global_alerts', true)

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
    body, body *, .history-flow, .ticket-flow * { font-family: 'Inter', sans-serif !important; }
    body *:not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not([class*="fa-"]) { font-family: 'Inter', sans-serif !important; }
    
    .fa, .fas, .far, .fab, .fa-solid, .fa-regular, [class*="fa-"], [class*="fa-"]::before {
        font-family: "Font Awesome 6 Free", "Font Awesome 5 Free", "FontAwesome" !important;
        font-weight: 900 !important;
    }
</style>
@endpush

@section('content')
<div class="max-w-5xl mx-auto history-flow px-4 py-8">
    
    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-gray-200 pb-6">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-2">Transaksi Saya</h1>
            <p class="text-sm font-medium text-gray-500">Kelola E-Ticket dan lihat riwayat pemesanan Anda.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <button data-filter="all" class="px-4 py-2 bg-[#076F82] text-white border border-transparent rounded-none font-bold text-xs transition-colors">Semua</button>
            <button data-filter="berhasil" class="px-4 py-2 bg-white text-gray-600 border border-gray-200 rounded-none font-bold text-xs hover:bg-gray-50 transition-colors">Berhasil</button>
            <button data-filter="pending" class="px-4 py-2 bg-white text-gray-600 border border-gray-200 rounded-none font-bold text-xs hover:bg-gray-50 transition-colors">Pending</button>
            <button data-filter="gagal" class="px-4 py-2 bg-white text-gray-600 border border-gray-200 rounded-none font-bold text-xs hover:bg-gray-50 transition-colors">Gagal</button>
        </div>
    </div>

    @if($transaksis->isEmpty())
        <div class="bg-white border border-gray-200 rounded-none text-center py-16 px-6">
            <div class="w-16 h-16 bg-gray-50 border border-gray-200 rounded-none flex items-center justify-center text-xl text-gray-400 mx-auto mb-6">
                <i class="fas fa-ticket-alt"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Belum ada transaksi</h3>
            <p class="text-sm text-gray-500 mb-6 max-w-sm mx-auto">Anda belum pernah melakukan pemesanan tiket wisata. Yuk, mulai petualanganmu sekarang!</p>
            <a href="{{ route('home') }}" class="inline-block px-6 py-3 rounded-none font-bold text-white bg-[#076F82] hover:bg-[#05515e] transition-colors text-sm border border-transparent">
                Cari Destinasi
            </a>
        </div>
    @else
        <div class="space-y-6">
            @foreach($transaksis as $trx)
                @php
                    $statusCat = 'gagal';
                    if ($trx->status_transaksi == 'berhasil' || $trx->status_transaksi == 'paid') {
                        $statusCat = 'berhasil';
                    } elseif ($trx->status_transaksi == 'menunggu_verifikasi' || $trx->status_transaksi == 'pending') {
                        $statusCat = 'pending';
                    }
                @endphp
                <div data-status="{{ $statusCat }}" class="bg-white border border-gray-200 rounded-xl overflow-hidden flex flex-col md:flex-row transition-colors duration-200 hover:border-[#076F82]">
                    
                    <!-- Kiri: Info Tanggal & Kode (Lebih Kecil) -->
                    <div class="bg-gray-50 p-6 md:w-1/4 border-b md:border-b-0 md:border-r border-gray-200 flex flex-col justify-center">
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Tanggal Kunjungan</div>
                        <div class="text-base font-extrabold text-[#076F82] mb-3">
                            {{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->translatedFormat('d M Y') }}
                        </div>
                        
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Kode Booking</div>
                        <div class="font-mono font-bold text-gray-800 tracking-wide bg-white border border-gray-200 rounded-none px-2.5 py-1 w-fit text-xs">
                            {{ $trx->kode_transaksi }}
                        </div>
                    </div>
                    
                    <!-- Kanan: Detail Tiket -->
                    <div class="p-6 md:w-3/4 flex flex-col sm:flex-row gap-6">
                        
                        <div class="w-full sm:w-28 aspect-video sm:aspect-square rounded-none overflow-hidden border border-gray-200 flex-shrink-0 bg-gray-50">
                            <img src="{{ $trx->tiket->foto_tiket ? asset('storage/' . $trx->tiket->foto_tiket) : asset('images/Logos/Wanderlust Logo Circle.png') }}" 
                                 class="w-full h-full object-cover">
                        </div>
                        
                        <div class="flex-1 flex flex-col justify-between">
                            <div class="flex flex-col sm:flex-row justify-between items-start gap-2 mb-4">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 transition-colors">{{ $trx->tiket->tempatWisata->nama_tempat }}</h3>
                                    <p class="text-xs font-semibold text-gray-500 mt-0.5">{{ $trx->tiket->nama_tiket }}</p>
                                </div>
                                <div>
                                    @if($trx->status_transaksi == 'berhasil' || $trx->status_transaksi == 'paid')
                                        <span class="bg-[#dcfce7] text-[#15803d] border border-[#bbf7d0] px-2.5 py-1 rounded-none text-[10px] font-bold uppercase tracking-wider flex items-center gap-1.5 w-fit">
                                            <i class="fas fa-check-circle text-[8px]"></i> Lunas
                                        </span>
                                    @elseif($trx->status_transaksi == 'menunggu_verifikasi')
                                        <span class="bg-[#fef9c3] text-[#a16207] border border-[#fde68a] px-2.5 py-1 rounded-none text-[10px] font-bold uppercase tracking-wider flex items-center gap-1.5 w-fit">
                                            <i class="fas fa-clock text-[8px]"></i> Menunggu Verifikasi
                                        </span>
                                    @elseif($trx->status_transaksi == 'pending')
                                        <span class="bg-[#eff6ff] text-[#1d4ed8] border border-[#bfdbfe] px-2.5 py-1 rounded-none text-[10px] font-bold uppercase tracking-wider flex items-center gap-1.5 w-fit">
                                            <i class="fas fa-spinner text-[8px]"></i> Pending
                                        </span>
                                    @else
                                        <span class="bg-[#fee2e2] text-[#b91c1c] border border-[#fecaca] px-2.5 py-1 rounded-none text-[10px] font-bold uppercase tracking-wider flex items-center gap-1.5 w-fit">
                                            {{ $trx->status_transaksi }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end pt-4 border-t border-gray-100 gap-4">
                                <div class="flex flex-col gap-0.5">
                                    <p class="text-xs font-semibold text-gray-500">{{ $trx->jumlah_tiket }} Tiket &bull; {{ $trx->pembayaran->metode_pembayaran ?? 'N/A' }}</p>
                                    <p class="text-base font-extrabold text-gray-900">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</p>
                                </div>
                                
                                <div class="flex items-center gap-2">
                                    @if($trx->status_transaksi == 'berhasil' || $trx->status_transaksi == 'paid')
                                        <a href="{{ route('ulasan.create', $trx->tiket->tempat_wisata_id) }}" class="border border-[#076F82] text-[#076F82] bg-white rounded-xl px-4 py-2 text-xs font-semibold hover:bg-[#076F82]/5 transition flex items-center gap-1">
                                            <i class="fas fa-star text-xs"></i> Beri Ulasan
                                        </a>
                                        <a href="{{ route('wisatawan.eticket', $trx->id) }}" target="_blank" class="px-4 py-2 rounded-none font-bold text-white bg-[#076F82] hover:bg-[#05515e] transition-colors duration-200 text-xs flex items-center gap-2 border border-transparent">
                                            <i class="fas fa-qrcode"></i> E-Ticket
                                        </a>
                                    @else
                                        <button onclick="alert('E-Ticket belum dapat diakses. Transaksi Anda harus diverifikasi dan berstatus Lunas terlebih dahulu oleh Admin.'); return false;" class="px-4 py-2 rounded-none font-bold text-gray-400 bg-gray-50 border border-gray-200 opacity-70 text-xs flex items-center gap-2" title="E-Ticket tersedia setelah pembayaran diverifikasi">
                                            <i class="fas fa-qrcode"></i> E-Ticket
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            @endforeach
        </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabs = document.querySelectorAll('[data-filter]');
        const cards = document.querySelectorAll('[data-status]');

        tabs.forEach(tab => {
            tab.addEventListener('click', function() {
                // Update active tab styles (flat, no rounding/pill behavior)
                tabs.forEach(t => {
                    t.classList.remove('bg-[#076F82]', 'text-white', 'border-transparent');
                    t.classList.add('bg-white', 'text-gray-600', 'border-gray-200');
                });
                
                this.classList.remove('bg-white', 'text-gray-600', 'border-gray-200');
                this.classList.add('bg-[#076F82]', 'text-white', 'border-transparent');

                const filterValue = this.getAttribute('data-filter');

                cards.forEach(card => {
                    if (filterValue === 'all') {
                        card.style.setProperty('display', 'flex', 'important');
                    } else if (card.getAttribute('data-status') === filterValue) {
                        card.style.setProperty('display', 'flex', 'important');
                    } else {
                        card.style.setProperty('display', 'none', 'important');
                    }
                });
            });
        });
    });
</script>
@endsection
