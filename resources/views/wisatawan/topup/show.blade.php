@extends('layouts.wisatawan')

@section('title', 'Detail Pembayaran Top-up')

@section('content')
<div class="max-w-md mx-auto">
    
    <!-- Title Header -->
    <div class="mb-6 border-b border-gray-200 pb-4 text-center">
        <h1 class="text-xl font-extrabold text-gray-900 tracking-tight mb-1">Instruksi Pembayaran</h1>
        <p class="text-xs font-semibold text-gray-500">Selesaikan pembayaran Anda untuk menyelesaikan top-up.</p>
    </div>@if(session('info'))
    <div class="bg-amber-50 border border-amber-200 text-amber-700 rounded-xl p-3 mb-4 text-xs font-medium flex items-center gap-2">
        <i class="fas fa-info-circle flex-shrink-0"></i>
        <span>{{ session('info') }}</span>
    </div>
@endif

    <!-- Main Card -->
    <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-6">
        
        <!-- Total Payment -->
        <div class="text-center pb-4 border-b border-gray-100">
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Pembayaran</span>
            <div class="text-3xl font-extrabold text-[#076F82] mt-1">
                Rp {{ number_format($topup->nominal, 0, ',', '.') }}
            </div>
            <span class="inline-block mt-2 px-2.5 py-1 bg-amber-50 text-amber-700 border border-amber-100 rounded text-[10px] font-bold uppercase tracking-wider">
                <i class="fas fa-clock text-[8px] mr-1"></i> Menunggu Pembayaran
            </span>
        </div>

        <!-- Payment Code Detail -->
        <div>
            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">
                @if($topup->metode_pembayaran === 'Transfer Bank')
                    Virtual Account (Mandiri)
                @elseif($topup->metode_pembayaran === 'E-Wallet')
                    Kode Pembayaran E-Wallet / QRIS
                @else
                    Kode Pembayaran Alfamart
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
                @if($topup->metode_pembayaran === 'Transfer Bank')
                    <li class="flex gap-2">
                        <span class="font-bold text-brand">1.</span>
                        <span>Buka aplikasi Mobile Banking Mandiri (Livin' by Mandiri) atau kunjungi ATM Mandiri terdekat.</span>
                    </li>
                    <li class="flex gap-2">
                        <span class="font-bold text-brand">2.</span>
                        <span>Pilih menu **Bayar** / **Multi Payment**, lalu cari penyedia jasa **Wanderlust Pay** (atau gunakan kode Bank Mandiri).</span>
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
                @elseif($topup->metode_pembayaran === 'E-Wallet')
                    <li class="flex gap-2">
                        <span class="font-bold text-brand">1.</span>
                        <span>Buka aplikasi E-Wallet pilihan Anda (GoPay, OVO, DANA, atau LinkAja).</span>
                    </li>
                    <li class="flex gap-2">
                        <span class="font-bold text-brand">2.</span>
                        <span>Pilih opsi **Bayar** atau **Scan QRIS**.</span>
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
                        <span>Kunjungi gerai Alfamart terdekat.</span>
                    </li>
                    <li class="flex gap-2">
                        <span class="font-bold text-brand">2.</span>
                        <span>Sampaikan kepada kasir bahwa Anda ingin melakukan pembayaran **Wanderlust Top-up**.</span>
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

        <!-- Form Actions -->
        <div class="space-y-2 pt-4 border-t border-gray-100">
            <form action="{{ route('topup.verify', $topup->id) }}" method="POST">
                @csrf
                <button type="submit" 
                        class="w-full py-3 bg-[#076F82] hover:bg-[#05515e] text-white font-bold rounded-lg transition-colors text-xs flex items-center justify-center gap-2">
                    <i class="fas fa-check-circle"></i> Cek Status Pembayaran
                </button>
            </form>
            
            <a href="{{ route('home') }}" 
               class="w-full py-3 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold rounded-lg transition-colors text-xs flex items-center justify-center gap-2">
                Kembali ke Beranda
            </a>
        </div>

    </div>
</div>

@push('scripts')
<script>
    function copyPaymentCode() {
        const paymentCode = document.getElementById('paymentCode').innerText;
        navigator.clipboard.writeText(paymentCode).then(() => {
            const copyBtn = document.getElementById('copyBtn');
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
