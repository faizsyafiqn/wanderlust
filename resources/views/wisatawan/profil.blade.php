@extends('layouts.wisatawan')

@section('title', 'Profil Saya')
@section('suppress_global_alerts', true)

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
    body, body *:not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands):not([class*="fa-"]) {
        font-family: 'Inter', sans-serif !important;
    }
</style>
@endpush

@section('content')
<div class="max-w-5xl mx-auto profile-flow">

    {{-- Page Title --}}
    <div class="mb-8 border-b border-gray-200 pb-5 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Profil Saya</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Informasi dan pengaturan akun Wanderlust Anda.</p>
        </div>
        <a href="{{ route('edit-profil') }}"
           class="inline-flex items-center gap-2 bg-[#076F82] hover:bg-[#05515e] text-white text-xs font-bold px-5 py-2.5 rounded-lg transition">
            <i class="fas fa-user-edit"></i> Edit Profil
        </a>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl p-3 mb-6 text-xs font-medium flex items-center gap-2">
            <i class="fas fa-check-circle flex-shrink-0 text-sm"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-600 rounded-xl p-3 mb-6 text-xs font-medium flex items-center gap-2">
            <i class="fas fa-exclamation-circle flex-shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        {{-- LEFT: Avatar & Quick Actions --}}
        <div class="lg:col-span-4 space-y-6">

            {{-- Avatar Card --}}
            <div class="bg-white border border-gray-200 rounded-xl p-6 text-center">
                <div class="w-28 h-28 rounded-full overflow-hidden mx-auto mb-4 border-2 border-gray-200">
                    @if($user->foto_profil)
                        <img src="{{ asset('storage/' . $user->foto_profil) }}" alt="Avatar" class="w-full h-full object-cover">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&size=200&background=076F82&color=fff" alt="Avatar" class="w-full h-full object-cover">
                    @endif
                </div>
                <h2 class="text-lg font-extrabold text-gray-900 tracking-tight">{{ $user->name }}</h2>
                <p class="text-xs text-[#076F82] font-bold uppercase tracking-wider mt-1">{{ $user->peran ?? 'Wisatawan' }} · Wanderlust</p>

                <div class="mt-5 pt-4 border-t border-gray-100 space-y-2">
                    <a href="{{ route('edit-profil') }}"
                       class="flex items-center justify-center gap-2 w-full bg-[#076F82] hover:bg-[#05515e] text-white text-xs font-bold py-2.5 rounded-lg transition">
                        <i class="fas fa-user-edit"></i> Edit Profil
                    </a>
                    <a href="{{ route('bookmark.index') }}"
                       class="flex items-center justify-center gap-2 w-full bg-gray-50 hover:bg-gray-100 text-gray-600 text-xs font-bold py-2.5 rounded-lg border border-gray-200 transition">
                        <i class="fas fa-bookmark"></i> Favorit Saya
                    </a>
                    <a href="{{ route('transaksi.riwayat') }}"
                       class="flex items-center justify-center gap-2 w-full bg-gray-50 hover:bg-gray-100 text-gray-600 text-xs font-bold py-2.5 rounded-lg border border-gray-200 transition">
                        <i class="fas fa-receipt"></i> Riwayat Tiket
                    </a>
                </div>
            </div>

            {{-- Account Status Card --}}
            <div class="bg-white border border-gray-200 rounded-xl p-5">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Status Akun</p>
                <div class="flex items-center gap-2">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span class="text-sm font-bold text-gray-800">Aktif</span>
                </div>
                <p class="text-xs text-gray-400 font-medium mt-2">{{ $user->email }}</p>
            </div>

        </div>

        {{-- RIGHT: Profile Info --}}
        <div class="lg:col-span-8 space-y-6">

            {{-- Personal Info Card --}}
            <div class="bg-white border border-gray-200 rounded-xl p-6">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-5 flex items-center gap-2">
                    <i class="fas fa-id-card text-[#076F82]"></i> Informasi Pribadi
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-10">

                    <div>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Nama Lengkap</p>
                        <p class="text-sm font-semibold text-gray-800 border-b border-gray-100 pb-2">{{ $user->name }}</p>
                    </div>

                    <div>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Email</p>
                        <p class="text-sm font-semibold text-gray-800 border-b border-gray-100 pb-2">{{ $user->email }}</p>
                    </div>

                    <div>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Nomor Telepon</p>
                        <p class="text-sm font-semibold text-gray-800 border-b border-gray-100 pb-2">
                            {{ $wisatawan->nomor_telepon ?? 'Belum diisi' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Jenis Kelamin</p>
                        <p class="text-sm font-semibold text-gray-800 border-b border-gray-100 pb-2">
                            @php $jk = strtoupper($wisatawan->jenis_kelamin ?? ''); @endphp
                            @if($jk == 'L') Laki-laki
                            @elseif($jk == 'P') Perempuan
                            @else <span class="text-gray-300">Belum diisi</span>
                            @endif
                        </p>
                    </div>

                    <div>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Tanggal Lahir</p>
                        <p class="text-sm font-semibold text-gray-800 border-b border-gray-100 pb-2">
                            {{ $wisatawan && $wisatawan->tanggal_lahir ? \Carbon\Carbon::parse($wisatawan->tanggal_lahir)->translatedFormat('d F Y') : 'Belum diisi' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Usia</p>
                        <p class="text-sm font-semibold text-gray-800 border-b border-gray-100 pb-2">
                            {{ $wisatawan && $wisatawan->tanggal_lahir ? \Carbon\Carbon::parse($wisatawan->tanggal_lahir)->age . ' Tahun' : 'Belum diisi' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Kota Asal</p>
                        <p class="text-sm font-semibold text-gray-800 border-b border-gray-100 pb-2">
                            {{ $wisatawan->kota_asal ?? 'Belum diisi' }}
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Alamat Lengkap</p>
                        <p class="text-sm font-semibold text-gray-800 border-b border-gray-100 pb-2 leading-relaxed">
                            {{ $wisatawan->alamat ?? 'Belum melengkapi alamat tinggal.' }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- Bio Card --}}
            <div class="bg-white border border-gray-200 rounded-xl p-6">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                    <i class="fas fa-info-circle text-[#076F82]"></i> Tentang Saya
                </h3>
                <p class="text-sm text-gray-500 font-medium leading-relaxed italic">
                    {{ $user->bio ?? 'Belum ada bio singkat. Ceritakan sedikit tentang petualangan Anda!' }}
                </p>
            </div>

        </div>
    </div>
</div>
@endsection