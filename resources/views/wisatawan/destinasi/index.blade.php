@extends('layouts.wisatawan')

@section('title', 'Semua Destinasi Wisata - Wanderlust')

@push('styles')
<style>
    .destination-card:hover .overlay {
        opacity: 1;
    }
    .overlay {
        background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
        opacity: 0.6;
        transition: opacity 0.3s;
    }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 font-sans">Eksplorasi Destinasi Wisata</h1>
        <p class="text-gray-500 mt-2 font-sans">Temukan berbagai tempat wisata menarik untuk petualangan Anda selanjutnya.</p>
    </div>

    @php
        $getPlaceholderImage = function($item) {
            $images = [
                'pantai' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&q=80&w=1000',
                'gunung' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&q=80&w=1000',
                'candi' => 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&q=80&w=1000',
                'taman' => 'https://images.unsplash.com/photo-1519331379826-f10be5486c6f?auto=format&fit=crop&q=80&w=1000',
                'default' => 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&q=80&w=1000'
            ];
            
            if ($item->foto_utama) {
                return asset('storage/' . $item->foto_utama);
            }
            
            $nama = strtolower($item->nama_tempat);
            if (str_contains($nama, 'pantai')) return $images['pantai'];
            if (str_contains($nama, 'gunung')) return $images['gunung'];
            if (str_contains($nama, 'candi')) return $images['candi'];
            if (str_contains($nama, 'taman')) return $images['taman'];
            
            return $images['default'];
        };
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($destinasi as $item)
        <div class="destination-card bg-white rounded-[16px] overflow-hidden border border-gray-200 flex flex-col relative group">
            <div class="relative h-44 w-full overflow-hidden bg-gray-100">
                <img src="{{ $getPlaceholderImage($item) }}" class="w-full h-full object-cover transition duration-700 ease-in-out group-hover:scale-105" alt="{{ $item->nama_tempat }}">
                <!-- Rating top-left -->
                <div class="absolute top-3 left-3 bg-white/95 backdrop-blur-sm px-2 py-0.5 rounded-md text-[10px] font-bold text-gray-800 flex items-center gap-0.5 shadow-sm">
                    <span class="text-amber-500">★</span> {{ number_format($item->rating_rata_rata, 1) }}
                </div>
                <!-- Heart top-right -->
                <form action="{{ route('favorit.toggle', $item->id) }}" method="POST" class="absolute top-3 right-3">
                    @csrf
                    @php
                        $isFavorited = Auth::check() && Auth::user()->bookmarks->contains('tempat_wisata_id', $item->id);
                    @endphp
                    <button type="submit" class="w-7 h-7 bg-white/95 backdrop-blur-sm rounded-full flex items-center justify-center shadow-sm transition {{ $isFavorited ? 'text-red-500' : 'text-gray-400 hover:text-red-500' }}">
                        <i class="{{ $isFavorited ? 'fas fa-heart text-red-500' : 'far fa-heart text-gray-400' }} text-xs"></i>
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
        @empty
        <div class="col-span-full py-12 text-center">
            <p class="text-gray-500">Belum ada destinasi yang tersedia.</p>
        </div>
        @endforelse
    </div>

    @if($destinasi->hasPages())
    <div class="mt-8 flex justify-center">
        {{ $destinasi->links() }}
    </div>
    @endif
</div>
@endsection
