@extends('layouts.admin')

@section('title', 'Detail Audit Mitra - ' . ($mitra->nama_organisasi ?? 'Mitra'))

@section('content')
@push('styles')
<style>
    body { font-family: 'Inter', sans-serif !important; }
    body *:not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands):not([class*="fa-"]) {
        font-family: 'Inter', sans-serif !important;
    }
    @keyframes modalIn {
        from { opacity: 0; transform: scale(0.98) translateY(10px); }
        to   { opacity: 1; transform: scale(1) translateY(0); }
    }
    .modal-in { animation: modalIn 0.2s ease-out both; }
</style>
@endpush

@php
    $normalizedStatus = \App\Models\PemilikTempatWisata::normalizeStatus($mitra->status_akun);
@endphp

<div x-data="{ showRejectModal: false, showDocModal: false, docSrc: '', docTitle: '' }">

    {{-- Page Header (Flat) --}}
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.mitra.verification.index') }}"
           class="w-10 h-10 rounded-xl bg-gray-100 text-gray-500 flex items-center justify-center hover:bg-gray-200 hover:text-gray-800 transition border-none">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-black text-gray-800 tracking-tight">Detail Audit & Keputusan</h1>
                @if($normalizedStatus === 'pending')
                    <span class="inline-flex items-center gap-1.5 bg-amber-50 border border-amber-200 text-amber-700 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Pending
                    </span>
                @elseif($normalizedStatus === 'disetujui')
                    <span class="inline-flex items-center gap-1.5 bg-emerald-50 border border-emerald-200 text-emerald-700 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Approved
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 bg-rose-50 border border-rose-200 text-rose-700 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Rejected
                    </span>
                @endif
            </div>
            <p class="text-gray-500 text-sm mt-1">Review data profil mitra dan ambil keputusan verifikasi.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- LEFT COLUMN (2/3 width) --}}
        <div class="lg:col-span-2 space-y-8">

            {{-- SECTION 1: DATA PROFIL --}}
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
                <div class="bg-gray-50/50 border-b border-gray-200 px-6 py-4">
                    <h2 class="text-base font-black text-gray-800 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-[#076F82]/10 flex items-center justify-center">
                            <i class="fas fa-user-tie text-[#076F82] text-sm"></i>
                        </div>
                        Data Profil Mitra
                    </h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                        {{-- Name --}}
                        <div>
                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-wider mb-1">Nama Lengkap (Akun)</p>
                            <p class="font-bold text-gray-800 text-sm">{{ $mitra->user->name ?? 'N/A' }}</p>
                        </div>
                        {{-- Email --}}
                        <div>
                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-wider mb-1">Email</p>
                            <p class="font-bold text-gray-800 text-sm">{{ $mitra->user->email ?? 'N/A' }}</p>
                        </div>
                        {{-- Organization --}}
                        <div>
                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-wider mb-1">Nama Organisasi</p>
                            <p class="font-bold text-gray-800 text-sm">{{ $mitra->nama_organisasi ?? '-' }}</p>
                        </div>
                        {{-- Position --}}
                        <div>
                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-wider mb-1">Jabatan</p>
                            <p class="font-bold text-gray-800 text-sm">{{ $mitra->jabatan ?? '-' }}</p>
                        </div>
                        {{-- Business Address --}}
                        <div class="md:col-span-2">
                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-wider mb-1">Alamat Bisnis</p>
                            <p class="font-bold text-gray-800 text-sm">{{ $mitra->alamat_bisnis ?? '-' }}</p>
                        </div>
                    </div>

                    {{-- Organization Photo --}}
                    @php
                        $orgPhotoUrl = \App\Support\MediaUrl::logo($mitra->foto_organisasi) ?? \App\Support\MediaUrl::document($mitra->foto_organisasi);
                    @endphp
                    @if($orgPhotoUrl)
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-wider mb-3">Foto Organisasi</p>
                        <div class="w-full max-w-md h-48 rounded-xl overflow-hidden bg-gray-50 border border-gray-200">
                            <img src="{{ $orgPhotoUrl }}" alt="Foto Organisasi" class="w-full h-full object-cover">
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- SECTION 2: DOCUMENT VIEWER --}}
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
                <div class="bg-gray-50/50 border-b border-gray-200 px-6 py-4">
                    <h2 class="text-base font-black text-gray-800 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-[#076F82]/10 flex items-center justify-center">
                            <i class="fas fa-file-alt text-[#076F82] text-sm"></i>
                        </div>
                        Dokumen Legalitas
                    </h2>
                </div>
                <div class="p-6">
                    @php
                        $npwpUrl = \App\Support\MediaUrl::document($mitra->npwp);
                        $siuUrl = \App\Support\MediaUrl::document($mitra->siu);
                    @endphp
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- NPWP Document --}}
                        <div class="group relative rounded-xl border border-gray-200 overflow-hidden bg-gray-50 hover:border-[#076F82]/40 transition duration-150 cursor-pointer flex flex-col justify-between"
                             @click="docSrc='{{ $npwpUrl ?? '' }}'; docTitle='Dokumen NPWP'; showDocModal=true">
                            @if($npwpUrl)
                                <div class="h-44 w-full overflow-hidden flex items-center justify-center bg-gray-100">
                                    @if(in_array(strtolower(pathinfo($mitra->npwp, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                        <img src="{{ $npwpUrl }}" alt="NPWP" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex flex-col items-center justify-center text-[#076F82] gap-1.5 p-4">
                                            <i class="fas fa-file-pdf text-4xl opacity-50"></i>
                                            <span class="text-[10px] font-bold text-gray-400">PDF Document</span>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="h-44 flex flex-col items-center justify-center text-gray-300 gap-1.5">
                                    <i class="fas fa-file-circle-xmark text-3xl"></i>
                                    <span class="text-[10px] font-bold">Belum diunggah</span>
                                </div>
                            @endif
                            <div class="px-4 py-3 bg-white border-t border-gray-200 flex items-center justify-between">
                                <p class="text-[10px] font-black text-gray-500 uppercase tracking-wider">NPWP</p>
                                @if($npwpUrl)
                                    <span class="text-[10px] font-black text-[#076F82] uppercase hover:underline">
                                        <i class="fas fa-eye"></i> Pratinjau
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- SIU / SIUP Document --}}
                        <div class="group relative rounded-xl border border-gray-200 overflow-hidden bg-gray-50 hover:border-[#076F82]/40 transition duration-150 cursor-pointer flex flex-col justify-between"
                             @click="docSrc='{{ $siuUrl ?? '' }}'; docTitle='Dokumen SIUP / NIB'; showDocModal=true">
                            @if($siuUrl)
                                <div class="h-44 w-full overflow-hidden flex items-center justify-center bg-gray-100">
                                    @if(in_array(strtolower(pathinfo($mitra->siu, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                        <img src="{{ $siuUrl }}" alt="SIUP" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex flex-col items-center justify-center text-[#076F82] gap-1.5 p-4">
                                            <i class="fas fa-file-pdf text-4xl opacity-50"></i>
                                            <span class="text-[10px] font-bold text-gray-400">PDF Document</span>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="h-44 flex flex-col items-center justify-center text-gray-300 gap-1.5">
                                    <i class="fas fa-file-circle-xmark text-3xl"></i>
                                    <span class="text-[10px] font-bold">Belum diunggah</span>
                                </div>
                            @endif
                            <div class="px-4 py-3 bg-white border-t border-gray-200 flex items-center justify-between">
                                <p class="text-[10px] font-black text-gray-500 uppercase tracking-wider">SIUP / NIB</p>
                                @if($siuUrl)
                                    <span class="text-[10px] font-black text-[#076F82] uppercase hover:underline">
                                        <i class="fas fa-eye"></i> Pratinjau
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN (1/3 width) --}}
        <div class="space-y-8">

            {{-- SECTION 3: DECISION PANEL --}}
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
                <div class="bg-gray-50/50 border-b border-gray-200 px-6 py-4">
                    <h2 class="text-base font-black text-gray-800 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-[#076F82]/10 flex items-center justify-center">
                            <i class="fas fa-gavel text-[#076F82] text-sm"></i>
                        </div>
                        Panel Keputusan
                    </h2>
                </div>
                <div class="p-6">
                    @if($normalizedStatus === 'pending')
                        <p class="text-xs text-gray-500 font-medium mb-6 leading-relaxed">Pastikan Anda sudah memeriksa semua data profil dan dokumen legalitas sebelum mengambil keputusan.</p>

                        <div class="grid grid-cols-2 gap-3">
                            {{-- Approve Button (Emerald flat button) --}}
                            <form action="{{ route('admin.mitra.verification.approve', $mitra->id_user) }}" method="POST"
                                  onsubmit="return confirm('Apakah Anda yakin ingin MENYETUJUI mitra ini?')" class="w-full">
                                @csrf
                                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-3 rounded-xl font-bold text-xs uppercase tracking-wider transition flex items-center justify-center gap-2 cursor-pointer border border-transparent">
                                    <i class="fas fa-check-circle"></i> Setujui
                                </button>
                            </form>

                            {{-- Reject Button (Rose flat button) --}}
                            <button @click="showRejectModal = true"
                                    class="w-full bg-rose-600 hover:bg-rose-700 text-white py-3 rounded-xl font-bold text-xs uppercase tracking-wider transition flex items-center justify-center gap-2 cursor-pointer border border-transparent">
                                <i class="fas fa-times-circle"></i> Tolak
                            </button>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full {{ $normalizedStatus === 'disetujui' ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-rose-50 text-rose-600 border border-rose-100' }} mb-3">
                                <i class="fas {{ $normalizedStatus === 'disetujui' ? 'fa-check-circle' : 'fa-times-circle' }} text-2xl"></i>
                            </div>
                            <h3 class="text-sm font-black text-gray-800 mb-1">Keputusan Selesai</h3>
                            <p class="text-xs text-gray-500 font-medium">Mitra ini telah <strong class="{{ $normalizedStatus === 'disetujui' ? 'text-emerald-600' : 'text-rose-600' }}">{{ $normalizedStatus === 'disetujui' ? 'disetujui' : 'ditolak' }}</strong>.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- SECTION 4: MINI STATUS & STATISTICS --}}
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
                <div class="bg-gray-50/50 border-b border-gray-200 px-6 py-4">
                    <h2 class="text-base font-black text-gray-800 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-[#076F82]/10 flex items-center justify-center">
                            <i class="fas fa-info-circle text-[#076F82] text-sm"></i>
                        </div>
                        Metadata Pengajuan
                    </h2>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-wider mb-1">Tanggal Pendaftaran</p>
                        <p class="font-bold text-gray-800 text-xs">{{ $mitra->created_at ? $mitra->created_at->format('d F Y, H:i') . ' WIB' : 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-wider mb-1">Terakhir Diperbarui</p>
                        <p class="font-bold text-gray-800 text-xs">{{ $mitra->updated_at ? $mitra->updated_at->format('d F Y, H:i') . ' WIB' : 'N/A' }}</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ADD MISSING SECTION: Riwayat Verifikasi (Audit Trail) --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6 mt-8">
        <div class="mb-4">
            <h3 class="text-base font-black text-gray-800 flex items-center gap-2">
                <i class="fas fa-history text-[#076F82]"></i> Riwayat Verifikasi (Audit Trail)
            </h3>
            <p class="text-xs text-gray-500 font-medium">Rekaman log audit untuk keputusan administratif yang diambil terhadap mitra ini.</p>
        </div>
        <div class="bg-gray-50 rounded-xl p-5 border border-gray-200">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                <div>
                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-wider mb-1">Diproses oleh</p>
                    <p class="font-bold text-gray-800">
                        @if($mitra->verifiedByAdmin)
                            <span class="inline-flex items-center gap-1.5">
                                <i class="fas fa-user-shield text-[#076F82]"></i>
                                {{ $mitra->verifiedByAdmin->name }}
                            </span>
                        @elseif($mitra->verified_at)
                            Sistem
                        @else
                            <span class="text-gray-400">Belum diproses (Menunggu Tinjauan)</span>
                        @endif
                    </p>
                </div>
                <div>
                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-wider mb-1">Waktu Keputusan</p>
                    <p class="font-bold text-gray-800">
                        @if($mitra->verified_at)
                            <span class="inline-flex items-center gap-1.5">
                                <i class="fas fa-calendar-check text-[#076F82]"></i>
                                {{ $mitra->verified_at->format('d M Y, H:i') }} WIB
                            </span>
                        @else
                            <span class="text-gray-400">Menunggu keputusan verifikasi</span>
                        @endif
                    </p>
                </div>
                @if($normalizedStatus === 'ditolak' && $mitra->alasan_penolakan)
                    <div class="md:col-span-2 mt-2 pt-4 border-t border-gray-200">
                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-wider mb-2">Alasan Penolakan Resmi</p>
                        <div class="bg-rose-50 border border-rose-100 rounded-lg p-4 text-xs font-semibold text-rose-700 leading-relaxed">
                            <i class="fas fa-exclamation-circle mr-1"></i> {{ $mitra->alasan_penolakan }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ALPINE MODAL: DOCUMENT PREVIEW (Flat) --}}
    <div x-show="showDocModal" x-cloak
         class="fixed inset-0 z-[100] flex items-center justify-center p-4"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm" @click="showDocModal = false"></div>
        {{-- Modal Content --}}
        <div class="relative bg-white rounded-xl border border-gray-300 max-w-4xl w-full max-h-[90vh] overflow-hidden modal-in flex flex-col"
             @click.away="showDocModal = false">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 bg-gray-50/50">
                <h3 class="text-base font-black text-gray-800" x-text="docTitle"></h3>
                <button @click="showDocModal = false" class="w-8 h-8 rounded-lg bg-gray-200 text-gray-500 hover:text-red-500 transition-colors flex items-center justify-center font-bold text-base cursor-pointer">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-6 flex items-center justify-center overflow-auto max-h-[70vh] bg-gray-900">
                <!-- If PDF -->
                <template x-if="docSrc && docSrc.toLowerCase().includes('.pdf')">
                    <iframe :src="docSrc" class="w-full h-[60vh] rounded-lg border-0"></iframe>
                </template>
                <!-- If Image -->
                <template x-if="docSrc && !docSrc.toLowerCase().includes('.pdf')">
                    <img :src="docSrc" alt="Document Preview" class="max-w-full max-h-[65vh] rounded-lg object-contain">
                </template>
                <template x-if="!docSrc">
                    <div class="text-center py-12 text-gray-500">
                        <i class="fas fa-file-circle-xmark text-4xl mb-3"></i>
                        <p class="font-bold text-xs">Dokumen belum tersedia</p>
                    </div>
                </template>
            </div>
            <div class="px-6 py-3 border-t border-gray-200 flex justify-end gap-2.5">
                <a :href="docSrc" target="_blank" x-show="docSrc" class="px-4 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-xl font-bold text-xs uppercase tracking-wider transition inline-flex items-center gap-1.5">
                    <i class="fas fa-external-link-alt"></i> Pratinjau Tab Baru
                </a>
                <button @click="showDocModal = false" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-xl font-bold text-xs uppercase tracking-wider transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    {{-- ALPINE MODAL: REJECT REASON (Flat) --}}
    <div x-show="showRejectModal" x-cloak
         class="fixed inset-0 z-[100] flex items-center justify-center p-4"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm" @click="showRejectModal = false"></div>
        {{-- Modal Content --}}
        <div class="relative bg-white rounded-xl border border-gray-300 max-w-lg w-full overflow-hidden modal-in"
             @click.away="showRejectModal = false">

            {{-- Modal Header --}}
            <div class="px-6 py-5 border-b border-gray-200 bg-rose-50/30">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-500 border border-rose-100 flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-gray-800">Tolak Pengajuan Mitra</h3>
                        <p class="text-xs text-gray-500 font-medium">Berikan alasan penolakan yang jelas dan resmi.</p>
                    </div>
                </div>
            </div>

            {{-- Modal Body --}}
            <form action="{{ route('admin.mitra.verification.reject', $mitra->id_user) }}" method="POST"
                  x-data="{ reason: '' }" @submit="if(reason.trim().length < 10){ $event.preventDefault(); alert('Alasan penolakan wajib diisi minimal 10 karakter.'); }">
                @csrf
                <div class="p-6">
                    <label class="block text-[10px] font-black text-gray-500 uppercase tracking-wider mb-2">
                        Alasan Penolakan <span class="text-red-500">*</span>
                    </label>
                    <textarea name="alasan_penolakan" x-model="reason" rows="4" required minlength="10"
                              class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 outline-none font-semibold text-gray-700 focus:border-red-300 focus:ring-1 focus:ring-red-100 transition placeholder-gray-400 text-sm resize-none"
                              placeholder="Contoh: Dokumen NPWP tidak valid atau buram. Silakan unggah ulang dokumen yang sah..."></textarea>
                    <p class="text-[10px] text-gray-400 font-semibold mt-2">Minimal 10 karakter. Alasan ini akan dikirimkan kepada pihak mitra.</p>

                    @if($errors->has('alasan_penolakan'))
                        <p class="text-xs text-red-500 font-bold mt-2"><i class="fas fa-exclamation-circle mr-1"></i> {{ $errors->first('alasan_penolakan') }}</p>
                    @endif
                </div>

                {{-- Modal Footer --}}
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50/50 flex justify-end gap-3">
                    <button type="button" @click="showRejectModal = false"
                            class="px-4 py-2.5 rounded-xl text-xs font-bold text-gray-700 bg-gray-100 hover:bg-gray-200 transition cursor-pointer border-none">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2.5 rounded-xl text-xs font-black text-white bg-rose-600 hover:bg-rose-700 transition flex items-center gap-1.5 cursor-pointer">
                        <i class="fas fa-times-circle"></i> Konfirmasi Tolak
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<style>
    [x-cloak] { display: none !important; }
</style>
@endpush
