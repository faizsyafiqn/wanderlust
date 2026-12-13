@extends('layouts.ptw')

@section('title', 'Verifikasi Transaksi — Wanderlust Partner')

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
<div class="max-w-7xl mx-auto space-y-6" x-data="{ showRejectModal: false, rejectUrl: '', rejectKodeTrx: '', rejectNamaWisatawan: '', rejectReason: '' }">

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-xl flex items-start gap-3">
            <i class="fas fa-exclamation-triangle text-lg mt-0.5"></i>
            <div>
                <p class="font-bold text-sm">Terjadi kesalahan validasi:</p>
                <ul class="list-disc list-inside text-xs mt-1 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Flat Dashboard Header -->
    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-black uppercase tracking-wider">
                    <i class="fas fa-receipt"></i> Verifikasi Transaksi
                </span>
                <h1 class="text-2xl font-black text-gray-800 tracking-tight">Verifikasi Transaksi Tiket</h1>
                <p class="text-sm text-gray-500">Daftar transaksi tiket wisatawan untuk destinasi wisata milik Anda yang memerlukan tinjauan dan verifikasi pembayaran untuk penerbitan E-Ticket.</p>
            </div>
            <div class="shrink-0 flex items-center gap-4 bg-gray-50 border border-gray-200 px-5 py-3 rounded-xl">
                <div class="w-10 h-10 bg-[#076F82]/10 text-[#076F82] flex items-center justify-center rounded-xl text-lg">
                    <i class="fas fa-inbox"></i>
                </div>
                <div>
                    <p class="text-[9px] text-gray-400 font-black uppercase tracking-widest leading-none mb-1">Menunggu Keputusan</p>
                    <p class="text-xl font-black tracking-tight text-gray-800">{{ $pesanan_masuk->where('status_transaksi', 'menunggu_verifikasi')->count() }} Transaksi</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Search & Filter Bar (Flat) --}}
    <div class="bg-white border border-gray-200 rounded-xl p-5" x-data="{ search: '' }">
        <div class="flex flex-col md:flex-row gap-4 items-center">
            <div class="relative flex-1 w-full">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" x-model="search" @input="applyFilters()" id="searchInput"
                       class="w-full pl-11 pr-4 py-2.5 bg-gray-50 rounded-xl border border-gray-200 outline-none font-semibold text-gray-700 focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] transition placeholder-gray-400 text-sm"
                       placeholder="Cari ID transaksi, nama wisatawan, atau destinasi...">
            </div>
            <div class="flex flex-wrap gap-2 w-full md:w-auto">
                <button type="button" onclick="filterByStatus('all')" class="filter-btn active px-4 py-1.5 rounded-full text-xs font-medium uppercase tracking-wider" data-filter="all">Semua</button>
                <button type="button" onclick="filterByStatus('pending')" class="filter-btn px-4 py-1.5 rounded-full text-xs font-medium uppercase tracking-wider flex items-center gap-1.5" data-filter="pending">
                    <span class="w-2 h-2 rounded-full bg-amber-400"></span> Pending
                </button>
                <button type="button" onclick="filterByStatus('berhasil')" class="filter-btn px-4 py-1.5 rounded-full text-xs font-medium uppercase tracking-wider flex items-center gap-1.5" data-filter="berhasil">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span> Berhasil
                </button>
                <button type="button" onclick="filterByStatus('gagal')" class="filter-btn px-4 py-1.5 rounded-full text-xs font-medium uppercase tracking-wider flex items-center gap-1.5" data-filter="gagal">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span> Gagal
                </button>
            </div>
        </div>
    </div>

    <!-- Central Flat Table Container -->
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div class="p-6 border-b border-gray-200 flex justify-between items-center bg-gray-50/50">
            <h2 class="text-base font-black text-gray-800 flex items-center gap-2.5">
                <i class="fas fa-list-check text-[#076F82]"></i> Antrean Verifikasi Transaksi
            </h2>
            <span class="bg-amber-50 text-amber-700 border border-amber-200 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider">
                {{ $pesanan_masuk->where('status_transaksi', 'menunggu_verifikasi')->count() }} Perlu Ditinjau
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/75 text-gray-400 text-[10px] uppercase font-black tracking-widest border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4">ID Transaksi / Wisatawan</th>
                        <th class="px-6 py-4">Destinasi</th>
                        <th class="px-6 py-4">Total Bayar</th>
                        <th class="px-6 py-4">Metode</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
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
                            $namaTiket = $trx->tiket?->nama_tiket ?? '-';
                            $totalHargaFormatted = 'Rp ' . number_format($trx->total_harga, 0, ',', '.');
                            $isPendingVerification = strtolower((string) $trx->status_transaksi) === 'menunggu_verifikasi';
                        @endphp
                        <tr class="transaksi-row hover:bg-gray-50/50 transition-colors"
                            data-status="{{ strtolower((string) $trx->status_transaksi) }}"
                            data-search="{{ strtolower($trx->kode_transaksi . ' ' . $namaWisatawan . ' ' . $namaTempat) }}">
                            <td class="px-6 py-4">
                                <div class="font-black text-gray-900 text-sm mb-0.5 tracking-wide">{{ $trx->kode_transaksi }}</div>
                                <div class="text-gray-500 font-bold text-xs flex items-center gap-1.5">
                                    <i class="fas fa-user-circle text-brand/60"></i> {{ $namaWisatawan }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-800 text-sm mb-1.5">{{ $namaTempat }}</div>
                                <div class="text-[9px] text-gray-500 font-black uppercase tracking-wider bg-gray-100 inline-block px-2.5 py-1 rounded border border-gray-200/60">{{ $trx->jumlah_tiket }} Pax - {{ $namaTiket }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-black text-[#076F82] text-sm">{{ $totalHargaFormatted }}</div>
                                <div class="text-[10px] text-gray-400 font-bold mt-0.5">{{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->translatedFormat('d M Y') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($metode === 'QRIS')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-wider bg-teal-50 text-teal-700 border border-teal-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                                        QRIS
                                    </span>
                                @elseif($metode === 'E-Wallet')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-wider bg-purple-50 text-purple-700 border border-purple-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                        E-Wallet
                                    </span>
                                @elseif($metode === 'Transfer Bank')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                                        Bank Transfer
                                    </span>
                                @elseif($metode === 'Cash')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Cash
                                    </span>
                                @elseif($metode === 'Wanderlust Pay')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-wider bg-cyan-50 text-cyan-700 border border-cyan-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#076F82]"></span>
                                        Wanderlust Pay
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-wider bg-gray-50 text-gray-500 border border-gray-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                        {{ $metode }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($isPendingVerification)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                        Pending Audit
                                    </span>
                                @elseif(strtolower((string) $trx->status_transaksi) === 'berhasil')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Berhasil
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Gagal
                                    </span>
                                    @if(!empty($trx->catatan_transaksi))
                                        <p class="text-[11px] text-rose-600/80 mt-1 max-w-[200px] truncate" title="{{ $trx->catatan_transaksi }}">
                                            {{ $trx->catatan_transaksi }}
                                        </p>
                                    @endif
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if($isPendingVerification)
                                        @if($buktiUrl)
                                            <button type="button"
                                                    data-bukti-url="{{ $buktiUrl }}"
                                                    data-kode-trx="{{ $trx->kode_transaksi }}"
                                                    data-nama-wisatawan="{{ $namaWisatawan }}"
                                                    data-nama-tempat="{{ $namaTempat }}"
                                                    data-nama-tiket="{{ $namaTiket }}"
                                                    data-jumlah-tiket="{{ $trx->jumlah_tiket }}"
                                                    data-total-harga="{{ $totalHargaFormatted }}"
                                                    data-verify-url="{{ route('ptw.transaksi.verify', $trx->id) }}"
                                                    onclick="openBuktiModal(this.dataset.buktiUrl, this.dataset.kodeTrx, this.dataset.namaWisatawan, this.dataset.namaTempat, this.dataset.namaTiket, this.dataset.jumlahTiket, this.dataset.totalHarga, this.dataset.verifyUrl)"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-50 border border-gray-200 text-gray-600 hover:bg-gray-100 rounded-lg text-[10px] font-black uppercase tracking-wider transition-all cursor-pointer">
                                                <i class="fas fa-eye"></i> Bukti
                                            </button>
                                        @endif

                                        <form action="{{ route('ptw.transaksi.verify', $trx->id) }}" method="POST" class="inline" onsubmit="return confirm('Verifikasi pembayaran ini?');">
                                            @csrf
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-700 hover:bg-emerald-100 rounded-lg text-[10px] font-black uppercase tracking-wider transition-all cursor-pointer">
                                                <i class="fas fa-check-circle"></i> Setujui
                                            </button>
                                        </form>

                                        <button type="button"
                                                data-reject-url="{{ route('ptw.transaksi.reject', $trx->id) }}"
                                                data-kode-trx="{{ $trx->kode_transaksi }}"
                                                data-nama-wisatawan="{{ $namaWisatawan }}"
                                                @click="showRejectModal = true; rejectUrl = $el.dataset.rejectUrl; rejectKodeTrx = $el.dataset.kodeTrx; rejectNamaWisatawan = $el.dataset.namaWisatawan; rejectReason = ''"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-50 border border-rose-200 text-rose-700 hover:bg-rose-100 rounded-lg text-[10px] font-black uppercase tracking-wider transition-all cursor-pointer">
                                            <i class="fas fa-times-circle"></i> Tolak
                                        </button>
                                    @else
                                        @if($buktiUrl)
                                            <button type="button"
                                                    data-bukti-url="{{ $buktiUrl }}"
                                                    data-kode-trx="{{ $trx->kode_transaksi }}"
                                                    data-nama-wisatawan="{{ $namaWisatawan }}"
                                                    data-nama-tempat="{{ $namaTempat }}"
                                                    data-nama-tiket="{{ $namaTiket }}"
                                                    data-jumlah-tiket="{{ $trx->jumlah_tiket }}"
                                                    data-total-harga="{{ $totalHargaFormatted }}"
                                                    data-verify-url=""
                                                    onclick="openBuktiModal(this.dataset.buktiUrl, this.dataset.kodeTrx, this.dataset.namaWisatawan, this.dataset.namaTempat, this.dataset.namaTiket, this.dataset.jumlahTiket, this.dataset.totalHarga, this.dataset.verifyUrl)"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-50 border border-gray-200 text-gray-500 hover:bg-gray-100 rounded-lg text-[10px] font-bold uppercase tracking-wider transition-all cursor-pointer">
                                                <i class="fas fa-eye"></i> Detail Bukti
                                            </button>
                                        @else
                                            <span class="text-xs text-gray-400 font-semibold italic">No actions</span>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mx-auto mb-4 border border-gray-200">
                                    <i class="fas fa-folder-open text-[#076F82]/30 text-2xl"></i>
                                </div>
                                <h3 class="text-lg font-black text-gray-800 mb-1">Tidak Ada Antrean Verifikasi</h3>
                                <p class="text-gray-400 text-xs font-semibold max-w-sm mx-auto">Belum ada transaksi pembayaran untuk destinasi wisata milik Anda saat ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tolak Pembayaran / Rejection Modal (AlpineJS) -->
    <div x-show="showRejectModal" style="display: none;"
         class="fixed inset-0 z-[1000] overflow-y-auto"
         aria-labelledby="modal-title" role="dialog" aria-modal="true">

        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showRejectModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity"
                 @click="showRejectModal = false" aria-hidden="true"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="showRejectModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-xl px-4 pt-5 pb-4 text-left overflow-hidden transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full sm:p-8 border border-gray-200">

                <div>
                    <h3 class="text-xl font-black text-gray-900 mb-2" id="modal-title">Tolak Pembayaran Transaksi</h3>
                    <p class="text-sm text-gray-500 font-medium">Anda akan menolak pembayaran untuk transaksi <span class="font-bold text-gray-800" x-text="rejectKodeTrx"></span> dari <span class="font-bold text-gray-800" x-text="rejectNamaWisatawan"></span>. Silakan berikan alasan penolakan agar wisatawan mengetahui kendalanya.</p>
                </div>

                <form :action="rejectUrl" method="POST" class="mt-6">
                    @csrf
                    <div>
                        <label for="alasan_penolakan" class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-3">Alasan Penolakan <span class="text-rose-500">*</span></label>
                        <textarea name="alasan_penolakan" id="alasan_penolakan" rows="4" x-model="rejectReason"
                                  class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3.5 text-sm font-medium text-gray-700 outline-none focus:bg-white focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] placeholder-gray-400 resize-none"
                                  placeholder="Contoh: Bukti transfer buram, nominal transfer tidak sesuai, rekening salah..." required minlength="5"></textarea>
                    </div>

                    <div class="mt-8 flex justify-end gap-3">
                        <button type="button" @click="showRejectModal = false"
                                class="inline-flex justify-center items-center rounded-xl bg-gray-100 text-gray-600 border border-gray-200 hover:bg-gray-200 px-5 py-2.5 text-sm font-bold focus:outline-none transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                                class="inline-flex justify-center items-center rounded-xl px-5 py-2.5 bg-rose-600 text-sm font-black text-white hover:bg-rose-700 focus:outline-none transition-all uppercase tracking-wider">
                            Tolak Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Premium Split-Screen Auditor Modal -->
<div id="bukti-modal" class="fixed inset-0 z-[999] flex items-center justify-center p-4 md:p-6 lg:p-8 hidden" onclick="closeBuktiModal(event)">
    <!-- Dark Glass Backdrop -->
    <div id="bukti-modal-backdrop" class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm transition-all duration-300"></div>

    <!-- Modal Card Wrapper -->
    <div class="relative z-10 bg-white border border-gray-200 rounded-xl max-w-4xl w-full overflow-hidden modal-in flex flex-col md:flex-row h-auto max-h-[90vh]">

        <!-- Left Column: Auditor Transaction Metadata Card -->
        <div class="w-full md:w-5/12 p-8 flex flex-col justify-between border-b md:border-b-0 md:border-r border-gray-200 bg-gray-50/50">
            <div>
                <!-- Modal Header -->
                <div class="flex items-center justify-between pb-6 border-b border-gray-200 mb-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-[#076F82]/10 text-[#076F82] rounded-xl flex items-center justify-center text-lg">
                            <i class="fas fa-file-shield"></i>
                        </div>
                        <div>
                            <h3 class="font-black text-gray-800 text-base leading-none">Metadata Transaksi</h3>
                            <p class="text-[9px] text-gray-400 font-bold uppercase mt-1 tracking-wider">Verifikasi Pembayaran</p>
                        </div>
                    </div>
                </div>

                <!-- Transaction Metadata Detail -->
                <div class="space-y-5">
                    <div class="p-4 bg-white rounded-xl border border-gray-200">
                        <p class="text-[9px] text-gray-400 font-black uppercase tracking-wider mb-1">Referensi Booking</p>
                        <p id="modal-kode-trx" class="text-lg font-black text-[#076F82] tracking-widest leading-none"></p>
                    </div>

                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <p class="text-[9px] text-gray-400 font-black uppercase tracking-wider mb-1">Nama Wisatawan</p>
                            <p id="modal-nama-wisatawan" class="font-extrabold text-gray-800 leading-normal text-sm"></p>
                        </div>
                        <div>
                            <p class="text-[9px] text-gray-400 font-black uppercase tracking-wider mb-1">Destinasi Tujuan</p>
                            <p id="modal-nama-tempat" class="font-extrabold text-gray-800 leading-normal text-sm"></p>
                        </div>
                        <div>
                            <p class="text-[9px] text-gray-400 font-black uppercase tracking-wider mb-1">Jumlah & Kelas Tiket</p>
                            <p id="modal-detail-tiket" class="text-xs font-black text-gray-600 bg-gray-100 border border-gray-200 inline-block px-2.5 py-1.5 rounded-lg"></p>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-gray-200">
                        <p class="text-[9px] text-gray-400 font-black uppercase tracking-wider mb-1">Total Pembayaran</p>
                        <p id="modal-total-harga" class="text-2xl font-black text-emerald-600 tracking-tight leading-none"></p>
                    </div>
                </div>
            </div>

            <!-- Verification Action Box -->
            <div class="mt-8 pt-6 border-t border-gray-200 space-y-4">
                <form id="modal-verify-form" method="POST" class="w-full" onsubmit="return confirm('Verifikasi pembayaran ini?');">
                    @csrf
                    <button type="submit" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-black text-xs uppercase tracking-widest flex justify-center items-center gap-2 cursor-pointer active:scale-95 transition-all">
                        <i class="fas fa-check-circle text-sm"></i> Setujui Pembayaran
                    </button>
                </form>

                <button type="button" onclick="closeBuktiModalBtn()" class="w-full py-3 bg-gray-100 hover:bg-gray-200 text-gray-600 border border-gray-200 rounded-xl font-bold text-xs uppercase tracking-widest flex justify-center items-center gap-2 cursor-pointer transition-all">
                    Tutup Pratinjau
                </button>
            </div>
        </div>

        <!-- Right Column: Interactive Payment Proof Wrapper -->
        <div class="w-full md:w-7/12 flex flex-col bg-gray-900 relative overflow-hidden h-[450px] md:h-[620px]">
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
                <a id="bukti-open-link" href="#" target="_blank"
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

    function filterByStatus(status) {
        currentFilter = status;
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.filter === status);
        });
        applyFilters();
    }

    function applyFilters() {
        const search = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('.transaksi-row');
        rows.forEach(row => {
            const status = row.dataset.status;
            const text = row.dataset.search;
            const matchesStatus = currentFilter === 'all' ||
                (currentFilter === 'pending' && status === 'menunggu_verifikasi') ||
                (currentFilter === 'berhasil' && status === 'berhasil') ||
                (currentFilter === 'gagal' && status === 'gagal');
            const matchesSearch = search === '' || text.includes(search);
            row.style.display = (matchesStatus && matchesSearch) ? '' : 'none';
        });
    }

    function openBuktiModal(url, kodeTrx, namaWisatawan, namaTempat, namaTiket, jumlahTiket, totalHargaFormatted, verifyUrl) {
        document.getElementById('bukti-img').src = url;
        document.getElementById('bukti-open-link').href = url;

        // Populate modal data
        document.getElementById('modal-kode-trx').innerText = kodeTrx;
        document.getElementById('modal-nama-wisatawan').innerText = namaWisatawan;
        document.getElementById('modal-nama-tempat').innerText = namaTempat;
        document.getElementById('modal-detail-tiket').innerText = jumlahTiket + ' Pax - ' + namaTiket;
        document.getElementById('modal-total-harga').innerText = totalHargaFormatted;

        // Dynamically update verify action endpoint and toggle visibility
        const verifyForm = document.getElementById('modal-verify-form');
        if (verifyUrl) {
            verifyForm.action = verifyUrl;
            verifyForm.classList.remove('hidden');
        } else {
            verifyForm.action = '#';
            verifyForm.classList.add('hidden');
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
