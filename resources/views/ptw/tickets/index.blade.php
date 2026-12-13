@extends('layouts.ptw')

@section('title', 'Kelola Tiket - Wanderlust Partner')

@section('suppress_global_alerts', true)

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
    body, html, input, select, textarea, button { font-family: 'Inter', sans-serif !important; }
</style>

<div class="p-8 space-y-6">

    {{-- Flash Message (single local banner; global layout alert suppressed above) --}}
    @if(session('success'))
        <div class="w-full bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl flex items-center shadow-sm mb-6">
            <svg class="w-5 h-5 mr-2 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Page Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('properties.ptw') }}" class="w-10 h-10 rounded-xl bg-white border border-gray-200 flex items-center justify-center text-gray-500 hover:text-[#076F82] hover:border-[#076F82] transition-colors">
                <i class="fas fa-arrow-left text-sm"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Kelola Tiket</h1>
                <p class="text-gray-500 text-sm mt-0.5">Paket tiket untuk destinasi <span class="text-[#076F82] font-semibold">{{ $property->nama_tempat }}</span></p>
            </div>
        </div>
        <a href="{{ route('tickets.ptw.create', $property->id) }}" class="inline-flex items-center gap-2 bg-[#076F82] hover:bg-[#065A6A] text-white font-bold px-5 py-2.5 rounded-xl transition-colors text-sm">
            <i class="fas fa-plus"></i>
            Tambah Tiket Baru
        </a>
    </div>

    {{-- Search Bar --}}
    <form action="{{ route('properties.ptw.tickets', $property->id) }}" method="GET" class="relative max-w-sm">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Cari nama tiket..."
               class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:outline-none focus:border-[#076F82] focus:ring-0 transition-colors">
        <div class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">
            <i class="fas fa-search"></i>
        </div>
        @if(request('search'))
            <a href="{{ route('properties.ptw.tickets', $property->id) }}" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-red-500 transition-colors">
                <i class="fas fa-times-circle text-sm"></i>
            </a>
        @endif
    </form>

    {{-- Ticket Table --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <div class="flex items-center justify-between pb-4 mb-4 border-b border-gray-200">
            <h2 class="text-sm font-bold text-gray-700 uppercase tracking-widest">Daftar Paket Tiket</h2>
            <span class="bg-gray-100 text-gray-600 text-xs font-semibold px-3 py-1 rounded-full">{{ count($tickets) }} Tiket</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-gray-500">
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Paket Tiket</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Harga</th>
                        <th class="px-6 py-3 text-center text-xs font-bold uppercase tracking-wider">Kuota</th>
                        <th class="px-6 py-3 text-center text-xs font-bold uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-bold uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($tickets as $ticket)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        {{-- Ticket Info --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 rounded-xl overflow-hidden border border-gray-200 flex-shrink-0 bg-gray-100">
                                    <img src="{{ $ticket->foto_tiket ? asset('storage/'.$ticket->foto_tiket) : asset('images/placeholder.jpg') }}"
                                         class="w-full h-full object-cover"
                                         alt="{{ $ticket->nama_tiket }}">
                                </div>
                                <div>
                                    <p class="font-bold text-gray-800 leading-snug">{{ $ticket->nama_tiket }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5 truncate max-w-xs">{{ Str::limit($ticket->deskripsi, 50) }}</p>
                                </div>
                            </div>
                        </td>

                        {{-- Category --}}
                        <td class="px-6 py-4">
                            @php
                                $badgeColor = match($ticket->kategori) {
                                    'Dewasa'            => 'bg-[#076F82]/10 text-[#076F82] border-[#076F82]/20',
                                    'Anak-anak'         => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                    'Turis Mancanegara' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    default             => 'bg-gray-100 text-gray-600 border-gray-200',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold border {{ $badgeColor }}">
                                {{ $ticket->kategori ?? '-' }}
                            </span>
                        </td>

                        {{-- Price --}}
                        <td class="px-6 py-4">
                            <div>
                                <p class="font-bold text-gray-800 text-sm">Rp {{ number_format($ticket->harga, 0, ',', '.') }}</p>
                                @if($ticket->harga_weekend)
                                    <p class="text-xs text-amber-600 font-medium mt-0.5">
                                        <i class="fas fa-sun text-[10px]"></i>
                                        Weekend: Rp {{ number_format($ticket->harga_weekend, 0, ',', '.') }}
                                    </p>
                                @endif
                            </div>
                        </td>

                        {{-- Quota --}}
                        <td class="px-6 py-4 text-center">
                            @if($ticket->jumlah > 0)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                    {{ number_format($ticket->jumlah, 0, ',', '.') }} Qty
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-red-50 text-red-700 border border-red-200 rounded-lg text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                                    Habis
                                </span>
                            @endif
                        </td>

                        {{-- Status --}}
                        <td class="px-6 py-4 text-center">
                            @php $isActive = $ticket->status_aktif ?? $ticket->is_active; @endphp
                            @if($isActive)
                                <span class="inline-flex items-center gap-1.5 bg-emerald-50 border border-emerald-200 text-emerald-700 px-2.5 py-1 rounded-lg text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 bg-gray-100 border border-gray-300 text-gray-500 px-2.5 py-1 rounded-lg text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span>
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('tickets.ptw.edit', $ticket->id) }}"
                                   class="inline-flex items-center gap-1.5 border border-[#076F82] text-[#076F82] hover:bg-[#076F82] hover:text-white text-xs font-semibold px-3 py-2 rounded-lg transition-colors"
                                   title="Edit Tiket">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('tickets.ptw.destroy', $ticket->id) }}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Hapus paket tiket ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1.5 border border-red-500 text-red-500 hover:bg-red-500 hover:text-white text-xs font-semibold px-3 py-2 rounded-lg transition-colors"
                                            title="Hapus Tiket">
                                        <i class="fas fa-trash-alt"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-20 px-6">
                            <div class="flex flex-col items-center justify-center max-w-sm mx-auto">
                                <div class="w-20 h-20 bg-gray-50 border border-gray-200 rounded-full flex items-center justify-center text-gray-300 text-3xl mb-5">
                                    <i class="fas fa-ticket-alt"></i>
                                </div>
                                <h3 class="text-lg font-bold text-gray-700 mb-2">Belum Ada Paket Tiket</h3>
                                <p class="text-sm text-gray-400 mb-6 leading-relaxed">Anda belum membuat paket tiket untuk destinasi ini. Mulai dengan menambahkan tiket pertama.</p>
                                <a href="{{ route('tickets.ptw.create', $property->id) }}" class="inline-flex items-center gap-2 bg-[#076F82] hover:bg-[#065A6A] text-white font-bold px-5 py-2.5 rounded-xl transition-colors text-sm">
                                    <i class="fas fa-plus"></i> Tambah Tiket Pertama
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
