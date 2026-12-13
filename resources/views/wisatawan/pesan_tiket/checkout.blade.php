@extends('layouts.wisatawan')

@section('title', 'Checkout - ' . $tiket->nama_tiket)
@section('suppress_global_alerts', true)

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
    [x-cloak] { display: none !important; }

    /* ── Typography: Plus Jakarta Sans / Inter, FA & monospace safe ── */
    body *:not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands):not([class*="fa-"]):not(.co-mono):not(code) {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
    }
    .co-mono, code.co-mono {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", monospace !important;
    }

    /* ── Wrapper ── */
    .co-wrap {
        max-width: 1020px;
        margin: 0 auto;
    }

    /* ── Progress stepper ── */
    .co-stepper {
        display: flex;
        align-items: flex-start;
        justify-content: center;
        gap: 0;
        margin-bottom: 28px;
    }
    .step-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        min-width: 92px;
    }
    .step-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 800;
        border: 2px solid #e5e7eb;
        background: #ffffff;
        color: #9ca3af;
    }
    .step-circle.done,
    .step-circle.active {
        background: #076F82;
        border-color: #076F82;
        color: #ffffff;
    }
    .step-circle.active {
        box-shadow: 0 0 0 4px rgba(7, 111, 130, 0.14);
    }
    .step-label {
        font-size: 11px;
        font-weight: 700;
        color: #9ca3af;
        text-align: center;
    }
    .step-label.done,
    .step-label.active {
        color: #076F82;
    }
    .step-line {
        width: 56px;
        height: 2px;
        background: #e5e7eb;
        margin-top: 17px;
        flex-shrink: 0;
    }
    .step-line.done { background: #076F82; }
    @media (max-width: 480px) {
        .step-item { min-width: 74px; }
        .step-line { width: 28px; }
        .pf-card { padding: 18px; }
        .price-total-box { flex-wrap: wrap; }
        .price-total-box .pt-val { font-size: 18px; }
    }

    /* ── Alerts ── */
    .co-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 16px;
        border-radius: 12px;
        font-size: 13px;
        margin-bottom: 18px;
        line-height: 1.5;
    }
    .co-alert-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }
    .co-alert-error i { color: #dc2626; margin-top: 2px; flex-shrink: 0; }
    .co-alert-success {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
    }
    .co-alert-success i { color: #059669; margin-top: 2px; flex-shrink: 0; }

    /* ── Main Layout Grid ── */
    .co-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 356px;
        gap: 24px;
        align-items: start;
    }
    @media (max-width: 960px) {
        .co-grid { grid-template-columns: 1fr; }
        .co-right { position: static !important; }
    }

    /* ── Cards ── */
    .pf-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 24px 26px;
        margin-bottom: 16px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    }
    .pf-card:last-child { margin-bottom: 0; }

    .card-heading {
        font-size: 14px;
        font-weight: 800;
        color: #111827;
        padding-bottom: 14px;
        margin-bottom: 18px;
        border-bottom: 1px solid #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .card-heading-left {
        display: flex;
        align-items: center;
        gap: 9px;
    }
    .card-heading i { color: #076F82; }
    .card-badge {
        font-size: 11px;
        font-weight: 700;
        color: #076F82;
        background: #f0fafb;
        border: 1px solid #cce9ee;
        padding: 3px 9px;
        border-radius: 999px;
    }

    /* ── Form labels ── */
    .pf-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #374151;
        margin-bottom: 7px;
    }

    /* ── Ticket Summary ── */
    .co-thumb {
        width: 78px;
        height: 78px;
        border-radius: 10px;
        overflow: hidden;
        flex-shrink: 0;
        border: 1px solid #e5e7eb;
        background: #f9fafb;
    }
    .co-thumb img { width: 100%; height: 100%; object-fit: cover; }

    /* ── Visitor info table ── */
    .info-table { width: 100%; border-collapse: collapse; }
    .info-table tr { border-bottom: 1px solid #f9fafb; }
    .info-table tr:last-child { border-bottom: none; }
    .info-table td {
        padding: 8px 0;
        font-size: 13px;
        vertical-align: top;
    }
    .info-table td:first-child { color: #6b7280; font-weight: 500; width: 42%; }
    .info-table td:last-child  { color: #111827; font-weight: 700; text-align: right; word-break: break-word; }

    /* ── Tab switcher ── */
    .tab-bar {
        display: flex;
        gap: 0;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 18px;
        background: #f9fafb;
    }
    .tab-btn {
        flex: 1;
        padding: 11px 16px;
        font-size: 13px;
        font-weight: 700;
        color: #6b7280;
        background: transparent;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background 0.15s, color 0.15s;
        border-right: 1px solid #e5e7eb;
    }
    .tab-btn:last-child { border-right: none; }
    .tab-btn:hover:not(.active) { background: #f3f4f6; color: #374151; }
    .tab-btn.active {
        background: #076F82;
        color: #ffffff;
    }

    /* ── Payment method tiles ── */
    .pm-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }
    @media (max-width: 520px) {
        .pm-grid { grid-template-columns: 1fr; }
    }
    .pm-tile {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px;
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        cursor: pointer;
        transition: border-color 0.15s, background 0.15s, box-shadow 0.15s;
        background: #ffffff;
        position: relative;
        text-align: left;
        width: 100%;
    }
    .pm-tile:hover {
        border-color: #076F82;
        background: #f5fbfc;
    }
    .pm-tile.selected {
        border-color: #076F82;
        background: #f0fafb;
        box-shadow: 0 0 0 3px rgba(7, 111, 130, 0.08);
    }
    .pm-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }
    .pm-title { font-size: 13px; font-weight: 800; color: #111827; line-height: 1.3; }
    .pm-sub   { font-size: 11px; font-weight: 500; color: #6b7280; margin-top: 2px; }
    .pm-check {
        position: absolute;
        top: 8px;
        right: 8px;
        width: 19px;
        height: 19px;
        background: #076F82;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .pm-check i { color: #ffffff; font-size: 9px; }

    /* ── Dynamic Payment Instruction Panel (Traveloka / Tiket.com Style) ── */
    .pm-detail-panel {
        margin-top: 18px;
        border: 1px solid #cce5ea;
        border-radius: 12px;
        overflow: hidden;
        background: #ffffff;
    }
    .pm-detail-head {
        background: linear-gradient(90deg, #f0fafb 0%, #f8fcfd 100%);
        border-bottom: 1px solid #d9eef2;
        padding: 13px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }
    .pm-detail-head-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 800;
        color: #076F82;
    }
    .pm-detail-tag {
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 4px 9px;
        border-radius: 999px;
        background: #ffffff;
        color: #076F82;
        border: 1px solid #bfe3ea;
    }
    .pm-detail-body {
        padding: 18px;
    }

    /* ── Provider Selector Pills (Bank / E-Wallet) ── */
    .provider-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
        margin-bottom: 16px;
    }
    @media (max-width: 520px) {
        .provider-grid { grid-template-columns: 1fr; }
    }
    .provider-btn {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 10px 12px;
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.15s ease;
        text-align: left;
    }
    .provider-btn:hover {
        border-color: #076F82;
        background: #f8fcfd;
    }
    .provider-btn.active {
        border-color: #076F82;
        background: #f0fafb;
        box-shadow: 0 0 0 2px rgba(7, 111, 130, 0.1);
    }
    .provider-logo {
        min-width: 40px;
        height: 26px;
        padding: 0 6px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        font-weight: 900;
        letter-spacing: 0.03em;
        flex-shrink: 0;
    }
    .provider-name {
        font-size: 12px;
        font-weight: 800;
        color: #111827;
        line-height: 1.2;
    }
    .provider-sub {
        font-size: 10px;
        font-weight: 600;
        color: #6b7280;
    }

    /* ── Account / Amount Info Boxes ── */
    .pay-info-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px 16px;
        margin-bottom: 14px;
    }
    .pay-info-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px dashed #e2e8f0;
    }
    .pay-info-row:first-child { padding-top: 0; }
    .pay-info-row:last-child { padding-bottom: 0; border-bottom: none; }
    .pay-info-k {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 3px;
    }
    .pay-info-v {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        word-break: break-word;
    }
    .pay-info-v.va-number {
        font-size: 16px;
        letter-spacing: 0.06em;
        color: #0f172a;
    }
    .pay-info-v.nominal-accent {
        font-size: 17px;
        font-weight: 900;
        color: #076F82;
        font-variant-numeric: tabular-nums;
    }

    /* ── Copy button ── */
    .btn-copy {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #076F82;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.15s ease;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .btn-copy:hover {
        border-color: #076F82;
        background: #f0fafb;
    }
    .btn-copy.copied {
        border-color: #10b981;
        background: #ecfdf5;
        color: #059669;
    }

    /* ── Payment Steps List ── */
    .pay-steps-title {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #475569;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .pay-steps-title i { color: #076F82; }
    .pay-steps {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .pay-steps li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 12px;
        color: #475569;
        line-height: 1.5;
        font-weight: 500;
    }
    .pay-step-num {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #e6f4f7;
        color: #076F82;
        font-size: 11px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 1px;
    }

    /* ── QRIS Layout ── */
    .qris-layout {
        display: grid;
        grid-template-columns: 210px minmax(0, 1fr);
        gap: 18px;
        align-items: start;
    }
    @media (max-width: 640px) {
        .qris-layout { grid-template-columns: 1fr; }
    }
    .qris-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .qris-badge-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 10px;
        margin-bottom: 12px;
        border-bottom: 1px dashed #e2e8f0;
    }
    .qris-logo-text {
        font-size: 14px;
        font-weight: 900;
        letter-spacing: 0.08em;
        color: #111827;
    }
    .qris-logo-text span { color: #076F82; }
    .qris-frame {
        width: 176px;
        height: 176px;
        margin: 0 auto 10px;
        padding: 8px;
        background: #ffffff;
        border: 2px solid #076F82;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }
    .qris-frame img,
    .qris-frame svg {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }
    .qris-apps {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 4px;
        margin-top: 8px;
    }
    .qris-app-pill {
        font-size: 10px;
        font-weight: 700;
        color: #475569;
        background: #f1f5f9;
        padding: 2px 7px;
        border-radius: 999px;
    }

    /* ── Cash Highlight Box ── */
    .cash-total-banner {
        background: linear-gradient(135deg, #f0fafb 0%, #ffffff 100%);
        border: 1.5px solid #b8dfe6;
        border-radius: 12px;
        padding: 16px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }
    .cash-quick-wrap {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 8px;
    }
    .cash-chip {
        padding: 6px 11px;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        background: #ffffff;
        color: #374151;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .cash-chip:hover,
    .cash-chip.active {
        border-color: #076F82;
        background: #f0fafb;
        color: #076F82;
    }
    .cash-input-wrap {
        position: relative;
        margin-top: 8px;
    }
    .cash-input-prefix {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 13px;
        font-weight: 800;
        color: #64748b;
    }
    .cash-input {
        width: 100%;
        padding: 10px 14px 10px 38px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        background: #ffffff;
        outline: none;
        box-sizing: border-box;
        transition: border-color 0.15s;
    }
    .cash-input:focus { border-color: #076F82; }

    /* ── Upload area ── */
    .upload-area {
        border: 1.5px dashed #cbd5e1;
        border-radius: 10px;
        padding: 26px 16px;
        text-align: center;
        position: relative;
        cursor: pointer;
        transition: border-color 0.15s, background 0.15s;
        background: #fafafa;
    }
    .upload-area:hover { border-color: #076F82; background: #f0fafb; }
    .upload-area input[type=file] {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        z-index: 10;
    }

    /* ── Wanderlust Pay wallet card ── */
    .wallet-card {
        background: linear-gradient(135deg, #076F82 0%, #05515e 100%);
        border-radius: 12px;
        padding: 20px 22px;
        color: #ffffff;
        margin-bottom: 16px;
    }
    .wallet-label {
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: rgba(255, 255, 255, 0.72);
        margin-bottom: 4px;
    }
    .wallet-balance {
        font-size: 24px;
        font-weight: 900;
        font-variant-numeric: tabular-nums;
    }
    .wallet-footer {
        font-size: 11px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.82);
        border-top: 1px solid rgba(255, 255, 255, 0.16);
        margin-top: 14px;
        padding-top: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .wallet-status-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 14px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }
    .wallet-status-ok {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
    }
    .wallet-status-low {
        background: #fffbeb;
        border: 1px solid #fde68a;
        color: #92400e;
    }

    /* ── PIN input ── */
    .pin-input {
        width: 100%;
        padding: 12px 16px 12px 44px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 18px;
        font-weight: 800;
        text-align: center;
        letter-spacing: 0.6em;
        color: #111827;
        background: #ffffff;
        outline: none;
        transition: border-color 0.15s;
        box-sizing: border-box;
    }
    .pin-input:focus { border-color: #076F82; }

    /* ── Right sticky column (Rincian Harga) ── */
    .co-right {
        position: sticky;
        top: 96px;
    }
    .price-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        font-size: 13px;
        padding: 9px 0;
        border-bottom: 1px solid #f3f4f6;
    }
    .price-row:last-of-type { border-bottom: none; }
    .price-row .pr-label { color: #6b7280; font-weight: 500; }
    .price-row .pr-val {
        color: #111827;
        font-weight: 700;
        text-align: right;
        font-variant-numeric: tabular-nums;
    }

    /* ── Fixed & balanced Total Pembayaran box ── */
    .price-total-box {
        background: #f5fbfc;
        border: 1px solid #cfe9ee;
        border-radius: 10px;
        padding: 14px 16px;
        margin: 14px 0 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }
    .price-total-left {
        min-width: 0;
    }
    .price-total-box .pt-label {
        display: block;
        font-size: 13px;
        font-weight: 800;
        color: #111827;
        line-height: 1.3;
    }
    .price-total-box .pt-sub {
        display: block;
        font-size: 11px;
        font-weight: 500;
        color: #6b7280;
        margin-top: 2px;
    }
    .price-total-box .pt-val {
        font-size: 20px;
        font-weight: 900;
        color: #076F82;
        white-space: nowrap;
        flex-shrink: 0;
        text-align: right;
        font-variant-numeric: tabular-nums;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }

    /* ── Buttons ── */
    .btn-pay {
        width: 100%;
        padding: 13px 16px;
        background: #076F82;
        color: #ffffff;
        font-size: 14px;
        font-weight: 800;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background 0.15s, transform 0.1s;
        margin-bottom: 10px;
    }
    .btn-pay:hover:not(:disabled) { background: #05515e; }
    .btn-pay:disabled {
        background: #e5e7eb;
        color: #9ca3af;
        cursor: not-allowed;
    }
    .btn-back {
        width: 100%;
        padding: 11px 16px;
        background: #ffffff;
        color: #076F82;
        font-size: 13px;
        font-weight: 700;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        transition: border-color 0.15s, background 0.15s;
    }
    .btn-back:hover { border-color: #076F82; background: #f0fafb; }

    /* ── Info notice ── */
    .info-notice {
        display: flex;
        gap: 10px;
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 12px;
        font-weight: 500;
        color: #92400e;
        margin-top: 14px;
        line-height: 1.5;
    }
    .info-notice i { color: #d97706; flex-shrink: 0; margin-top: 2px; }

    .inline-error {
        color: #dc2626;
        font-size: 12px;
        font-weight: 700;
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
</style>
@endpush

@section('content')
@php
    $oldPaymentType = old('metode_pembayaran') === 'Wanderlust Pay' ? 'Wanderlust Pay' : 'Transfer Manual';
    $validSubMethods = ['Transfer Bank', 'E-Wallet', 'QRIS', 'Cash'];
    $oldSubMethod = $oldPaymentType === 'Wanderlust Pay'
        ? 'Wanderlust Pay'
        : (in_array(old('metode_pembayaran_detail'), $validSubMethods, true) ? old('metode_pembayaran_detail') : '');

    $destinasiNama = $tiket->tempatWisata->nama_tempat ?? 'Destinasi Wisata Wanderlust';
    $destinasiLokasi = collect([
        $tiket->tempatWisata->alamat_lengkap ?? null,
        $tiket->tempatWisata->lokasi_kota ?? null,
    ])->filter()->implode(', ');
    $ticketCodePad = str_pad((string) $tiket->id, 4, '0', STR_PAD_LEFT);
    $totalInt = (int) $total_harga;
    $totalFormatted = 'Rp ' . number_format($totalInt, 0, ',', '.');
    $hargaSatuanFormatted = 'Rp ' . number_format((int) $tiket->harga, 0, ',', '.');
    $userSaldo = (int) (Auth::user()->saldo ?? 0);
    $isSaldoCukup = $userSaldo >= $totalInt;

    $qrisNmid = 'ID102607682' . $ticketCodePad;
    $qrisPayload = 'WANDERLUST-QRIS|TIKET-' . $ticketCodePad . '|' . $destinasiNama . '|RP' . $totalInt . '|' . $tanggal_transaksi;
    $qrisImageUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&margin=6&data=' . urlencode($qrisPayload);

    $bankOptions = [
        [
            'code' => 'BCA',
            'name' => 'Bank BCA',
            'shortLabel' => 'Virtual Account',
            'badgeBg' => '#0060AF',
            'badgeText' => '#FFFFFF',
            'accountLabel' => 'Nomor Virtual Account BCA',
            'accountNumber' => '8801 0768 ' . $ticketCodePad . ' 0101',
            'accountRaw' => '88010768' . $ticketCodePad . '0101',
            'recipient' => 'PT Wanderlust Indonesia — ' . $destinasiNama,
            'steps' => [
                'Buka aplikasi BCA mobile (m-BCA) atau myBCA, lalu pilih menu m-Transfer > BCA Virtual Account.',
                'Masukkan nomor Virtual Account di atas atau tempel menggunakan tombol Salin.',
                'Pastikan nama penerima sesuai dan nominal tagihan tepat sebesar ' . $totalFormatted . '.',
                'Konfirmasi pembayaran dengan PIN Anda, simpan bukti transfer, lalu unggah pada bagian Upload Bukti Pembayaran.',
            ],
        ],
        [
            'code' => 'Mandiri',
            'name' => 'Bank Mandiri',
            'shortLabel' => 'Virtual Account',
            'badgeBg' => '#003D79',
            'badgeText' => '#FDB913',
            'accountLabel' => 'Nomor Virtual Account Mandiri',
            'accountNumber' => '8902 0768 ' . $ticketCodePad . ' 0202',
            'accountRaw' => '89020768' . $ticketCodePad . '0202',
            'recipient' => 'PT Wanderlust Indonesia — ' . $destinasiNama,
            'steps' => [
                'Buka aplikasi Livin\' by Mandiri, lalu pilih menu Bayar > Virtual Account / Multipayment.',
                'Masukkan nomor Virtual Account Mandiri di atas sebagai tujuan pembayaran.',
                'Periksa detail tagihan dan pastikan nominal yang dibayarkan tepat sebesar ' . $totalFormatted . '.',
                'Selesaikan transaksi dengan PIN Livin\', simpan resi, lalu unggah bukti transfer di bawah.',
            ],
        ],
        [
            'code' => 'BNI',
            'name' => 'Bank BNI',
            'shortLabel' => 'Virtual Account',
            'badgeBg' => '#F15A23',
            'badgeText' => '#FFFFFF',
            'accountLabel' => 'Nomor Virtual Account BNI',
            'accountNumber' => '8810 0768 ' . $ticketCodePad . ' 0303',
            'accountRaw' => '88100768' . $ticketCodePad . '0303',
            'recipient' => 'PT Wanderlust Indonesia — ' . $destinasiNama,
            'steps' => [
                'Buka aplikasi wondr by BNI atau BNI Mobile Banking, lalu pilih Transfer > Virtual Account Billing.',
                'Masukkan nomor Virtual Account BNI di atas pada kolom tujuan pembayaran.',
                'Pastikan nama penerima sesuai dan total pembayaran tepat sebesar ' . $totalFormatted . '.',
                'Masukkan PIN transaksi Anda, simpan bukti pembayaran, lalu unggah pada bagian Upload Bukti Pembayaran.',
            ],
        ],
    ];

    $ewalletOptions = [
        [
            'code' => 'GoPay',
            'name' => 'GoPay',
            'shortLabel' => 'GoPay / Gojek',
            'badgeBg' => '#00AED6',
            'badgeText' => '#FFFFFF',
            'numberLabel' => 'Nomor Tujuan GoPay',
            'numberDisplay' => '0812-0768-1001',
            'numberRaw' => '081207681001',
            'recipient' => 'Wanderlust Official — ' . $destinasiNama,
            'refCode' => 'GP-WL-' . $ticketCodePad,
            'steps' => [
                'Buka aplikasi GoPay atau Gojek, lalu pilih menu Transfer ke sesama GoPay.',
                'Masukkan nomor tujuan 0812-0768-1001 (a.n. Wanderlust Official).',
                'Masukkan nominal transfer tepat sebesar ' . $totalFormatted . ' dan pastikan detail benar.',
                'Konfirmasi dengan PIN GoPay Anda, lalu unggah screenshot bukti pembayaran berhasil di bawah.',
            ],
        ],
        [
            'code' => 'OVO',
            'name' => 'OVO',
            'shortLabel' => 'Dompet OVO',
            'badgeBg' => '#4C3494',
            'badgeText' => '#FFFFFF',
            'numberLabel' => 'Nomor Tujuan OVO',
            'numberDisplay' => '0812-0768-2002',
            'numberRaw' => '081207682002',
            'recipient' => 'Wanderlust Official — ' . $destinasiNama,
            'refCode' => 'OVO-WL-' . $ticketCodePad,
            'steps' => [
                'Buka aplikasi OVO, lalu pilih menu Transfer > Ke Sesama OVO.',
                'Masukkan nomor OVO tujuan 0812-0768-2002 (a.n. Wanderlust Official).',
                'Masukkan nominal pembayaran tepat sebesar ' . $totalFormatted . ', lalu tekan Lanjutkan.',
                'Masukkan Security Code OVO Anda, lalu simpan & unggah screenshot bukti transaksi di bawah.',
            ],
        ],
        [
            'code' => 'Dana',
            'name' => 'DANA',
            'shortLabel' => 'Dompet DANA',
            'badgeBg' => '#118EEA',
            'badgeText' => '#FFFFFF',
            'numberLabel' => 'Nomor Tujuan DANA',
            'numberDisplay' => '0812-0768-3003',
            'numberRaw' => '081207683003',
            'recipient' => 'Wanderlust Official — ' . $destinasiNama,
            'refCode' => 'DANA-WL-' . $ticketCodePad,
            'steps' => [
                'Buka aplikasi DANA, lalu pilih menu Kirim > Kirim ke Teman.',
                'Masukkan nomor DANA tujuan 0812-0768-3003 (a.n. Wanderlust Official).',
                'Isi nominal tepat sebesar ' . $totalFormatted . ' dan ketuk Bayar.',
                'Konfirmasi dengan PIN DANA Anda, lalu unggah screenshot bukti berhasil pada kolom di bawah.',
            ],
        ],
    ];

    $cashSuggestions = array_values(array_unique(array_filter([
        $totalInt,
        (int) (ceil(($totalInt + 1) / 50000) * 50000),
        (int) (ceil(($totalInt + 1) / 100000) * 100000),
    ], fn ($amt) => $amt >= $totalInt)));

    $checkoutConfig = [
        'initialPaymentType' => $oldPaymentType,
        'initialSubMethod' => $oldSubMethod,
        'totalHarga' => $totalInt,
        'totalFormatted' => $totalFormatted,
        'banks' => $bankOptions,
        'ewallets' => $ewalletOptions,
        'cashSuggestions' => $cashSuggestions,
    ];
@endphp

<form action="{{ route('pesan.tiket.pay', $tiket->id) }}" method="POST" enctype="multipart/form-data"
      x-data="checkoutFlow()"
      x-effect="$refs.subMethodInput.value = subMethod"
      @submit="handleSubmit($event)">
    @csrf
    <input type="hidden" name="tanggal_transaksi"        value="{{ $tanggal_transaksi }}">
    <input type="hidden" name="jumlah_tiket"             value="{{ $jumlah_tiket }}">
    <input type="hidden" name="total_harga"              value="{{ $totalInt }}">
    <input type="hidden" name="metode_pembayaran_detail" id="metode_pembayaran_detail_input" x-ref="subMethodInput" x-model="subMethod">

    <div class="co-wrap">

        {{-- Step Progress --}}
        <div class="co-stepper">
            <div class="step-item">
                <div class="step-circle done"><i class="fas fa-check" style="font-size:12px;"></i></div>
                <span class="step-label done">Detail Pesanan</span>
            </div>
            <div class="step-line done"></div>
            <div class="step-item">
                <div class="step-circle active">2</div>
                <span class="step-label active">Pembayaran</span>
            </div>
            <div class="step-line"></div>
            <div class="step-item">
                <div class="step-circle">3</div>
                <span class="step-label">E-Ticket Terbit</span>
            </div>
        </div>

        {{-- Page Heading --}}
        <div style="text-align:center; margin-bottom:24px;">
            <h1 style="font-size:26px; font-weight:900; color:#111827; margin-bottom:6px; letter-spacing:-0.02em;">Ringkasan Pesanan</h1>
            <p style="font-size:13px; color:#6b7280; font-weight:500;">Periksa kembali detail tiket dan selesaikan pembayaran sesuai metode pilihan Anda.</p>
        </div>

        {{-- Alerts (Session & Validation Errors) --}}
        @if(session('error'))
            <div class="co-alert co-alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <div><strong>Pembayaran belum dapat diproses:</strong> {{ session('error') }}</div>
            </div>
        @endif

        @if(session('success'))
            <div class="co-alert co-alert-success">
                <i class="fas fa-check-circle"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div class="co-alert co-alert-error">
                <i class="fas fa-exclamation-triangle"></i>
                <div>
                    <div style="font-weight:800; margin-bottom:4px;">Mohon periksa kembali data pembayaran Anda:</div>
                    <ul style="margin:0; padding-left:18px; list-style:disc;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="co-grid">

            {{-- ══ LEFT COLUMN ══ --}}
            <div>

                {{-- 1. Detail Tiket --}}
                <div class="pf-card">
                    <div class="card-heading">
                        <span class="card-heading-left"><i class="fas fa-ticket-alt"></i> Detail Tiket</span>
                        <span class="card-badge">{{ $jumlah_tiket }} Tiket</span>
                    </div>
                    <div style="display:flex; gap:16px; align-items:flex-start;">
                        <div class="co-thumb">
                            <img src="{{ $tiket->foto_tiket ? asset('storage/' . $tiket->foto_tiket) : asset('images/Logos/Wanderlust Logo Circle.png') }}"
                                 alt="{{ $tiket->nama_tiket }}">
                        </div>
                        <div style="min-width:0; flex:1;">
                            <div style="font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:0.06em; color:#076F82; margin-bottom:3px;">
                                {{ $destinasiNama }}
                            </div>
                            <div style="font-size:17px; font-weight:800; color:#111827; margin-bottom:8px; line-height:1.3;">
                                {{ $tiket->nama_tiket }}
                            </div>
                            <div style="display:flex; flex-wrap:wrap; gap:14px; font-size:12px; font-weight:600; color:#6b7280;">
                                <span>
                                    <i class="far fa-calendar-alt" style="color:#076F82; margin-right:5px;"></i>{{ \Carbon\Carbon::parse($tanggal_transaksi)->translatedFormat('d F Y') }}
                                </span>
                                <span>
                                    <i class="fas fa-users" style="color:#076F82; margin-right:5px;"></i>{{ $jumlah_tiket }} Pax
                                </span>
                                @if(!empty($tiket->tempatWisata->lokasi_kota))
                                    <span>
                                        <i class="fas fa-map-marker-alt" style="color:#076F82; margin-right:5px;"></i>{{ $tiket->tempatWisata->lokasi_kota }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. Informasi Pengunjung --}}
                <div class="pf-card">
                    <div class="card-heading">
                        <span class="card-heading-left"><i class="fas fa-shield-alt"></i> Informasi Pengunjung</span>
                    </div>
                    <table class="info-table">
                        <tr><td>Nama Pemesan</td><td>{{ Auth::user()->name }}</td></tr>
                        <tr><td>Email</td><td>{{ Auth::user()->email }}</td></tr>
                        <tr><td>Nomor Telepon</td><td>{{ Auth::user()->wisatawan?->nomor_telepon ?? '-' }}</td></tr>
                    </table>
                    <div class="info-notice">
                        <i class="fas fa-info-circle"></i>
                        <p style="margin:0;">Pastikan data diri Anda sesuai. E-Ticket akan dikirimkan ke email Anda dan dapat diakses melalui menu <strong>Riwayat Tiket</strong>.</p>
                    </div>
                </div>

                {{-- 3. Pilih Metode Pembayaran --}}
                <div class="pf-card">
                    <div class="card-heading">
                        <span class="card-heading-left"><i class="fas fa-credit-card"></i> Pilih Metode Pembayaran</span>
                        <span class="card-badge" x-text="paymentType === 'Wanderlust Pay' ? 'Instan' : (subMethod ? subMethod : 'Pilih Metode')"></span>
                    </div>

                    {{-- Tab Switcher --}}
                    <div class="tab-bar">
                        <button type="button" class="tab-btn"
                                :class="paymentType === 'Transfer Manual' ? 'active' : ''"
                                @click="switchTab('Transfer Manual')">
                            <i class="fas fa-university"></i> Transfer Manual
                        </button>
                        <button type="button" class="tab-btn"
                                :class="paymentType === 'Wanderlust Pay' ? 'active' : ''"
                                @click="switchTab('Wanderlust Pay')">
                            <i class="fas fa-wallet"></i> Wanderlust Pay
                        </button>
                    </div>

                    {{-- ─── TAB 1: TRANSFER MANUAL ─── --}}
                    <div x-show="paymentType === 'Transfer Manual'" x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100">

                        <p x-show="!subMethod"
                           style="font-size:12px; font-weight:700; color:#b45309; background:#fffbeb; border:1px solid #fde68a; border-radius:8px; padding:10px 12px; display:flex; align-items:center; gap:8px; margin-bottom:14px;">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>Pilih salah satu metode pembayaran di bawah ini untuk melihat nomor tujuan, QRIS, atau rincian pembayaran.</span>
                        </p>

                        <div class="pm-grid">
                            {{-- Transfer Bank --}}
                            <button type="button" class="pm-tile"
                                    :class="subMethod === 'Transfer Bank' ? 'selected' : ''"
                                    @click="selectSubMethod('Transfer Bank')">
                                <div class="pm-icon" style="background:#eff6ff; color:#2563eb;">
                                    <i class="fas fa-university"></i>
                                </div>
                                <div>
                                    <div class="pm-title">Transfer Bank</div>
                                    <div class="pm-sub">BCA, Mandiri, BNI</div>
                                </div>
                                <div class="pm-check" x-show="subMethod === 'Transfer Bank'" x-cloak>
                                    <i class="fas fa-check"></i>
                                </div>
                            </button>

                            {{-- E-Wallet --}}
                            <button type="button" class="pm-tile"
                                    :class="subMethod === 'E-Wallet' ? 'selected' : ''"
                                    @click="selectSubMethod('E-Wallet')">
                                <div class="pm-icon" style="background:#f0fdf4; color:#16a34a;">
                                    <i class="fas fa-wallet"></i>
                                </div>
                                <div>
                                    <div class="pm-title">E-Wallet</div>
                                    <div class="pm-sub">GoPay, OVO, DANA</div>
                                </div>
                                <div class="pm-check" x-show="subMethod === 'E-Wallet'" x-cloak>
                                    <i class="fas fa-check"></i>
                                </div>
                            </button>

                            {{-- QRIS --}}
                            <button type="button" class="pm-tile"
                                    :class="subMethod === 'QRIS' ? 'selected' : ''"
                                    @click="selectSubMethod('QRIS')">
                                <div class="pm-icon" style="background:#faf5ff; color:#7c3aed;">
                                    <i class="fas fa-qrcode"></i>
                                </div>
                                <div>
                                    <div class="pm-title">QRIS</div>
                                    <div class="pm-sub">Scan Kode QR Instan</div>
                                </div>
                                <div class="pm-check" x-show="subMethod === 'QRIS'" x-cloak>
                                    <i class="fas fa-check"></i>
                                </div>
                            </button>

                            {{-- Cash --}}
                            <button type="button" class="pm-tile"
                                    :class="subMethod === 'Cash' ? 'selected' : ''"
                                    @click="selectSubMethod('Cash')">
                                <div class="pm-icon" style="background:#fff7ed; color:#ea580c;">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                                <div>
                                    <div class="pm-title">Cash</div>
                                    <div class="pm-sub">Bayar Tunai di Loket</div>
                                </div>
                                <div class="pm-check" x-show="subMethod === 'Cash'" x-cloak>
                                    <i class="fas fa-check"></i>
                                </div>
                            </button>
                        </div>

                        @error('metode_pembayaran_detail')
                            <p class="inline-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                        @enderror

                        {{-- ═══ PANEL DINAMIS 1: TRANSFER BANK ═══ --}}
                        <div class="pm-detail-panel"
                             x-show="subMethod === 'Transfer Bank'" x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform -translate-y-1"
                             x-transition:enter-end="opacity-100 transform translate-y-0">
                            <div class="pm-detail-head">
                                <div class="pm-detail-head-title">
                                    <i class="fas fa-university"></i>
                                    <span>Rincian Transfer Bank / Virtual Account</span>
                                </div>
                                <span class="pm-detail-tag" x-text="activeBank.name"></span>
                            </div>

                            <div class="pm-detail-body">
                                <label class="pf-label" style="margin-bottom:8px;">Pilih Bank Tujuan</label>
                                <div class="provider-grid">
                                    <template x-for="bank in banks" :key="bank.code">
                                        <button type="button" class="provider-btn"
                                                :class="selectedBank === bank.code ? 'active' : ''"
                                                @click="selectedBank = bank.code">
                                            <span class="provider-logo"
                                                  :style="'background:' + bank.badgeBg + '; color:' + bank.badgeText"
                                                  x-text="bank.code.toUpperCase()"></span>
                                            <div style="min-width:0;">
                                                <div class="provider-name" x-text="bank.name"></div>
                                                <div class="provider-sub" x-text="bank.shortLabel"></div>
                                            </div>
                                        </button>
                                    </template>
                                </div>

                                <div class="pay-info-box">
                                    <div class="pay-info-row">
                                        <div style="min-width:0;">
                                            <div class="pay-info-k" x-text="activeBank.accountLabel"></div>
                                            <div class="pay-info-v va-number co-mono" x-text="activeBank.accountNumber"></div>
                                        </div>
                                        <button type="button" class="btn-copy"
                                                :class="copiedKey === 'bank-va' ? 'copied' : ''"
                                                @click="copyText(activeBank.accountRaw, 'bank-va')">
                                            <i :class="copiedKey === 'bank-va' ? 'fas fa-check' : 'far fa-copy'"></i>
                                            <span x-text="copiedKey === 'bank-va' ? 'Tersalin' : 'Salin VA'"></span>
                                        </button>
                                    </div>

                                    <div class="pay-info-row">
                                        <div style="min-width:0;">
                                            <div class="pay-info-k">Nama Penerima / Instansi</div>
                                            <div class="pay-info-v" x-text="activeBank.recipient"></div>
                                        </div>
                                    </div>

                                    <div class="pay-info-row">
                                        <div style="min-width:0;">
                                            <div class="pay-info-k">Nominal yang Harus Dibayar</div>
                                            <div class="pay-info-v nominal-accent">{{ $totalFormatted }}</div>
                                        </div>
                                        <button type="button" class="btn-copy"
                                                :class="copiedKey === 'bank-nominal' ? 'copied' : ''"
                                                @click="copyText(String(totalHarga), 'bank-nominal')">
                                            <i :class="copiedKey === 'bank-nominal' ? 'fas fa-check' : 'far fa-copy'"></i>
                                            <span x-text="copiedKey === 'bank-nominal' ? 'Tersalin' : 'Salin Nominal'"></span>
                                        </button>
                                    </div>
                                </div>

                                <div class="pay-steps-title">
                                    <i class="fas fa-list-ol"></i>
                                    <span x-text="'Cara Pembayaran via ' + activeBank.name"></span>
                                </div>
                                <ol class="pay-steps">
                                    <template x-for="(step, idx) in activeBank.steps" :key="idx">
                                        <li>
                                            <span class="pay-step-num" x-text="idx + 1"></span>
                                            <span x-text="step"></span>
                                        </li>
                                    </template>
                                </ol>
                            </div>
                        </div>

                        {{-- ═══ PANEL DINAMIS 2: E-WALLET ═══ --}}
                        <div class="pm-detail-panel"
                             x-show="subMethod === 'E-Wallet'" x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform -translate-y-1"
                             x-transition:enter-end="opacity-100 transform translate-y-0">
                            <div class="pm-detail-head">
                                <div class="pm-detail-head-title">
                                    <i class="fas fa-mobile-alt"></i>
                                    <span>Rincian Pembayaran E-Wallet</span>
                                </div>
                                <span class="pm-detail-tag" x-text="activeEwallet.name"></span>
                            </div>

                            <div class="pm-detail-body">
                                <label class="pf-label" style="margin-bottom:8px;">Pilih Dompet Digital</label>
                                <div class="provider-grid">
                                    <template x-for="ew in ewallets" :key="ew.code">
                                        <button type="button" class="provider-btn"
                                                :class="selectedEwallet === ew.code ? 'active' : ''"
                                                @click="selectedEwallet = ew.code">
                                            <span class="provider-logo"
                                                  :style="'background:' + ew.badgeBg + '; color:' + ew.badgeText"
                                                  x-text="ew.name.toUpperCase()"></span>
                                            <div style="min-width:0;">
                                                <div class="provider-name" x-text="ew.name"></div>
                                                <div class="provider-sub" x-text="ew.shortLabel"></div>
                                            </div>
                                        </button>
                                    </template>
                                </div>

                                <div class="pay-info-box">
                                    <div class="pay-info-row">
                                        <div style="min-width:0;">
                                            <div class="pay-info-k" x-text="activeEwallet.numberLabel"></div>
                                            <div class="pay-info-v va-number co-mono" x-text="activeEwallet.numberDisplay"></div>
                                        </div>
                                        <button type="button" class="btn-copy"
                                                :class="copiedKey === 'ewallet-num' ? 'copied' : ''"
                                                @click="copyText(activeEwallet.numberRaw, 'ewallet-num')">
                                            <i :class="copiedKey === 'ewallet-num' ? 'fas fa-check' : 'far fa-copy'"></i>
                                            <span x-text="copiedKey === 'ewallet-num' ? 'Tersalin' : 'Salin Nomor'"></span>
                                        </button>
                                    </div>

                                    <div class="pay-info-row">
                                        <div style="min-width:0;">
                                            <div class="pay-info-k">Nama Penerima</div>
                                            <div class="pay-info-v" x-text="activeEwallet.recipient"></div>
                                        </div>
                                    </div>

                                    <div class="pay-info-row">
                                        <div style="min-width:0;">
                                            <div class="pay-info-k">Nominal yang Harus Dibayar</div>
                                            <div class="pay-info-v nominal-accent">{{ $totalFormatted }}</div>
                                        </div>
                                        <button type="button" class="btn-copy"
                                                :class="copiedKey === 'ewallet-nominal' ? 'copied' : ''"
                                                @click="copyText(String(totalHarga), 'ewallet-nominal')">
                                            <i :class="copiedKey === 'ewallet-nominal' ? 'fas fa-check' : 'far fa-copy'"></i>
                                            <span x-text="copiedKey === 'ewallet-nominal' ? 'Tersalin' : 'Salin Nominal'"></span>
                                        </button>
                                    </div>
                                </div>

                                <div class="pay-steps-title">
                                    <i class="fas fa-list-ol"></i>
                                    <span x-text="'Langkah Pembayaran via ' + activeEwallet.name"></span>
                                </div>
                                <ol class="pay-steps">
                                    <template x-for="(step, idx) in activeEwallet.steps" :key="idx">
                                        <li>
                                            <span class="pay-step-num" x-text="idx + 1"></span>
                                            <span x-text="step"></span>
                                        </li>
                                    </template>
                                </ol>
                            </div>
                        </div>

                        {{-- ═══ PANEL DINAMIS 3: QRIS ═══ --}}
                        <div class="pm-detail-panel"
                             x-show="subMethod === 'QRIS'" x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform -translate-y-1"
                             x-transition:enter-end="opacity-100 transform translate-y-0">
                            <div class="pm-detail-head">
                                <div class="pm-detail-head-title">
                                    <i class="fas fa-qrcode"></i>
                                    <span>Scan QRIS untuk Membayar</span>
                                </div>
                                <span class="pm-detail-tag">Semua E-Wallet &amp; M-Banking</span>
                            </div>

                            <div class="pm-detail-body">
                                <div class="qris-layout">
                                    {{-- Left: QR Box --}}
                                    <div class="qris-card">
                                        <div class="qris-badge-bar">
                                            <span class="qris-logo-text">QR<span>IS</span></span>
                                            <span style="font-size:10px; font-weight:700; color:#64748b;">GPN • Nasional</span>
                                        </div>

                                        <div class="qris-frame">
                                            <img x-ref="qrisImg"
                                                 x-show="!qrFallback"
                                                 src="{{ $qrisImageUrl }}"
                                                 alt="QRIS {{ $destinasiNama }}"
                                                 x-on:error="qrFallback = true"
                                                 onerror="this.dataset.failed='1'">
                                            {{-- Crisp local SVG QR fallback when offline --}}
                                            <svg x-show="qrFallback" x-cloak viewBox="0 0 21 21" xmlns="http://www.w3.org/2000/svg" shape-rendering="crispEdges" aria-label="Kode QRIS Wanderlust">
                                                <rect width="21" height="21" fill="#ffffff"/>
                                                <path fill="#111827" d="M0,0h7v7h-7zM1,1v5h5v-5zM2,2h3v3h-3zM14,0h7v7h-7zM15,1v5h5v-5zM16,2h3v3h-3zM0,14h7v7h-7zM1,15v5h5v-5zM2,16h3v3h-3z"/>
                                                <path fill="#111827" d="M8,0h1v1h-1zM10,0h2v1h-2zM9,1h1v2h-1zM12,1h1v1h-1zM8,3h1v2h-1zM10,3h3v1h-3zM11,5h2v1h-2zM8,6h2v1h-2zM12,6h1v2h-1z"/>
                                                <path fill="#111827" d="M0,8h2v1h-2zM3,8h2v2h-2zM6,8h1v3h-1zM8,8h3v1h-3zM13,8h2v1h-2zM16,8h1v2h-1zM19,8h2v1h-2zM1,10h2v1h-2zM8,10h1v2h-1zM10,10h3v2h-3zM14,10h2v1h-2zM18,10h3v1h-3z"/>
                                                <path fill="#111827" d="M0,12h1v1h-1zM2,12h3v1h-3zM7,12h2v1h-2zM11,12h1v2h-1zM13,12h3v1h-3zM17,12h2v2h-2zM20,12h1v3h-1zM8,14h2v2h-2zM12,14h2v1h-2zM15,14h2v2h-2zM18,15h2v1h-2z"/>
                                                <path fill="#111827" d="M9,17h2v1h-2zM12,16h2v3h-2zM15,17h1v2h-1zM17,17h3v2h-3zM8,19h3v2h-3zM13,20h3v1h-3zM17,20h2v1h-2zM20,19h1v2h-1z"/>
                                            </svg>
                                        </div>

                                        <div style="font-size:11px; font-weight:800; color:#111827; line-height:1.3;">{{ $destinasiNama }}</div>
                                        <div class="co-mono" style="font-size:10px; font-weight:700; color:#64748b; margin-top:2px;">NMID: {{ $qrisNmid }}</div>

                                        <div class="qris-apps">
                                            <span class="qris-app-pill">GoPay</span>
                                            <span class="qris-app-pill">OVO</span>
                                            <span class="qris-app-pill">DANA</span>
                                            <span class="qris-app-pill">ShopeePay</span>
                                            <span class="qris-app-pill">M-Banking</span>
                                        </div>
                                    </div>

                                    {{-- Right: Merchant, Nominal & Steps --}}
                                    <div>
                                        <div class="pay-info-box">
                                            <div class="pay-info-row">
                                                <div style="min-width:0;">
                                                    <div class="pay-info-k">Merchant / Destinasi</div>
                                                    <div class="pay-info-v">Wanderlust — {{ $destinasiNama }}</div>
                                                    <div style="font-size:11px; color:#64748b; font-weight:600; margin-top:2px;">{{ $tiket->nama_tiket }} ({{ $jumlah_tiket }} Pax)</div>
                                                </div>
                                            </div>
                                            <div class="pay-info-row">
                                                <div style="min-width:0;">
                                                    <div class="pay-info-k">Nominal yang Harus Dibayar</div>
                                                    <div class="pay-info-v nominal-accent">{{ $totalFormatted }}</div>
                                                </div>
                                                <button type="button" class="btn-copy"
                                                        :class="copiedKey === 'qris-nominal' ? 'copied' : ''"
                                                        @click="copyText(String(totalHarga), 'qris-nominal')">
                                                    <i :class="copiedKey === 'qris-nominal' ? 'fas fa-check' : 'far fa-copy'"></i>
                                                    <span x-text="copiedKey === 'qris-nominal' ? 'Tersalin' : 'Salin'"></span>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="pay-steps-title">
                                            <i class="fas fa-camera"></i>
                                            <span>Cara Scan &amp; Bayar QRIS</span>
                                        </div>
                                        <ol class="pay-steps">
                                            <li>
                                                <span class="pay-step-num">1</span>
                                                <span>Buka aplikasi e-wallet atau mobile banking Anda, lalu pilih fitur <strong>Scan QR / QRIS</strong>.</span>
                                            </li>
                                            <li>
                                                <span class="pay-step-num">2</span>
                                                <span>Arahkan kamera ke kode QR di samping hingga nama merchant <strong>{{ $destinasiNama }}</strong> tampil.</span>
                                            </li>
                                            <li>
                                                <span class="pay-step-num">3</span>
                                                <span>Pastikan nominal tepat sebesar <strong>{{ $totalFormatted }}</strong>, lalu konfirmasi pembayaran dengan PIN.</span>
                                            </li>
                                            <li>
                                                <span class="pay-step-num">4</span>
                                                <span>Simpan screenshot bukti pembayaran berhasil dan unggah pada kolom <strong>Upload Bukti Pembayaran</strong> di bawah.</span>
                                            </li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ═══ PANEL DINAMIS 4: CASH (TUNAI DI LOKET) ═══ --}}
                        <div class="pm-detail-panel"
                             x-show="subMethod === 'Cash'" x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform -translate-y-1"
                             x-transition:enter-end="opacity-100 transform translate-y-0">
                            <div class="pm-detail-head">
                                <div class="pm-detail-head-title">
                                    <i class="fas fa-money-bill-wave"></i>
                                    <span>Rincian Pembayaran Tunai di Tempat (Cash)</span>
                                </div>
                                <span class="pm-detail-tag">Loket Destinasi</span>
                            </div>

                            <div class="pm-detail-body">
                                {{-- Highlight Nominal Pembayaran Tunai --}}
                                <div class="cash-total-banner">
                                    <div>
                                        <div class="pay-info-k" style="color:#076F82;">Total Tagihan Tunai yang Harus Dibayarkan</div>
                                        <div style="font-size:22px; font-weight:900; color:#076F82; font-variant-numeric:tabular-nums; margin-top:2px;">
                                            {{ $totalFormatted }}
                                        </div>
                                        <div style="font-size:11px; font-weight:600; color:#475569; margin-top:3px;">
                                            {{ $jumlah_tiket }} tiket &times; {{ $hargaSatuanFormatted }} &bull; Biaya layanan GRATIS
                                        </div>
                                    </div>
                                    <div style="text-align:right;">
                                        <span style="display:inline-flex; align-items:center; gap:6px; background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46; font-size:11px; font-weight:800; padding:6px 11px; border-radius:999px;">
                                            <i class="fas fa-check-circle"></i> Siapkan Uang Pas / Tunai
                                        </span>
                                    </div>
                                </div>

                                {{-- Detail Lokasi & Ringkasan Loket --}}
                                <div class="pay-info-box">
                                    <div class="pay-info-row">
                                        <div style="min-width:0;">
                                            <div class="pay-info-k">Lokasi Loket Pembayaran</div>
                                            <div class="pay-info-v">Loket Tiket {{ $destinasiNama }}</div>
                                            @if($destinasiLokasi !== '')
                                                <div style="font-size:11px; color:#64748b; font-weight:500; margin-top:2px;">{{ $destinasiLokasi }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="pay-info-row">
                                        <div style="min-width:0;">
                                            <div class="pay-info-k">Tanggal Kunjungan &amp; Pemesan</div>
                                            <div class="pay-info-v">{{ \Carbon\Carbon::parse($tanggal_transaksi)->translatedFormat('d F Y') }} &bull; {{ Auth::user()->name }}</div>
                                        </div>
                                    </div>
                                    <div class="pay-info-row" style="display:block;">
                                        <div class="pay-info-k">Konfirmasi Nominal Uang Tunai yang Disiapkan (Opsional)</div>
                                        <div class="cash-quick-wrap">
                                            <template x-for="amt in cashSuggestions" :key="amt">
                                                <button type="button" class="cash-chip"
                                                        :class="Number(cashPrepared) === amt ? 'active' : ''"
                                                        @click="cashPrepared = amt"
                                                        x-text="amt === totalHarga ? 'Uang Pas (' + formatRupiah(amt) + ')' : formatRupiah(amt)">
                                                </button>
                                            </template>
                                        </div>
                                        <div class="cash-input-wrap">
                                            <span class="cash-input-prefix">Rp</span>
                                            <input type="number" min="0" step="1000"
                                                   x-model.number="cashPrepared"
                                                   placeholder="Masukkan nominal tunai yang dibawa"
                                                   class="cash-input">
                                        </div>
                                        <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-top:8px; font-size:12px; font-weight:700; flex-wrap:wrap;">
                                            <span style="color:#475569;">
                                                Status Nominal:
                                                <span x-show="cashDelta === 0" style="color:#059669;">Uang pas ({{ $totalFormatted }})</span>
                                                <span x-show="cashDelta > 0" style="color:#076F82;" x-text="'Estimasi kembalian ' + formatRupiah(cashDelta)"></span>
                                                <span x-show="cashDelta < 0" style="color:#dc2626;" x-text="'Kurang ' + formatRupiah(Math.abs(cashDelta)) + ' dari total tagihan'"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="pay-steps-title">
                                    <i class="fas fa-store"></i>
                                    <span>Alur Pembayaran Tunai &amp; Verifikasi</span>
                                </div>
                                <ol class="pay-steps">
                                    <li>
                                        <span class="pay-step-num">1</span>
                                        <span>Datangi <strong>Loket Tiket {{ $destinasiNama }}</strong> dan sebutkan pemesanan atas nama <strong>{{ Auth::user()->name }}</strong>.</span>
                                    </li>
                                    <li>
                                        <span class="pay-step-num">2</span>
                                        <span>Serahkan pembayaran tunai sebesar <strong>{{ $totalFormatted }}</strong> kepada petugas kasir/loket.</span>
                                    </li>
                                    <li>
                                        <span class="pay-step-num">3</span>
                                        <span>Minta struk atau kwitansi pembayaran tunai resmi dari petugas loket.</span>
                                    </li>
                                    <li>
                                        <span class="pay-step-num">4</span>
                                        <span>Sesuai alur verifikasi sistem, unggah foto struk/kwitansi tunai pada kolom <strong>Upload Bukti Pembayaran</strong> di bawah lalu klik <strong>Bayar Sekarang</strong>.</span>
                                    </li>
                                </ol>
                            </div>
                        </div>

                    </div>

                    {{-- ─── TAB 2: WANDERLUST PAY ─── --}}
                    <div x-show="paymentType === 'Wanderlust Pay'" x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100">

                        <input type="hidden" name="metode_pembayaran" value="Wanderlust Pay"
                               :disabled="paymentType !== 'Wanderlust Pay'">

                        <div class="wallet-card">
                            <div class="wallet-label">Wanderlust Pay Wallet</div>
                            <div class="wallet-balance">Rp {{ number_format($userSaldo, 0, ',', '.') }}</div>
                            <div class="wallet-footer">
                                <span>{{ Auth::user()->name }}</span>
                                <span><i class="fas fa-bolt" style="margin-right:4px;"></i> Instant Checkout</span>
                            </div>
                        </div>

                        @if($isSaldoCukup)
                            <div class="wallet-status-bar wallet-status-ok">
                                <span><i class="fas fa-check-circle" style="margin-right:6px;"></i>Saldo mencukupi untuk tagihan {{ $totalFormatted }}.</span>
                                <span style="font-size:11px;">Sisa setelah bayar: Rp {{ number_format($userSaldo - $totalInt, 0, ',', '.') }}</span>
                            </div>
                        @else
                            <div class="wallet-status-bar wallet-status-low">
                                <span><i class="fas fa-exclamation-triangle" style="margin-right:6px;"></i>Saldo kurang Rp {{ number_format($totalInt - $userSaldo, 0, ',', '.') }} dari total tagihan.</span>
                                <a href="{{ route('topup.index') }}" style="color:#076F82; text-decoration:underline; font-weight:800;">Top-up Saldo</a>
                            </div>
                        @endif

                        <div>
                            <label class="pf-label" for="pin">Proteksi Keamanan (PIN 6-Digit)</label>
                            <div style="position:relative;">
                                <i class="fas fa-key" style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#9ca3af;"></i>
                                <input type="password" name="pin" id="pin"
                                       maxlength="6" placeholder="••••••"
                                       pattern="[0-9]*" inputmode="numeric"
                                       :required="paymentType === 'Wanderlust Pay'"
                                       :disabled="paymentType !== 'Wanderlust Pay'"
                                       class="pin-input">
                            </div>
                            <p style="font-size:11px; color:#6b7280; font-weight:600; margin-top:7px;">
                                Gunakan PIN standar <code class="co-mono" style="background:#f3f4f6; padding:2px 6px; border-radius:4px; color:#076F82; font-weight:800;">123456</code> untuk simulasi pembayaran instan.
                            </p>
                            @error('pin')
                                <p class="inline-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                </div>

                {{-- 4. Upload Bukti Pembayaran (Transfer Manual) --}}
                <div class="pf-card"
                     x-show="paymentType === 'Transfer Manual'" x-cloak
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100">
                    <div class="card-heading">
                        <span class="card-heading-left"><i class="fas fa-file-upload"></i> Upload Bukti Pembayaran</span>
                        <span class="card-badge">Wajib (JPG/PNG • Maks. 2 MB)</span>
                    </div>

                    <label class="pf-label" for="bukti_pembayaran" x-text="uploadLabelText"></label>

                    <div class="upload-area">
                        <input type="file" name="bukti_pembayaran" id="bukti_pembayaran"
                               accept="image/jpeg,image/png,image/jpg"
                               :required="paymentType === 'Transfer Manual'"
                               :disabled="paymentType !== 'Transfer Manual'"
                               onchange="previewImage(event)">
                        <i class="fas fa-cloud-upload-alt" style="font-size:30px; color:#076F82; opacity:0.75; display:block; margin-bottom:8px;"></i>
                        <p style="font-size:13px; font-weight:700; color:#1f2937; margin-bottom:4px;" x-text="uploadPromptText"></p>
                        <p style="font-size:11px; color:#6b7280; font-weight:600; text-transform:uppercase; letter-spacing:0.05em;">Format JPG / JPEG / PNG • Maksimal 2 MB</p>

                        <div id="preview-container" style="display:none; margin:16px auto 0; max-width:220px;">
                            <div style="width:136px; height:136px; border-radius:10px; overflow:hidden; border:1px solid #cbd5e1; position:relative; margin:0 auto; background:#ffffff;">
                                <img id="file-preview" alt="Preview bukti pembayaran" style="width:100%; height:100%; object-fit:cover;">
                                <button type="button" onclick="clearPreview(event)" title="Hapus file"
                                        style="position:absolute; top:6px; right:6px; width:24px; height:24px; background:#ef4444; color:#ffffff; border:none; border-radius:50%; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:11px; z-index:20;">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <p id="file-meta" style="font-size:11px; font-weight:700; color:#076F82; margin-top:8px; word-break:break-all;"></p>
                        </div>
                    </div>

                    <p id="file-size-warning" class="inline-error" style="display:none;">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>Ukuran file melebihi 2 MB. Silakan pilih gambar yang lebih kecil agar lolos validasi.</span>
                    </p>

                    @error('bukti_pembayaran')
                        <p class="inline-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                    @enderror
                </div>

            </div>
            {{-- end LEFT COLUMN --}}

            {{-- ══ RIGHT COLUMN: RINCIAN HARGA ══ --}}
            <div class="co-right">
                <div class="pf-card" style="margin-bottom:0;">
                    <div class="card-heading">
                        <span class="card-heading-left"><i class="fas fa-receipt"></i> Rincian Harga</span>
                    </div>

                    <div class="price-row">
                        <span class="pr-label">Harga per tiket</span>
                        <span class="pr-val">{{ $hargaSatuanFormatted }}</span>
                    </div>
                    <div class="price-row">
                        <span class="pr-label">Jumlah tiket</span>
                        <span class="pr-val">&times; {{ $jumlah_tiket }} Pax</span>
                    </div>
                    <div class="price-row">
                        <span class="pr-label">Biaya Layanan</span>
                        <span style="font-size:11px; font-weight:800; background:#dcfce7; color:#15803d; padding:3px 9px; border-radius:999px; text-transform:uppercase;">GRATIS</span>
                    </div>
                    <div class="price-row">
                        <span class="pr-label">Metode Dipilih</span>
                        <span class="pr-val" style="font-size:12px;"
                              :style="selectedMethodSummary === 'Belum dipilih' ? 'color:#9ca3af; font-weight:600;' : 'color:#076F82; font-weight:800;'"
                              x-text="selectedMethodSummary">Belum dipilih</span>
                    </div>

                    {{-- Balanced Total Pembayaran Box --}}
                    <div class="price-total-box">
                        <div class="price-total-left">
                            <span class="pt-label">Total Pembayaran</span>
                            <span class="pt-sub">Termasuk pajak &amp; biaya</span>
                        </div>
                        <span class="pt-val">{{ $totalFormatted }}</span>
                    </div>

                    <button type="submit"
                            :disabled="paymentType === 'Transfer Manual' && !subMethod"
                            class="btn-pay">
                        <i class="fas fa-lock" style="font-size:12px; opacity:0.85;"></i>
                        <span x-text="(paymentType === 'Transfer Manual' && !subMethod) ? 'Pilih Metode Dulu' : 'Bayar Sekarang'">Bayar Sekarang</span>
                    </button>

                    <a href="{{ route('tiket.pesan', $tiket->id) }}" class="btn-back">
                        <i class="fas fa-arrow-left" style="font-size:12px;"></i> Kembali
                    </a>

                    <p style="text-align:center; font-size:10px; color:#9ca3af; font-weight:700; text-transform:uppercase; letter-spacing:0.07em; margin-top:14px;">
                        <i class="fas fa-shield-alt" style="color:#076F82; margin-right:4px;"></i> Secured by MockPay&trade;
                    </p>
                </div>
            </div>
            {{-- end RIGHT COLUMN --}}

        </div>{{-- end co-grid --}}
    </div>
</form>

<script>
    window.__CHECKOUT_CONFIG__ = @json($checkoutConfig);

    window.checkoutFlow = function () {
        const cfg = window.__CHECKOUT_CONFIG__;

        return {
            paymentType: cfg.initialPaymentType,
            subMethod: cfg.initialSubMethod,
            totalHarga: cfg.totalHarga,
            totalFormatted: cfg.totalFormatted,
            banks: cfg.banks,
            ewallets: cfg.ewallets,
            cashSuggestions: cfg.cashSuggestions,
            selectedBank: cfg.banks[0].code,
            selectedEwallet: cfg.ewallets[0].code,
            cashPrepared: cfg.totalHarga,
            copiedKey: '',
            qrFallback: false,
            _copyTimer: null,

            init() {
                if (this.$refs.qrisImg && (this.$refs.qrisImg.dataset.failed === '1' || (this.$refs.qrisImg.complete && this.$refs.qrisImg.naturalWidth === 0))) {
                    this.qrFallback = true;
                }
            },

            get activeBank() {
                return this.banks.find(b => b.code === this.selectedBank) || this.banks[0];
            },

            get activeEwallet() {
                return this.ewallets.find(e => e.code === this.selectedEwallet) || this.ewallets[0];
            },

            get cashDelta() {
                const prepared = Number(this.cashPrepared) || 0;
                return prepared - Number(this.totalHarga);
            },

            get selectedMethodSummary() {
                if (this.paymentType === 'Wanderlust Pay') {
                    return 'Wanderlust Pay';
                }
                if (!this.subMethod) {
                    return 'Belum dipilih';
                }
                if (this.subMethod === 'Transfer Bank') {
                    return 'Transfer Bank (' + this.activeBank.code + ')';
                }
                if (this.subMethod === 'E-Wallet') {
                    return 'E-Wallet (' + this.activeEwallet.name + ')';
                }
                if (this.subMethod === 'QRIS') {
                    return 'QRIS';
                }
                if (this.subMethod === 'Cash') {
                    return 'Cash (Tunai di Loket)';
                }
                return this.subMethod;
            },

            get uploadLabelText() {
                if (this.subMethod === 'Transfer Bank') {
                    return 'Unggah Bukti Transfer ' + this.activeBank.name + ' (JPG/PNG, Maks. 2 MB)';
                }
                if (this.subMethod === 'E-Wallet') {
                    return 'Unggah Screenshot Bukti Transfer ' + this.activeEwallet.name + ' (JPG/PNG, Maks. 2 MB)';
                }
                if (this.subMethod === 'QRIS') {
                    return 'Unggah Screenshot Bukti Bayar QRIS (JPG/PNG, Maks. 2 MB)';
                }
                if (this.subMethod === 'Cash') {
                    return 'Unggah Foto Struk / Kwitansi Pembayaran Tunai di Loket (JPG/PNG, Maks. 2 MB)';
                }
                return 'Pilih File Bukti Pembayaran (JPG/PNG, Maks. 2 MB)';
            },

            get uploadPromptText() {
                if (this.subMethod === 'Cash') {
                    return 'Klik atau seret foto struk/kwitansi loket Anda ke sini';
                }
                if (this.subMethod === 'QRIS') {
                    return 'Klik atau seret screenshot bukti pembayaran QRIS ke sini';
                }
                if (this.subMethod === 'E-Wallet') {
                    return 'Klik atau seret screenshot bukti transfer E-Wallet ke sini';
                }
                return 'Klik atau seret file bukti transfer Anda ke sini';
            },

            switchTab(type) {
                this.paymentType = type;
                if (type === 'Wanderlust Pay') {
                    this.subMethod = 'Wanderlust Pay';
                } else if (this.subMethod === 'Wanderlust Pay') {
                    this.subMethod = '';
                }
            },

            selectSubMethod(method) {
                this.subMethod = method;
                this.copiedKey = '';
            },

            formatRupiah(num) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.max(0, Number(num) || 0));
            },

            copyText(text, key) {
                const onSuccess = () => {
                    this.copiedKey = key;
                    clearTimeout(this._copyTimer);
                    this._copyTimer = setTimeout(() => {
                        if (this.copiedKey === key) {
                            this.copiedKey = '';
                        }
                    }, 2200);
                };

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(text).then(onSuccess).catch(() => {
                        this.fallbackCopy(text, onSuccess);
                    });
                } else {
                    this.fallbackCopy(text, onSuccess);
                }
            },

            fallbackCopy(text, onSuccess) {
                const ta = document.createElement('textarea');
                ta.value = text;
                ta.setAttribute('readonly', '');
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                try {
                    document.execCommand('copy');
                    onSuccess();
                } catch (e) {
                    // noop
                }
                document.body.removeChild(ta);
            },

            handleSubmit(event) {
                if (this.$refs.subMethodInput) {
                    this.$refs.subMethodInput.value = this.subMethod;
                }

                if (this.paymentType === 'Transfer Manual' && !this.subMethod) {
                    event.preventDefault();
                    alert('Silakan pilih metode pembayaran terlebih dahulu.');
                    return;
                }

                const message = this.paymentType === 'Wanderlust Pay'
                    ? 'Lanjutkan pembayaran instan sebesar ' + this.totalFormatted + ' menggunakan Wanderlust Pay?'
                    : 'Lanjutkan pembayaran sebesar ' + this.totalFormatted + ' menggunakan metode ' + this.selectedMethodSummary + '?';

                if (!confirm(message)) {
                    event.preventDefault();
                }
            }
        };
    };

    function previewImage(event) {
        const input = event.target;
        const container = document.getElementById('preview-container');
        const preview = document.getElementById('file-preview');
        const meta = document.getElementById('file-meta');
        const sizeWarn = document.getElementById('file-size-warning');

        if (input.files && input.files[0]) {
            const file = input.files[0];
            const sizeKB = Math.round(file.size / 1024);
            const sizeText = sizeKB >= 1024
                ? (file.size / (1024 * 1024)).toFixed(2) + ' MB'
                : sizeKB + ' KB';

            if (sizeWarn) {
                sizeWarn.style.display = file.size > 2 * 1024 * 1024 ? 'flex' : 'none';
            }

            if (meta) {
                meta.textContent = file.name + ' (' + sizeText + ')';
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                container.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    }

    function clearPreview(event) {
        event.preventDefault();
        event.stopPropagation();
        const input = document.getElementById('bukti_pembayaran');
        const preview = document.getElementById('file-preview');
        const container = document.getElementById('preview-container');
        const meta = document.getElementById('file-meta');
        const sizeWarn = document.getElementById('file-size-warning');

        if (input) input.value = '';
        if (preview) preview.src = '';
        if (container) container.style.display = 'none';
        if (meta) meta.textContent = '';
        if (sizeWarn) sizeWarn.style.display = 'none';
    }
</script>
@endsection
