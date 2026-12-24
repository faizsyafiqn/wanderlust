@extends('layouts.wisatawan')

@section('title', 'Top-up Saldo')
@section('suppress_global_alerts', true)

@section('content')
@php
    $oldNominal = old('nominal');
    $initialNominal = is_numeric($oldNominal) ? (int) $oldNominal : '';
    $initialMethod = old('metode_pembayaran', '');
@endphp

<div class="max-w-2xl mx-auto" x-data="{ nominal: {{ \Illuminate\Support\Js::from($initialNominal) }}, selectedMethod: {{ \Illuminate\Support\Js::from($initialMethod) }} }">
    
    <!-- Title Header -->
    <div class="mb-8 border-b border-gray-200 pb-4">
        <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight mb-1">Top-up Saldo</h1>
        <p class="text-sm font-medium text-gray-500">Tambahkan saldo dompet Wanderlust Pay Anda dengan mudah dan otomatis.</p>
    </div>

    <!-- 1. Bagian Saldo Saat Ini -->
    <div class="bg-[#076F82] rounded-xl p-6 text-white mb-6">
        <div class="text-xs font-bold uppercase tracking-wider opacity-80 mb-1">Saldo Saat Ini</div>
        <div class="text-3xl font-extrabold tracking-tight">
            Rp {{ number_format($user->saldo, 0, ',', '.') }}
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl p-3 mb-6 text-xs font-medium flex items-center gap-2">
            <i class="fas fa-check-circle flex-shrink-0 text-sm"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('info'))
        <div class="bg-amber-50 border border-amber-200 text-amber-700 rounded-xl p-3 mb-6 text-xs font-medium flex items-center gap-2">
            <i class="fas fa-info-circle flex-shrink-0 text-sm"></i>
            <span>{{ session('info') }}</span>
        </div>
    @endif

    @if(session('error') || $errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 rounded-xl p-3 mb-6 text-xs font-medium flex items-center gap-2">
            <i class="fas fa-exclamation-circle flex-shrink-0 text-sm"></i>
            <span>{{ session('error') ?? $errors->first() }}</span>
        </div>
    @endif

    <form action="{{ route('topup.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- 2. Bagian Nominal Top-up (Input & Quick Pick) -->
        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4">Nominal Top-up</h3>
            
            <div class="mb-4">
                <div class="relative">
                    <span class="absolute left-4 top-3.5 text-gray-400 font-bold text-sm">Rp</span>
                    <input type="number" name="nominal" id="nominal" x-model.number="nominal" value="{{ old('nominal') }}"
                           placeholder="Minimal Rp 10.000" min="10000" max="10000000"
                           class="w-full pl-10 pr-4 py-3 bg-white border border-gray-200 rounded-lg text-gray-900 focus:outline-none focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] transition text-sm font-semibold">
                </div>
                <p class="mt-2 text-xs text-gray-400 font-medium">Minimal Rp 10.000 • Maksimal Rp 10.000.000 per transaksi</p>
            </div>

            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Pilihan Cepat</p>
            <div class="grid grid-cols-3 gap-3">
                <button type="button" @click="nominal = 10000" 
                        :class="nominal === 10000 ? 'border-[#076F82] bg-[#076F82]/5 text-[#076F82]' : 'border-gray-200 bg-white text-gray-700'"
                        class="py-2.5 px-2 border rounded-lg text-xs font-bold transition hover:border-[#076F82] focus:outline-none">
                    Rp 10.000
                </button>
                <button type="button" @click="nominal = 50000" 
                        :class="nominal === 50000 ? 'border-[#076F82] bg-[#076F82]/5 text-[#076F82]' : 'border-gray-200 bg-white text-gray-700'"
                        class="py-2.5 px-2 border rounded-lg text-xs font-bold transition hover:border-[#076F82] focus:outline-none">
                    Rp 50.000
                </button>
                <button type="button" @click="nominal = 100000" 
                        :class="nominal === 100000 ? 'border-[#076F82] bg-[#076F82]/5 text-[#076F82]' : 'border-gray-200 bg-white text-gray-700'"
                        class="py-2.5 px-2 border rounded-lg text-xs font-bold transition hover:border-[#076F82] focus:outline-none">
                    Rp 100.000
                </button>
                <button type="button" @click="nominal = 500000" 
                        :class="nominal === 500000 ? 'border-[#076F82] bg-[#076F82]/5 text-[#076F82]' : 'border-gray-200 bg-white text-gray-700'"
                        class="py-2.5 px-2 border rounded-lg text-xs font-bold transition hover:border-[#076F82] focus:outline-none">
                    Rp 500.000
                </button>
                <button type="button" @click="nominal = 750000" 
                        :class="nominal === 750000 ? 'border-[#076F82] bg-[#076F82]/5 text-[#076F82]' : 'border-gray-200 bg-white text-gray-700'"
                        class="py-2.5 px-2 border rounded-lg text-xs font-bold transition hover:border-[#076F82] focus:outline-none">
                    Rp 750.000
                </button>
                <button type="button" @click="nominal = 1000000" 
                        :class="nominal === 1000000 ? 'border-[#076F82] bg-[#076F82]/5 text-[#076F82]' : 'border-gray-200 bg-white text-gray-700'"
                        class="py-2.5 px-2 border rounded-lg text-xs font-bold transition hover:border-[#076F82] focus:outline-none">
                    Rp 1.000.000
                </button>
            </div>
        </div>

        <!-- 3. Bagian Metode Pembayaran -->
        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4">Metode Pembayaran</h3>
            
            <input type="hidden" name="metode_pembayaran" :value="selectedMethod" value="{{ old('metode_pembayaran') }}">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <button type="button" @click="selectedMethod = 'Transfer Bank'" 
                        :class="selectedMethod === 'Transfer Bank' ? 'border-[#076F82] bg-[#076F82]/5 text-[#076F82]' : 'border-gray-200 bg-white text-gray-700 hover:border-gray-300'"
                        class="flex flex-col items-center justify-center p-4 border rounded-lg transition focus:outline-none text-center">
                    <i class="fas fa-university text-lg mb-2" :class="selectedMethod === 'Transfer Bank' ? 'text-[#076F82]' : 'text-gray-400'"></i>
                    <span class="text-xs font-bold">Transfer Bank</span>
                </button>
                <button type="button" @click="selectedMethod = 'QRIS/E-Wallet'" 
                        :class="selectedMethod === 'QRIS/E-Wallet' ? 'border-[#076F82] bg-[#076F82]/5 text-[#076F82]' : 'border-gray-200 bg-white text-gray-700 hover:border-gray-300'"
                        class="flex flex-col items-center justify-center p-4 border rounded-lg transition focus:outline-none text-center">
                    <i class="fas fa-qrcode text-lg mb-2" :class="selectedMethod === 'QRIS/E-Wallet' ? 'text-[#076F82]' : 'text-gray-400'"></i>
                    <span class="text-xs font-bold">QRIS/E-Wallet</span>
                </button>
                <button type="button" @click="selectedMethod = 'Alfamart/Indomaret'" 
                        :class="selectedMethod === 'Alfamart/Indomaret' ? 'border-[#076F82] bg-[#076F82]/5 text-[#076F82]' : 'border-gray-200 bg-white text-gray-700 hover:border-gray-300'"
                        class="flex flex-col items-center justify-center p-4 border rounded-lg transition focus:outline-none text-center">
                    <i class="fas fa-store text-lg mb-2" :class="selectedMethod === 'Alfamart/Indomaret' ? 'text-[#076F82]' : 'text-gray-400'"></i>
                    <span class="text-xs font-bold">Alfamart/Indomaret</span>
                </button>
            </div>
        </div>

        <!-- Submit Button -->
        <button type="submit"
                class="w-full py-3.5 rounded-lg font-bold text-white bg-[#076F82] hover:bg-[#05515e] transition text-sm flex items-center justify-center gap-2">
            Lanjut Pembayaran
        </button>
    </form>

    <!-- 4. Bagian Riwayat Pending -->
    @if($pendingTopups->isNotEmpty())
        <div class="mt-8 bg-white border border-gray-200 rounded-xl p-6">
            <div class="flex items-center gap-2 border-b border-gray-100 pb-3 mb-4">
                <i class="fas fa-clock text-[#a16207]"></i>
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">Menunggu Pembayaran</h3>
            </div>
            
            <div class="space-y-3">
                @foreach($pendingTopups as $pending)
                    <div class="flex items-center justify-between p-3 border border-gray-100 rounded-lg hover:border-gray-200 transition bg-gray-50/50">
                        <div class="flex flex-col gap-0.5">
                            <span class="text-xs font-bold text-gray-800">Rp {{ number_format($pending->nominal, 0, ',', '.') }}</span>
                            <span class="text-[10px] font-semibold text-gray-400">{{ $pending->metode_pembayaran }} &bull; {{ $pending->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <a href="{{ route('topup.show', $pending->id) }}" class="px-3 py-1.5 bg-[#076F82]/10 hover:bg-[#076F82] hover:text-white text-[#076F82] text-[10px] font-bold rounded transition border border-[#076F82]/20">
                            Bayar
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- 5. Riwayat Top-up (All Statuses) --}}
    <div class="mt-8 bg-white border border-gray-200 rounded-xl overflow-hidden">
        {{-- Section Header --}}
        <div class="flex items-center gap-2 px-6 py-4 border-b border-gray-100">
            <i class="fas fa-history text-[#076F82]"></i>
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">Riwayat Top-up</h3>
        </div>

        @if($riwayatTopup->isEmpty())
            <div class="flex flex-col items-center justify-center py-12 text-center">
                <i class="fas fa-receipt text-3xl text-gray-200 mb-3"></i>
                <p class="text-sm font-medium text-gray-400">Belum ada riwayat top-up.</p>
                <p class="text-xs text-gray-300 mt-1">Lakukan top-up pertama Anda di atas.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nominal</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Metode</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Bukti</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach($riwayatTopup as $riwayat)
                        @php
                            $st = strtolower($riwayat->status ?? 'pending');
                        @endphp
                        <tr class="hover:bg-gray-50/60 transition">
                            {{-- Tanggal --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-xs font-semibold text-gray-700">{{ $riwayat->created_at->format('d M Y') }}</span>
                                <span class="block text-[10px] text-gray-400">{{ $riwayat->created_at->format('H:i') }} WIB</span>
                            </td>

                            {{-- Nominal --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-bold text-gray-900">Rp {{ number_format($riwayat->nominal, 0, ',', '.') }}</span>
                            </td>

                            {{-- Metode --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-xs text-gray-600">{{ $riwayat->metode_pembayaran }}</span>
                            </td>

                            {{-- Status Badge + Rejection Reason --}}
                            <td class="px-6 py-4">
                                @if(in_array($st, ['success', 'disetujui', 'berhasil', 'approved', 'sukses']))
                                    <span class="inline-block px-2.5 py-1 rounded-full border text-[11px] font-semibold bg-emerald-50 border-emerald-200 text-emerald-700">
                                        Berhasil
                                    </span>
                                @elseif(in_array($st, ['failed', 'ditolak', 'gagal', 'rejected']))
                                    <span class="inline-block px-2.5 py-1 rounded-full border text-[11px] font-semibold bg-rose-50 border-rose-200 text-rose-700">
                                        Ditolak
                                    </span>
                                    @if($riwayat->alasan_penolakan)
                                        <p class="text-xs text-rose-500 mt-1.5 leading-snug max-w-[220px]">
                                            <i class="fas fa-info-circle mr-0.5"></i> {{ $riwayat->alasan_penolakan }}
                                        </p>
                                    @endif
                                @else
                                    <span class="inline-block px-2.5 py-1 rounded-full border text-[11px] font-semibold bg-amber-50 border-amber-200 text-amber-700">
                                        Menunggu
                                    </span>
                                @endif
                            </td>

                            {{-- Bukti / Detail Link --}}
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('topup.show', $riwayat->id) }}"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 text-[10px] font-bold rounded-lg border border-[#076F82]/30 text-[#076F82] hover:bg-[#076F82] hover:text-white transition">
                                    <i class="fas fa-eye text-[10px]"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>
@endsection
