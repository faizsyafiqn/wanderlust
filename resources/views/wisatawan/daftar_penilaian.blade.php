@extends('layouts.wisatawan')

@section('title', 'Ulasan Saya - Wanderlust')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
    /* ── Global font override for this page ── */
    body, body * { font-family: 'Inter', sans-serif !important; }
    body *:not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not([class*="fa-"]) {
        font-family: 'Inter', sans-serif !important;
    }
    /* ── FontAwesome Restore Block ── */
    .fa, .fas, .far, .fab, .fa-solid, .fa-regular, [class*="fa-"], [class*="fa-"]::before {
        font-family: "Font Awesome 6 Free", "Font Awesome 5 Free", "FontAwesome" !important;
        font-weight: 900 !important;
    }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    {{-- Header --}}
    <div class="mb-8 border-b border-gray-200 pb-4">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Ulasan Saya</h1>
        <p class="text-sm font-medium text-gray-500 mt-2">Daftar ulasan yang pernah Anda berikan untuk berbagai destinasi wisata.</p>
    </div>

    {{-- Reviews List --}}
    @if($penilaians->isEmpty())
        <div class="bg-white border border-gray-200 rounded-xl text-center py-16 px-6">
            <div class="w-16 h-16 bg-gray-50 border border-gray-200 rounded-xl flex items-center justify-center text-xl text-gray-400 mx-auto mb-6">
                <i class="fas fa-comment-slash"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Belum ada ulasan</h3>
            <p class="text-sm text-gray-500 mb-6 max-w-sm mx-auto">Anda belum memberikan ulasan apapun. Bagikan pengalaman Anda setelah berkunjung!</p>
            <a href="{{ route('transaksi.riwayat') }}" class="inline-block px-6 py-3 rounded-xl font-bold text-white bg-[#076F82] hover:bg-[#05515e] transition-colors text-sm border border-transparent">
                Lihat Riwayat Transaksi
            </a>
        </div>
    @else
        <div class="space-y-6">
            @foreach($penilaians->sortByDesc('created_at') as $ulasan)
                <div class="bg-white border border-gray-200 rounded-xl p-6 flex flex-col md:flex-row gap-6">
                    {{-- Destination Info --}}
                    <div class="md:w-1/3 border-b md:border-b-0 md:border-r border-gray-100 pb-4 md:pb-0 md:pr-6 flex flex-col justify-center">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Destinasi</p>
                        <a href="{{ route('wisatawan.detail', $ulasan->tempat_wisata_id) }}" class="text-lg font-extrabold text-[#076F82] hover:underline mb-2 line-clamp-2">
                            {{ $ulasan->tempatWisata->nama_tempat ?? 'Destinasi Tidak Diketahui' }}
                        </a>
                        <p class="text-xs text-gray-500 mb-3">
                            <i class="fas fa-calendar-alt mr-1"></i> {{ $ulasan->created_at->translatedFormat('d M Y') }}
                        </p>
                        
                        <div class="flex items-center gap-2 mt-2">
                            <a href="{{ route('ulasan.create', $ulasan->tempat_wisata_id) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#076F82] border border-[#076F82] rounded-xl px-3 py-1.5 w-max hover:bg-[#076F82]/5 transition-colors">
                                <i class="fas fa-edit"></i> Edit Ulasan
                            </a>
                            <form action="{{ route('ulasan.destroy', $ulasan->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ulasan ini? Tindakan ini juga akan menghapus foto penunjang Anda.');" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="border border-red-500 text-red-500 bg-white rounded-xl px-4 py-2 text-xs font-semibold hover:bg-red-50 transition inline-flex items-center">
                                    <i class="fas fa-trash-alt mr-1"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Review Content --}}
                    <div class="md:w-2/3">
                        <div class="flex items-center gap-1 mb-3">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $ulasan->rating)
                                    <i class="fas fa-star text-[#F59E0B] text-sm"></i>
                                @else
                                    <i class="fas fa-star text-gray-300 text-sm"></i>
                                @endif
                            @endfor
                        </div>

                        @if($ulasan->komentar)
                            <p class="text-sm text-gray-700 leading-relaxed mb-4">
                                {{ $ulasan->komentar }}
                            </p>
                        @else
                            <p class="text-sm text-gray-400 italic mb-4">
                                Tidak ada komentar teks yang disertakan.
                            </p>
                        @endif

                        @php
                            $ulasanFotoUrl = \App\Support\MediaUrl::review($ulasan->foto);
                        @endphp
                        @if($ulasanFotoUrl)
                            <div class="mt-2">
                                <img src="{{ $ulasanFotoUrl }}" alt="Foto Ulasan" class="h-24 w-auto rounded-lg border border-gray-200 object-cover">
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
