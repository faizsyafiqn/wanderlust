@extends('layouts.ptw')

@section('content')
<div class="page-header mb-10 text-center">
    <h1 class="text-3xl font-black text-gray-900 tracking-tight">Organization Profile</h1>
    <p class="text-gray-500 font-medium">Manage your business details and credentials</p>
</div>

<div class="max-w-4xl mx-auto space-y-8">
    <!-- User Personal Info Card -->
    <div class="premium-card">
        <div class="flex flex-col md:flex-row items-center gap-8">
            <div class="relative">
                <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-primary-light shadow-lg">
                    <img src="{{ \App\Support\MediaUrl::avatar($user->foto_profil, $user->name, 200) }}" class="w-full h-full object-cover">
                </div>
                <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-primary text-white rounded-full flex items-center justify-center shadow-md">
                    <i class="fas fa-user-check"></i>
                </div>
            </div>
            <div class="flex-grow text-center md:text-left">
                <h2 class="text-2xl font-black text-gray-900 mb-2">{{ $user->name }}</h2>
                <div class="flex flex-wrap justify-center md:justify-start gap-4">
                    <span class="flex items-center gap-2 text-gray-500 font-bold text-sm">
                        <i class="fas fa-envelope text-primary"></i> {{ $user->email }}
                    </span>
                    <span class="flex items-center gap-2 text-gray-500 font-bold text-sm">
                        <i class="fas fa-phone text-primary"></i> {{ $user->nomor_telepon ?? 'No Phone' }}
                    </span>
                </div>
            </div>
            <a href="{{ route('profil.ptw.edit') }}" class="btn-primary py-3 px-8 text-sm">
                Edit Profile
            </a>
        </div>
    </div>

    <!-- Organization Details Card -->
    <div class="premium-card">
        <div class="flex items-center gap-3 mb-8 pb-4 border-b border-gray-100">
            <i class="fas fa-building text-primary text-2xl"></i>
            <h2 class="text-xl font-bold text-gray-900">Organization Details</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-6">
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-1 block">Organization Name</label>
                    <p class="text-lg font-bold text-gray-800">{{ $ptw->nama_organisasi ?? 'Not Set' }}</p>
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-1 block">Job Position</label>
                    <p class="text-lg font-bold text-gray-800">{{ $ptw->jabatan ?? 'Not Set' }}</p>
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-1 block">Business Address</label>
                    <p class="text-gray-700 font-medium leading-relaxed">{{ $ptw->alamat_bisnis ?? 'Not Set' }}</p>
                </div>
            </div>

            <div class="space-y-6">
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-3 block">Organization Logo</label>
                    <div class="w-24 h-24 rounded-2xl overflow-hidden border border-gray-200 p-2 bg-gray-50 shadow-inner">
                        <img src="{{ \App\Support\MediaUrl::logo($ptw->foto_organisasi) ?? asset('images/Logos/Wanderlust Logo Circle.png') }}" class="w-full h-full object-contain">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 block">SIU Document</label>
                        @php
                            $siuUrl = \App\Support\MediaUrl::document($ptw->siu);
                        @endphp
                        @if($siuUrl)
                            <a href="{{ $siuUrl }}" target="_blank" class="flex items-center gap-2 p-3 bg-emerald-50 text-emerald-600 rounded-xl font-bold text-xs hover:bg-emerald-100 transition-colors">
                                <i class="fas fa-file-pdf"></i> View File
                            </a>
                        @else
                            <span class="text-gray-400 text-xs italic">No document</span>
                        @endif
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 block">NPWP Document</label>
                        @php
                            $npwpUrl = \App\Support\MediaUrl::document($ptw->npwp);
                        @endphp
                        @if($npwpUrl)
                            <a href="{{ $npwpUrl }}" target="_blank" class="flex items-center gap-2 p-3 bg-emerald-50 text-emerald-600 rounded-xl font-bold text-xs hover:bg-emerald-100 transition-colors">
                                <i class="fas fa-file-pdf"></i> View File
                            </a>
                        @else
                            <span class="text-gray-400 text-xs italic">No document</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Summary -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pb-10">
        <div class="premium-card text-center py-10">
            <div class="text-primary text-3xl font-black mb-1">{{ $ptw->tempatWisata()->count() }}</div>
            <div class="text-[10px] font-black uppercase tracking-widest text-gray-400">Total Attractions</div>
        </div>
        <div class="premium-card text-center py-10">
            <div class="text-primary text-3xl font-black mb-1">
                <span class="px-4 py-1.5 rounded-full text-xs font-black tracking-wide uppercase {{ $ptw->status_akun == 'verified' ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-600' }}">
                    {{ $ptw->status_akun ?? 'Pending' }}
                </span>
            </div>
            <div class="text-[10px] font-black uppercase tracking-widest text-gray-400">Account Status</div>
        </div>
    </div>
</div>

<style>
    .text-primary { color: var(--primary); }
</style>
@endsection
