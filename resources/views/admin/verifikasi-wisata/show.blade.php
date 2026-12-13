@extends('layouts.admin')

@section('title', 'Detail Verifikasi Destinasi - Wanderlust Admin')

@section('content')
@push('styles')
<style>
    body { font-family: 'Inter', sans-serif !important; }
    body *:not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands):not([class*="fa-"]) {
        font-family: 'Inter', sans-serif !important;
    }
</style>
@endpush

{{-- Page Header --}}
<div class="mb-8 border-b border-gray-100 pb-6 flex items-center justify-between">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.verifikasi-wisata.index') }}" class="w-10 h-10 rounded-xl bg-gray-100 text-gray-500 flex items-center justify-center hover:bg-gray-200 hover:text-gray-800 transition-all border-none">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-3xl font-black text-gray-800 tracking-tight">{{ $wisata->nama_tempat }}</h1>
                @if(strtolower($wisata->status) === 'pending')
                    <span class="bg-amber-50 text-amber-700 border border-amber-200 px-3 py-1.5 rounded-full text-[10px] font-black uppercase tracking-wider flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Pending Review
                    </span>
                @elseif(strtolower($wisata->status) === 'approved')
                    <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-1.5 rounded-full text-[10px] font-black uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fas fa-check-circle"></i> Disetujui
                    </span>
                @else
                    <span class="bg-rose-50 text-rose-700 border border-rose-200 px-3 py-1.5 rounded-full text-[10px] font-black uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fas fa-times-circle"></i> Ditolak
                    </span>
                @endif
            </div>
            <p class="text-sm text-gray-500 mt-1 font-medium">Diajukan oleh <span class="font-bold text-gray-700">{{ $wisata->pemilik->nama_organisasi ?? 'Mitra' }}</span> pada {{ $wisata->created_at ? $wisata->created_at->format('d M Y, H:i') : '-' }}</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
    {{-- Left Column: Details & Map --}}
    <div class="xl:col-span-2 space-y-8">
        
        {{-- Section 1: Informasi Destinasi --}}
        <div class="bg-white border border-gray-200 rounded-xl relative overflow-hidden p-6 md:p-8">
            <div class="absolute top-0 right-0 w-32 h-32 bg-brand/5 rounded-bl-[100px] -z-10"></div>
            <h3 class="text-lg font-black text-gray-800 flex items-center gap-3 mb-6">
                <div class="w-8 h-8 rounded-xl bg-brand/10 text-brand flex items-center justify-center">
                    <i class="fas fa-info-circle"></i>
                </div>
                Informasi Utama
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gray-50/50 p-4 rounded-2xl border border-gray-100">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1.5">Kategori</p>
                    <p class="text-gray-800 font-bold flex items-center gap-2">
                        <i class="fas fa-tags text-brand/60 text-sm"></i> {{ $wisata->kategori }}
                    </p>
                </div>
                <div class="bg-gray-50/50 p-4 rounded-2xl border border-gray-100">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1.5">Harga Tiket Dasar</p>
                    <p class="text-gray-800 font-black text-lg text-emerald-600">
                        Rp {{ number_format($wisata->harga_tiket_mulai, 0, ',', '.') }}
                    </p>
                </div>
                <div class="md:col-span-2 bg-gray-50/50 p-4 rounded-2xl border border-gray-100">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1.5">Alamat Lengkap</p>
                    <p class="text-gray-800 font-bold mb-1"><i class="fas fa-map-marker-alt text-brand/60 mr-1.5"></i> {{ $wisata->lokasi_kota }}</p>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ $wisata->alamat_lengkap }}</p>
                </div>
                <div class="md:col-span-2 bg-gray-50/50 p-5 rounded-2xl border border-gray-100">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Deskripsi Destinasi</p>
                    <p class="text-gray-600 text-sm leading-relaxed whitespace-pre-wrap">{{ $wisata->deskripsi }}</p>
                </div>
            </div>
        </div>

        {{-- Section 3: Peta Lokasi Preview --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6 md:p-8">
            <h3 class="text-lg font-black text-gray-800 flex items-center gap-3 mb-6">
                <div class="w-8 h-8 rounded-xl bg-blue-500/10 text-blue-500 flex items-center justify-center">
                    <i class="fas fa-map text-sm"></i>
                </div>
                Peta Lokasi
            </h3>
            <div class="rounded-2xl overflow-hidden border border-gray-200 h-64 bg-gray-50 relative group">
                <iframe 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    loading="lazy" 
                    allowfullscreen 
                    src="https://maps.google.com/maps?q={{ urlencode($wisata->nama_tempat . ', ' . $wisata->alamat_lengkap) }}&output=embed">
                </iframe>
                <div class="absolute inset-0 bg-brand/5 pointer-events-none transition-colors group-hover:bg-transparent"></div>
            </div>
        </div>
    </div>

    {{-- Right Column: Gallery & Actions --}}
    <div class="space-y-8">
        
        {{-- Section 2: Galeri Foto --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6 md:p-8">
            <h3 class="text-lg font-black text-gray-800 flex items-center gap-3 mb-6">
                <div class="w-8 h-8 rounded-xl bg-purple-500/10 text-purple-500 flex items-center justify-center">
                    <i class="fas fa-images"></i>
                </div>
                Galeri Foto
            </h3>
            
            <div class="space-y-4">
                {{-- Foto Utama --}}
                @php
                    $mainGalleryUrl = \App\Support\MediaUrl::gallery($wisata->foto_utama);
                @endphp
                <div class="aspect-[4/3] rounded-2xl overflow-hidden border border-gray-200 bg-gray-50 relative group">
                    @if($mainGalleryUrl)
                        <img src="{{ $mainGalleryUrl }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-lg text-[10px] font-black tracking-widest text-brand">Foto Utama</div>
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-gray-400">
                            <i class="fas fa-image text-4xl mb-3 opacity-30"></i>
                            <span class="text-sm font-bold">Tidak Ada Foto Utama</span>
                        </div>
                    @endif
                </div>

                {{-- Foto Tambahan --}}
                @if($wisata->fotos->count() > 0)
                    <div class="grid grid-cols-3 gap-3">
                        @foreach($wisata->fotos as $foto)
                            @php
                                $extraUrl = \App\Support\MediaUrl::gallery($foto->foto_wisata ?? $foto->path_foto ?? null);
                            @endphp
                            @if($extraUrl)
                            <a href="{{ $extraUrl }}" target="_blank" class="aspect-square rounded-xl overflow-hidden border border-gray-200 bg-gray-50 group hover:border-brand/30 transition-colors relative">
                                <img src="{{ $extraUrl }}" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity">
                                <div class="absolute inset-0 bg-brand/0 group-hover:bg-brand/10 transition-colors flex items-center justify-center">
                                    <i class="fas fa-search-plus text-white opacity-0 group-hover:opacity-100 transform scale-50 group-hover:scale-100 transition-all duration-300"></i>
                                </div>
                            </a>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="bg-gray-50 border border-dashed border-gray-300 rounded-xl p-4 text-center">
                        <p class="text-xs font-bold text-gray-500">Tidak ada foto tambahan.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Section 4: Action Panel --}}
        <div x-data="{ showRejectModal: false }">
            <div class="bg-white border border-gray-200 rounded-xl border-t-4 border-t-brand p-6 md:p-8">
                <h3 class="text-lg font-black text-gray-800 mb-2">Keputusan Moderasi</h3>
                <p class="text-xs text-gray-500 font-medium mb-6 leading-relaxed">Pastikan seluruh informasi destinasi, alamat, dan foto valid sebelum memberikan persetujuan.</p>
                
                @if(strtolower($wisata->status) === 'pending')
                    <div class="space-y-4">
                        <form action="{{ route('admin.verifikasi-wisata.approve', $wisata->id) }}" method="POST">
                            @csrf
                            <button type="submit" onclick="return confirm('Anda yakin ingin MENYETUJUI destinasi ini?')" 
                                    class="w-full bg-emerald-500 text-white py-4 rounded-2xl font-black text-sm hover:bg-emerald-600 transition-all hover:-translate-y-1 uppercase tracking-widest flex items-center justify-center gap-2">
                                <i class="fas fa-check-circle"></i> Setujui Destinasi
                            </button>
                        </form>
                        
                        <button type="button" @click="showRejectModal = true"
                                class="w-full bg-rose-600 text-white py-4 rounded-2xl font-black text-sm hover:bg-rose-700 transition-all hover:-translate-y-1 uppercase tracking-widest flex items-center justify-center gap-2">
                            <i class="fas fa-times-circle"></i> Tolak Pengajuan
                        </button>
                    </div>
                @else
                    <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100 text-center">
                        <p class="text-sm font-bold text-gray-600">Status saat ini:</p>
                        <p class="text-xl font-black mt-1 {{ strtolower($wisata->status) == 'approved' ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ strtoupper($wisata->status) }}
                        </p>
                        @if($wisata->alasan_penolakan)
                            <div class="mt-4 text-left bg-rose-50 p-4 rounded-xl border border-rose-100">
                                <p class="text-[10px] font-black text-rose-400 uppercase tracking-widest mb-1">Alasan Penolakan:</p>
                                <p class="text-sm text-rose-700 font-medium italic">"{{ $wisata->alasan_penolakan }}"</p>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Reject Modal (AlpineJS) --}}
            <div x-show="showRejectModal" style="display: none;" 
                 class="fixed inset-0 z-[100] overflow-y-auto" 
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
                         class="inline-block align-bottom bg-white rounded-[2rem] px-4 pt-5 pb-4 text-left overflow-hidden transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full sm:p-8 border border-gray-200">
                        
                        <div>
                            <h3 class="text-xl font-black text-gray-900 mb-2" id="modal-title">Tolak Destinasi Wisata</h3>
                            <p class="text-sm text-gray-500 font-medium">Anda akan menolak pengajuan <span class="font-bold text-gray-800">{{ $wisata->nama_tempat }}</span>. Silakan berikan alasan yang jelas agar mitra dapat memperbaiki datanya.</p>
                        </div>

                        <form action="{{ route('admin.verifikasi-wisata.reject', $wisata->id) }}" method="POST" class="mt-6">
                            @csrf
                            <div>
                                <label for="alasan_penolakan" class="block text-xs font-black text-gray-500 uppercase tracking-widest mb-3">Alasan Penolakan <span class="text-rose-500">*</span></label>
                                <textarea name="alasan_penolakan" id="alasan_penolakan" rows="4" 
                                          class="w-full bg-gray-50 border border-gray-200 rounded-xl p-3.5 text-sm font-medium text-gray-700 outline-none transition-all focus:bg-white focus:border-[#076F82] focus:ring-4 focus:ring-[#076F82]/10 placeholder-gray-400 resize-none" 
                                          placeholder="Contoh: Foto utama tidak jelas, alamat tidak sesuai, deskripsi terlalu singkat..." required minlength="10"></textarea>
                                <p class="text-xs text-gray-400 mt-2 italic font-medium"><i class="fas fa-info-circle mr-1"></i> Minimal 10 karakter.</p>
                            </div>

                            <div class="mt-8 flex justify-end gap-3">
                                <button type="button" @click="showRejectModal = false" 
                                        class="inline-flex justify-center items-center rounded-xl bg-white border border-gray-200 px-5 py-2.5 text-sm font-bold text-gray-700 hover:bg-gray-50 focus:outline-none transition-colors">
                                    Batal
                                </button>
                                <button type="submit" 
                                        class="inline-flex justify-center items-center rounded-xl px-5 py-2.5 bg-rose-50 border border-rose-200 text-sm font-black text-rose-700 hover:bg-rose-100 focus:outline-none transition-all uppercase tracking-wider">
                                    Konfirmasi Penolakan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>

@endsection
