@extends('layouts.wisatawan')

@section('title', 'Detail Pembayaran Top-up')
@section('suppress_global_alerts', true)

@section('content')
@php
    $status = strtolower((string) ($topup->status ?? 'pending'));
    $isPending = $status === 'pending';
    $isSuccess = in_array($status, ['success', 'berhasil', 'disetujui', 'approved', 'sukses'], true);
    $isFailed = in_array($status, ['failed', 'ditolak', 'gagal', 'rejected'], true);
    $isBankTransfer = $topup->metode_pembayaran === 'Transfer Bank';
    $isQrisOrEwallet = in_array($topup->metode_pembayaran, ['QRIS/E-Wallet', 'E-Wallet'], true);
    $waktuTransaksi = ($isSuccess && $topup->updated_at ? $topup->updated_at : $topup->created_at);
@endphp

<div class="max-w-md mx-auto">

    <!-- Title Header -->
    <div class="mb-6 border-b border-gray-200 pb-4 text-center">
        @if($isPending)
            <h1 class="text-xl font-extrabold text-gray-900 tracking-tight mb-1">Instruksi Pembayaran</h1>
            <p class="text-xs font-semibold text-gray-500">Selesaikan pembayaran Anda untuk menambah saldo secara otomatis.</p>
        @elseif($isSuccess)
            <h1 class="text-xl font-extrabold text-gray-900 tracking-tight mb-1">Detail Pembayaran Top-up</h1>
            <p class="text-xs font-semibold text-gray-500">Transaksi top-up saldo Wanderlust Pay Anda telah berhasil.</p>
        @else
            <h1 class="text-xl font-extrabold text-gray-900 tracking-tight mb-1">Detail Pembayaran Top-up</h1>
            <p class="text-xs font-semibold text-gray-500">Transaksi top-up ini sudah dibatalkan atau gagal diproses.</p>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl p-3 mb-4 text-xs font-medium flex items-center gap-2">
            <i class="fas fa-check-circle flex-shrink-0 text-sm"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('info'))
        <div class="bg-amber-50 border border-amber-200 text-amber-700 rounded-xl p-3 mb-4 text-xs font-medium flex items-center gap-2">
            <i class="fas fa-info-circle flex-shrink-0 text-sm"></i>
            <span>{{ session('info') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-700 rounded-xl p-3 mb-4 text-xs font-medium flex items-center gap-2">
            <i class="fas fa-exclamation-circle flex-shrink-0 text-sm"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Main Card -->
    <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-6">

        <!-- Total Payment & Dynamic Status Badge -->
        <div class="text-center pb-4 border-b border-gray-100">
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Pembayaran</span>
            <div class="text-3xl font-extrabold text-[#076F82] mt-1">
                Rp {{ number_format($topup->nominal, 0, ',', '.') }}
            </div>

            @if($isPending)
                <span class="inline-flex items-center gap-1 mt-2 px-2.5 py-1 bg-amber-50 text-amber-700 border border-amber-200 rounded text-[10px] font-bold uppercase tracking-wider">
                    <i class="fas fa-clock text-[9px]"></i> Menunggu Pembayaran
                </span>
            @elseif($isSuccess)
                <span class="inline-flex items-center gap-1 mt-2 px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded text-[10px] font-bold uppercase tracking-wider">
                    <i class="fas fa-check-circle text-[9px]"></i> Pembayaran Berhasil
                </span>
            @else
                <span class="inline-flex items-center gap-1 mt-2 px-2.5 py-1 bg-rose-50 text-rose-700 border border-rose-200 rounded text-[10px] font-bold uppercase tracking-wider">
                    <i class="fas fa-times-circle text-[9px]"></i> Dibatalkan / Gagal
                </span>
            @endif
        </div>

        @if($isPending)
            <!-- Payment Code Detail -->
            <div>
                <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">
                    @if($isBankTransfer)
                        Virtual Account (Mandiri)
                    @elseif($isQrisOrEwallet)
                        Kode Pembayaran QRIS / E-Wallet
                    @else
                        Kode Pembayaran Alfamart / Indomaret
                    @endif
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg">
                    <span id="paymentCode" class="font-mono font-bold text-sm tracking-widest text-gray-900">{{ $topup->kode_pembayaran }}</span>
                    <button type="button" onclick="copyPaymentCode()" id="copyBtn"
                            class="px-3 py-1.5 bg-white border border-gray-200 hover:border-brand text-gray-700 hover:text-brand font-bold text-[10px] rounded transition-colors flex items-center gap-1 focus:outline-none">
                        <i class="far fa-copy"></i> Salin
                    </button>
                </div>
            </div>

            <!-- Instructions list -->
            <div>
                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block mb-3">Tata Cara Pembayaran</span>
                <ol class="space-y-3 text-xs text-gray-600 font-medium">
                    @if($isBankTransfer)
                        <li class="flex gap-2">
                            <span class="font-bold text-brand">1.</span>
                            <span>Buka aplikasi Mobile Banking Mandiri (Livin' by Mandiri) atau kunjungi ATM Mandiri terdekat.</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="font-bold text-brand">2.</span>
                            <span>Pilih menu <strong class="text-gray-900">Bayar</strong> / <strong class="text-gray-900">Multi Payment</strong>, lalu cari penyedia jasa <strong class="text-gray-900">Wanderlust Pay</strong> (atau gunakan kode Bank Mandiri).</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="font-bold text-brand">3.</span>
                            <span>Masukkan nomor Virtual Account <strong class="text-gray-900 font-mono">{{ $topup->kode_pembayaran }}</strong>.</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="font-bold text-brand">4.</span>
                            <span>Nominal transfer otomatis terisi sebesar <strong class="text-gray-900">Rp {{ number_format($topup->nominal, 0, ',', '.') }}</strong>.</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="font-bold text-brand">5.</span>
                            <span>Periksa detail transaksi, masukkan PIN transaksi Anda, dan simpan bukti pembayaran.</span>
                        </li>
                    @elseif($isQrisOrEwallet)
                        <li class="flex gap-2">
                            <span class="font-bold text-brand">1.</span>
                            <span>Buka aplikasi E-Wallet atau Mobile Banking berfitur QRIS pilihan Anda (GoPay, OVO, DANA, ShopeePay, atau LinkAja).</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="font-bold text-brand">2.</span>
                            <span>Pilih opsi <strong class="text-gray-900">Bayar</strong> atau <strong class="text-gray-900">Scan QRIS</strong>.</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="font-bold text-brand">3.</span>
                            <span>Masukkan kode pembayaran <strong class="text-gray-900 font-mono">{{ $topup->kode_pembayaran }}</strong> atau unggah screenshot kode ini.</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="font-bold text-brand">4.</span>
                            <span>Konfirmasi pembayaran untuk nominal <strong class="text-gray-900">Rp {{ number_format($topup->nominal, 0, ',', '.') }}</strong>.</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="font-bold text-brand">5.</span>
                            <span>Masukkan PIN dompet digital Anda untuk menyelesaikan transaksi.</span>
                        </li>
                    @else
                        <li class="flex gap-2">
                            <span class="font-bold text-brand">1.</span>
                            <span>Kunjungi gerai Alfamart atau Indomaret terdekat.</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="font-bold text-brand">2.</span>
                            <span>Sampaikan kepada kasir bahwa Anda ingin melakukan pembayaran <strong class="text-gray-900">Wanderlust Top-up</strong>.</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="font-bold text-brand">3.</span>
                            <span>Tunjukkan kode pembayaran <strong class="text-gray-900 font-mono">{{ $topup->kode_pembayaran }}</strong>.</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="font-bold text-brand">4.</span>
                            <span>Bayar tunai kepada kasir sebesar <strong class="text-gray-900">Rp {{ number_format($topup->nominal, 0, ',', '.') }}</strong>.</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="font-bold text-brand">5.</span>
                            <span>Kasir akan memberikan struk fisik sebagai bukti transaksi Anda telah selesai.</span>
                        </li>
                    @endif
                </ol>
            </div>

            <!-- Form Actions (Pending) -->
            <div class="space-y-2.5 pt-4 border-t border-gray-100">
                <form action="{{ route('topup.verify', $topup->id) }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full py-3 bg-[#076F82] hover:bg-[#05515e] text-white font-bold rounded-lg transition-colors text-xs flex items-center justify-center gap-2">
                        <i class="fas fa-check-circle"></i> Konfirmasi Pembayaran (Otomatis)
                    </button>
                </form>

                <p class="text-[11px] text-center text-gray-400 font-medium">
                    Saldo Wanderlust Pay Anda akan langsung bertambah secara otomatis setelah konfirmasi.
                </p>

                <a href="{{ route('topup.index') }}"
                   class="w-full py-3 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold rounded-lg transition-colors text-xs flex items-center justify-center gap-2">
                    Kembali ke Top-up Saldo
                </a>
            </div>
        @elseif($isSuccess)
            <!-- Summary Box (Success) -->
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 space-y-3 text-xs">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-gray-500 font-medium">Kode Pembayaran</span>
                    <span class="font-mono font-bold text-gray-900">{{ $topup->kode_pembayaran }}</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-gray-500 font-medium">Metode Pembayaran</span>
                    <span class="font-bold text-gray-900">{{ $topup->metode_pembayaran }}</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-gray-500 font-medium">Waktu Transaksi</span>
                    <span class="font-bold text-gray-900">{{ $waktuTransaksi ? $waktuTransaksi->format('d M Y, H:i') . ' WIB' : '-' }}</span>
                </div>
                <div class="pt-3 border-t border-gray-200 text-emerald-700 font-semibold flex items-start gap-2">
                    <i class="fas fa-check-circle mt-0.5 flex-shrink-0"></i>
                    <span>Saldo Wanderlust Pay telah ditambahkan secara otomatis.</span>
                </div>
            </div>

            <!-- Actions (Success) -->
            <div class="space-y-2 pt-4 border-t border-gray-100">
                <a href="{{ route('topup.index') }}"
                   class="w-full py-3 bg-[#076F82] hover:bg-[#05515e] text-white font-bold rounded-lg transition-colors text-xs flex items-center justify-center gap-2">
                    Kembali ke Top-up Saldo
                </a>

                <a href="{{ route('home') }}"
                   class="w-full py-3 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold rounded-lg transition-colors text-xs flex items-center justify-center gap-2">
                    Kembali ke Beranda
                </a>
            </div>
        @else
            <!-- Summary Box (Failed / Historical Rejected) -->
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 space-y-3 text-xs">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-gray-500 font-medium">Kode Pembayaran</span>
                    <span class="font-mono font-bold text-gray-900">{{ $topup->kode_pembayaran }}</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-gray-500 font-medium">Metode Pembayaran</span>
                    <span class="font-bold text-gray-900">{{ $topup->metode_pembayaran }}</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-gray-500 font-medium">Waktu Transaksi</span>
                    <span class="font-bold text-gray-900">{{ $waktuTransaksi ? $waktuTransaksi->format('d M Y, H:i') . ' WIB' : '-' }}</span>
                </div>
                @if($topup->alasan_penolakan)
                    <div class="pt-3 border-t border-gray-200 text-rose-700 font-medium flex items-start gap-2">
                        <i class="fas fa-info-circle mt-0.5 flex-shrink-0"></i>
                        <span><strong class="text-rose-800">Alasan:</strong> {{ $topup->alasan_penolakan }}</span>
                    </div>
                @endif
            </div>

            <!-- Actions (Failed) -->
            <div class="space-y-2 pt-4 border-t border-gray-100">
                <a href="{{ route('topup.index') }}"
                   class="w-full py-3 bg-[#076F82] hover:bg-[#05515e] text-white font-bold rounded-lg transition-colors text-xs flex items-center justify-center gap-2">
                    Kembali ke Top-up Saldo
                </a>

                <a href="{{ route('home') }}"
                   class="w-full py-3 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold rounded-lg transition-colors text-xs flex items-center justify-center gap-2">
                    Kembali ke Beranda
                </a>
            </div>
        @endif

    </div>
</div>

@push('scripts')
<script>
    function copyPaymentCode() {
        const paymentCodeEl = document.getElementById('paymentCode');
        if (!paymentCodeEl) {
            return;
        }
        const paymentCode = paymentCodeEl.innerText;
        navigator.clipboard.writeText(paymentCode).then(() => {
            const copyBtn = document.getElementById('copyBtn');
            if (!copyBtn) {
                return;
            }
            const originalHTML = copyBtn.innerHTML;
            copyBtn.innerHTML = '<i class="fas fa-check text-[8px]"></i> Tersalin!';
            copyBtn.classList.remove('border-gray-200', 'text-gray-700');
            copyBtn.classList.add('border-green-500', 'text-green-600');

            setTimeout(() => {
                copyBtn.innerHTML = originalHTML;
                copyBtn.classList.remove('border-green-500', 'text-green-600');
                copyBtn.classList.add('border-gray-200', 'text-gray-700');
            }, 2000);
        });
    }
</script>
@endpush
@endsection
