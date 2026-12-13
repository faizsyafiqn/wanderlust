@extends('layouts.wisatawan')

@section('title', 'Beri Ulasan - ' . $wisata->nama_tempat)

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
    body, body * { font-family: 'Inter', sans-serif !important; }
    body *:not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not([class*="fa-"]) {
        font-family: 'Inter', sans-serif !important;
    }
    .fa, .fas, .far, .fab, .fa-solid, .fa-regular, [class*="fa-"], [class*="fa-"]::before {
        font-family: "Font Awesome 6 Free", "Font Awesome 5 Free", "FontAwesome" !important;
        font-weight: 900 !important;
    }

    .star-rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 6px;
    }
    .star-rating input {
        display: none;
    }
    .star-rating label {
        font-size: 32px;
        color: #d1d5db;
        cursor: pointer;
        transition: color 0.15s ease, transform 0.15s ease;
    }
    .star-rating label:hover,
    .star-rating label:hover ~ label,
    .star-rating input:checked ~ label {
        color: #F59E0B;
    }
    .star-rating label:hover {
        transform: scale(1.15);
    }
</style>
@endpush

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-xs text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="text-[#076F82] font-semibold hover:underline">Home</a>
        <i class="fas fa-chevron-right text-[8px] text-gray-400"></i>
        <a href="{{ route('wisatawan.detail', $wisata->id) }}" class="text-[#076F82] font-semibold hover:underline">{{ $wisata->nama_tempat }}</a>
        <i class="fas fa-chevron-right text-[8px] text-gray-400"></i>
        <span class="text-gray-400">Beri Ulasan</span>
    </div>

    {{-- Card --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

        {{-- Header --}}
        <div class="bg-[#076F82] px-6 py-5">
            <h1 class="text-xl font-extrabold text-white tracking-tight">Beri Ulasan</h1>
            <p class="text-white/70 text-sm font-medium mt-1">{{ $wisata->nama_tempat }}</p>
        </div>

        {{-- Form Body --}}
        <form action="{{ route('ulasan.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            <input type="hidden" name="tempat_wisata_id" value="{{ $wisata->id }}">

            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-3 text-sm flex items-start gap-2">
                    <i class="fas fa-exclamation-circle mt-0.5"></i>
                    <div>
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Existing Review Notice --}}
            @if(isset($existingReview) && $existingReview)
                <div class="bg-amber-50 border border-amber-200 text-amber-700 rounded-xl p-3 text-sm flex items-center gap-2">
                    <i class="fas fa-info-circle"></i>
                    Anda sudah pernah memberikan ulasan untuk destinasi ini. Mengisi ulang akan memperbarui ulasan sebelumnya.
                </div>
            @endif

            {{-- Rating Stars --}}
            <div>
                <label class="block text-sm font-bold text-gray-900 mb-3">Rating <span class="text-red-500">*</span></label>
                <div class="star-rating">
                    @for($i = 5; $i >= 1; $i--)
                        <input type="radio" name="rating" id="star{{ $i }}" value="{{ $i }}"
                            {{ (isset($existingReview) && $existingReview && $existingReview->rating == $i) ? 'checked' : '' }}
                            {{ old('rating') == $i ? 'checked' : '' }}>
                        <label for="star{{ $i }}" title="{{ $i }} bintang">
                            <i class="fas fa-star"></i>
                        </label>
                    @endfor
                </div>
                <p class="text-xs text-gray-400 mt-2 font-normal">Klik bintang untuk memberi penilaian (1-5)</p>
            </div>

            {{-- Comment --}}
            <div>
                <label for="komentar" class="block text-sm font-bold text-gray-900 mb-2">Komentar</label>
                <textarea name="komentar" id="komentar" rows="5"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-800 focus:outline-none focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] transition resize-none"
                    placeholder="Ceritakan pengalaman Anda mengunjungi destinasi ini..."
                >{{ old('komentar', isset($existingReview) && $existingReview ? $existingReview->komentar : '') }}</textarea>
            </div>

            {{-- Photo Upload --}}
            <div>
                <label for="foto" class="block text-sm font-bold text-gray-900 mb-2">Unggah Foto</label>
                <div class="relative">
                    <input type="file" name="foto" id="foto" accept="image/*"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#076F82]/10 file:text-[#076F82] hover:file:bg-[#076F82]/20 transition cursor-pointer">
                </div>
                <p class="text-xs text-gray-400 mt-1.5 font-normal">Format: JPG, PNG (Maks. 10MB)</p>

                @php
                    $existingReviewFotoUrl = (isset($existingReview) && $existingReview)
                        ? \App\Support\MediaUrl::review($existingReview->foto)
                        : null;
                @endphp
                @if($existingReviewFotoUrl)
                    <div class="mt-3">
                        <p class="text-xs text-gray-500 font-semibold mb-1">Foto sebelumnya:</p>
                        <img src="{{ $existingReviewFotoUrl }}" alt="Foto ulasan" class="w-24 h-24 object-cover rounded-lg border border-gray-200">
                    </div>
                @endif
            </div>

            {{-- Buttons --}}
            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                    class="px-6 py-3 bg-[#076F82] text-white font-bold text-sm rounded-xl hover:bg-[#05515e] transition-colors flex items-center gap-2">
                    <i class="fas fa-paper-plane text-xs"></i>
                    {{ (isset($existingReview) && $existingReview) ? 'Perbarui Ulasan' : 'Kirim Ulasan' }}
                </button>
                <a href="{{ route('wisatawan.detail', $wisata->id) }}"
                    class="px-6 py-3 border border-gray-200 text-gray-600 font-bold text-sm rounded-xl hover:bg-gray-50 transition-colors">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>
@endsection
