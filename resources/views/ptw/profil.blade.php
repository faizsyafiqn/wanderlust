@extends('layouts.ptw')

@section('title', 'Profil & Keamanan - Wanderlust Partner')

@section('suppress_global_alerts', true)

@section('content')
<div class="space-y-6">
    {{-- Page Header --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Profil &amp; Keamanan</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola informasi identitas pemilik, data instansi tempat wisata, dan keamanan kata sandi akun Anda.</p>
        </div>

        {{-- Verification Status Badge --}}
        <div class="flex flex-col sm:items-end gap-1 flex-shrink-0">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Status Akun Mitra</span>
            <span class="inline-flex items-center gap-2 border rounded-full px-3.5 py-1.5 text-xs font-semibold {{ $statusInfo['class'] }}">
                <i class="fas {{ $statusInfo['icon'] }}"></i>
                <span>{{ $statusInfo['label'] }}</span>
            </span>
        </div>
    </div>

    {{-- Verification Status Guidance Banner --}}
    @if($statusInfo['key'] === 'ditolak')
        <div role="alert" class="bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl p-4 flex items-start gap-3">
            <i class="fas fa-circle-info text-rose-600 mt-0.5 flex-shrink-0"></i>
            <div class="text-sm space-y-1">
                <p class="font-semibold">Verifikasi Mitra Ditolak</p>
                @if($alasanPenolakan !== '')
                    <p class="text-rose-700"><span class="font-medium">Catatan penolakan:</span> {{ $alasanPenolakan }}</p>
                @endif
                <p class="text-rose-700">Lengkapi data organisasi/instansi dan alamat bisnis Anda di formulir di bawah lalu simpan untuk mengajukan verifikasi ulang ke admin.</p>
            </div>
        </div>
    @elseif($statusInfo['key'] === 'pending')
        <div role="alert" class="bg-amber-50 border border-amber-200 text-amber-800 rounded-2xl p-4 flex items-start gap-3">
            <i class="fas fa-clock text-amber-600 mt-0.5 flex-shrink-0"></i>
            <div class="text-sm space-y-1">
                <p class="font-semibold">Menunggu Verifikasi Admin</p>
                <p class="text-amber-700">Pastikan nama tempat wisata/instansi dan alamat lokasi fisik terisi lengkap agar proses verifikasi berjalan lancar.</p>
            </div>
        </div>
    @endif

    {{-- Flash Warning Notification --}}
    @if(session('warning'))
        <div role="alert" class="bg-amber-50 border border-amber-200 text-amber-800 rounded-2xl px-5 py-4 flex items-start justify-between gap-3 shadow-sm">
            <div class="flex items-start gap-3">
                <i class="fas fa-exclamation-triangle text-amber-600 text-lg mt-0.5 flex-shrink-0"></i>
                <div class="text-sm">
                    <p class="font-semibold">Perhatian</p>
                    <p class="mt-0.5">{{ session('warning') }}</p>
                </div>
            </div>
            <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi" class="text-amber-600 hover:text-amber-800 transition-colors p-1">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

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
            <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi" class="text-emerald-600 hover:text-emerald-800 transition-colors p-1">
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
            <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi" class="text-rose-600 hover:text-rose-800 transition-colors p-1">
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
            <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi" class="text-rose-600 hover:text-rose-800 transition-colors p-1">
                <i class="fas fa-times"></i>
            </button>
        </div>
    @endif

    {{-- Identity & Business Profile Form --}}
    <form method="POST" action="{{ route('ptw.profil.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Informasi Identitas --}}
            <div class="bg-white border border-gray-200 rounded-2xl p-6 flex flex-col">
                <div class="flex items-center gap-3 pb-4 mb-5 border-b border-gray-100">
                    <div class="w-10 h-10 rounded-xl bg-[#076F82]/10 text-[#076F82] flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-gray-800">Informasi Identitas</h2>
                        <p class="text-xs text-gray-500">Data pribadi penanggung jawab akun mitra.</p>
                    </div>
                </div>

                <div class="space-y-5 flex-grow">
                    {{-- Foto Profil --}}
                    <div>
                        <label for="foto_profil" class="block text-sm font-medium text-gray-700 mb-2">Foto Profil</label>
                        <div class="flex items-center gap-4">
                            <div id="foto-profil-container" class="h-16 w-16 rounded-full overflow-hidden border border-gray-200 bg-[#076F82]/10 flex items-center justify-center flex-shrink-0">
                                @if($fotoProfilUrl)
                                    <img id="foto-profil-preview" src="{{ $fotoProfilUrl }}" alt="Foto Profil" class="h-full w-full object-cover">
                                @else
                                    <i id="foto-profil-fallback" class="fas fa-user text-xl text-[#076F82]"></i>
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
                            value="{{ old('name', $profileForm['name']) }}"
                            placeholder="Masukkan nama lengkap Anda"
                            required
                            class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-gray-800 placeholder-gray-400 transition focus:outline-none focus:ring-2 {{ $errors->has('name') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-gray-300 focus:border-[#076F82] focus:ring-[#076F82]/20' }}"
                        >
                        @error('name')
                            <p class="text-xs text-rose-600 font-medium mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email Akun (Read-only) --}}
                    <div>
                        <label for="account_email" class="block text-sm font-medium text-gray-700 mb-1.5">Email Akun</label>
                        <input
                            type="email"
                            id="account_email"
                            value="{{ $user->email }}"
                            disabled
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3.5 py-2.5 text-sm text-gray-500 cursor-not-allowed"
                        >
                        <p class="text-xs text-gray-400 mt-1">Email digunakan untuk masuk akun dan pemulihan kata sandi.</p>
                    </div>

                    {{-- Nomor Telepon / WhatsApp --}}
                    <div>
                        <label for="nomor_telepon" class="block text-sm font-medium text-gray-700 mb-1.5">Nomor Telepon / WhatsApp</label>
                        <input
                            type="text"
                            id="nomor_telepon"
                            name="nomor_telepon"
                            value="{{ old('nomor_telepon', $profileForm['nomor_telepon']) }}"
                            inputmode="numeric"
                            placeholder="Contoh: 081234567890"
                            class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-gray-800 placeholder-gray-400 transition focus:outline-none focus:ring-2 {{ $errors->has('nomor_telepon') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-gray-300 focus:border-[#076F82] focus:ring-[#076F82]/20' }}"
                        >
                        <p class="text-xs text-gray-400 mt-1">Opsional. Masukkan 9–15 digit angka tanpa spasi atau tanda hubung.</p>
                        @error('nomor_telepon')
                            <p class="text-xs text-rose-600 font-medium mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Data Instansi / Tempat Wisata --}}
            <div class="bg-white border border-gray-200 rounded-2xl p-6 flex flex-col">
                <div class="flex items-center gap-3 pb-4 mb-5 border-b border-gray-100">
                    <div class="w-10 h-10 rounded-xl bg-[#076F82]/10 text-[#076F82] flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-building"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-gray-800">Data Instansi / Tempat Wisata</h2>
                        <p class="text-xs text-gray-500">Informasi usaha dan identitas resmi pengelola tempat wisata.</p>
                    </div>
                </div>

                <div class="space-y-5 flex-grow">
                    {{-- Foto Profil / Logo Instansi --}}
                    <div>
                        <label for="logo" class="block text-sm font-medium text-gray-700 mb-2">Foto Profil / Logo Instansi</label>
                        <div class="flex items-center gap-4">
                            <div id="logo-instansi-container" class="h-16 w-16 rounded-xl overflow-hidden border border-gray-200 bg-gray-50 flex items-center justify-center flex-shrink-0 p-1">
                                @if($logoInstansiUrl)
                                    <img id="logo-instansi-preview" src="{{ $logoInstansiUrl }}" alt="Logo Instansi" class="h-full w-full object-contain">
                                @else
                                    <i id="logo-instansi-fallback" class="fas fa-image text-xl text-gray-400"></i>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <input
                                    type="file"
                                    id="logo"
                                    name="logo"
                                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                    class="block w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border file:border-gray-200 file:text-xs file:font-semibold file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100 cursor-pointer"
                                >
                                <p class="text-xs text-gray-400 mt-1.5">Format: JPG, JPEG, PNG, WEBP. Maksimal 10 MB.</p>
                            </div>
                        </div>
                        @error('logo')
                            <p class="text-xs text-rose-600 font-medium mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nama Tempat Wisata --}}
                    <div>
                        <label for="nama_organisasi" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Nama Tempat Wisata / Instansi <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="nama_organisasi"
                            name="nama_organisasi"
                            value="{{ old('nama_organisasi', $profileForm['nama_organisasi']) }}"
                            placeholder="Contoh: Taman Wisata Alam Nusantara"
                            required
                            class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-gray-800 placeholder-gray-400 transition focus:outline-none focus:ring-2 {{ $errors->has('nama_organisasi') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-gray-300 focus:border-[#076F82] focus:ring-[#076F82]/20' }}"
                        >
                        @error('nama_organisasi')
                            <p class="text-xs text-rose-600 font-medium mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Alamat Lokasi Fisik --}}
                    <div>
                        <label for="alamat_bisnis" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Alamat Lokasi Fisik <span class="text-rose-500">*</span>
                        </label>
                        <textarea
                            id="alamat_bisnis"
                            name="alamat_bisnis"
                            rows="4"
                            placeholder="Contoh: Jl. Raya Lembang No. 123, Kec. Lembang, Kab. Bandung Barat"
                            required
                            class="w-full rounded-xl border px-3.5 py-2.5 text-sm text-gray-800 placeholder-gray-400 transition focus:outline-none focus:ring-2 {{ $errors->has('alamat_bisnis') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-gray-300 focus:border-[#076F82] focus:ring-[#076F82]/20' }}"
                        >{{ old('alamat_bisnis', $profileForm['alamat_bisnis']) }}</textarea>
                        @error('alamat_bisnis')
                            <p class="text-xs text-rose-600 font-medium mt-1.5">{{ $message }}</p>
                        @enderror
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

        <form method="POST" action="{{ route('ptw.profil.password') }}" class="space-y-5">
            @csrf

            {{-- Password Lama --}}
            <div>
                <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Password Lama <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        autocomplete="current-password"
                        placeholder="Masukkan password lama Anda"
                        required
                        class="w-full rounded-xl border px-3.5 py-2.5 pr-11 text-sm text-gray-800 placeholder-gray-400 transition focus:outline-none focus:ring-2 {{ $errors->has('current_password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-gray-300 focus:border-[#076F82] focus:ring-[#076F82]/20' }}"
                    >
                    <button
                        type="button"
                        data-password-toggle="current_password"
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
                @error('current_password')
                    <p class="text-xs text-rose-600 font-medium mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- Password Baru --}}
                <div>
                    <label for="new_password" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Password Baru <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input
                            type="password"
                            id="new_password"
                            name="new_password"
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Minimal 8 karakter"
                            required
                            class="w-full rounded-xl border px-3.5 py-2.5 pr-11 text-sm text-gray-800 placeholder-gray-400 transition focus:outline-none focus:ring-2 {{ $errors->has('new_password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-gray-300 focus:border-[#076F82] focus:ring-[#076F82]/20' }}"
                        >
                        <button
                            type="button"
                            data-password-toggle="new_password"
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
                    @error('new_password')
                        <p class="text-xs text-rose-600 font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Konfirmasi Password Baru --}}
                <div>
                    <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Konfirmasi Password Baru <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input
                            type="password"
                            id="new_password_confirmation"
                            name="new_password_confirmation"
                            minlength="8"
                            autocomplete="new-password"
                            placeholder="Ulangi password baru Anda"
                            required
                            class="w-full rounded-xl border px-3.5 py-2.5 pr-11 text-sm text-gray-800 placeholder-gray-400 transition focus:outline-none focus:ring-2 {{ $errors->has('new_password_confirmation') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-gray-300 focus:border-[#076F82] focus:ring-[#076F82]/20' }}"
                        >
                        <button
                            type="button"
                            data-password-toggle="new_password_confirmation"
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
                    @error('new_password_confirmation')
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
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Toggle visibility on password fields (current_password, new_password, new_password_confirmation)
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

        // Live preview helper for image uploads
        function bindImagePreview(inputId, containerId, previewId, imageClass, altText) {
            const input = document.getElementById(inputId);
            const container = document.getElementById(containerId);
            if (!input || !container) {
                return;
            }

            input.addEventListener('change', function (event) {
                const file = event.target.files && event.target.files[0];
                if (!file || !file.type.startsWith('image/')) {
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (loadEvent) {
                    let img = document.getElementById(previewId);
                    if (!img) {
                        container.innerHTML = '';
                        img = document.createElement('img');
                        img.id = previewId;
                        img.alt = altText;
                        img.className = imageClass;
                        container.appendChild(img);
                    }
                    img.src = loadEvent.target.result;
                };
                reader.readAsDataURL(file);
            });
        }

        bindImagePreview('foto_profil', 'foto-profil-container', 'foto-profil-preview', 'h-full w-full object-cover', 'Foto Profil');
        bindImagePreview('logo', 'logo-instansi-container', 'logo-instansi-preview', 'h-full w-full object-contain', 'Logo Instansi');
    });
</script>
@endpush
