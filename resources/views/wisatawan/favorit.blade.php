@extends('layouts.wisatawan')

@section('suppress_global_alerts', true)

@section('title', 'Destinasi Favorit - Wanderlust')

@push('styles')
<style>
    body { font-family: 'Inter', sans-serif; }
    body *:not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands):not([class*="fa-"]) {
        font-family: 'Inter', sans-serif !important;
    }
</style>
@endpush

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900 font-sans">Destinasi Favorit Saya</h1>
    <p class="text-gray-500 mt-1 text-sm font-sans font-normal">Kumpulan tempat wisata yang Anda simpan untuk perjalanan berikutnya.</p>
</div>

@if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl p-3 mb-6 flex items-center gap-2">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif
@if($bookmarks->isEmpty())
    <div class="flex flex-col items-center justify-center py-20 bg-white rounded-[16px] border border-gray-200">
        <div class="w-24 h-24 mb-6 text-gray-300">
            <i class="fa-regular fa-heart text-6xl"></i>
        </div>
        <h2 class="text-xl font-bold text-gray-800 mb-2 font-sans">Belum ada destinasi favorit</h2>
        <p class="text-gray-500 mb-6 text-sm font-sans font-normal text-center max-w-md">Anda belum menambahkan destinasi wisata apa pun ke daftar favorit. Mulai eksplorasi dan simpan tempat impian Anda!</p>
        <a href="{{ route('home') }}" class="bg-brand text-white px-6 py-2.5 rounded-full hover:bg-brand-dark transition font-bold text-sm">
            Eksplorasi Destinasi
        </a>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($bookmarks as $bookmark)
            @php $item = $bookmark->tempatWisata; @endphp
            @if($item)
                <div class="destination-card bg-white rounded-[16px] overflow-hidden border border-gray-200 flex flex-col relative group">
                    <div class="relative h-44 w-full overflow-hidden bg-gray-100">
                        @php
                            $imageUrl = '';
                            if ($item->foto_utama && !str_contains($item->foto_utama, 'placehold.co')) {
                                $imageUrl = str_starts_with($item->foto_utama, 'http') ? $item->foto_utama : asset('storage/' . $item->foto_utama);
                            } else {
                                $imageUrl = 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=600&q=80';
                            }
                        @endphp
                        <img src="{{ $imageUrl }}" class="w-full h-full object-cover transition duration-700 ease-in-out group-hover:scale-105" alt="{{ $item->nama_tempat }}">
                        
                        <!-- Rating top-left -->
                        <div class="absolute top-3 left-3 bg-white/95 backdrop-blur-sm px-2 py-0.5 rounded-md text-[10px] font-bold text-gray-800 flex items-center gap-0.5 shadow-sm">
                            <span class="text-amber-500">★</span> {{ number_format($item->rating_rata_rata, 1) }}
                        </div>
                        
                        <!-- Heart top-right (Unfavorite) -->
                        <form action="{{ route('favorit.toggle', $item->id) }}" method="POST" class="absolute top-3 right-3">
                            @csrf
                            <button type="submit" class="w-7 h-7 bg-white/95 backdrop-blur-sm rounded-full flex items-center justify-center text-red-500 hover:text-gray-400 shadow-sm transition" title="Hapus dari Favorit">
                                <i class="fa-solid fa-heart text-xs"></i>
                            </button>
                        </form>
                    </div>
                    <div class="p-4 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-gray-900 text-sm mb-1 group-hover:text-brand transition line-clamp-1">{{ $item->nama_tempat }}</h3>
                            <p class="text-gray-400 text-[11px] flex items-center gap-1 mb-3 font-normal">
                                <i class="fas fa-location-dot text-gray-300"></i> {{ $item->lokasi_kota }}
                            </p>
                        </div>
                        <div class="pt-3 border-t border-gray-100 flex justify-between items-center">
                            <div>
                                <p class="text-[8px] uppercase tracking-wider text-gray-400 font-semibold mb-0.5">Mulai dari</p>
                                <p class="text-brand font-bold text-sm">Rp {{ number_format($item->harga_tiket_mulai, 0, ',', '.') }}</p>
                            </div>
                            <a href="{{ url('/detail/'.$item->id) }}" class="bg-brand w-8 h-8 rounded-lg flex items-center justify-center text-white hover:bg-brand-dark transition">
                                <i class="fas fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
@endif
@endsection
