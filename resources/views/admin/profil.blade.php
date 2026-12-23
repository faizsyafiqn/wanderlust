@extends('layouts.admin')

@section('title', 'Wanderlust - Profil & Keamanan')

@section('suppress_global_alerts', true)

@section('content')
@php
    $adminAvatarUrl = \App\Support\MediaUrl::resolveAvatar($user->foto_profil);
    $nameParts = preg_split('/\s+/', trim($user->name ?? 'Admin')) ?: ['Admin'];
    $adminInitials = '';
    foreach ($nameParts as $part) {
        if ($part !== '') {
            $adminInitials .= strtoupper(substr($part, 0, 1));
        }
    }
    $adminInitials = substr($adminInitials ?: 'AD', 0, 2);
@endphp

<div class="space-y-6">
    {{-- Header Banner Card --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Profil &amp; Keamanan</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola informasi identitas administrator, data kepegawaian, keamanan kata sandi, serta pantau sesi login aktif Anda.</p>
        </div>

        {{-- Account Status Badge --}}
        <div class="flex flex-col sm:items-end gap-1 flex-shrink-0">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">STATUS AKUN</span>
            <span class="inline-flex items-center gap-2 border rounded-full px-3.5 py-1.5 text-xs font-semibold bg-emerald-50 text-emerald-700 border-emerald-200">
                <i class="fas fa-check-circle text-emerald-600"></i>
                <span>Aktif &bull; Admin</span>
            </span>
        </div>
    </div>

    {{-- Flash Success Notification --}}
    @if(session('success'))
        <div role="alert" class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl px-5 py-4 flex items-start justify-between gap-3 shadow-sm">
            <div class="flex items-start gap-3">
                <i class="fas fa-check-circle text-emerald-600 text-lg mt-0.5 flex-shrink-0"></i>
                <div class="text-sm">
                    <p class="font-semibold">Berhasil</p>
                    <p class="mt-0.5">{{ session('success') }}</p>
                </div>
            </div>
            <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi" class="text-emerald-600 hover:text-emerald-800 transition-colors p-1 cursor-pointer">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    {{-- Flash Error Notification --}}
    @if(session('error'))
        <div role="alert" class="bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl px-5 py-4 flex items-start justify-between gap-3 shadow-sm">
            <div class="flex items-start gap-3">
                <i class="fas fa-exclamation-circle text-rose-600 text-lg mt-0.5 flex-shrink-0"></i>
                <div class="text-sm">
                    <p class="font-semibold">Terjadi Kesalahan</p>
                    <p class="mt-0.5">{{ session('error') }}</p>
                </div>
            </div>
            <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi" class="text-rose-600 hover:text-rose-800 transition-colors p-1 cursor-pointer">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    {{-- Validation Errors Notification --}}
    @if($errors->any())
        <div role="alert" class="bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl px-5 py-4 flex items-start justify-between gap-3 shadow-sm">
            <div class="flex items-start gap-3">
                <i class="fas fa-exclamation-triangle text-rose-600 text-lg mt-0.5 flex-shrink-0"></i>
                <div class="text-sm">
                    <p class="font-semibold">Periksa kembali isian formulir Anda:</p>
                    <ul class="list-disc list-inside mt-1.5 space-y-1 text-rose-700">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi" class="text-rose-600 hover:text-rose-800 transition-colors p-1 cursor-pointer">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    {{-- Identity & Employment Profile Form --}}
    <form method="POST" action="{{ route('admin.profil.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Kartu Kiri: Informasi Identitas --}}
            <div class="bg-white border border-gray-200 rounded-2xl p-6 flex flex-col">
                <div class="flex items-center gap-3 pb-4 mb-5 border-b border-gray-100">
                    <div class="w-10 h-10 rounded-xl bg-[#076F82]/10 text-[#076F82] flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-gray-800">Informasi Identitas</h2>
                        <p class="text-xs text-gray-500">Data pribadi dan identitas resmi akun administrator.</p>
                    </div>
                </div>

                <div class="space-y-5 flex-grow">
                    {{-- Foto Profil --}}
                    <div>
                        <label for="foto_profil" class="block text-sm font-medium text-gray-700 mb-2">Foto Profil</label>
                        <div class="flex items-center gap-4">
                            <div id="foto-profil-container" class="h-16 w-16 rounded-full overflow-hidden border border-gray-200 bg-[#054454] flex items-center justify-center flex-shrink-0">
                                @if($adminAvatarUrl)
                                    <img id="foto-profil-preview" src="{{ $adminAvatarUrl }}" alt="Foto Profil" class="h-full w-full object-cover">
                                @else
                                    <span id="foto-profil-fallback" class="text-white font-bold text-lg">{{ $adminInitials }}</span>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <input
                                    type="file"
                                    id="foto_profil"
                                    name="foto_profil"
                                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                    class="block w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border file:border-gray-200 file:text-xs file:font-semibold file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100 cursor-pointer"
                                >
                                <p class="text-xs text-gray-400 mt-1.5">Format: JPG, JPEG, PNG, WEBP. Maksimal 5 MB.</p>
                            </div>
                        </div>
                        @error('foto_profil')
                            <p class="text-xs text-rose-600 font-medium mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nama Lengkap --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            placeholder="Masukkan nama lengkap Anda"
                            required
                            class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-gray-800 placeholder-gray-400 transition focus:outline-none focus:ring-2 {{ $errors->has('name') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-gray-300 focus:border-[#076F82] focus:ring-[#076F82]/20' }}"
                        >
                        @error('name')
                            <p class="text-xs text-rose-600 font-medium mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email Resmi Kantor (Read-only) --}}
                    <div>
                        <label for="account_email" class="block text-sm font-medium text-gray-700 mb-1.5">Email Resmi Kantor</label>
                        <input
                            type="email"
                            id="account_email"
                            value="{{ $user->email }}"
                            disabled
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3.5 py-2.5 text-sm text-gray-500 cursor-not-allowed"
                        >
                        <p class="text-xs text-gray-400 mt-1">Email digunakan untuk masuk akun dan pemulihan kata sandi.</p>
                    </div>
                </div>
            </div>

            {{-- Kartu Kanan: Data Kepegawaian Admin --}}
            <div class="bg-white border border-gray-200 rounded-2xl p-6 flex flex-col">
                <div class="flex items-center gap-3 pb-4 mb-5 border-b border-gray-100">
                    <div class="w-10 h-10 rounded-xl bg-[#076F82]/10 text-[#076F82] flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-id-badge"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-gray-800">Data Kepegawaian Admin</h2>
                        <p class="text-xs text-gray-500">Informasi nomor induk pegawai dan jabatan struktural administrator.</p>
                    </div>
                </div>

                <div class="space-y-5 flex-grow">
                    {{-- NIP --}}
                    <div>
                        <label for="nip" class="block text-sm font-medium text-gray-700 mb-1.5">
                            NIP (Nomor Induk Pegawai) <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="nip"
                            name="nip"
                            value="{{ old('nip', $admin->nip) }}"
                            placeholder="Masukkan NIP resmi"
                            required
                            class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-gray-800 placeholder-gray-400 transition focus:outline-none focus:ring-2 {{ $errors->has('nip') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-gray-300 focus:border-[#076F82] focus:ring-[#076F82]/20' }}"
                        >
                        @error('nip')
                            <p class="text-xs text-rose-600 font-medium mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jabatan --}}
                    <div>
                        <label for="jabatan" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Jabatan <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="jabatan"
                            name="jabatan"
                            value="{{ old('jabatan', $admin->jabatan) }}"
                            placeholder="Masukkan jabatan struktural"
                            required
                            class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-gray-800 placeholder-gray-400 transition focus:outline-none focus:ring-2 {{ $errors->has('jabatan') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-gray-300 focus:border-[#076F82] focus:ring-[#076F82]/20' }}"
                        >
                        @error('jabatan')
                            <p class="text-xs text-rose-600 font-medium mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Ringkasan Unit / Portal (Read-only) --}}
                    <div class="rounded-xl border border-gray-200 bg-gray-50/80 p-4">
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-lg bg-[#076F82]/10 text-[#076F82] flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="fas fa-building text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Unit / Portal</p>
                                <p class="text-sm font-semibold text-gray-800 mt-0.5">Dinas Pariwisata dan Kebudayaan &bull; Admin Portal</p>
                                <p class="text-xs text-gray-500 mt-1">Pengawas verifikasi mitra, destinasi wisata, top-up saldo, manajemen pengguna, serta monitoring transaksi global (read-only).</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="inline-flex items-center gap-2 bg-[#076F82] hover:bg-[#05515e] text-white text-sm font-semibold py-2.5 px-6 rounded-xl shadow-sm transition-colors cursor-pointer">
                <i class="fas fa-save"></i>
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </form>

    {{-- Keamanan Akun (Ubah Password) --}}
    <div id="keamanan-akun" class="bg-white border border-gray-200 rounded-2xl p-6">
        <div class="flex items-center gap-3 pb-4 mb-5 border-b border-gray-100">
            <div class="w-10 h-10 rounded-xl bg-[#076F82]/10 text-[#076F82] flex items-center justify-center flex-shrink-0">
                <i class="fas fa-shield-halved"></i>
            </div>
            <div>
                <h2 class="text-base font-bold text-gray-800">Keamanan Akun</h2>
                <p class="text-xs text-gray-500">Perbarui password akun secara berkala dengan kombinasi minimal 8 karakter.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.profil.password') }}" autocomplete="off" class="space-y-5">
            @csrf

            {{-- Password Lama --}}
            <div>
                <label for="password_lama" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Password Lama <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <input
                        type="password"
                        id="password_lama"
                        name="password_lama"
                        value=""
                        autocomplete="current-password"
                        placeholder="Masukkan password lama Anda"
                        readonly
                        data-prevent-autofill
                        required
                        class="w-full rounded-xl border bg-white px-3.5 py-2.5 pr-11 text-sm text-gray-800 placeholder-gray-400 transition focus:outline-none focus:ring-2 {{ $errors->has('password_lama') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-gray-300 focus:border-[#076F82] focus:ring-[#076F82]/20' }}"
                    >
                    <button
                        type="button"
                        data-password-toggle="password_lama"
                        aria-label="Tampilkan Password Lama"
                        aria-pressed="false"
                        title="Tampilkan / Sembunyikan Password"
                        class="absolute inset-y-0 right-0 px-3.5 flex items-center text-gray-400 hover:text-[#076F82] transition-colors focus:outline-none cursor-pointer"
                    >
                        <svg data-eye-open xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" class="w-5 h-5 hidden">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </button>
                </div>
                @error('password_lama')
                    <p class="text-xs text-rose-600 font-medium mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- Password Baru --}}
                <div>
                    <label for="password_baru" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Password Baru <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input
                            type="password"
                            id="password_baru"
                            name="password_baru"
                            value=""
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Minimal 8 karakter"
                            readonly
                            data-prevent-autofill
                            required
                            class="w-full rounded-xl border bg-white px-3.5 py-2.5 pr-11 text-sm text-gray-800 placeholder-gray-400 transition focus:outline-none focus:ring-2 {{ $errors->has('password_baru') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-gray-300 focus:border-[#076F82] focus:ring-[#076F82]/20' }}"
                        >
                        <button
                            type="button"
                            data-password-toggle="password_baru"
                            aria-label="Tampilkan Password Baru"
                            aria-pressed="false"
                            title="Tampilkan / Sembunyikan Password"
                            class="absolute inset-y-0 right-0 px-3.5 flex items-center text-gray-400 hover:text-[#076F82] transition-colors focus:outline-none cursor-pointer"
                        >
                            <svg data-eye-open xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" class="w-5 h-5 hidden">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                    @error('password_baru')
                        <p class="text-xs text-rose-600 font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Konfirmasi Password Baru --}}
                <div>
                    <label for="password_baru_confirmation" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Konfirmasi Password Baru <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input
                            type="password"
                            id="password_baru_confirmation"
                            name="password_baru_confirmation"
                            value=""
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Ulangi password baru Anda"
                            readonly
                            data-prevent-autofill
                            required
                            class="w-full rounded-xl border bg-white px-3.5 py-2.5 pr-11 text-sm text-gray-800 placeholder-gray-400 transition focus:outline-none focus:ring-2 {{ $errors->has('password_baru_confirmation') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-gray-300 focus:border-[#076F82] focus:ring-[#076F82]/20' }}"
                        >
                        <button
                            type="button"
                            data-password-toggle="password_baru_confirmation"
                            aria-label="Tampilkan Konfirmasi Password Baru"
                            aria-pressed="false"
                            title="Tampilkan / Sembunyikan Password"
                            class="absolute inset-y-0 right-0 px-3.5 flex items-center text-gray-400 hover:text-[#076F82] transition-colors focus:outline-none cursor-pointer"
                        >
                            <svg data-eye-open xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" class="w-5 h-5 hidden">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                    @error('password_baru_confirmation')
                        <p class="text-xs text-rose-600 font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-1 flex justify-end">
                <button type="submit" class="inline-flex items-center gap-2 bg-[#076F82] hover:bg-[#05515e] text-white text-sm font-semibold py-2.5 px-6 rounded-xl shadow-sm transition-colors cursor-pointer">
                    <i class="fas fa-key"></i>
                    <span>Perbarui Password</span>
                </button>
            </div>
        </form>
    </div>

    {{-- Log Login Sesi --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 mb-5 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#076F82]/10 text-[#076F82] flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-clock-rotate-left"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-gray-800">Log Login Sesi</h2>
                    <p class="text-xs text-gray-500">Pantau aktivitas login terkini dan pastikan tidak ada akses mencurigakan dari perangkat luar.</p>
                </div>
            </div>

            <form action="{{ route('admin.profil.logout-other-devices') }}" method="POST" class="flex-shrink-0">
                @csrf
                <button type="submit" onclick="return confirm('Apakah Anda yakin ingin keluar dari semua sesi perangkat lain?')" class="inline-flex items-center gap-2 border border-rose-500 text-rose-600 hover:bg-rose-50 font-semibold py-2 px-4 rounded-xl transition-colors text-xs cursor-pointer">
                    <i class="fas fa-right-from-bracket"></i>
                    <span>Log Out dari Semua Perangkat</span>
                </button>
            </form>
        </div>

        <div class="overflow-x-auto border border-gray-200 rounded-xl">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-gray-500 text-xs font-bold uppercase tracking-wider">
                        <th class="py-3.5 px-4">Perangkat / Browser</th>
                        <th class="py-3.5 px-4">Lokasi Akses</th>
                        <th class="py-3.5 px-4">Alamat IP</th>
                        <th class="py-3.5 px-4">Waktu Login</th>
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
                            <td class="py-3.5 px-4 text-gray-600">{{ $session->location }}</td>
                            <td class="py-3.5 px-4 font-mono text-xs text-gray-500">{{ $session->ip_address }}</td>
                            <td class="py-3.5 px-4 text-gray-600">{{ $session->login_time }}</td>
                            <td class="py-3.5 px-4">
                                @if($session->is_current)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold bg-emerald-50 text-emerald-700 rounded-full border border-emerald-200">
                                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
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
                            <td colspan="5" class="py-8 text-center text-sm text-gray-400 font-medium">
                                Tidak ada data sesi login yang terekam.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Prevent browser autofill from pre-populating password fields on initial page load
        document.querySelectorAll('[data-prevent-autofill]').forEach(function (input) {
            input.value = '';
            const unlockInput = function () {
                if (input.hasAttribute('readonly')) {
                    input.removeAttribute('readonly');
                }
            };
            input.addEventListener('pointerdown', unlockInput);
            input.addEventListener('touchstart', unlockInput, { passive: true });
            input.addEventListener('focus', unlockInput);
        });

        // Toggle visibility on password fields (password_lama, password_baru, password_baru_confirmation)
        document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
            button.addEventListener('click', function () {
                const targetId = button.getAttribute('data-password-toggle');
                const input = document.getElementById(targetId);
                if (!input) {
                    return;
                }

                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                button.setAttribute('aria-pressed', isHidden ? 'true' : 'false');

                const currentLabel = button.getAttribute('aria-label') || '';
                if (currentLabel) {
                    button.setAttribute(
                        'aria-label',
                        isHidden
                            ? currentLabel.replace(/^Tampilkan\b/, 'Sembunyikan')
                            : currentLabel.replace(/^Sembunyikan\b/, 'Tampilkan')
                    );
                }

                const eyeOpen = button.querySelector('[data-eye-open]');
                const eyeClosed = button.querySelector('[data-eye-closed]');
                if (eyeOpen && eyeClosed) {
                    eyeOpen.classList.toggle('hidden', isHidden);
                    eyeClosed.classList.toggle('hidden', !isHidden);
                }
            });
        });

        // Live preview for profile photo upload
        const fotoInput = document.getElementById('foto_profil');
        const fotoContainer = document.getElementById('foto-profil-container');
        if (fotoInput && fotoContainer) {
            fotoInput.addEventListener('change', function (event) {
                const file = event.target.files && event.target.files[0];
                if (!file || !file.type.startsWith('image/')) {
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (loadEvent) {
                    let img = document.getElementById('foto-profil-preview');
                    if (!img) {
                        fotoContainer.innerHTML = '';
                        img = document.createElement('img');
                        img.id = 'foto-profil-preview';
                        img.alt = 'Foto Profil';
                        img.className = 'h-full w-full object-cover';
                        fotoContainer.appendChild(img);
                    }
                    img.src = loadEvent.target.result;
                };
                reader.readAsDataURL(file);
            });
        }
    });

    window.addEventListener('pageshow', function () {
        document.querySelectorAll('[data-prevent-autofill]').forEach(function (input) {
            if (input.hasAttribute('readonly')) {
                input.value = '';
            }
        });
    });
</script>
@endpush
