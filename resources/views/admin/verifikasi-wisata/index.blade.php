@extends('layouts.admin')

@section('title', 'Verifikasi Destinasi - Wanderlust Admin')

@section('content')
@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');
    body { font-family: 'Inter', sans-serif !important; }
    body *:not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands):not([class*="fa-"]) {
        font-family: 'Inter', sans-serif !important;
    }
    @keyframes modalIn {
        from { opacity: 0; transform: scale(0.98) translateY(10px); }
        to   { opacity: 1; transform: scale(1) translateY(0); }
    }
    .modal-in { animation: modalIn 0.2s ease-out both; }
    .zoom-wrapper:hover .zoom-image { transform: scale(1.15); }
    .filter-btn {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        color: #4b5563;
        transition: all 0.2s;
    }
    .filter-btn:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
        color: #111827;
    }
    .filter-btn.active[data-filter="all"] {
        background: #076F82;
        border-color: #076F82;
        color: white;
    }
    .filter-btn.active[data-filter="pending"] {
        background-color: #fffbeb;
        border-color: #fde68a;
        color: #b45309;
    }
    .filter-btn.active[data-filter="approved"] {
        background-color: #ecfdf5;
        border-color: #a7f3d0;
        color: #047857;
    }
    .filter-btn.active[data-filter="rejected"] {
        background-color: #fff1f2;
        border-color: #fecdd3;
        color: #be123c;
    }
</style>
@endpush

<div class="max-w-7xl mx-auto space-y-6" x-data="{ open: false }">

    {{-- Flat Dashboard Header --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-black uppercase tracking-wider">
                    <i class="fas fa-map-marked-alt text-amber-500"></i> Verifikasi Wisata
                </span>
                <h1 class="text-2xl font-black text-gray-800 tracking-tight">Verifikasi Destinasi Wisata</h1>
                <p class="text-sm text-gray-500">Daftar pengajuan destinasi wisata baru dari pemilik tempat wisata yang memerlukan tinjauan dan verifikasi administrator.</p>
            </div>
            <div class="shrink-0 flex items-center gap-4 bg-gray-50 border border-gray-200 px-5 py-3 rounded-xl">
                <div class="w-10 h-10 bg-brand/10 text-brand flex items-center justify-center rounded-xl text-lg">
                    <i class="fas fa-map-pin"></i>
                </div>
                <div>
                    <p class="text-[9px] text-gray-400 font-black uppercase tracking-widest leading-none mb-1">Antrean Pending</p>
                    <p class="text-xl font-black tracking-tight text-gray-800">{{ $wisatas->where('status', 'pending')->count() }} Destinasi</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Flash Messages (Flat) --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-5 py-4 rounded-xl flex items-center gap-3.5 text-sm">
            <i class="fas fa-check-circle text-base text-emerald-600"></i>
            <span class="font-bold">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-rose-50 border border-rose-100 text-rose-700 px-5 py-4 rounded-xl flex items-center gap-3.5 text-sm">
            <i class="fas fa-exclamation-circle text-base text-rose-600"></i>
            <span class="font-bold">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Search & Filter Bar (Flat) --}}
    <div class="bg-white border border-gray-200 rounded-xl p-5" x-data="{ search: '' }">
        <div class="flex flex-col md:flex-row gap-4 items-center">
            <div class="relative flex-1 w-full">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" x-model="search" @input="filterTable()" id="searchInput"
                       class="w-full pl-11 pr-4 py-2.5 bg-gray-50 rounded-xl border border-gray-200 outline-none font-semibold text-gray-700 focus:border-brand focus:ring-1 focus:ring-brand transition placeholder-gray-400 text-sm"
                       placeholder="Cari nama destinasi, pengelola, atau kota...">
            </div>
            <div class="flex flex-wrap gap-2 w-full md:w-auto">
                <button onclick="filterByStatus('all')" class="filter-btn active px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider" data-filter="all">Semua</button>
                <button onclick="filterByStatus('pending')" class="filter-btn px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider flex items-center gap-1.5" data-filter="pending">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Pending
                </button>
                <button onclick="filterByStatus('approved')" class="filter-btn px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider flex items-center gap-1.5" data-filter="approved">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Approved
                </button>
                <button onclick="filterByStatus('rejected')" class="filter-btn px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider flex items-center gap-1.5" data-filter="rejected">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Rejected
                </button>
            </div>
        </div>
    </div>

    {{-- Table (Flat) --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div class="p-6 border-b border-gray-200 flex justify-between items-center bg-gray-50/50">
            <h2 class="text-base font-black text-gray-800 flex items-center gap-2.5">
                <i class="fas fa-map-marked-alt text-brand"></i> Antrean Moderasi Destinasi
            </h2>
            <span class="bg-amber-50 text-amber-700 border border-amber-200 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider">
                {{ $wisatas->where('status', 'pending')->count() }} Perlu Ditinjau
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="wisataTable">
                <thead class="bg-gray-50/75 text-gray-400 text-[10px] uppercase font-black tracking-widest border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4">Informasi Destinasi</th>
                        <th class="px-6 py-4">Mitra / Pengelola</th>
                        <th class="px-6 py-4">Waktu Pengajuan</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm font-medium text-gray-700" id="wisataTableBody">
                    @forelse($wisatas as $wisata)
                    @php
                        $thumbUrl = \App\Support\MediaUrl::gallery($wisata->foto_utama);
                    @endphp
                    <tr class="wisata-row hover:bg-gray-50/50 transition-colors"
                        data-status="{{ strtolower($wisata->status) }}"
                        data-search="{{ strtolower(($wisata->nama_tempat ?? '') . ' ' . ($wisata->lokasi_kota ?? '') . ' ' . ($wisata->pemilik->nama_organisasi ?? '')) }}">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($thumbUrl)
                                    <img src="{{ $thumbUrl }}"
                                         class="w-12 h-12 rounded-xl object-cover border border-gray-200 shrink-0"
                                         alt="Thumbnail">
                                @else
                                    <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center text-brand/40 shrink-0 border border-gray-200">
                                        <i class="fas fa-image text-lg"></i>
                                    </div>
                                @endif
                                <div>
                                    <p class="font-bold text-gray-800 text-sm mb-0.5">{{ $wisata->nama_tempat }}</p>
                                    <p class="text-[9px] text-gray-400 font-black uppercase tracking-wider bg-gray-100 px-2 py-0.5 rounded border border-gray-200/50 inline-block">{{ $wisata->kategori }} &bull; {{ $wisata->lokasi_kota }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-bold text-gray-800 text-sm mb-0.5">{{ $wisata->pemilik->nama_organisasi ?? 'Tidak Diketahui' }}</p>
                            <p class="text-xs text-gray-400">{{ $wisata->pemilik->user->name ?? '-' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-bold text-gray-800 text-sm mb-0.5">{{ $wisata->created_at ? $wisata->created_at->format('d M Y') : '-' }}</p>
                            <p class="text-[10px] text-gray-400">{{ $wisata->created_at ? $wisata->created_at->format('H:i') . ' WIB' : '' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            @if(strtolower($wisata->status) === 'pending')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    Pending
                                </span>
                            @elseif(strtolower($wisata->status) === 'approved')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Approved
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    Rejected
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button
                                onclick="openWisataModal(
                                    '{{ $thumbUrl ?? '' }}',
                                    '{{ addslashes($wisata->nama_tempat) }}',
                                    '{{ addslashes($wisata->kategori) }}',
                                    '{{ addslashes($wisata->lokasi_kota ?? '') }}',
                                    '{{ addslashes($wisata->pemilik->nama_organisasi ?? 'N/A') }}',
                                    '{{ addslashes($wisata->pemilik->user->name ?? 'N/A') }}',
                                    '{{ strtolower($wisata->status) }}',
                                    '{{ route('admin.verifikasi-wisata.show', $wisata->id) }}'
                                )"
                                class="inline-flex items-center gap-1.5 px-4 py-2 bg-brand hover:bg-brand-dark text-white rounded-xl transition duration-150 text-xs font-bold uppercase tracking-wider cursor-pointer border border-transparent">
                                <i class="fas fa-clipboard-check"></i> Tinjau
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mx-auto mb-4 border border-gray-200">
                                <i class="fas fa-map-marked-alt text-brand/30 text-2xl"></i>
                            </div>
                            <h3 class="text-lg font-black text-gray-800 mb-1">Tidak Ada Antrean Destinasi</h3>
                            <p class="text-gray-400 text-xs font-semibold max-w-sm mx-auto">Semua pengajuan destinasi wisata baru telah diproses. Antrean verifikasi bersih.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Split-Screen Destination Review Modal (Flat) --}}
<div id="wisata-modal" class="fixed inset-0 z-[999] flex items-center justify-center p-4 md:p-6 lg:p-8 hidden" onclick="closeWisataModal(event)">
    <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm transition-all duration-300"></div>
    <div class="relative z-10 bg-white border border-gray-300 rounded-xl max-w-4xl w-full overflow-hidden modal-in flex flex-col md:flex-row h-auto max-h-[90vh]">

        {{-- Left Column: Destination Metadata --}}
        <div class="w-full md:w-5/12 p-6 flex flex-col justify-between border-b md:border-b-0 md:border-r border-gray-200 bg-gray-50/50">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-gray-200 mb-6">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-brand/10 text-brand rounded-xl flex items-center justify-center text-base">
                            <i class="fas fa-map-pin"></i>
                        </div>
                        <div>
                            <h3 class="font-black text-gray-800 text-base leading-none">Verifikasi Destinasi</h3>
                            <p class="text-[9px] text-gray-400 font-bold uppercase mt-1 tracking-wider">Metadata Kurasi</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="p-4 bg-white rounded-xl border border-gray-200">
                        <p class="text-[9px] text-gray-400 font-black uppercase tracking-wider mb-1">Nama Destinasi</p>
                        <p id="modal-wisata-nama" class="text-base font-black text-brand tracking-tight leading-snug"></p>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="p-3 bg-white rounded-xl border border-gray-200">
                            <p class="text-[9px] text-gray-400 font-black uppercase tracking-wider mb-1">Kategori</p>
                            <p id="modal-wisata-kategori" class="font-bold text-gray-800 text-sm leading-snug"></p>
                        </div>
                        <div class="p-3 bg-white rounded-xl border border-gray-200">
                            <p class="text-[9px] text-gray-400 font-black uppercase tracking-wider mb-1">Kota / Kabupaten</p>
                            <p id="modal-wisata-kota" class="font-bold text-gray-800 text-sm leading-snug"></p>
                        </div>
                    </div>
                    <div>
                        <p class="text-[9px] text-gray-400 font-black uppercase tracking-wider mb-1">Mitra / Organisasi</p>
                        <p id="modal-wisata-organisasi" class="font-bold text-gray-800 text-sm leading-normal"></p>
                    </div>
                    <div>
                        <p class="text-[9px] text-gray-400 font-black uppercase tracking-wider mb-1">Diajukan Oleh</p>
                        <p id="modal-wisata-submitter" class="font-bold text-gray-800 text-sm leading-normal"></p>
                    </div>
                    <div id="modal-wisata-status-box" class="pt-2">
                        <p class="text-[9px] text-gray-400 font-black uppercase tracking-wider mb-1.5">Status Saat Ini</p>
                        <span id="modal-wisata-status-badge" class="text-[10px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full border"></span>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-4 border-t border-gray-200 space-y-2.5">
                <a id="modal-wisata-link" href="#"
                   class="w-full py-3 bg-brand hover:bg-brand-dark text-white rounded-xl font-bold text-xs uppercase tracking-wider flex justify-center items-center gap-2 transition text-center">
                    <i class="fas fa-file-shield text-sm"></i> Tinjau & Ambil Keputusan
                </a>
                <button onclick="closeWisataModalBtn()"
                        class="w-full py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-xl font-bold text-xs uppercase tracking-wider flex justify-center items-center gap-2 transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>

        {{-- Right Column: Destination Thumbnail Preview --}}
        <div class="w-full md:w-7/12 flex flex-col bg-gray-900 relative overflow-hidden h-[380px] md:h-[520px]">
            <div class="absolute top-4 left-4 right-4 z-20 flex justify-between items-center pointer-events-none">
                <span class="px-3 py-1.5 rounded-lg bg-black/60 text-[9px] font-black uppercase tracking-wider text-white border border-white/10 flex items-center gap-1.5 leading-none">
                    <i class="fas fa-image text-teal-400"></i> Pratinjau Destinasi
                </span>
                <button onclick="closeWisataModalBtn()" class="pointer-events-auto w-8 h-8 rounded-lg bg-black/60 text-white hover:bg-red-500/80 border border-white/10 flex items-center justify-center transition font-bold text-lg cursor-pointer">
                    &times;
                </button>
            </div>

            <div class="flex-grow flex items-center justify-center p-6 zoom-wrapper overflow-hidden cursor-zoom-in relative">
                <div id="wisata-no-image" class="flex-col items-center justify-center text-gray-500 hidden">
                    <i class="fas fa-image text-4xl text-gray-500 mb-2"></i>
                    <p class="text-xs font-bold">Foto utama tidak terunggah</p>
                </div>
                <img id="wisata-img" src="" alt="Destination Preview"
                     class="max-h-[60vh] max-w-full object-contain rounded-lg border border-white/5 zoom-image transition-transform duration-500">
            </div>

            <div class="absolute bottom-4 left-4 right-4 z-20 flex justify-between items-center pointer-events-none">
                <span class="text-[9px] text-white/50 px-2.5 py-1.5 bg-black/60 rounded-lg border border-white/5"><i class="fas fa-info-circle mr-1"></i> Arahkan kursor untuk memperbesar</span>
                <a id="wisata-open-link" href="#" target="_blank"
                   class="pointer-events-auto inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-[9px] font-bold uppercase tracking-wider text-teal-400 bg-teal-400/10 hover:bg-teal-500 hover:text-white border border-teal-400/20 transition cursor-pointer">
                    <i class="fas fa-external-link-alt"></i> Ukuran Penuh
                </a>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    let currentFilter = 'all';

    function filterByStatus(status) {
        currentFilter = status;
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.filter === status);
        });
        applyFilters();
    }

    function filterTable() { applyFilters(); }

    function applyFilters() {
        const search = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('.wisata-row');
        rows.forEach(row => {
            const matchesStatus = currentFilter === 'all' || row.dataset.status === currentFilter;
            const matchesSearch = search === '' || row.dataset.search.includes(search);
            row.style.display = (matchesStatus && matchesSearch) ? '' : 'none';
        });
    }

    function openWisataModal(imgUrl, nama, kategori, kota, organisasi, submitter, status, reviewUrl) {
        document.getElementById('modal-wisata-nama').innerText = nama;
        document.getElementById('modal-wisata-kategori').innerText = kategori;
        document.getElementById('modal-wisata-kota').innerText = kota;
        document.getElementById('modal-wisata-organisasi').innerText = organisasi;
        document.getElementById('modal-wisata-submitter').innerText = submitter;
        document.getElementById('modal-wisata-link').href = reviewUrl;

        // Status badge
        const badge = document.getElementById('modal-wisata-status-badge');
        if (status === 'pending') {
            badge.className = 'text-[10px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full border bg-amber-50 text-amber-700 border-amber-200';
            badge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse inline-block mr-1"></span> Pending';
        } else if (status === 'approved') {
            badge.className = 'text-[10px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full border bg-emerald-50 text-emerald-700 border-emerald-200';
            badge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block mr-1"></span> Approved';
        } else {
            badge.className = 'text-[10px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full border bg-rose-50 text-rose-700 border-rose-200';
            badge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-rose-500 inline-block mr-1"></span> Rejected';
        }

        // Image handling
        const img = document.getElementById('wisata-img');
        const noImg = document.getElementById('wisata-no-image');
        const openLink = document.getElementById('wisata-open-link');

        if (imgUrl) {
            img.src = imgUrl;
            img.classList.remove('hidden');
            noImg.classList.add('hidden');
            noImg.classList.remove('flex');
            openLink.href = imgUrl;
        } else {
            img.src = '';
            img.classList.add('hidden');
            noImg.classList.remove('hidden');
            noImg.classList.add('flex');
            openLink.href = '#';
        }

        document.getElementById('wisata-modal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeWisataModalBtn() {
        document.getElementById('wisata-modal').classList.add('hidden');
        document.getElementById('wisata-img').src = '';
        document.body.style.overflow = '';
    }

    function closeWisataModal(event) {
        if (event.target === document.getElementById('wisata-modal')) closeWisataModalBtn();
    }

    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeWisataModalBtn(); });
</script>
@endpush
