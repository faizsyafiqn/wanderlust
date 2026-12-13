@extends('layouts.ptw')

@section('title', 'Kelola Wisata - Wanderlust Partner')

@section('suppress_global_alerts', true)

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
    body, html, input, select, textarea, button {
        font-family: 'Inter', sans-serif !important;
    }
</style>

<div class="p-8 space-y-6">

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl p-4 flex items-center gap-3">
            <i class="fas fa-check-circle text-emerald-500"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 flex items-center gap-3">
            <i class="fas fa-exclamation-circle text-red-500"></i>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Page Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Kelola Wisata</h1>
            <p class="text-gray-500 text-sm mt-1">Manajemen daftar tempat wisata dan konten destinasi Anda secara realtime.</p>
        </div>
        <a href="{{ route('ptw.wisata.create') }}" class="inline-flex items-center gap-2 bg-[#076F82] hover:bg-[#065A6A] text-white font-bold px-5 py-2.5 rounded-xl transition-colors text-sm">
            <i class="fas fa-plus"></i>
            Tambah Tempat Wisata
        </a>
    </div>

    {{-- Listing Table Container Block --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <div class="flex items-center justify-between pb-4 mb-4 border-b border-gray-200">
            <h2 class="text-sm font-bold text-gray-700 uppercase tracking-widest">Daftar Tempat Wisata</h2>
            <span class="bg-gray-100 text-gray-600 text-xs font-semibold px-3 py-1 rounded-full">{{ count($properties) }} Destinasi</span>
        </div>

        @if(count($properties) > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-gray-500">
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Destinasi</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Alamat & Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Status Operasional</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Harga Tiket</th>
                        <th class="px-6 py-3 text-right text-xs font-bold uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($properties as $item)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        {{-- Thumbnail + Name --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 rounded-xl overflow-hidden border border-gray-200 flex-shrink-0 bg-gray-100">
                                    <img src="{{ \App\Support\MediaUrl::destination($item->foto_utama, $item->nama_tempat, $item->kategori) }}"
                                         alt="{{ $item->nama_tempat }}"
                                         class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <p class="font-bold text-gray-800 leading-snug">{{ $item->nama_tempat }}</p>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="bg-[#076F82]/10 text-[#076F82] text-[10px] font-semibold px-2 py-0.5 rounded">
                                            {{ $item->kategori }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </td>

                        {{-- Short Address --}}
                        <td class="px-6 py-4">
                            <p class="text-gray-600 font-medium text-xs max-w-xs truncate" title="{{ $item->alamat_lengkap }}">
                                {{ $item->alamat_lengkap ?? '-' }}
                            </p>
                            <p class="text-gray-400 text-[11px] mt-0.5">{{ $item->lokasi_kota }}</p>
                        </td>

                        {{-- Operational Status --}}
                        <td class="px-6 py-4">
                            @if($item->status == 'approved' || $item->status == 'Aktif')
                                <div class="flex flex-col gap-1">
                                    <span class="inline-flex items-center w-max bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
                                        Buka (Aktif)
                                    </span>
                                    @if($item->waktu_buka && $item->waktu_tutup)
                                        <span class="text-gray-400 text-[10px] font-medium pl-1">
                                            {{ \Carbon\Carbon::createFromFormat('H:i:s', $item->waktu_buka)->format('H:i') }} - {{ \Carbon\Carbon::createFromFormat('H:i:s', $item->waktu_tutup)->format('H:i') }}
                                        </span>
                                    @endif
                                </div>
                            @elseif($item->status == 'pending')
                                <span class="inline-flex items-center bg-amber-50 border border-amber-200 text-amber-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></span>
                                    Menunggu Persetujuan
                                </span>
                            @else
                                <span class="inline-flex items-center bg-red-50 border border-red-200 text-red-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500 mr-1.5"></span>
                                    Tutup / Ditolak
                                </span>
                            @endif
                        </td>

                        {{-- Price --}}
                        <td class="px-6 py-4">
                            <span class="font-bold text-gray-800 text-sm">Rp {{ number_format($item->harga_tiket_mulai, 0, ',', '.') }}</span>
                        </td>

                        {{-- Actions --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('properties.ptw.tickets', $item->id) }}"
                                   class="inline-flex items-center gap-1.5 border border-gray-300 text-gray-600 hover:bg-gray-100 text-xs font-semibold px-3 py-2 rounded-lg transition-colors"
                                   title="Kelola Tiket">
                                    <i class="fas fa-ticket-alt"></i> Tiket
                                </a>
                                <a href="{{ route('ptw.wisata.edit', $item->id) }}"
                                   class="inline-flex items-center gap-1.5 border border-[#076F82] text-[#076F82] hover:bg-[#076F82] hover:text-white text-xs font-semibold px-3 py-2 rounded-lg transition-colors"
                                   title="Edit Konten">
                                    <i class="fas fa-edit"></i> Edit Konten
                                </a>
                                <form action="{{ route('ptw.wisata.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus destinasi ini secara permanen?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1.5 border border-red-500 text-red-500 hover:bg-red-500 hover:text-white text-xs font-semibold px-3 py-2 rounded-lg transition-colors"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        {{-- Empty State --}}
        <div class="py-20 text-center">
            <div class="w-20 h-20 bg-gray-50 border border-gray-200 rounded-full flex items-center justify-center mx-auto mb-5">
                <i class="fas fa-map-marker-alt text-3xl text-gray-300"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-700 mb-2">Belum Ada Tempat Wisata</h3>
            <p class="text-gray-400 text-sm max-w-sm mx-auto mb-6">Anda belum mendaftarkan tempat wisata. Mulai tambahkan destinasi pertama Anda sekarang.</p>
            <a href="{{ route('ptw.wisata.create') }}" class="inline-flex items-center gap-2 bg-[#076F82] hover:bg-[#065A6A] text-white font-bold px-5 py-2.5 rounded-xl transition-colors text-sm">
                <i class="fas fa-plus"></i> Tambah Tempat Wisata
            </a>
        </div>
        @endif
    </div>

</div>
@endsection
