@extends('layouts.admin')

@section('title', 'Verifikasi Mitra - Wanderlust Admin')

@section('content')
@push('styles')
<style>
    body { font-family: 'Inter', sans-serif !important; }
    body *:not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands):not([class*="fa-"]) {
        font-family: 'Inter', sans-serif !important;
    }
    @keyframes modalIn {
        from { opacity: 0; transform: scale(0.98) translateY(10px); }
        to   { opacity: 1; transform: scale(1) translateY(0); }
    }
    .modal-in { animation: modalIn 0.2s ease-out both; }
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

<div class="max-w-7xl mx-auto space-y-6">

    {{-- Flat Dashboard Header --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-black uppercase tracking-wider">
                    <i class="fas fa-user-shield"></i> Verifikasi Mitra
                </span>
                <h1 class="text-2xl font-black text-gray-800 tracking-tight">Antrean Verifikasi Mitra</h1>
                <p class="text-sm text-gray-500">Tinjau, verifikasi, dan kelola pendaftaran akun mitra baru secara aman.</p>
            </div>
            <div class="shrink-0 flex items-center gap-4 bg-gray-50 border border-gray-200 px-5 py-3 rounded-xl">
                <div class="w-10 h-10 bg-[#076F82]/10 text-[#076F82] flex items-center justify-center rounded-xl text-lg">
                    <i class="fas fa-user-clock"></i>
                </div>
                <div>
                    <p class="text-[9px] text-gray-400 font-black uppercase tracking-widest leading-none mb-1">Menunggu Keputusan</p>
                    <p class="text-xl font-black tracking-tight text-gray-800">{{ $mitras->where('status_akun', 'pending')->count() }} Mitra</p>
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
        <div class="bg-red-50 border border-red-100 text-red-700 px-5 py-4 rounded-xl flex items-center gap-3.5 text-sm">
            <i class="fas fa-exclamation-circle text-base text-red-600"></i>
            <span class="font-bold">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Search & Filter Bar (Flat) --}}
    <div class="bg-white border border-gray-200 rounded-xl p-5" x-data="{ search: '' }">
        <div class="flex flex-col md:flex-row gap-4 items-center">
            <div class="relative flex-1 w-full">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" x-model="search" @input="filterTable()" id="searchInput"
                       class="w-full pl-11 pr-4 py-2.5 bg-gray-50 rounded-xl border border-gray-200 outline-none font-semibold text-gray-700 focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] transition placeholder-gray-400 text-sm"
                       placeholder="Cari nama mitra, email, atau organisasi...">
            </div>
            <div class="flex flex-wrap gap-2 w-full md:w-auto">
                <button onclick="filterByStatus('all')" class="filter-btn active px-4 py-1.5 rounded-full text-xs font-medium uppercase tracking-wider" data-filter="all">Semua</button>
                <button onclick="filterByStatus('pending')" class="filter-btn px-4 py-1.5 rounded-full text-xs font-medium uppercase tracking-wider flex items-center gap-1.5" data-filter="pending">
                    <span class="w-2 h-2 rounded-full bg-amber-400"></span> Pending
                </button>
                <button onclick="filterByStatus('approved')" class="filter-btn px-4 py-1.5 rounded-full text-xs font-medium uppercase tracking-wider flex items-center gap-1.5" data-filter="approved">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span> Disetujui
                </button>
                <button onclick="filterByStatus('rejected')" class="filter-btn px-4 py-1.5 rounded-full text-xs font-medium uppercase tracking-wider flex items-center gap-1.5" data-filter="rejected">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span> Ditolak
                </button>
            </div>
        </div>
    </div>

    {{-- Table (Flat) --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div class="p-6 border-b border-gray-200 flex justify-between items-center bg-gray-50/50">
            <h2 class="text-base font-black text-gray-800 flex items-center gap-2.5">
                <i class="fas fa-clipboard-check text-[#076F82]"></i> Antrean Kepatuhan Mitra
            </h2>
            <span class="bg-amber-50 text-amber-700 border border-amber-200 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider">
                {{ $mitras->where('status_akun', 'pending')->count() }} Perlu Ditinjau
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="mitraTable">
                <thead class="bg-gray-50/75 text-gray-400 text-[10px] uppercase font-black tracking-widest border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4">Informasi Mitra</th>
                        <th class="px-6 py-4">Organisasi</th>
                        <th class="px-6 py-4">Waktu Pengajuan</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm font-medium text-gray-700" id="mitraTableBody">
                    @forelse($mitras as $mitra)
                    @php
                        $normalizedStatus = \App\Models\PemilikTempatWisata::normalizeStatus($mitra->status_akun);
                        $filterStatus = match ($normalizedStatus) {
                            'disetujui' => 'approved',
                            'ditolak'   => 'rejected',
                            default     => 'pending',
                        };
                    @endphp
                    <tr class="mitra-row hover:bg-gray-50/50 transition-colors"
                        data-status="{{ $filterStatus }}"
                        data-search="{{ strtolower(($mitra->user->name ?? '') . ' ' . ($mitra->user->email ?? '') . ' ' . ($mitra->nama_organisasi ?? '')) }}">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center text-[#076F82] font-black text-sm shrink-0 border border-gray-200">
                                    {{ strtoupper(substr($mitra->user->name ?? 'M', 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-bold text-gray-800 text-sm mb-0.5">{{ $mitra->user->name ?? 'N/A' }}</p>
                                    <p class="text-xs text-gray-400">{{ $mitra->user->email ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-bold text-gray-800 text-sm mb-0.5">{{ $mitra->nama_organisasi ?? '-' }}</p>
                            <p class="text-xs text-gray-400">{{ $mitra->jabatan ?? 'Tidak ada jabatan' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-bold text-gray-800 text-sm mb-0.5">{{ $mitra->created_at ? $mitra->created_at->format('d M Y') : '-' }}</p>
                            <p class="text-[10px] text-gray-400">{{ $mitra->created_at ? $mitra->created_at->format('H:i') . ' WIB' : '' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            @if($filterStatus === 'pending')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    Pending
                                </span>
                            @elseif($filterStatus === 'approved')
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
                            @php
                                $dokumenUrl = \App\Support\MediaUrl::document($mitra->dokumen_legalitas ?? null);
                            @endphp
                            <button
                                onclick="openMitraModal(
                                    '{{ $dokumenUrl ?? '' }}',
                                    '{{ addslashes($mitra->user->name ?? 'N/A') }}',
                                    '{{ addslashes($mitra->user->email ?? 'N/A') }}',
                                    '{{ addslashes($mitra->nama_organisasi ?? '-') }}',
                                    '{{ addslashes($mitra->jabatan ?? 'Tidak ada jabatan') }}',
                                    '{{ $filterStatus }}',
                                    '{{ route('admin.mitra.verification.show', $mitra->id_user) }}'
                                )"
                                class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#076F82] hover:bg-[#065A6A] text-white rounded-xl transition duration-150 text-xs font-bold uppercase tracking-wider cursor-pointer border border-transparent">
                                <i class="fas fa-clipboard-check"></i> Tinjau
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-400 mx-auto mb-4 border border-gray-200">
                                <i class="fas fa-user-check text-[#076F82]/30 text-2xl"></i>
                            </div>
                            <h3 class="text-lg font-black text-gray-800 mb-1">Tidak Ada Antrean Mitra</h3>
                            <p class="text-gray-400 text-xs font-semibold max-w-sm mx-auto">Semua pengajuan mitra telah diproses. Antrean verifikasi bersih.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Split-Screen Partner Compliance Modal (Flat) --}}
<div id="mitra-modal" class="fixed inset-0 z-[999] flex items-center justify-center p-4 md:p-6 lg:p-8 hidden" onclick="closeMitraModal(event)">
    <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm transition-all duration-300"></div>
    <div class="relative z-10 bg-white border border-gray-300 rounded-xl max-w-4xl w-full overflow-hidden modal-in flex flex-col md:flex-row h-auto max-h-[90vh]">

        {{-- Left Column: Mitra Account Credentials --}}
        <div class="w-full md:w-5/12 p-6 flex flex-col justify-between border-b md:border-b-0 md:border-r border-gray-200 bg-gray-50/50">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-gray-200 mb-6">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-[#076F82]/10 text-[#076F82] rounded-xl flex items-center justify-center text-base">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <div>
                            <h3 class="font-black text-gray-800 text-base leading-none">Verifikasi Mitra</h3>
                            <p class="text-[9px] text-gray-400 font-bold uppercase mt-1 tracking-wider">Detail Akun</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="p-4 bg-white rounded-xl border border-gray-200">
                        <p class="text-[9px] text-gray-400 font-black uppercase tracking-wider mb-1">Nama Lengkap</p>
                        <p id="modal-mitra-nama" class="text-base font-black text-[#076F82] tracking-tight"></p>
                    </div>
                    <div>
                        <p class="text-[9px] text-gray-400 font-black uppercase tracking-wider mb-1">Email</p>
                        <p id="modal-mitra-email" class="font-bold text-gray-800 text-sm break-all"></p>
                    </div>
                    <div>
                        <p class="text-[9px] text-gray-400 font-black uppercase tracking-wider mb-1">Organisasi</p>
                        <p id="modal-mitra-organisasi" class="font-bold text-gray-800 text-sm"></p>
                    </div>
                    <div>
                        <p class="text-[9px] text-gray-400 font-black uppercase tracking-wider mb-1">Jabatan / Peran</p>
                        <p id="modal-mitra-jabatan" class="font-bold text-gray-800 text-sm"></p>
                    </div>
                    <div class="pt-2">
                        <p class="text-[9px] text-gray-400 font-black uppercase tracking-wider mb-1.5">Status Kepatuhan</p>
                        <span id="modal-mitra-status-badge" class="text-[10px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full border"></span>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-4 border-t border-gray-200 space-y-2.5">
                <a id="modal-mitra-link" href="#"
                   class="w-full py-3 bg-[#076F82] hover:bg-[#065A6A] text-white rounded-xl font-bold text-xs uppercase tracking-wider flex justify-center items-center gap-2 transition text-center">
                    <i class="fas fa-file-shield text-sm"></i> Tinjau & Ambil Keputusan
                </a>
                <button onclick="closeMitraModalBtn()"
                        class="w-full py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-xl font-bold text-xs uppercase tracking-wider flex justify-center items-center gap-2 transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>

        {{-- Right Column: Legal Document Canvas --}}
        <div class="w-full md:w-7/12 flex flex-col bg-gray-900 relative overflow-hidden h-[380px] md:h-[520px]">
            <div class="absolute top-4 left-4 right-4 z-20 flex justify-between items-center pointer-events-none">
                <span class="px-3 py-1.5 rounded-lg bg-black/60 text-[9px] font-black uppercase tracking-wider text-white border border-white/10 flex items-center gap-1.5 leading-none">
                    <i class="fas fa-file-alt text-indigo-400"></i> Dokumen Legalitas
                </span>
                <button onclick="closeMitraModalBtn()" class="pointer-events-auto w-8 h-8 rounded-lg bg-black/60 text-white hover:bg-red-500/80 border border-white/10 flex items-center justify-center transition font-bold text-lg cursor-pointer">
                    &times;
                </button>
            </div>

            <div class="flex-grow flex items-center justify-center p-6 overflow-hidden relative">
                <div id="mitra-no-doc" class="flex flex-col items-center justify-center text-gray-500 hidden">
                    <i class="fas fa-file-slash text-4xl text-gray-500 mb-2"></i>
                    <p class="text-xs font-bold">Dokumen tidak terunggah</p>
                </div>
                <img id="mitra-doc-img" src="" alt="Legal Document"
                     class="max-h-[60vh] max-w-full object-contain rounded-lg border border-white/5 transition-transform duration-300">
                <iframe id="mitra-doc-pdf" src="" class="w-full h-full rounded-lg hidden border-0"></iframe>
            </div>

            <div class="absolute bottom-4 left-4 right-4 z-20 flex justify-between items-center pointer-events-none">
                <span class="text-[9px] text-white/50 px-2.5 py-1.5 bg-black/60 rounded-lg border border-white/5"><i class="fas fa-info-circle mr-1"></i> Preview</span>
                <a id="mitra-doc-open-link" href="#" target="_blank"
                   class="pointer-events-auto inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-[9px] font-bold uppercase tracking-wider text-indigo-400 bg-indigo-400/10 hover:bg-indigo-500 hover:text-white border border-indigo-400/20 transition cursor-pointer">
                    <i class="fas fa-external-link-alt"></i> Pratinjau Tab Baru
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
        const rows = document.querySelectorAll('.mitra-row');
        rows.forEach(row => {
            const matchesStatus = currentFilter === 'all' || row.dataset.status === currentFilter;
            const matchesSearch = search === '' || row.dataset.search.includes(search);
            row.style.display = (matchesStatus && matchesSearch) ? '' : 'none';
        });
    }

    function openMitraModal(docUrl, nama, email, organisasi, jabatan, status, reviewUrl) {
        document.getElementById('modal-mitra-nama').innerText = nama;
        document.getElementById('modal-mitra-email').innerText = email;
        document.getElementById('modal-mitra-organisasi').innerText = organisasi;
        document.getElementById('modal-mitra-jabatan').innerText = jabatan;
        document.getElementById('modal-mitra-link').href = reviewUrl;

        // Status badge
        const badge = document.getElementById('modal-mitra-status-badge');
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

        // Document display
        const img = document.getElementById('mitra-doc-img');
        const pdf = document.getElementById('mitra-doc-pdf');
        const noDoc = document.getElementById('mitra-no-doc');
        const openLink = document.getElementById('mitra-doc-open-link');

        if (docUrl) {
            openLink.href = docUrl;
            const isPdf = docUrl.toLowerCase().includes('.pdf');
            if (isPdf) {
                img.src = ''; img.classList.add('hidden');
                pdf.src = docUrl; pdf.classList.remove('hidden');
                noDoc.classList.add('hidden'); noDoc.classList.remove('flex');
            } else {
                pdf.src = ''; pdf.classList.add('hidden');
                img.src = docUrl; img.classList.remove('hidden');
                noDoc.classList.add('hidden'); noDoc.classList.remove('flex');
            }
        } else {
            img.src = ''; img.classList.add('hidden');
            pdf.src = ''; pdf.classList.add('hidden');
            noDoc.classList.remove('hidden'); noDoc.classList.add('flex');
            openLink.href = '#';
        }

        document.getElementById('mitra-modal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeMitraModalBtn() {
        document.getElementById('mitra-modal').classList.add('hidden');
        document.getElementById('mitra-doc-img').src = '';
        document.getElementById('mitra-doc-pdf').src = '';
        document.body.style.overflow = '';
    }

    function closeMitraModal(event) {
        if (event.target === document.getElementById('mitra-modal')) closeMitraModalBtn();
    }

    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeMitraModalBtn(); });
</script>
@endpush
