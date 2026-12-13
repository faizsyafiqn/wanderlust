<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Destinasi: {{ $wisata->nama_tempat }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', Arial, sans-serif;
            font-size: 12px;
            color: #1f2937;
            background: #fff;
            line-height: 1.6;
        }

        /* ===== HEADER ===== */
        .pdf-header {
            background: linear-gradient(135deg, #076F82 0%, #05515e 100%);
            color: white;
            padding: 28px 36px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .pdf-header-brand {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        .pdf-header-sub {
            font-size: 10px;
            opacity: 0.7;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            margin-top: 2px;
        }
        .pdf-header-meta {
            text-align: right;
            font-size: 10px;
            opacity: 0.7;
        }

        /* ===== MAIN PHOTO ===== */
        .photo-container {
            width: 100%;
            height: 260px;
            overflow: hidden;
            position: relative;
        }
        .photo-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .photo-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 20px 36px;
            background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 100%);
            color: white;
        }
        .photo-overlay h1 {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 4px;
            line-height: 1.2;
        }
        .photo-overlay .location {
            font-size: 12px;
            opacity: 0.85;
            font-weight: 500;
        }
        .category-badge {
            display: inline-block;
            background: rgba(255,255,255,0.25);
            border: 1px solid rgba(255,255,255,0.4);
            color: white;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        /* ===== BODY CONTENT ===== */
        .content-body {
            padding: 32px 36px;
        }

        .section {
            margin-bottom: 28px;
        }

        .section-title {
            font-size: 14px;
            font-weight: 800;
            color: #076F82;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e5f6f8;
        }

        .description-text {
            color: #4b5563;
            font-size: 11.5px;
            line-height: 1.85;
        }

        /* ===== INFO GRID ===== */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .info-card {
            background: #f9fafb;
            border: 1px solid #f3f4f6;
            border-radius: 10px;
            padding: 12px 14px;
        }
        .info-card-label {
            font-size: 9px;
            font-weight: 800;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            margin-bottom: 4px;
        }
        .info-card-value {
            font-size: 11.5px;
            font-weight: 600;
            color: #1f2937;
        }

        /* ===== TICKETS TABLE ===== */
        .ticket-table {
            width: 100%;
            border-collapse: collapse;
        }
        .ticket-table th {
            background: #f0faf9;
            color: #076F82;
            font-size: 9px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            padding: 10px 14px;
            text-align: left;
            border-bottom: 2px solid #e5f6f8;
        }
        .ticket-table td {
            padding: 10px 14px;
            font-size: 11px;
            color: #374151;
            border-bottom: 1px solid #f3f4f6;
            font-weight: 500;
        }
        .ticket-table tr:last-child td {
            border-bottom: none;
        }
        .ticket-table tbody tr:nth-child(even) td {
            background: #fafafa;
        }
        .price-cell {
            font-weight: 800;
            color: #076F82;
        }
        .stock-badge {
            display: inline-block;
            background: #dcfce7;
            color: #15803d;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 700;
        }
        .stock-empty {
            background: #fee2e2;
            color: #dc2626;
        }

        /* ===== RATING BAR ===== */
        .rating-display {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #fffbeb;
            border: 1px solid #fef3c7;
            border-radius: 10px;
            padding: 12px 16px;
        }
        .rating-number {
            font-size: 28px;
            font-weight: 800;
            color: #d97706;
        }
        .rating-stars {
            color: #f59e0b;
            font-size: 14px;
            letter-spacing: 2px;
        }
        .rating-label {
            font-size: 10px;
            color: #9ca3af;
            font-weight: 600;
        }

        /* ===== FOOTER ===== */
        .pdf-footer {
            margin-top: 32px;
            padding: 18px 36px;
            background: #f9fafb;
            border-top: 2px solid #e5f6f8;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .pdf-footer-brand {
            font-size: 13px;
            font-weight: 800;
            color: #076F82;
        }
        .pdf-footer-note {
            font-size: 9px;
            color: #9ca3af;
            font-weight: 500;
        }

        /* ===== DIVIDER ===== */
        .divider {
            border: none;
            border-top: 1px solid #f3f4f6;
            margin: 24px 0;
        }

        /* ===== WATERMARK-STYLE PROMO ===== */
        .official-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f0faf9;
            border: 1px solid #b2e0e6;
            color: #076F82;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 9px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="pdf-header">
        <div>
            <div class="pdf-header-brand">🌍 Wanderlust</div>
            <div class="pdf-header-sub">Dokumen Informasi Destinasi Wisata</div>
        </div>
        <div class="pdf-header-meta">
            <div>Dicetak pada: {{ now()->format('d F Y, H:i') }} WIB</div>
            <div style="margin-top:4px;">wanderlust.id &bull; Destinasi #{{ $wisata->id }}</div>
        </div>
    </div>

    <!-- MAIN PHOTO + TITLE OVERLAY -->
    @php
        $pdfPhotoSrc = \App\Support\MediaUrl::dataUri($wisata->foto_utama, ['images/attractions', 'images/Images', 'images/wisata', 'images/Properties']);
    @endphp
    @if($pdfPhotoSrc)
    <div class="photo-container">
        <img src="{{ $pdfPhotoSrc }}" alt="{{ $wisata->nama_tempat }}">
        <div class="photo-overlay">
            <div class="category-badge">{{ $wisata->kategori }}</div>
            <h1>{{ $wisata->nama_tempat }}</h1>
            <p class="location">📍 {{ $wisata->lokasi_kota }}@if($wisata->lokasi_provinsi), {{ $wisata->lokasi_provinsi }}@endif</p>
        </div>
    </div>
    @else
    <div style="background: linear-gradient(135deg, #076F82, #0a8ca3); height: 120px; display: flex; align-items: center; padding: 0 36px;">
        <div>
            <div class="category-badge">{{ $wisata->kategori }}</div>
            <h1 style="font-size: 26px; font-weight: 800; color: white; margin-bottom: 4px;">{{ $wisata->nama_tempat }}</h1>
            <p style="color: rgba(255,255,255,0.8); font-size: 12px;">📍 {{ $wisata->lokasi_kota }}@if($wisata->lokasi_provinsi), {{ $wisata->lokasi_provinsi }}@endif</p>
        </div>
    </div>
    @endif

    <!-- BODY CONTENT -->
    <div class="content-body">

        <div class="official-badge">✅ Dokumen Resmi Wanderlust</div>

        <!-- Rating -->
        <div class="rating-display" style="margin-bottom: 24px;">
            <div class="rating-number">{{ number_format($wisata->rating_rata_rata, 1) }}</div>
            <div>
                <div class="rating-stars">
                    @for($i = 1; $i <= 5; $i++){{ $i <= round($wisata->rating_rata_rata) ? '★' : '☆' }}@endfor
                </div>
                <div class="rating-label">Rating Rata-rata Wisatawan</div>
            </div>
            <div style="margin-left: auto; text-align: right;">
                <div style="font-size: 18px; font-weight: 800; color: #076F82;">Rp {{ number_format($wisata->harga_tiket_mulai, 0, ',', '.') }}</div>
                <div class="rating-label">Harga tiket mulai dari</div>
            </div>
        </div>

        <!-- About Section -->
        <div class="section">
            <div class="section-title">Tentang Destinasi</div>
            <p class="description-text">
                {{ $wisata->deskripsi ?: 'Tidak ada deskripsi tersedia untuk destinasi ini. Destinasi ini merupakan salah satu tempat wisata unggulan yang menawarkan pengalaman tak terlupakan bagi setiap pengunjung.' }}
            </p>
        </div>

        <hr class="divider">

        <!-- Practical Info -->
        <div class="section">
            <div class="section-title">Informasi Praktis</div>
            <div class="info-grid">
                <div class="info-card">
                    <div class="info-card-label">🕐 Jam Operasional</div>
                    <div class="info-card-value">08:00 – 17:00 WIB (Setiap Hari)</div>
                </div>
                <div class="info-card">
                    <div class="info-card-label">📍 Alamat Lengkap</div>
                    <div class="info-card-value">{{ $wisata->alamat_lengkap ?? ($wisata->lokasi_kota . ', ' . ($wisata->lokasi_provinsi ?? 'Indonesia')) }}</div>
                </div>
                <div class="info-card">
                    <div class="info-card-label">🏷️ Kategori Wisata</div>
                    <div class="info-card-value">{{ $wisata->kategori }}</div>
                </div>
                <div class="info-card">
                    <div class="info-card-label">📞 Kontak</div>
                    <div class="info-card-value">Hubungi via Wanderlust App</div>
                </div>
            </div>
        </div>

        <hr class="divider">

        <!-- Ticket Options -->
        <div class="section">
            <div class="section-title">Pilihan Tiket Tersedia</div>
            @if($wisata->tikets && $wisata->tikets->count() > 0)
            <table class="ticket-table">
                <thead>
                    <tr>
                        <th>Nama Tiket</th>
                        <th>Deskripsi</th>
                        <th>Harga per Orang</th>
                        <th>Ketersediaan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($wisata->tikets as $tiket)
                    <tr>
                        <td style="font-weight: 700;">{{ $tiket->nama_tiket }}</td>
                        <td>{{ Str::limit($tiket->deskripsi, 60) ?: '-' }}</td>
                        <td class="price-cell">Rp {{ number_format($tiket->harga, 0, ',', '.') }}</td>
                        <td>
                            @if($tiket->jumlah > 0)
                                <span class="stock-badge">{{ $tiket->jumlah }} Tersisa</span>
                            @else
                                <span class="stock-badge stock-empty">Habis</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <p style="color: #9ca3af; font-style: italic; font-size: 11px; padding: 16px; background: #f9fafb; border-radius: 8px; text-align: center;">
                Belum ada tiket tersedia untuk destinasi ini. Kunjungi Wanderlust untuk informasi terkini.
            </p>
            @endif
        </div>

        <!-- CTA Note -->
        <div style="background: linear-gradient(135deg, #f0faf9, #e8f8f5); border: 1px solid #b2e0e6; border-radius: 12px; padding: 16px 20px; margin-top: 8px;">
            <p style="font-weight: 800; color: #076F82; font-size: 11px; margin-bottom: 4px;">🎟️ Cara Pesan Tiket</p>
            <p style="color: #4b5563; font-size: 10.5px; line-height: 1.7;">
                Kunjungi <strong>wanderlust.id</strong> dan login ke akun Anda, lalu pilih destinasi ini dan klik "Pesan Tiket Sekarang". Pembayaran aman, konfirmasi instan, dan e-ticket langsung dikirim ke akun Anda.
            </p>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="pdf-footer">
        <div>
            <div class="pdf-footer-brand">🌍 Wanderlust</div>
            <div class="pdf-footer-note">Temukan & Pesan Destinasi Wisata Terbaik Indonesia</div>
        </div>
        <div class="pdf-footer-note" style="text-align: right;">
            Dokumen ini digenerate otomatis oleh sistem Wanderlust.<br>
            &copy; {{ date('Y') }} Wanderlust Project. All rights reserved.
        </div>
    </div>

</body>
</html>
