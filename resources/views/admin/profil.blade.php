@extends('layouts.admin')

@section('title', 'Wanderlust - Pengaturan Akun')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-black text-gray-800 tracking-tight">Manajemen Profil Administrator</h1>
    <p class="text-sm text-gray-500">Kelola data identitas resmi, kredensial masuk, serta pantau sesi login aktif Anda.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    
    <!-- A. Bagian Data Identitas Admin -->
    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <div class="mb-6 pb-4 border-b border-gray-150">
            <h3 class="text-base font-black text-gray-850">Data Identitas Admin</h3>
            <p class="text-xs text-gray-400">Sesuaikan informasi dasar kepegawaian administrator Anda.</p>
        </div>

        <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Upload Avatar Circle Placeholder -->
            <div class="flex items-center gap-6">
                <div class="relative w-24 h-24 rounded-full overflow-hidden border border-gray-200 bg-[#054454] flex items-center justify-center group flex-shrink-0">
                    @php
                        $adminAvatarUrl = \App\Support\MediaUrl::resolveAvatar($user->foto_profil);
                    @endphp
                    @if($adminAvatarUrl)
                        <img id="avatar-preview" src="{{ $adminAvatarUrl }}" alt="Avatar" class="w-full h-full object-cover">
                    @else
                        <div id="avatar-fallback" class="w-full h-full bg-[#054454] text-white flex items-center justify-center font-bold text-2xl">
                            @php
                                $words = explode(' ', $user->name ?? 'Admin');
                                $initials = '';
                                foreach ($words as $w) {
                                    $initials .= strtoupper(substr($w, 0, 1));
                                }
                                echo substr($initials, 0, 2);
                            @endphp
                        </div>
                    @endif
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">Foto Profil</label>
                    <input type="file" name="foto_profil" id="foto_profil" accept="image/*" class="text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border file:border-gray-200 file:text-xs file:font-semibold file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100 cursor-pointer">
                    <p class="text-[10px] text-gray-400 mt-1.5">Format: JPG, PNG, GIF. Maksimal 2MB.</p>
                    @error('foto_profil')
                        <span class="text-xs text-red-650 mt-1 font-semibold block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Full Name -->
            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Nama Lengkap</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] outline-none transition text-sm text-gray-700" placeholder="Masukkan nama lengkap">
                @error('name')
                    <span class="text-xs text-red-500 mt-1 font-semibold block">{{ $message }}</span>
                @enderror
            </div>

            <!-- NIP -->
            <div>
                <label for="nip" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">NIP (Nomor Induk Pegawai)</label>
                <input type="text" name="nip" id="nip" value="{{ old('nip', $admin->nip) }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] outline-none transition text-sm text-gray-700" placeholder="Masukkan NIP resmi">
                @error('nip')
                    <span class="text-xs text-red-500 mt-1 font-semibold block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Jabatan -->
            <div>
                <label for="jabatan" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Jabatan</label>
                <input type="text" name="jabatan" id="jabatan" value="{{ old('jabatan', $admin->jabatan) }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] outline-none transition text-sm text-gray-700" placeholder="Masukkan jabatan struktural">
                @error('jabatan')
                    <span class="text-xs text-red-500 mt-1 font-semibold block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Office Email -->
            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Email Resmi Kantor</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] outline-none transition text-sm text-gray-700" placeholder="nama@wanderlust.com">
                @error('email')
                    <span class="text-xs text-red-500 mt-1 font-semibold block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Submit button with solid brand teal -->
            <div class="pt-2">
                <button type="submit" class="bg-[#076F82] hover:bg-[#065A6A] text-white font-semibold py-2.5 px-6 rounded-xl transition-all text-xs uppercase tracking-wider">
                    <i class="fas fa-save mr-2"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- B. Bagian Pengaturan Kredensial & Keamanan -->
    <div class="flex flex-col gap-8">
        <div class="bg-white border border-gray-200 rounded-xl p-6 flex-grow">
            <div class="mb-6 pb-4 border-b border-gray-150">
                <h3 class="text-base font-black text-gray-850">Pengaturan Kredensial & Keamanan</h3>
                <p class="text-xs text-gray-400">Ubah sandi masuk akun administrator Anda demi menjaga keamanan portal.</p>
            </div>

            <form action="{{ route('admin.profil.password') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Old Password -->
                <div>
                    <label for="password_lama" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Password Lama</label>
                    <input type="password" name="password_lama" id="password_lama" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] outline-none transition text-sm text-gray-700" placeholder="••••••••">
                    @error('password_lama')
                        <span class="text-xs text-red-500 mt-1 font-semibold block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- New Password -->
                <div>
                    <label for="password_baru" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Password Baru</label>
                    <input type="password" name="password_baru" id="password_baru" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] outline-none transition text-sm text-gray-700" placeholder="Minimal 3 karakter">
                    @error('password_baru')
                        <span class="text-xs text-red-500 mt-1 font-semibold block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Confirm New Password -->
                <div>
                    <label for="password_baru_confirmation" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Konfirmasi Password Baru</label>
                    <input type="password" name="password_baru_confirmation" id="password_baru_confirmation" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#076F82] focus:ring-1 focus:ring-[#076F82] outline-none transition text-sm text-gray-700" placeholder="••••••••">
                </div>

                <!-- Perbarui Password Button -->
                <div class="pt-2">
                    <button type="submit" class="bg-[#076F82] hover:bg-[#065A6A] text-white font-semibold py-2.5 px-6 rounded-xl transition-all text-xs uppercase tracking-wider w-full text-center">
                        <i class="fas fa-key mr-2"></i> Perbarui Password
                    </button>
                </div>
            </form>

            <!-- Global Device Logout Protocol -->
            <form action="{{ route('admin.profil.logout-other-devices') }}" method="POST" class="mt-6 pt-6 border-t border-gray-150">
                @csrf
                <button type="submit" onclick="return confirm('Apakah Anda yakin ingin keluar dari semua sesi perangkat lain?')" class="w-full border border-rose-600 text-rose-600 hover:bg-rose-50 font-bold py-2.5 px-6 rounded-xl transition-colors text-center text-xs uppercase tracking-wider">
                    <i class="fas fa-shield-halved mr-2"></i> Log Out dari Semua Perangkat
                </button>
            </form>
        </div>
    </div>
</div>

<!-- C. Bagian Log Login Sesi -->
<div class="bg-white border border-gray-200 rounded-xl p-6 mt-8">
    <div class="mb-6">
        <h3 class="text-base font-black text-gray-850">Log Login Sesi</h3>
        <p class="text-xs text-gray-500">Pantau aktivitas login terkini dan pastikan tidak ada akses mencurigakan dari perangkat luar.</p>
    </div>
    
    <div class="overflow-x-auto border border-gray-150 rounded-xl">
        <table class="w-full text-left text-sm border-collapse">
            <thead>
                <tr class="bg-gray-50/75 border-b border-gray-200 text-gray-400 text-xs font-black uppercase tracking-wider">
                    <th class="py-3.5 px-4 font-black">Perangkat / Browser</th>
                    <th class="py-3.5 px-4 font-black">Lokasi Akses</th>
                    <th class="py-3.5 px-4 font-black">Alamat IP</th>
                    <th class="py-3.5 px-4 font-black">Waktu Login</th>
                    <th class="py-3.5 px-4 font-black">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-150 text-gray-700">
                @forelse($mappedSessions as $session)
                    <tr class="hover:bg-gray-50/50 transition-colors">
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
                        <td class="py-3.5 px-4 text-gray-500">{{ $session->location }}</td>
                        <td class="py-3.5 px-4 font-mono text-xs text-gray-400">{{ $session->ip_address }}</td>
                        <td class="py-3.5 px-4 text-gray-500">{{ $session->login_time }}</td>
                        <td class="py-3.5 px-4">
                            @if($session->is_current)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[10px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 rounded-full border border-emerald-100">
                                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 text-[10px] font-black uppercase tracking-wider bg-gray-50 text-gray-450 rounded-full border border-gray-150">
                                    Terautentikasi
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-sm text-gray-400 font-semibold">
                            Tidak ada data sesi login yang terekam.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    document.getElementById('foto_profil').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                let img = document.getElementById('avatar-preview');
                const container = document.getElementById('avatar-fallback') ? document.getElementById('avatar-fallback').parentNode : null;
                
                if (!img && container) {
                    container.innerHTML = '';
                    img = document.createElement('img');
                    img.id = 'avatar-preview';
                    img.className = 'w-full h-full object-cover';
                    container.appendChild(img);
                }
                if (img) {
                    img.src = event.target.result;
                }
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
