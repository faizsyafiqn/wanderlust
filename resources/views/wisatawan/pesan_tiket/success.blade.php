@extends('layouts.wisatawan')

@section('title', 'Pembayaran Berhasil')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
    /* ── Global Inter font, FA-safe ── */
    body *:not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands):not([class*="fa-"]) {
        font-family: 'Inter', sans-serif !important;
    }

    /* ── Progress stepper ── */
    .step-circle {
        width: 36px; height: 36px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px; font-weight: 800;
        border: 2px solid #e5e7eb;
        background: #ffffff;
        color: #9ca3af;
    }
    .step-circle.done {
        background: #076F82;
        border-color: #076F82;
        color: #ffffff;
    }
    .step-circle.last {
        background: #076F82;
        border-color: #076F82;
        color: #ffffff;
        font-size: 14px;
    }
    .step-line      { width: 64px; height: 2px; background: #e5e7eb; }
    .step-line.done { background: #076F82; }

    /* ── Page wrapper ── */
    .sc-wrap {
        max-width: 560px;
        margin: 0 auto;
        padding: 0 16px;
    }

    /* ── Success card ── */
    .sc-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
    }

    /* ── Top: status block ── */
    .sc-top {
        padding: 40px 36px 32px;
        text-align: center;
        border-bottom: 1px dashed #e5e7eb;
    }

    /* ── Check icon circle (success) ── */
    .check-circle {
        width: 72px; height: 72px;
        border-radius: 50%;
        border: 2px solid #d1fae5;
        background: #f0fdf4;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 20px;
    }
    .check-circle i { font-size: 28px; color: #16a34a; }

    /* ── Clock icon circle (pending) ── */
    .clock-circle {
        width: 72px; height: 72px;
        border-radius: 50%;
        border: 2px solid #fde68a;
        background: #fffbeb;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 20px;
    }
    .clock-circle i { font-size: 28px; color: #d97706; }

    .sc-title {
        font-size: 22px; font-weight: 900;
        color: #111827; margin-bottom: 8px;
    }
    .sc-subtitle {
        font-size: 13px; font-weight: 500;
        color: #6b7280; line-height: 1.65;
        max-width: 380px; margin: 0 auto 24px;
    }

    /* ── Booking code pill ── */
    .booking-code {
        display: inline-block;
        padding: 8px 20px;
        background: #f0fafb;
        border: 1px solid #b2e0e8;
        border-radius: 8px;
    }
    .booking-code-label {
        font-size: 10px; font-weight: 800;
        text-transform: uppercase; letter-spacing: 0.1em;
        color: rgba(7,111,130,0.6); margin-bottom: 2px;
    }
    .booking-code-val {
        font-size: 15px; font-weight: 900;
        letter-spacing: 0.15em; color: #076F82;
    }

    /* ── Bottom: transaction details ── */
    .sc-bottom { padding: 28px 36px 32px; }

    .sc-section-label {
        font-size: 10px; font-weight: 800;
        text-transform: uppercase; letter-spacing: 0.1em;
        color: #9ca3af;
        margin-bottom: 16px;
        display: flex; align-items: center; gap: 6px;
    }
    .sc-section-label i { color: #076F82; }

    /* ── 2-column detail table ── */
    .detail-table {
        width: 100%;
        border-collapse: collapse;
    }
    .detail-table tr {
        border-bottom: 1px solid #f3f4f6;
    }
    .detail-table tr:last-child {
        border-bottom: none;
    }
    .detail-table td {
        padding: 11px 0;
        font-size: 13px;
        vertical-align: top;
    }
    .detail-table td:first-child {
        color: #6b7280;
        font-weight: 500;
        width: 45%;
    }
    .detail-table td:last-child {
        color: #111827;
        font-weight: 700;
        text-align: right;
    }
    .detail-table .total-row td:first-child {
        color: #111827;
        font-weight: 800;
        font-size: 14px;
    }
    .detail-table .total-row td:last-child {
        color: #076F82;
        font-size: 17px;
        font-weight: 900;
    }

    /* ── Barcode ── */
    .barcode-wrap {
        text-align: center;
        padding-top: 24px;
        margin-top: 8px;
        border-top: 1px solid #f3f4f6;
    }
    .barcode-pattern {
        height: 48px; width: 220px;
        margin: 0 auto;
        background-image: repeating-linear-gradient(90deg,
            #1f2937 0px, #1f2937 2px,
            transparent 2px, transparent 4px,
            #1f2937 4px, #1f2937 7px,
            transparent 7px, transparent 9px,
            #1f2937 9px, #1f2937 10px,
            transparent 10px, transparent 13px,
            #1f2937 13px, #1f2937 16px,
            transparent 16px, transparent 18px
        );
        border-radius: 2px;
        opacity: 0.75;
    }
    .barcode-code {
        font-size: 10px;
        font-family: monospace !important;
        letter-spacing: 0.2em;
        color: #9ca3af;
        font-weight: 700;
        text-transform: uppercase;
        margin-top: 10px;
    }

    /* ── Action buttons ── */
    .sc-actions {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 28px;
        flex-wrap: wrap;
    }
    .btn-secondary {
        padding: 12px 28px;
        border-radius: 8px;
        font-size: 13px; font-weight: 700;
        color: #374151;
        background: #ffffff;
        border: 1px solid #d1d5db;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex; align-items: center; gap: 8px;
        transition: border-color 0.15s, background 0.15s;
    }
    .btn-secondary:hover { border-color: #9ca3af; background: #f9fafb; }
    .btn-primary {
        padding: 12px 28px;
        border-radius: 8px;
        font-size: 13px; font-weight: 800;
        color: #ffffff;
        background: #076F82;
        border: none;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex; align-items: center; gap: 8px;
        transition: background 0.15s;
    }
    .btn-primary:hover { background: #05515e; }
</style>
@endpush

@section('content')
<div class="sc-wrap">

    {{-- Step Progress --}}
    <div style="display:flex; align-items:center; justify-content:center; gap:0; margin-bottom:32px;">
        <div class="step-circle done"><i class="fas fa-check" style="font-size:12px;"></i></div>
        <div class="step-line done"></div>
        <div class="step-circle done"><i class="fas fa-check" style="font-size:12px;"></i></div>
        <div class="step-line done"></div>
        <div class="step-circle last">3</div>
    </div>

    {{-- Main success card --}}
    <div class="sc-card">

        {{-- Top section: status --}}
        <div class="sc-top">
            @if($transaksi->status_transaksi === 'berhasil' || $transaksi->status_transaksi === 'paid')
                <div class="check-circle">
                    <i class="fas fa-check"></i>
                </div>
                <h1 class="sc-title">Pembayaran Berhasil!</h1>
                <p class="sc-subtitle">Tiket Anda telah aktif secara instan. Selamat menikmati perjalanan Anda!</p>
            @else
                <div class="clock-circle">
                    <i class="fas fa-clock"></i>
                </div>
                <h1 class="sc-title">Pembayaran Terkirim!</h1>
                <p class="sc-subtitle">Terima kasih, bukti pembayaran Anda sedang diverifikasi oleh pihak pengelola.</p>
            @endif

            <div class="booking-code">
                <div class="booking-code-label">Kode Booking</div>
                <div class="booking-code-val">{{ $transaksi->kode_transaksi }}</div>
            </div>
        </div>

        {{-- Bottom section: transaction details --}}
        <div class="sc-bottom">
            <div class="sc-section-label">
                <i class="fas fa-info-circle"></i> Informasi Transaksi
            </div>

            <table class="detail-table">
                <tr>
                    <td>Destinasi</td>
                    <td>{{ $transaksi->tiket->tempatWisata->nama_tempat }}</td>
                </tr>
                <tr>
                    <td>Jenis Tiket</td>
                    <td>{{ $transaksi->tiket->nama_tiket }}</td>
                </tr>
                <tr>
                    <td>Tanggal Kunjungan</td>
                    <td>{{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->translatedFormat('d F Y') }}</td>
                </tr>
                <tr>
                    <td>Jumlah Pax</td>
                    <td>{{ $transaksi->jumlah_tiket }} Orang</td>
                </tr>
                <tr>
                    <td>Metode Pembayaran</td>
                    <td>{{ $transaksi->pembayaran->metode_pembayaran }}</td>
                </tr>
                <tr class="total-row">
                    <td>Total Pembayaran</td>
                    <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                </tr>
            </table>

            {{-- Barcode --}}
            <div class="barcode-wrap">
                <div class="barcode-pattern"></div>
                <div class="barcode-code">{{ $transaksi->kode_transaksi }}</div>
            </div>
        </div>

    </div>{{-- end sc-card --}}

    {{-- Action buttons --}}
    <div class="sc-actions">
        <a href="{{ route('transaksi.riwayat') }}" class="btn-secondary">
            <i class="fas fa-ticket-alt"></i> Lihat E-Ticket
        </a>
        <a href="{{ route('home') }}" class="btn-primary">
            <i class="fas fa-home"></i> Kembali ke Beranda
        </a>
    </div>

</div>{{-- end sc-wrap --}}
@endsection
