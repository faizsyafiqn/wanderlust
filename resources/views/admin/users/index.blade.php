@extends('layouts.admin')

@section('title', 'Wanderlust - Kelola User')

@section('suppress_global_alerts', true)

@push('styles')
<style>
    [x-cloak] { display: none !important; }
</style>
@endpush

@section('content')
@php
    $reopenBlockModal = $errors->has('alasan_pemblokiran') && old('block_user_id');
    $initialBlockUserId = $reopenBlockModal ? (int) old('block_user_id') : '';
    $initialBlockUserName = $reopenBlockModal ? (string) old('block_user_name', '') : '';
    $initialReason = $reopenBlockModal ? (string) old('alasan_pemblokiran', '') : '';

    $roleTabs = [
        ''          => ['label' => 'Semua',     'count' => $roleCounts['semua'] ?? $totalUsers],
        'wisatawan' => ['label' => 'Wisatawan', 'count' => $roleCounts['wisatawan'] ?? 0],
        'pemilik'   => ['label' => 'Pemilik',   'count' => $roleCounts['pemilik'] ?? 0],
        'admin'     => ['label' => 'Admin',     'count' => $roleCounts['admin'] ?? 0],
    ];

    $hasActiveFilter = filled($role) || filled($status) || filled($search);
@endphp

<div
    class="space-y-6"
    data-block-url-template="{{ route('admin.blockUser', ['id' => '__USER_ID__']) }}"
    data-reopen="{{ $reopenBlockModal ? '1' : '0' }}"
    data-initial-user-id="{{ $initialBlockUserId }}"
    data-initial-user-name="{{ $initialBlockUserName }}"
    data-initial-reason="{{ $initialReason }}"
    x-data="{
        open: false,
        blockUserId: null,
        blockUserName: '',
        reason: '',
        blockUrlTemplate: '',
        init() {
            this.blockUrlTemplate = this.$el.dataset.blockUrlTemplate || '';
            if (this.$el.dataset.reopen === '1' && this.$el.dataset.initialUserId) {
                this.open = true;
                this.blockUserId = this.$el.dataset.initialUserId;
                this.blockUserName = this.$el.dataset.initialUserName || '';
                this.reason = this.$el.dataset.initialReason || '';
            }
        },
        openBlockModal(userId, userName) {
            this.blockUserId = userId;
            this.blockUserName = userName;
            this.reason = '';
            this.open = true;
        },
        closeBlockModal() {
            this.open = false;
        }
    }"
    @keydown.escape.window="closeBlockModal()"
>
    {{-- Header Banner Card --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-cyan-50 text-[#076F82] border border-cyan-200 text-[10px] font-bold uppercase tracking-wider">
                    <i class="fas fa-users"></i> Manajemen User
                </span>
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Kelola Pengguna</h1>
                <p class="text-sm text-gray-500">Pantau akun wisatawan, mitra pengelola wisata, dan administrator, serta kelola status akses pengguna.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <div class="flex items-center gap-3.5 bg-gray-50 border border-gray-200 px-4 py-3 rounded-xl">
                    <div class="w-9 h-9 bg-[#076F82]/10 text-[#076F82] flex items-center justify-center rounded-lg text-sm shrink-0">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider leading-none mb-1">Total Pengguna</p>
                        <p class="text-lg font-bold tracking-tight text-gray-800 leading-none">{{ number_format($totalUsers, 0, ',', '.') }} Akun</p>
                    </div>
                </div>

                <div class="flex items-center gap-3.5 bg-gray-50 border border-gray-200 px-4 py-3 rounded-xl">
                    <div class="w-9 h-9 {{ $suspendedUsers > 0 ? 'bg-rose-50 text-rose-600 border border-rose-200' : 'bg-gray-100 text-gray-400 border border-gray-200' }} flex items-center justify-center rounded-lg text-sm shrink-0">
                        <i class="fas fa-user-slash"></i>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider leading-none mb-1">Ditangguhkan</p>
                        <p class="text-lg font-bold tracking-tight {{ $suspendedUsers > 0 ? 'text-rose-700' : 'text-gray-800' }} leading-none">{{ number_format($suspendedUsers, 0, ',', '.') }} Akun</p>
                    </div>
                </div>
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

    {{-- Search & Filter Bar Card --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-5">
        <div class="flex flex-col xl:flex-row gap-4 xl:items-center justify-between">
            {{-- Search Input --}}
            <form method="GET" action="{{ route('admin.users.index') }}" class="relative flex-1 w-full xl:max-w-md">
                @if($role)
                    <input type="hidden" name="role" value="{{ $role }}">
                @endif
                @if($status)
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif

                <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ $search ?? '' }}"
                    placeholder="Cari nama atau email pengguna..."
                    class="w-full pl-10 {{ filled($search) ? 'pr-10' : 'pr-4' }} py-2.5 bg-gray-50 rounded-xl border border-gray-200 text-sm font-medium text-gray-700 placeholder-gray-400 focus:bg-white focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] focus:outline-none transition"
                >

                @if(filled($search))
                    <a
                        href="{{ route('admin.users.index', array_filter(['role' => $role, 'status' => $status])) }}"
                        title="Hapus pencarian"
                        aria-label="Hapus pencarian"
                        class="absolute right-3 top-1/2 -translate-y-1/2 w-6 h-6 rounded-md text-gray-400 hover:text-gray-700 hover:bg-gray-200/70 flex items-center justify-center transition-colors"
                    >
                        <i class="fas fa-times text-xs"></i>
                    </a>
                @endif
            </form>

            {{-- Role Filter Pills & Status Select --}}
            <div class="flex flex-wrap items-center gap-2">
                @foreach($roleTabs as $tabKey => $tab)
                    @php
                        $isActiveTab = ($tabKey === '' && $role === null) || ($tabKey !== '' && $role === $tabKey);
                        $tabQuery = array_filter([
                            'role'   => $tabKey !== '' ? $tabKey : null,
                            'status' => $status,
                            'search' => $search,
                        ], fn ($v) => $v !== null && $v !== '');
                    @endphp
                    <a
                        href="{{ route('admin.users.index', $tabQuery) }}"
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full text-xs font-semibold border transition-colors {{ $isActiveTab ? 'bg-[#076F82] text-white border-[#076F82] hover:bg-[#05515e]' : 'bg-white border-gray-200 text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}"
                    >
                        <span>{{ $tab['label'] }}</span>
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold leading-none {{ $isActiveTab ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600' }}">
                            {{ $tab['count'] }}
                        </span>
                    </a>
                @endforeach

                <div class="hidden sm:block h-5 w-px bg-gray-200 mx-1"></div>

                {{-- Status Select --}}
                <form method="GET" action="{{ route('admin.users.index') }}" class="inline-flex items-center">
                    @if($role)
                        <input type="hidden" name="role" value="{{ $role }}">
                    @endif
                    @if($search)
                        <input type="hidden" name="search" value="{{ $search }}">
                    @endif
                    <select
                        name="status"
                        onchange="this.form.submit()"
                        aria-label="Filter status akun"
                        class="bg-white border border-gray-200 text-gray-700 text-xs font-semibold rounded-xl px-3.5 py-2 focus:outline-none focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] transition cursor-pointer"
                    >
                        <option value="">Semua Status</option>
                        <option value="aktif" @selected($status === 'aktif')>Aktif ({{ $activeUsers }})</option>
                        <option value="suspended" @selected($status === 'suspended')>Ditangguhkan ({{ $suspendedUsers }})</option>
                    </select>
                </form>

                @if($hasActiveFilter)
                    <a
                        href="{{ route('admin.users.index') }}"
                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-gray-500 hover:text-[#076F82] hover:bg-gray-50 transition-colors"
                    >
                        <i class="fas fa-rotate-left text-[11px]"></i>
                        <span>Reset</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Users Table Card --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-gray-50/50">
            <h2 class="text-base font-bold text-gray-800 flex items-center gap-2.5">
                <i class="fas fa-users text-[#076F82]"></i> Daftar Pengguna
            </h2>
            <span class="bg-white text-gray-600 border border-gray-200 px-3 py-1 rounded-full text-[11px] font-semibold uppercase tracking-wider w-fit">
                @if($users->total() > 0)
                    Menampilkan {{ $users->firstItem() }}&ndash;{{ $users->lastItem() }} dari {{ $users->total() }} Pengguna
                @else
                    0 Pengguna Ditemukan
                @endif
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/75 text-gray-400 text-[11px] uppercase font-bold tracking-wider border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3.5">Pengguna</th>
                        <th class="px-6 py-3.5">Peran</th>
                        <th class="px-6 py-3.5">Terdaftar</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                    @forelse($users as $user)
                        @php
                            $avatarUrl = \App\Support\MediaUrl::resolveAvatar($user->foto_profil);
                            $nameParts = preg_split('/\s+/', trim($user->name ?? 'U')) ?: ['U'];
                            $initials = '';
                            foreach ($nameParts as $part) {
                                if ($part !== '') {
                                    $initials .= strtoupper(substr($part, 0, 1));
                                }
                            }
                            $initials = substr($initials ?: 'U', 0, 2);

                            $roleKey = strtolower(trim((string) $user->role));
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

                            $userStatus = strtolower(trim((string) ($user->status ?? 'aktif')));
                            $isSuspended = $userStatus === 'suspended';
                            $isCurrentAdmin = (int) $user->id_user === (int) auth()->id();
                        @endphp
                        <tr class="hover:bg-gray-50/60 transition-colors">
                            {{-- Pengguna --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3 min-w-[220px]">
                                    @if($avatarUrl)
                                        <img
                                            src="{{ $avatarUrl }}"
                                            alt="{{ $user->name }}"
                                            class="w-9 h-9 rounded-xl object-cover border border-gray-200 shrink-0"
                                        >
                                    @else
                                        <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 border border-gray-200 flex items-center justify-center font-bold text-xs shrink-0">
                                            {{ $initials }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-semibold text-gray-800 text-sm leading-snug truncate">{{ $user->name }}</p>
                                        <p class="text-xs text-gray-500 mt-0.5 truncate">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- Peran --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $roleBadgeClass }}">
                                    {{ $roleLabel }}
                                </span>
                            </td>

                            {{-- Terdaftar --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($user->created_at)
                                    @php $registeredAt = $user->created_at->copy()->setTimezone('Asia/Jakarta'); @endphp
                                    <p class="font-medium text-gray-800 text-sm leading-snug">{{ $registeredAt->format('d M Y') }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5">{{ $registeredAt->format('H:i') }} WIB</p>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($isSuspended)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Ditangguhkan
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <a
                                        href="{{ route('admin.users.show', $user->id_user) }}"
                                        class="inline-flex items-center justify-center border border-gray-200 bg-white text-gray-700 hover:border-[#076F82] hover:text-[#076F82] px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors"
                                    >
                                        Tinjau
                                    </a>

                                    @if($isCurrentAdmin)
                                        <span class="inline-flex items-center justify-center min-w-[84px] px-3 py-1.5 rounded-lg text-xs font-medium text-gray-400 bg-gray-50 border border-gray-200/80 select-none text-center">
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
                                                class="inline-flex items-center justify-center min-w-[84px] border border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 px-3 py-1.5 rounded-lg text-xs font-semibold text-center transition-colors cursor-pointer"
                                            >
                                                Aktifkan
                                            </button>
                                        </form>
                                    @else
                                        <button
                                            type="button"
                                            data-user-id="{{ $user->id_user }}"
                                            data-user-name="{{ $user->name }}"
                                            @click="openBlockModal($el.dataset.userId, $el.dataset.userName)"
                                            class="inline-flex items-center justify-center min-w-[84px] border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100 px-3 py-1.5 rounded-lg text-xs font-semibold text-center transition-colors cursor-pointer"
                                        >
                                            Blokir
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-14 text-center">
                                <div class="w-12 h-12 rounded-xl bg-gray-50 border border-gray-200 flex items-center justify-center text-gray-400 mx-auto mb-3">
                                    <i class="fas fa-users text-lg"></i>
                                </div>
                                <p class="text-sm font-semibold text-gray-800">Tidak ada pengguna ditemukan</p>
                                <p class="text-xs text-gray-500 mt-1 max-w-sm mx-auto">
                                    @if($hasActiveFilter)
                                        Tidak ada akun yang cocok dengan filter atau kata kunci pencarian saat ini.
                                    @else
                                        Belum ada akun pengguna yang terdaftar pada sistem.
                                    @endif
                                </p>
                                @if($hasActiveFilter)
                                    <a
                                        href="{{ route('admin.users.index') }}"
                                        class="inline-flex items-center gap-1.5 mt-4 px-3.5 py-2 rounded-xl border border-gray-200 bg-white text-xs font-semibold text-gray-700 hover:border-[#076F82] hover:text-[#076F82] transition-colors"
                                    >
                                        <i class="fas fa-rotate-left text-[11px]"></i> Tampilkan Semua Pengguna
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Indonesian Pagination Footer --}}
        @if($users->total() > 0)
            @php
                $currentPage = $users->currentPage();
                $lastPage = $users->lastPage();
                $windowStart = max(1, $currentPage - 2);
                $windowEnd = min($lastPage, $currentPage + 2);
            @endphp
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <p class="text-xs text-gray-500">
                    Menampilkan <span class="font-semibold text-gray-800">{{ $users->firstItem() }}&ndash;{{ $users->lastItem() }}</span> dari <span class="font-semibold text-gray-800">{{ $users->total() }}</span> pengguna
                </p>

                @if($users->hasPages())
                    <nav aria-label="Navigasi halaman pengguna" class="flex flex-wrap items-center gap-1.5">
                        @if($users->onFirstPage())
                            <span class="px-3 py-1.5 rounded-lg text-xs font-medium text-gray-400 bg-white border border-gray-200/80 select-none">
                                Sebelumnya
                            </span>
                        @else
                            <a
                                href="{{ $users->previousPageUrl() }}"
                                class="px-3 py-1.5 rounded-lg text-xs font-semibold text-gray-700 bg-white border border-gray-200 hover:border-[#076F82] hover:text-[#076F82] transition-colors"
                            >
                                Sebelumnya
                            </a>
                        @endif

                        @if($windowStart > 1)
                            <a
                                href="{{ $users->url(1) }}"
                                class="min-w-[32px] px-2.5 py-1.5 rounded-lg text-xs font-semibold text-center text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 transition-colors"
                            >
                                1
                            </a>
                            @if($windowStart > 2)
                                <span class="px-1.5 text-xs text-gray-400 select-none">&hellip;</span>
                            @endif
                        @endif

                        @for($page = $windowStart; $page <= $windowEnd; $page++)
                            @if($page === $currentPage)
                                <span
                                    aria-current="page"
                                    class="min-w-[32px] px-2.5 py-1.5 rounded-lg text-xs font-semibold text-center bg-[#076F82] text-white border border-[#076F82]"
                                >
                                    {{ $page }}
                                </span>
                            @else
                                <a
                                    href="{{ $users->url($page) }}"
                                    class="min-w-[32px] px-2.5 py-1.5 rounded-lg text-xs font-semibold text-center text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 transition-colors"
                                >
                                    {{ $page }}
                                </a>
                            @endif
                        @endfor

                        @if($windowEnd < $lastPage)
                            @if($windowEnd < $lastPage - 1)
                                <span class="px-1.5 text-xs text-gray-400 select-none">&hellip;</span>
                            @endif
                            <a
                                href="{{ $users->url($lastPage) }}"
                                class="min-w-[32px] px-2.5 py-1.5 rounded-lg text-xs font-semibold text-center text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 transition-colors"
                            >
                                {{ $lastPage }}
                            </a>
                        @endif

                        @if($users->hasMorePages())
                            <a
                                href="{{ $users->nextPageUrl() }}"
                                class="px-3 py-1.5 rounded-lg text-xs font-semibold text-gray-700 bg-white border border-gray-200 hover:border-[#076F82] hover:text-[#076F82] transition-colors"
                            >
                                Berikutnya
                            </a>
                        @else
                            <span class="px-3 py-1.5 rounded-lg text-xs font-medium text-gray-400 bg-white border border-gray-200/80 select-none">
                                Berikutnya
                            </span>
                        @endif
                    </nav>
                @endif
            </div>
        @endif
    </div>

    {{-- Block User Modal --}}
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
                            Akun <span class="font-semibold text-gray-700" x-text="blockUserName || 'pengguna'"></span> tidak akan dapat masuk hingga dipulihkan kembali.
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

            <form method="POST" :action="blockUserId ? blockUrlTemplate.replace('__USER_ID__', blockUserId) : '#'">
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
</div>
@endsection
