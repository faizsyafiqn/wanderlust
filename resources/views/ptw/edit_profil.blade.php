@extends('layouts.ptw')

@section('content')
<div class="page-header flex items-center gap-4 mb-8">
    <a href="{{ route('profil.ptw') }}" class="icon-btn">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-3xl font-black text-gray-900 tracking-tight">Edit Profile</h1>
        <p class="text-gray-500 font-medium">Keep your account and organization info up to date</p>
    </div>
</div>

<form action="{{ route('profil.ptw.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="max-w-4xl mx-auto space-y-8">
        <!-- Account Information -->
        <div class="premium-card">
            <div class="flex items-center gap-3 mb-8 pb-4 border-b border-gray-100">
                <div class="w-10 h-10 bg-primary-light text-primary rounded-xl flex items-center justify-center font-bold">1</div>
                <h2 class="text-xl font-bold text-gray-900">Personal Information</h2>
            </div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="nama" value="{{ old('nama', $user->name) }}" class="form-input" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-input" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon', $user->nomor_telepon) }}" class="form-input">
                    @error('nomor_telepon')
                        <p class="text-rose-500 text-sm mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form-group">
                    <label>Profile Photo</label>
                    <input type="file" name="foto_profil" class="form-input">
                </div>
            </div>
        </div>

        <!-- Organization Information -->
        <div class="premium-card">
            <div class="flex items-center gap-3 mb-8 pb-4 border-b border-gray-100">
                <div class="w-10 h-10 bg-primary-light text-primary rounded-xl flex items-center justify-center font-bold">2</div>
                <h2 class="text-xl font-bold text-gray-900">Organization Information</h2>
            </div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label>Organization Name</label>
                    <input type="text" name="nama_organisasi" value="{{ old('nama_organisasi', $ptw->nama_organisasi) }}" class="form-input" required>
                </div>
                <div class="form-group">
                    <label>Job Position</label>
                    <input type="text" name="jabatan" value="{{ old('jabatan', $ptw->jabatan) }}" class="form-input">
                </div>
                <div class="form-group full">
                    <label>Business Address</label>
                    <textarea name="alamat_bisnis" rows="3" class="form-input">{{ old('alamat_bisnis', $ptw->alamat_bisnis) }}</textarea>
                </div>
                <div class="form-group">
                    <label>Organization Logo</label>
                    <input type="file" name="foto_organisasi" class="form-input">
                </div>
            </div>
        </div>

        <!-- Documents Upload -->
        <div class="premium-card">
            <div class="flex items-center gap-3 mb-8 pb-4 border-b border-gray-100">
                <div class="w-10 h-10 bg-primary-light text-primary rounded-xl flex items-center justify-center font-bold">3</div>
                <h2 class="text-xl font-bold text-gray-900">Legal Documents</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="p-6 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                    <label class="text-sm font-bold text-gray-700 mb-3 block">SIU (Surat Izin Usaha)</label>
                    <input type="file" name="siu" class="form-input bg-white mb-2">
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter">Accepted: PDF, JPG, PNG (Max 2MB)</p>
                </div>
                <div class="p-6 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                    <label class="text-sm font-bold text-gray-700 mb-3 block">NPWP Business</label>
                    <input type="file" name="npwp" class="form-input bg-white mb-2">
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter">Accepted: PDF, JPG, PNG (Max 2MB)</p>
                </div>
            </div>
        </div>

        <div class="flex justify-center pb-12">
            <button type="submit" class="btn-primary py-4 px-16 shadow-xl transform hover:-translate-y-1">
                Save All Changes
            </button>
        </div>
    </div>
</form>

<style>
    .bg-primary-light { background-color: var(--primary-light) !important; }
</style>
@endsection
