@extends('layouts.admin')

@section('title', 'Verifikasi Top-up Saldo')

@section('content')
@push('styles')
<style>
    body { font-family: 'Inter', sans-serif !important; }
    body *:not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands):not([class*="fa-"]) {
        font-family: 'Inter', sans-serif !important;
    }
</style>
@endpush

<div class="max-w-6xl mx-auto" x-data="{ rejectModalOpen: false, selectedTopUpId: null }">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8 border-b border-gray-100 pb-5">
        <div>
            <h1 class="text-3xl font-black text-gray-800 tracking-tight mb-1">Verifikasi Top-up Saldo</h1>
            <p class="text-sm font-medium text-gray-500">Setujui atau tolak transaksi top-up saldo dari wisatawan.</p>
        </div>
        <div class="bg-gray-50 text-gray-700 px-4 py-2 rounded-xl text-xs font-bold border border-gray-200">
            Total Antrean: {{ count($pendingTopups) }}
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-200 text-gray-400 text-[10px] uppercase font-bold tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Tanggal Pengajuan</th>
                        <th class="px-6 py-4">Wisatawan</th>
                        <th class="px-6 py-4">Nominal</th>
                        <th class="px-6 py-4">Metode & Kode VA</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-xs font-medium text-gray-700">
                    @forelse($pendingTopups as $t)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <!-- Tanggal -->
                            <td class="px-6 py-4 text-gray-500">
                                {{ $t->created_at->translatedFormat('d M Y') }}
                                <div class="text-[10px] text-gray-400 font-normal mt-0.5">{{ $t->created_at->format('H:i') }} WIB</div>
                            </td>
                            
                            <!-- Wisatawan -->
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">{{ $t->user->name ?? 'User N/A' }}</div>
                                <div class="text-[10px] text-gray-400 font-normal mt-0.5">{{ $t->user->email ?? '' }}</div>
                            </td>
                            
                            <!-- Nominal -->
                            <td class="px-6 py-4">
                                <span class="font-black text-[#076F82]">Rp {{ number_format($t->nominal, 0, ',', '.') }}</span>
                            </td>
                            
                            <!-- Metode & Kode -->
                            <td class="px-6 py-4">
                                <span class="font-bold text-gray-800">{{ $t->metode_pembayaran }}</span>
                                <div class="font-mono text-[10px] text-gray-400 mt-0.5 tracking-wider">{{ $t->kode_pembayaran }}</div>
                            </td>
                            
                            <!-- Status -->
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center gap-1.5 bg-amber-50 border border-amber-200 text-amber-700 px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-wider">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Pending
                                </span>
                            </td>
                            
                            <!-- Aksi -->
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Approve Form -->
                                    <form action="{{ route('admin.topup.approve', $t->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" 
                                                class="px-3 py-1.5 bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 text-emerald-700 font-black text-[10px] rounded-lg transition-all focus:outline-none uppercase tracking-wider">
                                            Setujui
                                        </button>
                                    </form>

                                    <!-- Reject Button -->
                                    <button type="button" 
                                            @click="rejectModalOpen = true; selectedTopUpId = {{ $t->id }}"
                                            class="px-3 py-1.5 bg-rose-50 border border-rose-200 hover:bg-rose-100 text-rose-700 font-black text-[10px] rounded-lg transition-all focus:outline-none uppercase tracking-wider">
                                        Tolak
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-16 text-center text-gray-400 font-semibold">
                                <i class="fas fa-check-circle text-2xl text-emerald-500 mb-2 block"></i>
                                Tidak ada antrean verifikasi top-up saldo saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Penolakan (Alpine.js) -->
    <div x-show="rejectModalOpen" 
         class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-sm p-4"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display: none;">
        
        <div class="bg-white border border-gray-200 rounded-xl p-6 w-full max-w-lg"
             @click.away="rejectModalOpen = false"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
            
            <h3 class="text-xl font-black text-gray-900 mb-2">Tolak Top-up Saldo</h3>
            <p class="text-sm text-gray-500 mb-5">Berikan alasan penolakan untuk transaksi top-up ini. Alasan ini akan terlihat oleh wisatawan bersangkutan.</p>
            
            <!-- Dynamic Form via Alpine -->
            <form :action="`{{ url('/admin/verifikasi-topup') }}/${selectedTopUpId}/reject`" method="POST">
                @csrf
                <div class="mb-5">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wide mb-2">Alasan Penolakan <span class="text-rose-500">*</span></label>
                    <textarea name="alasan_penolakan" required placeholder="Masukkan alasan penolakan top-up..." class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3.5 text-sm font-medium text-gray-700 outline-none transition-all focus:bg-white focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82]" rows="4"></textarea>
                </div>
                
                <div class="flex items-center justify-end gap-3 mt-6">
                    <button type="button" @click="rejectModalOpen = false" class="px-5 py-2.5 bg-gray-100 text-gray-600 rounded-xl text-sm font-bold hover:bg-gray-200 transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-rose-600 text-white rounded-xl text-sm font-bold hover:bg-rose-700 transition-colors">
                        Kirim Penolakan
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
