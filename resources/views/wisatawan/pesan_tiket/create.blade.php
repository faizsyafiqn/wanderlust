@extends('layouts.wisatawan')

@section('title', 'Pesan Tiket - ' . $tiket->nama_tiket)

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
    .step-circle.active {
        background: #076F82;
        border-color: #076F82;
        color: #ffffff;
    }
    .step-line {
        width: 64px; height: 2px;
        background: #e5e7eb;
    }

    /* ── Page wrapper ── */
    .pf-wrap {
        max-width: 720px;
        margin: 0 auto;
    }

    /* ── Flat card ── */
    .pf-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 32px;
    }

    /* ── Ticket info block ── */
    .ticket-thumb {
        width: 120px;
        height: 90px;
        border-radius: 8px;
        overflow: hidden;
        flex-shrink: 0;
        border: 1px solid #e5e7eb;
    }
    .ticket-thumb img {
        width: 100%; height: 100%;
        object-fit: cover;
    }
    .ticket-venue {
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #076F82;
        margin-bottom: 4px;
    }
    .ticket-name {
        font-size: 22px;
        font-weight: 900;
        color: #111827;
        margin-bottom: 6px;
        line-height: 1.2;
    }
    .ticket-desc {
        font-size: 13px;
        color: #6b7280;
        margin-bottom: 12px;
    }
    .ticket-stock-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 12px;
        background: #f0fafb;
        border: 1px solid #b2e0e8;
        border-radius: 99px;
        font-size: 11px;
        font-weight: 700;
        color: #076F82;
    }
    .ticket-price {
        font-size: 20px;
        font-weight: 900;
        color: #111827;
    }
    .ticket-price span {
        font-size: 12px;
        font-weight: 500;
        color: #9ca3af;
    }

    /* ── Divider ── */
    .pf-divider {
        border: none;
        border-top: 1px solid #e5e7eb;
        margin: 24px 0;
    }

    /* ── Form inputs ── */
    .pf-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #374151;
        margin-bottom: 6px;
    }
    .pf-input {
        width: 100%;
        padding: 11px 14px 11px 42px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        color: #111827;
        background: #ffffff;
        outline: none;
        transition: border-color 0.15s;
        box-sizing: border-box;
    }
    .pf-input:focus {
        border-color: #076F82;
    }
    .pf-input-wrap {
        position: relative;
    }
    .pf-input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #076F82;
        font-size: 13px;
    }

    /* ── Qty control ── */
    .qty-wrap {
        display: flex;
        align-items: center;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        overflow: hidden;
        background: #ffffff;
    }
    .qty-btn {
        width: 44px; height: 44px;
        display: flex; align-items: center; justify-content: center;
        background: #f9fafb;
        border: none;
        cursor: pointer;
        font-size: 14px;
        color: #374151;
        transition: background 0.15s, color 0.15s;
    }
    .qty-btn:hover { background: #f0fafb; color: #076F82; }
    .qty-input {
        flex: 1;
        text-align: center;
        border: none;
        font-size: 17px;
        font-weight: 800;
        color: #111827;
        background: transparent;
        outline: none;
    }
    .total-row {
        margin-top: 10px;
        text-align: right;
        font-size: 13px;
        color: #6b7280;
    }
    .total-row .total-val {
        font-size: 17px;
        font-weight: 900;
        color: #076F82;
        margin-left: 6px;
    }

    /* ── Action buttons ── */
    .btn-batal {
        padding: 11px 24px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        color: #6b7280;
        background: #f3f4f6;
        border: none;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.15s;
    }
    .btn-batal:hover { background: #e5e7eb; }
    .btn-lanjut {
        padding: 11px 28px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 800;
        color: #ffffff;
        background: #076F82;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: background 0.15s;
    }
    .btn-lanjut:hover { background: #05515e; }
</style>
@endpush

@section('content')
<div class="pf-wrap">

    {{-- Step Progress --}}
    <div style="display:flex; align-items:center; justify-content:center; gap:0; margin-bottom:36px;">
        <div class="step-circle active">1</div>
        <div class="step-line"></div>
        <div class="step-circle">2</div>
        <div class="step-line"></div>
        <div class="step-circle">3</div>
    </div>

    {{-- Page heading --}}
    <div style="text-align:center; margin-bottom:28px;">
        <h1 style="font-size:26px; font-weight:900; color:#111827; margin-bottom:6px;">Pesan Tiket</h1>
        <p style="font-size:13px; color:#6b7280; font-weight:500;">Lengkapi detail pemesanan tiket Anda untuk melanjutkan.</p>
    </div>

    <div class="pf-card">

        {{-- Ticket Info --}}
        <div style="display:flex; gap:20px; align-items:flex-start; flex-wrap:wrap;">
            <div class="ticket-thumb">
                <img src="{{ $tiket->foto_tiket ? asset('storage/' . $tiket->foto_tiket) : asset('images/Logos/Wanderlust Logo Circle.png') }}"
                     alt="{{ $tiket->nama_tiket }}">
            </div>
            <div style="flex:1; min-width:200px;">
                <div class="ticket-venue">{{ $tiket->tempatWisata->nama_tempat }}</div>
                <div class="ticket-name">{{ $tiket->nama_tiket }}</div>
                <p class="ticket-desc">{{ $tiket->deskripsi ?: 'Nikmati pengalaman liburan terbaik dengan tiket ini.' }}</p>
                <div style="display:flex; align-items:center; gap:16px; flex-wrap:wrap;">
                    <span class="ticket-stock-badge">
                        <i class="fas fa-ticket-alt"></i> Tersedia: {{ $tiket->jumlah }} tiket
                    </span>
                    <span class="ticket-price">Rp {{ number_format($tiket->harga, 0, ',', '.') }} <span>/ pax</span></span>
                </div>
            </div>
        </div>

        <hr class="pf-divider">

        {{-- Form --}}
        <form action="{{ route('pesan.tiket.checkout', $tiket->id) }}" method="POST">
            @csrf

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:24px; margin-bottom:24px;">

                {{-- Tanggal Kunjungan --}}
                <div>
                    <label class="pf-label">Tanggal Kunjungan <span style="color:#ef4444;">*</span></label>
                    <div class="pf-input-wrap">
                        <i class="fas fa-calendar-alt pf-input-icon"></i>
                        <input type="date" name="tanggal_transaksi" required min="{{ date('Y-m-d') }}"
                               value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}"
                               class="pf-input">
                    </div>
                </div>

                {{-- Jumlah Tiket --}}
                <div x-data="{ qty: 1, max: {{ $tiket->jumlah }}, price: {{ $tiket->harga }} }">
                    <label class="pf-label">Jumlah Tiket <span style="color:#ef4444;">*</span></label>
                    <div class="qty-wrap">
                        <button type="button" class="qty-btn"
                                @click="if(qty > 1) qty--">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="number" name="jumlah_tiket" x-model="qty"
                               readonly required min="1" max="{{ $tiket->jumlah }}"
                               class="qty-input">
                        <button type="button" class="qty-btn"
                                @click="if(qty < max) qty++">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <div class="total-row">
                        Estimasi Total:
                        <span class="total-val"
                              x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(qty * price)"></span>
                    </div>
                </div>

            </div>

            <hr class="pf-divider" style="margin-top:0;">

            <div style="display:flex; justify-content:flex-end; gap:12px;">
                <a href="{{ url()->previous() }}" class="btn-batal">Batal</a>
                <button type="submit" class="btn-lanjut">
                    Lanjut ke Pembayaran <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </form>

    </div>{{-- end pf-card --}}

</div>{{-- end pf-wrap --}}
@endsection
