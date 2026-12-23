@extends('layouts.admin')

@section('title', 'Wanderlust - Detail Akun Pengguna')

@section('suppress_global_alerts', true)

@push('styles')
<style>
    [x-cloak] { display: none !important; }
</style>
@endpush

@section('content')
@php
    $status = strtolower(trim((string) ($user->status ?? 'aktif')));
    $isSuspended = $status === 'suspended';
    $isCurrentAdmin = (int) $user->id_user === (int) auth()->id();

    $avatarUrl = \App\Support\MediaUrl::resolveAvatar($user->foto_profil);
    $nameParts = preg_split('/\s+/', trim($user->name ?? 'U')) ?: ['U'];
    $initials = '';
    foreach ($nameParts as $part) {
        if ($part !== '') {
            $initials .= strtoupper(substr($part, 0, 1));
        }
    }
    $initials = substr($initials ?: 'U', 0, 2);

    $roleKey = $normalizedRole ?? strtolower(trim((string) $user->role));
    if ($roleKey === 'wisatawan') {
        $roleLabel = 'Wisatawan';
        $roleBadgeClass = 'bg-slate-50 text-slate-700 border-slate-200';
    } elseif (in_array($roleKey, ['pemilik', 'ptw'], true)) {
        $roleLabel = 'Pemilik Wisata';
        $roleBadgeClass = 'bg-cyan-50 text-[#076F82] border-cyan-200';
    } elseif ($roleKey === 'admin') {
        $roleLabel = 'Administrator';
        $roleBadgeClass = 'bg-gray-100 text-gray-700 border-gray-200';
    } else {
        $roleLabel = ucfirst($user->role ?? '-');
        $roleBadgeClass = 'bg-gray-50 text-gray-600 border-gray-200';
    }

    $registeredDateText = $user->created_at
        ? $user->created_at->copy()->setTimezone('Asia/Jakarta')->format('d M Y')
        : '-';
    $registeredDateTimeText = $user->created_at
        ? $user->created_at->copy()->setTimezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB'
        : '-';

    $reopenBlockModal = $errors->has('alasan_pemblokiran');
    $initialReason = $reopenBlockModal ? (string) old('alasan_pemblokiran', '') : '';
@endphp

<div
    class="space-y-6"
    data-reopen="{{ $reopenBlockModal ? '1' : '0' }}"
    data-initial-reason="{{ $initialReason }}"
    x-data="{
        open: false,
        reason: '',
        init() {
            if (this.$el.dataset.reopen === '1') {
                this.open = true;
                this.reason = this.$el.dataset.initialReason || '';
            }
        },
        openBlockModal() {
            this.reason = '';
            this.open = true;
        },
        closeBlockModal() {
            this.open = false;
        }
    }"
    @keydown.escape.window="closeBlockModal()"
>
    {{-- Breadcrumb Back Link --}}
    <div>
        <a
            href="{{ route('admin.users.index') }}"
            class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-[#076F82] transition-colors"
        >
            <i class="fas fa-arrow-left text-xs"></i>
            <span>Kembali ke Kelola User</span>
        </a>
    </div>

    {{-- User Profile Header Banner Card --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            {{-- Left: Avatar & Core Identity --}}
            <div class="flex items-start sm:items-center gap-4 min-w-0">
                @if($avatarUrl)
                    <img
                        src="{{ $avatarUrl }}"
                        alt="{{ $user->name }}"
                        class="w-16 h-16 rounded-2xl object-cover border border-gray-200 shrink-0"
                    >
                @else
                    <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-700 border border-gray-200 flex items-center justify-center font-bold text-xl shrink-0">
                        {{ $initials }}
                    </div>
                @endif

                <div class="min-w-0 space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h1 class="text-xl sm:text-2xl font-bold text-gray-800 tracking-tight truncate">{{ $user->name }}</h1>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $roleBadgeClass }}">
                            {{ $roleLabel }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-500 truncate">{{ $user->email }}</p>
                    <p class="text-xs text-gray-400 flex items-center gap-1.5">
                        <i class="far fa-calendar"></i>
                        <span>Bergabung sejak {{ $registeredDateText }}</span>
                    </p>
                </div>
            </div>

            {{-- Right: Account Status & Contextual Action --}}
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                @if($isSuspended)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                        Ditangguhkan
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        Aktif
                    </span>
                @endif

                @if($isCurrentAdmin)
                    <span class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-medium text-gray-400 bg-gray-50 border border-gray-200 select-none">
                        Akun Anda
                    </span>
                @elseif($isSuspended)
                    <form
                        method="POST"
                        action="{{ route('admin.unblockUser', $user->id_user) }}"
                        class="inline"
                        onsubmit="return confirm('Apakah Anda yakin ingin mengaktifkan kembali akun ini?');"
                    >
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex items-center gap-2 border border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 px-4 py-2 rounded-xl text-xs font-semibold transition-colors cursor-pointer"
                        >
                            <i class="fas fa-user-check"></i>
                            <span>Aktifkan Akun</span>
                        </button>
                    </form>
                @else
                    <button
                        type="button"
                        @click="openBlockModal()"
                        class="inline-flex items-center gap-2 border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100 px-4 py-2 rounded-xl text-xs font-semibold transition-colors cursor-pointer"
                    >
                        <i class="fas fa-user-slash"></i>
                        <span>Blokir Akun</span>
                    </button>
                @endif
            </div>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div role="alert" class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl px-5 py-3.5 flex items-center justify-between gap-3 text-sm">
            <div class="flex items-center gap-3">
                <i class="fas fa-check-circle text-emerald-600 text-base shrink-0"></i>
                <span class="font-semibold">{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi" class="text-emerald-600 hover:text-emerald-800 transition-colors p-1 cursor-pointer">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div role="alert" class="bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl px-5 py-3.5 flex items-center justify-between gap-3 text-sm">
            <div class="flex items-center gap-3">
                <i class="fas fa-exclamation-circle text-rose-600 text-base shrink-0"></i>
                <span class="font-semibold">{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi" class="text-rose-600 hover:text-rose-800 transition-colors p-1 cursor-pointer">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    {{-- Suspension Warning Banner (only shown when suspended) --}}
    @if($isSuspended)
        <div class="bg-rose-50 border border-rose-200 rounded-2xl p-5 flex items-start gap-3.5">
            <div class="w-9 h-9 rounded-xl bg-rose-100/80 text-rose-600 flex items-center justify-center shrink-0 mt-0.5">
                <i class="fas fa-ban text-sm"></i>
            </div>
            <div class="min-w-0">
                <h2 class="text-sm font-bold text-rose-800">Alasan Penangguhan Akun</h2>
                <p class="text-sm text-rose-700 mt-1 leading-relaxed">
                    {{ filled($user->alasan_pemblokiran) ? $user->alasan_pemblokiran : 'Tidak ada alasan penangguhan yang tercatat.' }}
                </p>
            </div>
        </div>
    @endif

    {{-- 2-Column Information Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Left Card: Informasi Identitas & Akun --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-6 flex flex-col">
            <div class="flex items-center gap-3 pb-4 mb-2 border-b border-gray-100">
                <div class="w-10 h-10 rounded-xl bg-[#076F82]/10 text-[#076F82] flex items-center justify-center shrink-0">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-gray-800">Informasi Identitas &amp; Akun</h2>
                    <p class="text-xs text-gray-500">Data dasar dan informasi pendaftaran akun pengguna.</p>
                </div>
            </div>

            <dl class="divide-y divide-gray-100 text-sm flex-grow">
                <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                    <dt class="text-gray-500 font-medium">ID Pengguna</dt>
                    <dd class="font-mono text-xs font-semibold text-gray-700 bg-gray-50 border border-gray-200 px-2.5 py-1 rounded-lg w-fit">#{{ $user->id_user }}</dd>
                </div>
                <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                    <dt class="text-gray-500 font-medium">Nama Lengkap</dt>
                    <dd class="font-semibold text-gray-800 sm:text-right">{{ $user->name }}</dd>
                </div>
                <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                    <dt class="text-gray-500 font-medium">Email</dt>
                    <dd class="font-medium text-gray-800 sm:text-right break-all">{{ $user->email }}</dd>
                </div>
                <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                    <dt class="text-gray-500 font-medium">Nomor Telepon</dt>
                    <dd class="font-medium text-gray-800 sm:text-right">{{ $phoneNumber }}</dd>
                </div>
                <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                    <dt class="text-gray-500 font-medium">Peran</dt>
                    <dd class="sm:text-right">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $roleBadgeClass }}">
                            {{ $roleLabel }}
                        </span>
                    </dd>
                </div>
                <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                    <dt class="text-gray-500 font-medium">Tanggal Terdaftar</dt>
                    <dd class="font-medium text-gray-800 sm:text-right">{{ $registeredDateTimeText }}</dd>
                </div>
            </dl>
        </div>

        {{-- Right Card: Ringkasan Profil Peran --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-6 flex flex-col">
            <div class="flex items-center gap-3 pb-4 mb-2 border-b border-gray-100">
                <div class="w-10 h-10 rounded-xl bg-[#076F82]/10 text-[#076F82] flex items-center justify-center shrink-0">
                    @if(($roleSummary['type'] ?? '') === 'pemilik')
                        <i class="fas fa-building"></i>
                    @elseif(($roleSummary['type'] ?? '') === 'wisatawan')
                        <i class="fas fa-suitcase-rolling"></i>
                    @elseif(($roleSummary['type'] ?? '') === 'admin')
                        <i class="fas fa-id-badge"></i>
                    @else
                        <i class="fas fa-layer-group"></i>
                    @endif
                </div>
                <div>
                    <h2 class="text-base font-bold text-gray-800">Ringkasan Profil Peran</h2>
                    <p class="text-xs text-gray-500">
                        @if(($roleSummary['type'] ?? '') === 'pemilik')
                            Informasi entitas mitra pengelola dan destinasi wisata terdaftar.
                        @elseif(($roleSummary['type'] ?? '') === 'wisatawan')
                            Ringkasan saldo akun, aktivitas transaksi, dan profil wisatawan.
                        @elseif(($roleSummary['type'] ?? '') === 'admin')
                            Data kepegawaian dan lingkup akses administrator sistem.
                        @else
                            Ringkasan informasi tambahan terkait peran pengguna.
                        @endif
                    </p>
                </div>
            </div>

            @if(($roleSummary['type'] ?? '') === 'pemilik')
                <dl class="divide-y divide-gray-100 text-sm flex-grow">
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <dt class="text-gray-500 font-medium">Nama Organisasi</dt>
                        <dd class="font-semibold text-gray-800 sm:text-right">{{ $roleSummary['nama_organisasi'] }}</dd>
                    </div>
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <dt class="text-gray-500 font-medium">Status Verifikasi Mitra</dt>
                        <dd class="sm:text-right">
                            @if(!empty($roleSummary['status_verifikasi']))
                                @php $meta = $roleSummary['status_verifikasi']; @endphp
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $meta['class'] }}">
                                    <i class="fas {{ $meta['icon'] }} text-[11px]"></i>
                                    <span>{{ $meta['label'] }}</span>
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-500 border border-gray-200">
                                    Belum Dilengkapi
                                </span>
                            @endif
                        </dd>
                    </div>
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <dt class="text-gray-500 font-medium">Jabatan</dt>
                        <dd class="font-medium text-gray-800 sm:text-right">{{ $roleSummary['jabatan'] }}</dd>
                    </div>
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-start justify-between gap-1">
                        <dt class="text-gray-500 font-medium shrink-0">Alamat Bisnis</dt>
                        <dd class="font-medium text-gray-800 sm:text-right">{{ $roleSummary['alamat_bisnis'] }}</dd>
                    </div>
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <dt class="text-gray-500 font-medium">Jumlah Destinasi</dt>
                        <dd class="font-semibold text-gray-800 sm:text-right">
                            {{ number_format($roleSummary['jumlah_destinasi'], 0, ',', '.') }} Destinasi
                            @if(($roleSummary['destinasi_disetujui'] ?? 0) > 0)
                                <span class="text-xs font-normal text-gray-400">({{ $roleSummary['destinasi_disetujui'] }} disetujui)</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            @elseif(($roleSummary['type'] ?? '') === 'wisatawan')
                <dl class="divide-y divide-gray-100 text-sm flex-grow">
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <dt class="text-gray-500 font-medium">Saldo Akun</dt>
                        <dd class="font-semibold text-gray-800 sm:text-right">
                            @if($roleSummary['has_saldo'] && $roleSummary['saldo'] !== null)
                                Rp {{ number_format($roleSummary['saldo'], 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </dd>
                    </div>
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <dt class="text-gray-500 font-medium">Total Transaksi</dt>
                        <dd class="font-semibold text-gray-800 sm:text-right">{{ number_format($roleSummary['jumlah_transaksi'], 0, ',', '.') }} Transaksi</dd>
                    </div>
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <dt class="text-gray-500 font-medium">Transaksi Berhasil</dt>
                        <dd class="font-medium text-gray-800 sm:text-right">{{ number_format($roleSummary['transaksi_berhasil'], 0, ',', '.') }} Transaksi</dd>
                    </div>
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <dt class="text-gray-500 font-medium">Kota Asal</dt>
                        <dd class="font-medium text-gray-800 sm:text-right">{{ $roleSummary['kota_asal'] }}</dd>
                    </div>
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-start justify-between gap-1">
                        <dt class="text-gray-500 font-medium shrink-0">Alamat</dt>
                        <dd class="font-medium text-gray-800 sm:text-right">{{ $roleSummary['alamat'] }}</dd>
                    </div>
                </dl>
            @elseif(($roleSummary['type'] ?? '') === 'admin')
                <dl class="divide-y divide-gray-100 text-sm flex-grow">
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <dt class="text-gray-500 font-medium">NIP</dt>
                        <dd class="font-mono text-xs font-semibold text-gray-800 sm:text-right">{{ $roleSummary['nip'] }}</dd>
                    </div>
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <dt class="text-gray-500 font-medium">Jabatan</dt>
                        <dd class="font-semibold text-gray-800 sm:text-right">{{ $roleSummary['jabatan'] }}</dd>
                    </div>
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <dt class="text-gray-500 font-medium">Unit / Portal</dt>
                        <dd class="font-medium text-gray-800 sm:text-right">{{ $roleSummary['unit_portal'] }}</dd>
                    </div>
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <dt class="text-gray-500 font-medium">Hak Akses</dt>
                        <dd class="font-medium text-gray-800 sm:text-right">Administrator Sistem</dd>
                    </div>
                </dl>
            @else
                <dl class="divide-y divide-gray-100 text-sm flex-grow">
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <dt class="text-gray-500 font-medium">Peran Akun</dt>
                        <dd class="font-semibold text-gray-800 sm:text-right">{{ $roleLabel }}</dd>
                    </div>
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-start justify-between gap-1">
                        <dt class="text-gray-500 font-medium">Bio</dt>
                        <dd class="font-medium text-gray-800 sm:text-right">{{ $roleSummary['bio'] ?? '-' }}</dd>
                    </div>
                </dl>
            @endif
        </div>
    </div>

    {{-- Full-Width Card: Log Aktivitas Sesi --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 mb-5 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#076F82]/10 text-[#076F82] flex items-center justify-center shrink-0">
                    <i class="fas fa-clock-rotate-left"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-gray-800">Log Aktivitas Sesi</h2>
                    <p class="text-xs text-gray-500">Riwayat sesi login terbaru yang tercatat untuk akun pengguna ini.</p>
                </div>
            </div>
            <span class="bg-gray-50 text-gray-600 border border-gray-200 px-3 py-1 rounded-full text-xs font-semibold w-fit">
                {{ $mappedSessions->count() }} Sesi Tercatat
            </span>
        </div>

        <div class="overflow-x-auto border border-gray-200 rounded-xl">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-gray-500 text-xs font-bold uppercase tracking-wider">
                        <th class="py-3.5 px-4">Perangkat / Browser</th>
                        <th class="py-3.5 px-4">Alamat IP</th>
                        <th class="py-3.5 px-4">Aktivitas Terakhir</th>
                        <th class="py-3.5 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @forelse($mappedSessions as $session)
                        <tr class="hover:bg-gray-50/75 transition-colors">
                            <td class="py-3.5 px-4 font-semibold text-gray-800">
                                @if(str_contains(strtolower($session->device), 'windows'))
                                    <i class="fab fa-windows mr-2.5 text-gray-400 text-base"></i>
                                @elseif(str_contains(strtolower($session->device), 'macos') || str_contains(strtolower($session->device), 'ios'))
                                    <i class="fab fa-apple mr-2.5 text-gray-400 text-base"></i>
                                @elseif(str_contains(strtolower($session->device), 'android'))
                                    <i class="fab fa-android mr-2.5 text-gray-400 text-base"></i>
                                @elseif(str_contains(strtolower($session->device), 'linux'))
                                    <i class="fab fa-linux mr-2.5 text-gray-400 text-base"></i>
                                @else
                                    <i class="fas fa-desktop mr-2.5 text-gray-400 text-base"></i>
                                @endif
                                {{ $session->device }}
                            </td>
                            <td class="py-3.5 px-4 font-mono text-xs text-gray-500">{{ $session->ip_address }}</td>
                            <td class="py-3.5 px-4 text-gray-600">{{ $session->last_activity }}</td>
                            <td class="py-3.5 px-4">
                                @if($session->is_current)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold bg-emerald-50 text-emerald-700 rounded-full border border-emerald-200">
                                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                                        Sesi Saat Ini
                                    </span>
                                @elseif($session->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold bg-emerald-50 text-emerald-700 rounded-full border border-emerald-200">
                                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-semibold bg-gray-100 text-gray-600 rounded-full border border-gray-200">
                                        Terautentikasi
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 px-4 text-center">
                                <div class="w-10 h-10 rounded-xl bg-gray-50 border border-gray-200 text-gray-400 flex items-center justify-center mx-auto mb-2.5">
                                    <i class="fas fa-clock-rotate-left text-sm"></i>
                                </div>
                                <p class="text-sm font-semibold text-gray-700">Belum ada sesi tercatat</p>
                                <p class="text-xs text-gray-400 mt-0.5">Tidak ada data sesi login aktif atau terbaru yang tersimpan untuk akun ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Block User Modal (uniform with index.blade.php) --}}
    @if(!$isCurrentAdmin)
        <div
            x-show="open"
            x-cloak
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40"
        >
            <div
                @click.away="closeBlockModal()"
                class="bg-white border border-gray-200 rounded-2xl w-full max-w-md overflow-hidden"
            >
                <div class="px-6 py-5 border-b border-gray-200 flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-xl bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center shrink-0 mt-0.5">
                            <i class="fas fa-user-slash text-sm"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-gray-800">Blokir Akun Pengguna</h3>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Akun <span class="font-semibold text-gray-700">{{ $user->name }}</span> tidak akan dapat masuk hingga dipulihkan kembali.
                            </p>
                        </div>
                    </div>
                    <button
                        type="button"
                        @click="closeBlockModal()"
                        aria-label="Tutup modal"
                        class="text-gray-400 hover:text-gray-600 transition-colors p-1 cursor-pointer"
                    >
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form method="POST" action="{{ route('admin.blockUser', $user->id_user) }}">
                    @csrf
                    <div class="p-6 space-y-2">
                        <label for="alasan_pemblokiran" class="block text-sm font-medium text-gray-700">
                            Alasan Pemblokiran <span class="text-rose-500">*</span>
                        </label>
                        <textarea
                            id="alasan_pemblokiran"
                            name="alasan_pemblokiran"
                            x-model="reason"
                            rows="4"
                            required
                            minlength="10"
                            placeholder="Jelaskan alasan penangguhan akun secara singkat dan jelas..."
                            class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-gray-800 placeholder-gray-400 resize-none focus:outline-none focus:ring-2 transition {{ $errors->has('alasan_pemblokiran') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-gray-300 focus:border-[#076F82] focus:ring-[#076F82]/20' }}"
                        ></textarea>
                        <p class="text-xs text-gray-400">Minimal 10 karakter. Alasan ini akan ditampilkan saat pengguna mencoba masuk.</p>

                        @error('alasan_pemblokiran')
                            <p class="text-xs text-rose-600 font-medium pt-1">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="px-6 py-4 bg-gray-50/60 border-t border-gray-200 flex items-center justify-end gap-2.5">
                        <button
                            type="button"
                            @click="closeBlockModal()"
                            class="px-4 py-2 rounded-xl text-xs font-semibold text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 transition-colors cursor-pointer"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="px-4 py-2 rounded-xl text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 transition-colors cursor-pointer"
                        >
                            Blokir Akun
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
