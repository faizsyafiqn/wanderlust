@extends('layouts.ptw')

@section('title', 'Analitik Penjualan — Wanderlust Partner')

@push('styles')
<style>
    body, html, input, select, textarea, button { font-family: 'Inter', sans-serif !important; }
    body { background: #f8fafc; }

    /* Table row hover */
    #transaksiTable tbody tr:hover {
        background: rgba(7, 111, 130, 0.02) !important;
    }
</style>
@endpush

@section('content')

{{-- ============================================================
     HERO BANNER (Minimalist Flat Card)
============================================================ --}}
<div class="bg-white border border-gray-200 rounded-xl p-6 mb-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Analitik Penjualan &amp; Pendapatan</h1>
        <p class="text-sm text-gray-500 mt-1">Pantau tren penjualan tiket dan analisis performa bisnis destinasi wisata Anda.</p>
    </div>

    <div class="flex flex-col sm:flex-row gap-4 flex-shrink-0">
        {{-- Quick KPI badges --}}
        <div class="bg-gray-50 border border-gray-100 rounded-xl px-5 py-3 text-center min-w-[130px]">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Total Pendapatan</p>
            <p class="text-xl font-bold text-gray-800">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="bg-gray-50 border border-gray-100 rounded-xl px-5 py-3 text-center min-w-[110px]">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Tiket Terjual</p>
            <p class="text-xl font-bold text-gray-800">{{ number_format($totalTiket, 0, ',', '.') }}</p>
        </div>
        <div class="bg-gray-50 border border-gray-100 rounded-xl px-5 py-3 text-center min-w-[110px]">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Transaksi</p>
            <p class="text-xl font-bold text-gray-800">{{ number_format($totalTransaksi, 0, ',', '.') }}</p>
        </div>
    </div>
</div>

{{-- ============================================================
     SECTION 1 – PERIOD FILTER (Segmented Control)
============================================================ --}}
@php
    $activePeriod = $period ?? 'bulanan';
    $periodOptions = [
        'harian'   => 'Harian',
        'mingguan' => 'Mingguan',
        'bulanan'  => 'Bulanan',
        'tahunan'  => 'Tahunan',
    ];
    $activePeriodLabel = $periodLabel ?? ($periodOptions[$activePeriod] ?? 'Bulanan');
    $activeTrendSubtitle = $trendSubtitle ?? 'Tren revenue 30 hari terakhir';
@endphp
<div class="mb-8">
    <div class="bg-white border border-gray-200 rounded-xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-0.5">Filter Periode</p>
            <p class="text-gray-700 font-bold text-sm">Menampilkan data <span class="text-[#076F82]">{{ $activePeriodLabel }}</span></p>
        </div>

        {{-- Segmented Control --}}
        <div class="flex flex-wrap items-center bg-gray-100 rounded-xl p-1 gap-1 border border-gray-200">
            @foreach($periodOptions as $key => $label)
                <a
                    id="filter-{{ $key }}"
                    href="{{ route('ptw.analitik.index', ['period' => $key]) }}"
                    class="px-5 py-2 rounded-lg text-xs transition-all duration-200 tracking-wide {{ $activePeriod === $key ? 'bg-[#076F82] text-white font-bold' : 'text-gray-500 hover:text-gray-800 hover:bg-white/60 font-medium' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>
</div>

{{-- ============================================================
     SECTION 2 – TREND CHART (Line Chart)
============================================================ --}}
<div class="mb-8">
    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-xl font-bold text-gray-900 tracking-tight">
                    <i class="fas fa-chart-area text-[#076F82] mr-2"></i>Visualisasi Penjualan
                </h2>
                <p id="trendSubtitle" class="text-sm text-gray-400 font-medium mt-0.5">{{ $activeTrendSubtitle }}</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-3 h-3 rounded-full bg-[#076F82]"></div>
                <span class="text-xs font-bold text-gray-500">Revenue (IDR)</span>
            </div>
        </div>
        <div class="relative w-full h-72" style="height: 288px;">
            <canvas id="salesTrendChart" style="width: 100%; height: 100%;"></canvas>
        </div>
    </div>
</div>

{{-- ============================================================
     SECTION 3 – CATEGORY (Pie Chart) + Mini Stats
============================================================ --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">

    {{-- Pie Chart Card --}}
    <div class="lg:col-span-1">
        <div class="bg-white border border-gray-200 rounded-xl p-6 h-full flex flex-col">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-gray-900 tracking-tight">
                    <i class="fas fa-chart-pie text-purple-500 mr-2"></i>Kategori Terlaris
                </h2>
                <p class="text-sm text-gray-400 font-medium mt-0.5">Distribusi penjualan per tipe tiket</p>
            </div>
            <div class="relative w-full h-72 flex justify-center" style="height: 288px;">
                <canvas id="categoryPieChart" style="width: 100%; height: 100%;"></canvas>
            </div>
            {{-- Legend --}}
            <div class="mt-6 space-y-2" id="pieLegend"></div>
        </div>
    </div>

    {{-- Performance Breakdown --}}
    <div class="lg:col-span-2">
        <div class="bg-white border border-gray-200 rounded-xl p-6 h-full flex flex-col">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-gray-900 tracking-tight">
                    <i class="fas fa-trophy text-amber-500 mr-2"></i>Performance Breakdown
                </h2>
                <p class="text-sm text-gray-400 font-medium mt-0.5">Komposisi penjualan per kategori tiket</p>
            </div>
            <div class="flex-grow space-y-4" id="breakdownBars" style="min-height: 288px;">
                {{-- Rendered cleanly by JS inside DOMContentLoaded --}}
            </div>
        </div>
    </div>

</div>

{{-- ============================================================
     SECTION 4 – RAW DATA TABLE + EXPORT
============================================================ --}}
<div class="bg-white border border-gray-200 rounded-xl p-6">

    {{-- Table Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-gray-200 mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-900 tracking-tight">
                <i class="fas fa-table text-gray-600 mr-2"></i>Riwayat Transaksi
            </h2>
            <p class="text-sm text-gray-400 font-medium mt-0.5">
                Menampilkan {{ $transaksiRaw instanceof \Illuminate\Support\Collection ? $transaksiRaw->count() : count($transaksiRaw) }} transaksi terbaru
            </p>
        </div>

        {{-- Export Buttons --}}
        <div class="flex items-center gap-3">
            <button id="exportPdfBtn"
                    type="button"
                    onclick="exportTableToPDF()"
                    class="group flex items-center gap-2 px-5 py-2.5 rounded-xl border border-[#076F82] text-[#076F82] hover:bg-[#076F82] hover:text-white transition-all duration-300 text-xs font-bold uppercase tracking-wider">
                <i class="fas fa-file-pdf text-sm"></i>
                <span>Export PDF</span>
            </button>
            <button id="exportExcelBtn"
                    type="button"
                    onclick="exportTableToExcel()"
                    class="group flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#076F82] text-white hover:bg-[#065A6A] transition-all duration-300 text-xs font-bold uppercase tracking-wider">
                <i class="fas fa-file-excel text-sm"></i>
                <span>Export Excel</span>
            </button>
        </div>
    </div>

    {{-- Scrollable Table --}}
    <div class="overflow-x-auto">
        <table id="transaksiTable" class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wider">#</th>
                    <th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wider">Kode Transaksi</th>
                    <th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wider">Wisatawan</th>
                    <th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wider">Tiket</th>
                    <th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wider">Jumlah</th>
                    <th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wider">Total Harga</th>
                    <th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-4 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($transaksiRaw as $i => $t)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4 text-gray-400 font-bold">{{ $i + 1 }}</td>
                    <td class="px-6 py-4">
                        <span class="font-bold text-gray-800 font-mono text-xs tracking-wider">
                            {{ $t->kode_transaksi ?? '-' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ \App\Support\MediaUrl::avatar($t->wisatawan->user->foto_profil ?? null, $t->wisatawan->user->name ?? 'W', 64, '076F82') }}"
                                 class="w-8 h-8 rounded-full object-cover flex-shrink-0" alt="avatar">
                            <span class="font-bold text-gray-800">{{ $t->wisatawan->user->name ?? '-' }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-semibold text-gray-700">{{ $t->tiket->nama_tiket ?? '-' }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-[#076F82]/10 text-[#076F82] font-bold text-sm">
                            {{ $t->jumlah_tiket }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-bold text-gray-900">
                            Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-500 font-medium">
                        {{ $t->tanggal_transaksi ? \Carbon\Carbon::parse($t->tanggal_transaksi)->format('d M Y') : ($t->created_at ? \Carbon\Carbon::parse($t->created_at)->format('d M Y') : '-') }}
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $normalizedStatus = strtolower((string) ($t->status_transaksi ?? ''));
                            $statusMap = [
                                'berhasil' => ['bg-emerald-100 text-emerald-700', 'Berhasil'],
                                'paid' => ['bg-emerald-100 text-emerald-700', 'Berhasil'],
                                'success' => ['bg-emerald-100 text-emerald-700', 'Berhasil'],
                                'menunggu_verifikasi' => ['bg-blue-100 text-blue-700', 'Menunggu Verifikasi'],
                                'pending' => ['bg-amber-100 text-amber-700', 'Pending'],
                                'gagal' => ['bg-red-100 text-red-700', 'Gagal'],
                                'dibatalkan' => ['bg-red-100 text-red-700', 'Dibatalkan'],
                            ];
                            $statusInfo = $statusMap[$normalizedStatus] ?? ['bg-gray-100 text-gray-600', ucfirst(str_replace('_', ' ', $t->status_transaksi ?? '-'))];
                        @endphp
                        <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $statusInfo[0] }}">
                            {{ $statusInfo[1] }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-20 text-center">
                        <div class="flex flex-col items-center gap-4">
                            <div class="w-20 h-20 rounded-full bg-gray-50 border border-gray-100 flex items-center justify-center text-3xl text-gray-300">
                                <i class="fas fa-inbox"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-700 text-lg">Belum ada transaksi</p>
                                <p class="text-gray-400 font-medium text-sm mt-1">Data transaksi Anda akan muncul di sini.</p>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const analyticsData = {
        period: @json($activePeriod),
        periodLabel: @json($activePeriodLabel),
        trendLabels: @json($realLabels ?? []),
        trendValues: @json($realData ?? []),
        categoryLabels: @json($realCategories ?? []),
        categoryCounts: @json($realCategoryCounts ?? []),
        categoryBreakdown: @json($categoryBreakdown ?? []),
    };

    const PALETTE = [
        '#076F82', // brand teal
        '#f59e0b', // amber
        '#8b5cf6', // purple
        '#10b981', // emerald
        '#ef4444', // red
        '#3b82f6', // blue
        '#f97316', // orange
        '#ec4899', // pink
    ];

    const finalTrendLabels = Array.isArray(analyticsData.trendLabels) ? analyticsData.trendLabels : [];
    const finalTrendData = Array.isArray(analyticsData.trendValues)
        ? analyticsData.trendValues.map(function (v) { return Number(v) || 0; })
        : [];

    const breakdownItems = Array.isArray(analyticsData.categoryBreakdown) && analyticsData.categoryBreakdown.length > 0
        ? analyticsData.categoryBreakdown.map(function (item) {
            return {
                label: String(item.label ?? '-'),
                count: Number(item.count) || 0,
                percentage: Number(item.percentage) || 0,
            };
        })
        : (function () {
            const labels = Array.isArray(analyticsData.categoryLabels) ? analyticsData.categoryLabels : [];
            const counts = Array.isArray(analyticsData.categoryCounts) ? analyticsData.categoryCounts.map(function (v) { return Number(v) || 0; }) : [];
            const total = counts.reduce(function (sum, v) { return sum + v; }, 0);
            return labels.map(function (label, idx) {
                const count = counts[idx] || 0;
                return {
                    label: String(label ?? '-'),
                    count: count,
                    percentage: total > 0 ? Number(((count / total) * 100).toFixed(1)) : 0,
                };
            });
        })();

    const finalCategoryLabels = breakdownItems.map(function (item) { return item.label; });
    const finalCategoryData = breakdownItems.map(function (item) { return item.count; });

    function colorAt(index) {
        return PALETTE[index % PALETTE.length];
    }

    function renderPieLegend() {
        const container = document.getElementById('pieLegend');
        if (!container) return;
        container.replaceChildren();

        if (breakdownItems.length === 0) {
            const emptyMsg = document.createElement('p');
            emptyMsg.className = 'text-xs font-medium text-gray-400 text-center py-2';
            emptyMsg.textContent = 'Belum ada penjualan kategori pada periode ini.';
            container.appendChild(emptyMsg);
            return;
        }

        breakdownItems.forEach(function (item, idx) {
            const row = document.createElement('div');
            row.className = 'flex items-center justify-between gap-3';

            const left = document.createElement('div');
            left.className = 'flex items-center gap-2.5 min-w-0';

            const dot = document.createElement('div');
            dot.className = 'w-2.5 h-2.5 rounded-full flex-shrink-0';
            dot.style.background = colorAt(idx);

            const nameSpan = document.createElement('span');
            nameSpan.className = 'text-xs font-medium text-gray-600 truncate max-w-[140px]';
            nameSpan.title = item.label;
            nameSpan.textContent = item.label;

            left.appendChild(dot);
            left.appendChild(nameSpan);

            const right = document.createElement('div');
            right.className = 'flex items-center gap-2 flex-shrink-0';

            const countSpan = document.createElement('span');
            countSpan.className = 'text-xs font-bold text-gray-900';
            countSpan.textContent = String(item.count);

            const pctSpan = document.createElement('span');
            pctSpan.className = 'text-[10px] font-medium text-gray-400';
            pctSpan.textContent = item.percentage.toFixed(1) + '%';

            right.appendChild(countSpan);
            right.appendChild(pctSpan);

            row.appendChild(left);
            row.appendChild(right);
            container.appendChild(row);
        });
    }

    function renderBreakdownBars() {
        const container = document.getElementById('breakdownBars');
        if (!container) return;
        container.replaceChildren();

        if (breakdownItems.length === 0) {
            const emptyWrap = document.createElement('div');
            emptyWrap.className = 'h-full flex items-center justify-center text-gray-400 text-sm font-medium py-12';
            emptyWrap.textContent = 'Belum ada data kategori pada periode ini.';
            container.appendChild(emptyWrap);
            return;
        }

        breakdownItems.forEach(function (item, idx) {
            const pctText = item.percentage.toFixed(1);
            const itemWrap = document.createElement('div');

            const header = document.createElement('div');
            header.className = 'flex items-center justify-between mb-1.5 gap-3';

            const labelEl = document.createElement('span');
            labelEl.className = 'text-sm font-semibold text-gray-700';
            labelEl.textContent = item.label;

            const statEl = document.createElement('span');
            statEl.className = 'text-sm font-bold text-gray-900 flex-shrink-0';
            statEl.textContent = item.count + ' tiket ';

            const pctEl = document.createElement('span');
            pctEl.className = 'text-gray-400 font-normal';
            pctEl.textContent = '(' + pctText + '%)';
            statEl.appendChild(pctEl);

            header.appendChild(labelEl);
            header.appendChild(statEl);

            const track = document.createElement('div');
            track.className = 'w-full h-2 rounded-full bg-gray-100 overflow-hidden';

            const bar = document.createElement('div');
            bar.className = 'h-full rounded-full transition-all duration-1000 ease-out';
            bar.style.width = Math.min(Math.max(item.percentage, 0), 100) + '%';
            bar.style.background = colorAt(idx);

            track.appendChild(bar);
            itemWrap.appendChild(header);
            itemWrap.appendChild(track);
            container.appendChild(itemWrap);
        });
    }

    function renderCharts() {
        if (typeof window.Chart === 'undefined') {
            return;
        }

        const trendCanvas = document.getElementById('salesTrendChart');
        if (trendCanvas) {
            if (window.trendChart && typeof window.trendChart.destroy === 'function') {
                window.trendChart.destroy();
            }
            const trendCtx = trendCanvas.getContext('2d');
            const gradientFill = trendCtx.createLinearGradient(0, 0, 0, 280);
            gradientFill.addColorStop(0, 'rgba(7, 111, 130, 0.25)');
            gradientFill.addColorStop(0.6, 'rgba(7, 111, 130, 0.05)');
            gradientFill.addColorStop(1, 'rgba(7, 111, 130, 0.0)');

            window.trendChart = new window.Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: finalTrendLabels,
                    datasets: [{
                        label: 'Revenue (IDR)',
                        data: finalTrendData,
                        fill: true,
                        backgroundColor: gradientFill,
                        borderColor: '#076F82',
                        borderWidth: 2,
                        tension: 0.4,
                        pointBackgroundColor: '#076F82',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#076F82',
                        pointHoverBorderColor: '#fff',
                        pointHoverBorderWidth: 2,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(4, 79, 92, 0.9)',
                            titleColor: '#fff',
                            bodyColor: 'rgba(255,255,255,0.9)',
                            borderColor: 'rgba(255,255,255,0.1)',
                            borderWidth: 1,
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: function (ctx) {
                                    const val = Number(ctx.parsed.y || 0);
                                    return ' Rp ' + val.toLocaleString('id-ID');
                                },
                            },
                        },
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: {
                                font: { family: "'Inter', sans-serif", weight: '500', size: 11 },
                                color: '#9ca3af',
                                maxTicksLimit: 12,
                            },
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0,0,0,0.05)',
                            },
                            ticks: {
                                font: { family: "'Inter', sans-serif", weight: '500', size: 11 },
                                color: '#9ca3af',
                                callback: function (rawVal) {
                                    const val = Number(rawVal) || 0;
                                    if (val >= 1000000) return 'Rp ' + (val / 1000000).toFixed(1) + 'M';
                                    if (val >= 1000) return 'Rp ' + (val / 1000).toFixed(0) + 'K';
                                    return 'Rp ' + val;
                                },
                            },
                            border: { display: false },
                        },
                    },
                },
            });
        }

        const pieCanvas = document.getElementById('categoryPieChart');
        if (pieCanvas) {
            if (window.categoryChart && typeof window.categoryChart.destroy === 'function') {
                window.categoryChart.destroy();
            }
            const pieCtx = pieCanvas.getContext('2d');
            const hasCategoryData = finalCategoryData.length > 0;

            window.categoryChart = new window.Chart(pieCtx, {
                type: 'doughnut',
                data: {
                    labels: hasCategoryData ? finalCategoryLabels : ['Belum ada data'],
                    datasets: [{
                        data: hasCategoryData ? finalCategoryData : [1],
                        backgroundColor: hasCategoryData
                            ? finalCategoryLabels.map(function (_, idx) { return colorAt(idx); })
                            : ['#e5e7eb'],
                        borderColor: '#fff',
                        borderWidth: 2,
                        hoverOffset: hasCategoryData ? 8 : 0,
                        hoverBorderWidth: hasCategoryData ? 3 : 2,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            enabled: hasCategoryData,
                            backgroundColor: 'rgba(4, 79, 92, 0.9)',
                            titleColor: '#fff',
                            bodyColor: 'rgba(255,255,255,0.9)',
                            borderColor: 'rgba(255,255,255,0.1)',
                            borderWidth: 1,
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: function (ctx) {
                                    return ' ' + ctx.label + ': ' + ctx.parsed + ' tiket';
                                },
                            },
                        },
                    },
                },
            });
        }
    }

    renderPieLegend();
    renderBreakdownBars();

    if (typeof window.Chart !== 'undefined') {
        renderCharts();
    } else {
        const fallbackScript = document.createElement('script');
        fallbackScript.src = 'https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js';
        fallbackScript.onload = renderCharts;
        document.head.appendChild(fallbackScript);
    }

    window.__wanderlustAnalyticsMeta = {
        period: analyticsData.period,
        periodLabel: analyticsData.periodLabel,
    };
});

function setButtonLoadingState(btn, iconClass, labelText, isLoading) {
    if (!btn) return;
    btn.disabled = Boolean(isLoading);
    const icon = document.createElement('i');
    icon.className = iconClass;
    const text = document.createElement('span');
    text.textContent = labelText;
    btn.replaceChildren(icon, text);
}

function exportTableToPDF() {
    const btn = document.getElementById('exportPdfBtn');
    const tableEl = document.getElementById('transaksiTable');
    if (!tableEl) return;

    setButtonLoadingState(btn, 'fas fa-spinner fa-spin text-sm', 'Generating...', true);

    window.setTimeout(function () {
        try {
            const win = window.open('', '_blank');
            if (!win) {
                window.alert('Pop-up diblokir oleh browser. Izinkan pop-up untuk mencetak laporan PDF.');
                return;
            }

            const doc = win.document;
            doc.open();
            doc.write('<!DOCTYPE ' + 'html>');
            doc.close();

            doc.title = 'Laporan Transaksi — Wanderlust';

            const head = doc.head || doc.documentElement.appendChild(doc.createElement('head'));
            const body = doc.body || doc.documentElement.appendChild(doc.createElement('body'));

            const styleEl = doc.createElement('style');
            styleEl.textContent = [
                'body { font-family: Arial, sans-serif; padding: 20px; font-size: 12px; color: #1f2937; }',
                'h1 { color: #076F82; font-size: 20px; margin-bottom: 4px; }',
                'p { color: #6b7280; margin-bottom: 16px; font-size: 11px; }',
                'table { width: 100%; border-collapse: collapse; }',
                'th { background: #076F82; color: white; padding: 8px 12px; text-align: left; font-size: 10px; text-transform: uppercase; letter-spacing: 0.05em; }',
                'td { padding: 8px 12px; border-bottom: 1px solid #e5e7eb; vertical-align: middle; }',
                'tr:nth-child(even) { background: #f9fafb; }',
                'img { width: 24px; height: 24px; border-radius: 9999px; object-fit: cover; vertical-align: middle; margin-right: 6px; }',
            ].join('\n');
            head.appendChild(styleEl);

            const heading = doc.createElement('h1');
            heading.textContent = 'Analitik Penjualan & Pendapatan — Wanderlust';
            body.appendChild(heading);

            const metaPeriod = window.__wanderlustAnalyticsMeta && window.__wanderlustAnalyticsMeta.periodLabel
                ? ' (' + window.__wanderlustAnalyticsMeta.periodLabel + ')'
                : '';
            const printedAt = new Date().toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'long',
                year: 'numeric',
            });

            const subtitle = doc.createElement('p');
            subtitle.textContent = 'Laporan Riwayat Transaksi' + metaPeriod + ' · Dicetak pada: ' + printedAt;
            body.appendChild(subtitle);

            const clonedTable = doc.importNode(tableEl, true);
            body.appendChild(clonedTable);

            win.focus();
            win.print();
        } finally {
            setButtonLoadingState(btn, 'fas fa-file-pdf text-sm', 'Export PDF', false);
        }
    }, 300);
}

function exportTableToExcel() {
    const btn = document.getElementById('exportExcelBtn');
    const tableEl = document.getElementById('transaksiTable');
    if (!tableEl) return;

    setButtonLoadingState(btn, 'fas fa-spinner fa-spin text-sm', 'Generating...', true);

    window.setTimeout(function () {
        try {
            const rows = Array.from(tableEl.querySelectorAll('tr'));
            const csvRows = rows.map(function (row) {
                const cells = Array.from(row.querySelectorAll('th, td'));
                return cells.map(function (cell) {
                    const cleanText = (cell.innerText || cell.textContent || '')
                        .replace(/\s+/g, ' ')
                        .trim()
                        .replace(/"/g, '""');
                    return '"' + cleanText + '"';
                }).join(',');
            });

            const csvContent = csvRows.join('\n');
            const BOM = '\uFEFF';
            const blob = new Blob([BOM + csvContent], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const periodSlug = window.__wanderlustAnalyticsMeta && window.__wanderlustAnalyticsMeta.period
                ? '-' + window.__wanderlustAnalyticsMeta.period
                : '';

            const link = document.createElement('a');
            link.setAttribute('href', url);
            link.setAttribute('download', 'laporan-transaksi' + periodSlug + '-' + new Date().toISOString().slice(0, 10) + '.csv');
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
        } finally {
            setButtonLoadingState(btn, 'fas fa-file-excel text-sm', 'Export Excel', false);
        }
    }, 300);
}
</script>
@endpush
