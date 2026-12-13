@extends('layouts.wisatawan')

@section('title', $wisata->nama_tempat . ' - Wanderlust')

@section('suppress_global_alerts', true)

{{-- =====================================================================
     INTER FONT OVERRIDE — applied globally to every text node on this page
     ===================================================================== --}}
@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400&display=swap" rel="stylesheet">
<style>
    /* ── Global font override for this page ── */
    /* IMPORTANT: Exclude FontAwesome icon elements from the font override */
    body,
    body *:not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands):not([class*="fa-"]),
    .detail-page,
    .detail-page *:not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands):not([class*="fa-"]) {
        font-family: 'Inter', sans-serif !important;
    }

    /* ── Gallery grid ── */
    .gallery-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        grid-template-rows: 220px 220px;
        gap: 4px;
        border-radius: 12px;
        overflow: hidden;
    }
    .gallery-main {
        grid-row: 1 / 3;
    }
    .gallery-main img,
    .gallery-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.4s ease;
    }
    .gallery-thumb {
        overflow: hidden;
        position: relative;
    }
    .gallery-thumb:hover img {
        transform: scale(1.04);
    }

    /* ── Section card ── */
    .detail-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 24px;
    }
    .section-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #076F82;
        margin-bottom: 6px;
    }
    .section-title {
        font-size: 17px;
        font-weight: 800;
        color: #111827;
        margin-bottom: 16px;
    }

    /* ── Info row with icon ── */
    .info-row {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 16px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background: #f9fafb;
    }
    .info-row .icon-wrap {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: #076F82;
        font-size: 14px;
    }
    .info-row .info-label {
        font-size: 11px;
        font-weight: 700;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 2px;
    }
    .info-row .info-value {
        font-size: 13px;
        font-weight: 500;
        color: #111827;
        line-height: 1.5;
    }

    /* ── Facility pills ── */
    .facility-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border: 1px solid #d1d5db;
        border-radius: 99px;
        font-size: 12px;
        font-weight: 600;
        color: #374151;
        background: #ffffff;
    }
    .facility-pill i {
        font-size: 11px;
        color: #076F82;
    }

    /* ── PDF button ── */
    .btn-pdf {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border: 1px solid #076F82;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        color: #ffffff;
        background: #076F82;
        text-decoration: none;
        transition: background 0.2s, border-color 0.2s;
    }
    .btn-pdf:hover {
        background: #05515e;
        color: #ffffff;
        border-color: #05515e;
    }

    /* ── Review card ── */
    .review-item {
        padding: 14px 0;
        border-bottom: 1px solid #f3f4f6;
    }
    .review-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .review-name {
        font-size: 13px;
        font-weight: 700;
        color: #111827;
    }
    .review-stars i {
        font-size: 11px;
        color: #f59e0b;
    }
    .review-text {
        font-size: 13px;
        font-weight: 400;
        color: #6b7280;
        margin-top: 4px;
        line-height: 1.6;
    }

    /* ── Ticket card ── */
    .ticket-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        overflow: hidden;
    }
    .ticket-card-header {
        background: #076F82;
        color: #ffffff;
        padding: 18px 24px;
    }
    .ticket-card-header .price-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: rgba(255,255,255,0.75);
        margin-bottom: 4px;
    }
    .ticket-card-header .price-value {
        font-size: 26px;
        font-weight: 900;
        color: #ffffff;
        line-height: 1;
    }
    .ticket-card-header .price-sub {
        font-size: 12px;
        font-weight: 400;
        color: rgba(255,255,255,0.65);
        margin-top: 3px;
    }
    .ticket-card-body {
        padding: 0 24px;
    }
    .ticket-card-title {
        font-size: 13px;
        font-weight: 800;
        color: #111827;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        padding: 16px 0 10px;
        border-bottom: 1px solid #f3f4f6;
    }
    .ticket-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 0;
        border-bottom: 1px solid #f3f4f6;
        gap: 12px;
    }
    .ticket-row:last-of-type {
        border-bottom: none;
    }
    .ticket-row .t-name {
        font-size: 13px;
        font-weight: 700;
        color: #111827;
    }
    .ticket-row .t-stock {
        font-size: 11px;
        font-weight: 500;
        color: #9ca3af;
        margin-top: 2px;
    }
    .ticket-row .t-price {
        font-size: 15px;
        font-weight: 900;
        color: #076F82;
        white-space: nowrap;
    }
    .ticket-row .btn-pesan {
        display: inline-block;
        padding: 8px 20px;
        background: #076F82;
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        border-radius: 6px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: background 0.2s;
        white-space: nowrap;
    }
    .ticket-row .btn-pesan:hover {
        background: #05515e;
    }
    .ticket-row .btn-habis {
        display: inline-block;
        padding: 8px 20px;
        background: #f3f4f6;
        color: #9ca3af;
        font-size: 12px;
        font-weight: 700;
        border-radius: 6px;
        cursor: not-allowed;
        white-space: nowrap;
    }

    /* ── Breadcrumb ── */
    .breadcrumb-bar {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        color: #6b7280;
        margin-bottom: 20px;
    }
    .breadcrumb-bar a {
        color: #076F82;
        text-decoration: none;
        font-weight: 600;
    }
    .breadcrumb-bar a:hover {
        text-decoration: underline;
    }

    /* ── Destination heading area ── */
    .dest-heading {
        margin-bottom: 20px;
    }
    .dest-badge {
        display: inline-block;
        padding: 3px 12px;
        background: #f0fafb;
        border: 1px solid #b2e0e8;
        border-radius: 99px;
        font-size: 10px;
        font-weight: 800;
        color: #076F82;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 8px;
    }
    .dest-name {
        font-size: 28px;
        font-weight: 900;
        color: #111827;
        line-height: 1.15;
        margin-bottom: 6px;
    }
    .dest-location {
        font-size: 13px;
        font-weight: 500;
        color: #6b7280;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .dest-location i {
        color: #076F82;
        font-size: 12px;
    }
    .dest-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }
    .action-icon-btn {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6b7280;
        font-size: 14px;
        cursor: pointer;
        transition: color 0.2s, border-color 0.2s, background 0.2s;
        text-decoration: none;
    }
    .action-icon-btn:hover {
        color: #076F82;
        border-color: #076F82;
        background: #f0fafb;
    }

    /* ── Two-column grid ── */
    .two-col-grid {
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 24px;
        align-items: start;
    }
    @media (max-width: 1024px) {
        .two-col-grid {
            grid-template-columns: 1fr;
        }
        .gallery-grid {
            grid-template-columns: 1fr 1fr;
            grid-template-rows: 200px 200px;
        }
        .gallery-main {
            grid-column: 1 / 2;
            grid-row: 1 / 2;
        }
    }
    @media (max-width: 640px) {
        .gallery-grid {
            grid-template-columns: 1fr;
            grid-template-rows: 220px 160px 160px;
        }
        .gallery-main {
            grid-column: 1;
            grid-row: 1;
        }
        .dest-name { font-size: 22px; }
    }

    /* ── Sticky right column ── */
    .sticky-right {
        position: sticky;
        top: 88px;
    }

    /* ── Empty state ── */
    .empty-box {
        text-align: center;
        padding: 32px 16px;
        color: #9ca3af;
    }
    .empty-box i {
        font-size: 28px;
        margin-bottom: 10px;
        display: block;
        color: #d1d5db;
    }
    .empty-box p {
        font-size: 13px;
        font-weight: 500;
    }

    /* ── Rating summary inside review section ── */
    .rating-summary {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f3f4f6;
    }
    .rating-big {
        font-size: 32px;
        font-weight: 900;
        color: #111827;
        line-height: 1;
    }
    .rating-stars-row i {
        font-size: 13px;
        color: #f59e0b;
    }
    .rating-stars-row .dim { color: #e5e7eb; }
    .rating-count {
        font-size: 11px;
        color: #9ca3af;
        font-weight: 500;
        margin-top: 2px;
    }

    /* ── Simpan favorit button ── */
    .btn-favorit {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 700;
        color: #6b7280;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 7px 14px;
        background: #ffffff;
        cursor: pointer;
        text-decoration: none;
        transition: color 0.2s, border-color 0.2s;
    }
    .btn-favorit:hover {
        color: #ef4444;
        border-color: #fca5a5;
    }
</style>
@endpush

@section('content')
@php
    $isBookmarked = false;
    if (Auth::check()) {
        $isBookmarked = \App\Models\Bookmark::where('wisatawan_id', Auth::user()->wisatawan?->id)
                            ->where('tempat_wisata_id', $wisata->id)
                            ->exists();
    }
@endphp
<div class="detail-page">

    {{-- ================================================================
         BREADCRUMB + DESTINATION HEADER
         ================================================================ --}}
    <div class="breadcrumb-bar">
        <a href="{{ route('home') }}"><i class="fas fa-house-chimney"></i> Beranda</a>
        <span>/</span>
        <span>{{ $wisata->nama_tempat }}</span>
    </div>

    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 mb-6">
            <div class="w-full bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl flex items-center shadow-sm">
                <svg class="w-5 h-5 mr-2 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    {{-- Destination name row --}}
    <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:16px; flex-wrap:wrap; margin-bottom:20px;">
        <div class="dest-heading" style="margin-bottom:0;">
            <span class="dest-badge">{{ $wisata->kategori }}</span>
            <h1 class="dest-name">{{ $wisata->nama_tempat }}</h1>
            <p class="dest-location">
                <i class="fas fa-location-dot"></i>
                {{ $wisata->lokasi_kota }}@if($wisata->lokasi_provinsi), {{ $wisata->lokasi_provinsi }}@endif
            </p>
        </div>
        <div class="dest-actions">
            <a href="{{ route('home') }}" class="action-icon-btn" title="Kembali ke Beranda">
                <i class="fas fa-arrow-left"></i>
            </a>
        </div>
    </div>

    {{-- ================================================================
         TASK 2 — TOP GALLERY (no overlapping widgets or cards)
         ================================================================ --}}
    @php
        $mainPhoto = \App\Support\MediaUrl::destination($wisata->foto_utama, $wisata->nama_tempat, $wisata->kategori);
        $fallbackPhoto = \App\Support\MediaUrl::destination(null, $wisata->nama_tempat, $wisata->kategori);
        $extraGallery = ($wisata->fotos ?? collect())
            ->map(fn($foto) => \App\Support\MediaUrl::gallery($foto->foto_wisata ?? $foto->path_foto ?? null))
            ->filter(fn($url) => !empty($url) && $url !== $mainPhoto)
            ->unique()
            ->values();
        $gallery2 = $extraGallery->get(0) ?? $mainPhoto;
        $gallery3 = $extraGallery->get(1) ?? $extraGallery->get(0) ?? $mainPhoto;
    @endphp
    <div class="gallery-grid" style="margin-bottom: 28px;">
        {{-- Main large image --}}
        <div class="gallery-main" style="position: relative;">
            <img src="{{ $mainPhoto }}"
                 alt="{{ $wisata->nama_tempat }}"
                 onerror="this.onerror=null;this.src='{{ $fallbackPhoto }}';">
            
            {{-- Share Button positioned at top-right corner --}}
            <button onclick="shareDestinasi()" class="absolute top-4 right-4 bg-white shadow-md text-gray-800 hover:text-[#076F82] w-10 h-10 flex items-center justify-center rounded-full transition z-10" type="button" title="Bagikan">
                <i class="fas fa-share-alt text-base"></i>
            </button>

            {{-- Heart Icon Button positioned below share button --}}
            <button id="heart-btn" onclick="toggleBookmark({{ $wisata->id }})" class="absolute top-16 right-4 bg-white shadow-md w-10 h-10 flex items-center justify-center rounded-full transition z-10" type="button" title="Favorit">
                @if($isBookmarked)
                    <i class="fas fa-heart text-base text-red-500"></i>
                @else
                    <i class="far fa-heart text-base text-gray-800 hover:text-red-500"></i>
                @endif
            </button>
        </div>
        {{-- Thumb 1 --}}
        <div class="gallery-thumb">
            <img src="{{ $gallery2 }}"
                 alt="Galeri 2 – {{ $wisata->nama_tempat }}"
                 onerror="this.onerror=null;this.src='{{ $fallbackPhoto }}';">
        </div>
        {{-- Thumb 2 --}}
        <div class="gallery-thumb">
            <img src="{{ $gallery3 }}"
                 alt="Galeri 3 – {{ $wisata->nama_tempat }}"
                 onerror="this.onerror=null;this.src='{{ $fallbackPhoto }}';">
        </div>
    </div>

    {{-- ================================================================
         TASK 3 — DESCRIPTION SECTION (below gallery, above bottom cols)
         ================================================================ --}}
    <div class="detail-card" style="margin-bottom: 20px;">
        <p class="section-label"><i class="fas fa-align-left" style="margin-right:5px;"></i>Deskripsi</p>
        <h2 class="section-title">Tentang Destinasi</h2>
        <p style="font-size:14px; font-weight:400; color:#374151; line-height:1.85; max-width:780px;">
            {{ $wisata->deskripsi ?: 'Tidak ada deskripsi tersedia untuk destinasi ini. Destinasi ini merupakan salah satu tempat wisata unggulan yang menawarkan pengalaman tak terlupakan bagi setiap pengunjung.' }}
        </p>
    </div>

    {{-- ================================================================
         TASK 4 — BOTTOM TWO-COLUMN GRID
         Left  → Operational Info + Facilities + PDF + Reviews
         Right → Ticket Options Card
         ================================================================ --}}
    <div class="two-col-grid">

        {{-- ════════════ LEFT COLUMN ════════════ --}}
        <div style="display:flex; flex-direction:column; gap:20px;">

            {{-- ── Informasi Operasional & Lokasi ── --}}
            <div class="detail-card">
                <p class="section-label"><i class="fas fa-circle-info" style="margin-right:5px;"></i>Info</p>
                <h2 class="section-title">Informasi Operasional &amp; Lokasi</h2>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                    {{-- Jam Operasional --}}
                    <div class="info-row">
                        <i class="fas fa-clock text-[#076F82] text-lg mr-2 flex-shrink-0"></i>
                        <div>
                            <p class="info-label">Jam Operasional</p>
                            <p class="info-value">08:00 – 17:00 WIB</p>
                            <p style="font-size:11px; color:#9ca3af; margin-top:2px;">Buka Setiap Hari</p>
                        </div>
                    </div>
                    {{-- Alamat --}}
                    <div class="info-row">
                        <i class="fas fa-map-marker-alt text-[#076F82] text-lg mr-2 flex-shrink-0"></i>
                        <div>
                            <p class="info-label">Alamat Lengkap</p>
                            <p class="info-value">{{ $wisata->alamat_lengkap ?? ($wisata->lokasi_kota . ', ' . ($wisata->lokasi_provinsi ?? 'Indonesia')) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Fasilitas ── --}}
            <div class="detail-card">
                <p class="section-label"><i class="fas fa-star" style="margin-right:5px;"></i>Tersedia</p>
                <h2 class="section-title">Fasilitas</h2>
                <div style="display:flex; flex-wrap:wrap; gap:8px;">
                    <span class="inline-flex items-center gap-1.5 bg-gray-50 border border-gray-200 px-3 py-1.5 rounded-xl text-xs font-semibold text-gray-700"><i class="fas fa-restroom text-[#076F82]"></i> Toilet</span>
                    <span class="inline-flex items-center gap-1.5 bg-gray-50 border border-gray-200 px-3 py-1.5 rounded-xl text-xs font-semibold text-gray-700"><i class="fas fa-parking text-[#076F82]"></i> Area Parkir</span>
                    <span class="inline-flex items-center gap-1.5 bg-gray-50 border border-gray-200 px-3 py-1.5 rounded-xl text-xs font-semibold text-gray-700"><i class="fas fa-utensils text-[#076F82]"></i> Kantin / Foodcourt</span>
                    <span class="inline-flex items-center gap-1.5 bg-gray-50 border border-gray-200 px-3 py-1.5 rounded-xl text-xs font-semibold text-gray-700"><i class="fas fa-mosque text-[#076F82]"></i> Musholla</span>
                </div>
            </div>

            {{-- ── Unduh Dokumen Offline (PDF) ── --}}
            <div class="detail-card">
                <p class="section-label"><i class="fas fa-file-pdf" style="margin-right:5px;"></i>Dokumen</p>
                <h2 class="section-title">Unduh Dokumen Offline</h2>
                <a href="{{ route('wisatawan.detail.pdf', $wisata->id) }}"
                   id="btn-download-pdf"
                   class="bg-[#076F82] text-white px-5 py-2.5 rounded-xl text-xs font-bold hover:bg-[#055969] transition inline-flex items-center gap-2 no-underline">
                    <i class="fas fa-file-pdf text-white text-sm"></i> Unduh Info (PDF)
                </a>
                <p style="font-size:11px; color:#9ca3af; margin-top:10px;">
                    Simpan informasi destinasi ini untuk diakses saat offline.
                </p>
            </div>

            {{-- ── Ulasan Wisatawan (Dynamic) ── --}}
            <div class="detail-card">
                <p class="section-label"><i class="fas fa-comments" style="margin-right:5px;"></i>ULASAN</p>
                <h2 class="section-title">Ulasan Wisatawan</h2>

                @php
                    $ulasanList = $wisata->ulasans ?? collect();
                    $avgRating = $ulasanList->count() > 0 ? round($ulasanList->avg('rating'), 1) : number_format($wisata->rating_rata_rata, 1);
                    $totalReviews = $ulasanList->count();
                @endphp

                {{-- Rating summary --}}
                <div class="rating-summary">
                    <div>
                        <div class="rating-big">{{ $avgRating }}</div>
                        <div class="rating-stars-row" style="margin-top:4px;">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= round($avgRating))
                                    <i class="fas fa-star text-amber-400"></i>
                                @else
                                    <i class="fas fa-star text-gray-300 dim"></i>
                                @endif
                            @endfor
                        </div>
                        <p class="rating-count">dari 5.0 &bull; {{ $totalReviews }} ulasan</p>
                    </div>
                    <div style="flex:1; padding-left:16px; border-left:1px solid #f3f4f6;">
                        <p style="font-size:12px; color:#6b7280; font-weight:400;">
                            Rating rata-rata berdasarkan ulasan pengunjung yang telah mengunjungi destinasi ini.
                        </p>
                    </div>
                </div>

                {{-- Reviews list --}}
                @if($ulasanList->isNotEmpty())
                    <div style="margin-top:20px; display:flex; flex-direction:column; gap:16px;">
                        @foreach($ulasanList->sortByDesc('created_at')->take(10) as $ulasan)
                        <div class="review-item" style="border:1px solid #f3f4f6; border-radius:12px; padding:16px; background:#fafafa;">
                            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <div style="width:36px; height:36px; border-radius:50%; background:#076F82; color:white; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:14px;">
                                        {{ strtoupper(substr($ulasan->wisatawan->user->name ?? 'W', 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="review-name" style="font-weight:700; font-size:13px; color:#1f2937;">{{ $ulasan->wisatawan->user->name ?? 'Wisatawan' }}</span>
                                        <p style="font-size:10px; color:#9ca3af; margin:0;">{{ $ulasan->created_at->translatedFormat('d M Y') }}</p>
                                    </div>
                                </div>
                                <div class="review-stars" style="display:flex; gap:2px;">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $ulasan->rating)
                                            <i class="fas fa-star" style="color:#F59E0B; font-size:12px;"></i>
                                        @else
                                            <i class="fas fa-star" style="color:#d1d5db; font-size:12px;"></i>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                            @if($ulasan->komentar)
                                <p class="review-text" style="font-size:13px; color:#4b5563; line-height:1.6; margin:0 0 8px 0;">{{ $ulasan->komentar }}</p>
                            @endif
                            @php
                                $ulasanFotoUrl = \App\Support\MediaUrl::review($ulasan->foto);
                            @endphp
                            @if($ulasanFotoUrl)
                                <div style="margin-top:8px;">
                                    <img src="{{ $ulasanFotoUrl }}" alt="Foto ulasan" style="width:120px; height:80px; object-fit:cover; border-radius:8px; border:1px solid #e5e7eb;">
                                </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-box">
                        <i class="fas fa-comment-slash"></i>
                        <p>Belum ada ulasan untuk destinasi ini.</p>
                        <p style="font-size:11px; margin-top:4px; color:#d1d5db;">Jadilah yang pertama memberikan ulasan setelah berkunjung!</p>
                    </div>
                @endif
            </div>

        </div>
        {{-- end LEFT COLUMN --}}

        {{-- ════════════ RIGHT COLUMN — Ticket Options Card ════════════ --}}
        <div class="sticky-right">
            <div class="ticket-card">

                {{-- Ticket card header — price summary --}}
                <div class="ticket-card-header">
                    <p class="price-label">Harga Tiket Mulai Dari</p>
                    <p class="price-value">Rp {{ number_format($wisata->harga_tiket_mulai, 0, ',', '.') }}</p>
                    <p class="price-sub">/orang</p>
                </div>

                {{-- Ticket listing --}}
                <div class="ticket-card-body">
                    <p class="ticket-card-title">
                        <i class="fas fa-ticket" style="margin-right:6px; color:#076F82;"></i>Pilih Jenis Tiket
                    </p>

                    @forelse($wisata->tikets as $tiket)
                    <div class="ticket-row">
                        <div style="flex:1; min-width:0;">
                            <p class="t-name">{{ $tiket->nama_tiket }}</p>
                            <p class="t-stock">Sisa Stok: {{ $tiket->jumlah }} tiket</p>
                            <p class="t-price">Rp {{ number_format($tiket->harga, 0, ',', '.') }}</p>
                        </div>
                        @if($tiket->jumlah > 0)
                            <a href="{{ url('/pesan-tiket/' . $tiket->id) }}" class="btn-pesan">Pesan</a>
                        @else
                            <span class="btn-habis">Habis</span>
                        @endif
                    </div>
                    @empty
                    <div class="empty-box" style="padding:24px 0;">
                        <i class="fas fa-ticket-alt"></i>
                        <p>Belum ada tiket tersedia</p>
                        <p style="font-size:11px; margin-top:4px; color:#d1d5db;">Cek kembali nanti untuk ketersediaan tiket.</p>
                    </div>
                    @endforelse
                </div>

                {{-- Bottom "Pesan" anchor CTA (full-width, only if tickets exist) --}}
                @if($wisata->tikets->isNotEmpty() && $wisata->tikets->where('jumlah', '>', 0)->count() > 0)
                <div style="padding: 16px 24px; border-top: 1px solid #e5e7eb;">
                    <a href="{{ url('/pesan-tiket/' . $wisata->tikets->where('jumlah', '>', 0)->first()->id) }}"
                       style="display:block; text-align:center; background:#076F82; color:#ffffff; font-size:14px; font-weight:800; padding:13px; border-radius:8px; text-decoration:none; transition:background 0.2s;"
                       onmouseover="this.style.background='#05515e'"
                       onmouseout="this.style.background='#076F82'">
                        Pesan
                    </a>
                </div>
                @endif

            </div>
        </div>
        {{-- end RIGHT COLUMN --}}

    </div>
    {{-- end two-col-grid --}}

</div>
{{-- end detail-page --}}

@push('scripts')
<script>
    function shareDestinasi() {
        if (navigator.share) {
            navigator.share({
                title: '{{ $wisata->nama_tempat }} — Wanderlust',
                text: 'Lihat destinasi wisata {{ $wisata->nama_tempat }} di Wanderlust!',
                url: window.location.href
            });
        } else {
            navigator.clipboard.writeText(window.location.href).then(() => {
                alert('Link berhasil disalin ke clipboard!');
            });
        }
    }

    function toggleBookmark(id) {
        fetch(`/bookmark/toggle/${id}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => {
            if (response.status === 401) {
                window.location.href = '{{ route("login") }}';
                return;
            }
            return response.json();
        })
        .then(data => {
            if (data && data.success) {
                const btn = document.getElementById('heart-btn');
                if (btn) {
                    const icon = btn.querySelector('i');
                    if (icon) {
                        if (data.action === 'added') {
                            icon.className = 'fas fa-heart text-base text-red-500';
                        } else {
                            icon.className = 'far fa-heart text-base text-gray-800 hover:text-red-500';
                        }
                    }
                }
            }
        })
        .catch(err => console.error(err));
    }
</script>
@endpush
@endsection
