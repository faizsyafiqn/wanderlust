@extends('layouts.wisatawan')

@section('title', 'Edit Profil')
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
    <div class="mb-8 border-b border-gray-200 pb-5 flex items-center gap-3">
        <a href="{{ route('profil') }}" class="text-gray-400 hover:text-gray-600 transition">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Edit Profil</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Perbarui informasi akun dan keamanan Wanderlust Anda.</p>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl p-3 mb-6 text-xs font-medium flex items-center gap-2">
            <i class="fas fa-check-circle flex-shrink-0 text-sm"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error') || $errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 rounded-xl p-3 mb-6 text-xs font-medium flex items-center gap-2">
            <i class="fas fa-exclamation-circle flex-shrink-0"></i>
            <span>{{ session('error') ?? $errors->first() }}</span>
        </div>
    @endif

    {{-- Main Form --}}
    <form action="{{ route('update.profil') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            {{-- LEFT: Photo & Action Buttons --}}
            <div class="lg:col-span-4 space-y-6">

                {{-- Photo Upload Card --}}
                <div class="bg-white border border-gray-200 rounded-xl p-6 text-center">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">Foto Profil</p>

                    <div class="relative inline-block">
                        <div class="w-28 h-28 rounded-full overflow-hidden mx-auto border-2 border-gray-200 bg-gray-50">
                            @if($user->foto_profil)
                                <img id="previewFoto" src="{{ asset('storage/' . $user->foto_profil) }}" alt="Avatar" class="w-full h-full object-cover">
                            @else
                                <img id="previewFoto" src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&size=200&background=076F82&color=fff" alt="Avatar" class="w-full h-full object-cover">
                            @endif
                        </div>

                        {{-- Camera trigger --}}
                        <label for="inputFoto"
                               class="absolute -bottom-1 -right-1 bg-[#076F82] text-white w-9 h-9 rounded-full flex items-center justify-center shadow cursor-pointer hover:bg-[#05515e] transition border-2 border-white">
                            <i class="fas fa-camera text-xs"></i>
                            <input type="file" id="inputFoto" name="foto" class="hidden" accept="image/*">
                        </label>
                    </div>

                    <p class="text-[10px] text-gray-400 font-medium mt-4">Klik ikon kamera untuk mengganti foto.</p>

                    @if($user->foto_profil)
                        <button type="submit" name="aksi" value="hapus_foto"
                                onclick="return confirm('Hapus foto profil?')"
                                class="mt-3 inline-flex items-center gap-1 text-red-500 hover:text-red-700 text-xs font-bold transition">
                            <i class="fas fa-trash-alt text-xs"></i> Hapus Foto
                        </button>
                    @endif
                </div>

                {{-- Action Buttons Card --}}
                <div class="bg-white border border-gray-200 rounded-xl p-5 space-y-3">
                    <button type="submit" name="aksi" value="simpan"
                            class="w-full bg-[#076F82] hover:bg-[#05515e] text-white text-xs font-bold py-3 rounded-lg flex items-center justify-center gap-2 transition">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('profil') }}"
                       class="w-full block text-center bg-gray-50 hover:bg-gray-100 text-gray-600 border border-gray-200 text-xs font-bold py-3 rounded-lg transition">
                        Batal
                    </a>
                    <hr class="border-gray-100 my-1">
                    <a href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form-edit').submit();"
                       class="w-full block text-center bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 text-xs font-bold py-3 rounded-lg transition flex items-center justify-center gap-2">
                        <i class="fas fa-sign-out-alt"></i> Keluar dari Akun
                    </a>
                    <form id="logout-form-edit" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                </div>

            </div>

            {{-- RIGHT: Form Fields --}}
            <div class="lg:col-span-8 space-y-6">

                {{-- Data Personal --}}
                <div class="bg-white border border-gray-200 rounded-xl p-6">
                    <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-5 flex items-center gap-2">
                        <i class="fas fa-user-edit text-[#076F82]"></i> Data Personal
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div class="space-y-1">
                            <label class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm font-semibold text-gray-800 focus:outline-none focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] transition">
                        </div>

                        <div class="space-y-1">
                            <label class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Nomor Telepon</label>
                            <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon', $wisatawan->nomor_telepon) }}"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm font-semibold text-gray-800 focus:outline-none focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] transition">
                            @error('nomor_telepon')
                                <p class="text-rose-500 text-sm mt-1.5 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-1">
                            <label class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $wisatawan->tanggal_lahir) }}"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm font-semibold text-gray-800 focus:outline-none focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] transition">
                        </div>

                        <div class="space-y-1">
                            <label class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Jenis Kelamin</label>
                            <select name="jenis_kelamin"
                                    class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm font-semibold text-gray-800 focus:outline-none focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] transition appearance-none">
                                <option value="L" {{ ($wisatawan->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ ($wisatawan->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <div class="space-y-1">
                            <label class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Kota Asal</label>
                            <input type="text" name="kota_asal" value="{{ old('kota_asal', $wisatawan->kota_asal) }}"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm font-semibold text-gray-800 focus:outline-none focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] transition">
                        </div>

                        <div class="md:col-span-2 space-y-1">
                            <label class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Alamat Lengkap</label>
                            <textarea name="alamat" rows="3"
                                      class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm font-semibold text-gray-800 focus:outline-none focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] transition">{{ old('alamat', $wisatawan->alamat) }}</textarea>
                        </div>

                        <div class="md:col-span-2 space-y-1">
                            <label class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Tentang Saya</label>
                            <textarea name="bio" rows="4" placeholder="Ceritakan sedikit tentang diri Anda..."
                                      class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm font-semibold text-gray-800 focus:outline-none focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] transition">{{ old('bio', $user->bio) }}</textarea>
                        </div>

                    </div>
                </div>

                {{-- Keamanan / Password --}}
                <div class="bg-white border border-gray-200 rounded-xl p-6">
                    <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-5 flex items-center gap-2">
                        <i class="fas fa-lock text-[#076F82]"></i> Keamanan Akun
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div class="space-y-1">
                            <label class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Password Baru</label>
                            <input type="password" name="password" placeholder="Kosongkan jika tidak ingin ganti"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm font-semibold text-gray-800 focus:outline-none focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] transition placeholder-gray-400">
                        </div>

                        <div class="space-y-1">
                            <label class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" placeholder="Ulangi password baru"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm font-semibold text-gray-800 focus:outline-none focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] transition placeholder-gray-400">
                        </div>

                    </div>
                    <p class="text-[10px] text-gray-400 font-medium mt-3">
                        <i class="fas fa-info-circle mr-1"></i>
                        Biarkan kosong jika tidak ingin mengubah password Anda.
                    </p>
                </div>

            </div>
        </div>
    </form>

    {{-- Danger Zone --}}
    <div class="mt-8 bg-red-50 border border-red-200 rounded-xl p-6">
        <h3 class="text-sm font-extrabold text-red-800 mb-1 flex items-center gap-2">
            <i class="fas fa-exclamation-triangle"></i> Zona Berbahaya
        </h3>
        <p class="text-xs text-red-600 font-medium mb-4">Tindakan ini tidak dapat dibatalkan dan akan menghapus semua data profil Anda secara permanen.</p>
        <form action="{{ route('hapus.akun') }}" method="POST"
              onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun secara permanen?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white text-xs font-bold px-5 py-2.5 rounded-lg transition">
                <i class="fas fa-user-times"></i> Hapus Akun Saya
            </button>
        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.getElementById('inputFoto').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('previewFoto');
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) { preview.src = event.target.result; };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush