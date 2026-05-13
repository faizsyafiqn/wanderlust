<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - Wanderlust</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { 
                        brand: { 
                            DEFAULT: '#076F82', 
                            light: '#0a8ca3', 
                            dark: '#05515e' 
                        } 
                    },
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .profile-cover { 
            background: linear-gradient(135deg, #076F82 0%, #0a8ca3 100%); 
            height: 220px; 
            border-radius: 0 0 4rem 4rem; 
        }
    </style>
</head>
<body class="bg-[#F8FAFB] no-scrollbar">

    <nav class="bg-brand shadow-lg sticky top-0 z-50 text-white">
        <div class="max-w-7xl mx-auto px-4 h-20 flex justify-between items-center">
            <div class="flex items-center gap-3 cursor-pointer" onclick="window.location.href='{{ route('home') }}'">
                <img src="{{ asset('/images/Logos/Wanderlust Logo Circle.png') }}" class="h-12 w-12 border-2 border-white rounded-full bg-white shadow-md">
                <span class="text-2xl font-black tracking-tight">Wanderlust</span>
            </div>
            
            <div class="w-11 h-11 rounded-full border-2 border-white overflow-hidden shadow-md bg-gray-100">
                @if(Auth::user()->foto_profil)
                    <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" alt="Profile" class="w-full h-full object-cover">
                @else
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=076F82&color=fff" alt="Profile" class="w-full h-full object-cover">
                @endif
            </div>
        </div>
    </nav>

    <main class="relative pb-24">
        <div class="profile-cover"></div>
        <div class="max-w-6xl mx-auto px-4 -mt-32 relative z-10">
            
            <form action="{{ route('update.profil') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="bg-white rounded-[3rem] shadow-2xl p-10 mb-10 flex flex-col md:flex-row items-center gap-10 border border-white">
                    <div class="relative group">
                        <div class="w-44 h-44 rounded-[2.5rem] border-[6px] border-white shadow-2xl overflow-hidden bg-gray-100">
                            @if($user->foto_profil)
                                <img id="previewFoto" src="{{ asset('storage/' . $user->foto_profil) }}" alt="Avatar" class="w-full h-full object-cover">
                            @else
                                <img id="previewFoto" src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&size=200&background=076F82&color=fff" alt="Avatar" class="w-full h-full object-cover">
                            @endif
                        </div>
                        
                        <label for="inputFoto" class="absolute -bottom-2 -right-2 bg-brand text-white w-12 h-12 rounded-2xl flex items-center justify-center shadow-xl cursor-pointer hover:scale-110 transition-all border-4 border-white z-30">
                            <i class="fas fa-camera"></i>
                            <input type="file" id="inputFoto" name="foto" class="hidden" accept="image/*">
                        </label>

                        @if($user->foto_profil)
                        <button type="submit" name="aksi" value="hapus_foto" class="absolute -top-2 -right-2 bg-red-500 text-white w-10 h-10 rounded-xl flex items-center justify-center shadow-lg border-4 border-white z-30" onclick="return confirm('Hapus foto profil?')">
                            <i class="fas fa-trash-alt text-xs"></i>
                        </button>
                        @endif
                    </div>
                    <div class="text-center md:text-left">
                        <h2 class="text-3xl font-black text-gray-900 tracking-tight mb-2">Perbarui Profil</h2>
                        <p class="text-gray-500 text-sm">Klik ikon kamera untuk mengganti foto profil Anda.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                    <div class="lg:col-span-8 bg-white rounded-[3rem] shadow-xl border border-gray-50 p-10 grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="md:col-span-2 font-black text-brand uppercase tracking-widest text-xs border-b pb-2">
                            <i class="fas fa-user-edit mr-2"></i> Data Personal
                        </div>
                        
                        <div class="space-y-1">
                            <label class="text-[10px] text-gray-400 font-black uppercase tracking-widest px-1">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full bg-gray-50 border border-gray-100 rounded-2xl px-5 py-4 focus:bg-white focus:ring-2 focus:ring-brand outline-none font-bold text-gray-800 transition">
                        </div>

                        <div class="space-y-1">
                            <label class="text-[10px] text-gray-400 font-black uppercase tracking-widest px-1">Nomor Telepon</label>
                            <input type="text" name="no_telepon" value="{{ old('no_telepon', $wisatawan->no_telepon) }}" class="w-full bg-gray-50 border border-gray-100 rounded-2xl px-5 py-4 focus:bg-white focus:ring-2 focus:ring-brand outline-none font-bold text-gray-800 transition">
                        </div>

                        <div class="space-y-1">
                            <label class="text-[10px] text-gray-400 font-black uppercase tracking-widest px-1">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $wisatawan->tanggal_lahir) }}" class="w-full bg-gray-50 border border-gray-100 rounded-2xl px-5 py-4 focus:bg-white focus:ring-2 focus:ring-brand outline-none font-bold text-gray-800 transition">
                        </div>

                        <div class="space-y-1">
                            <label class="text-[10px] text-gray-400 font-black uppercase tracking-widest px-1">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="w-full bg-gray-50 border border-gray-100 rounded-2xl px-5 py-4 focus:bg-white focus:ring-2 focus:ring-brand outline-none font-bold text-gray-800 transition appearance-none">
                                <option value="L" {{ $wisatawan->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ $wisatawan->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <div class="space-y-1">
                            <label class="text-[10px] text-gray-400 font-black uppercase tracking-widest px-1">Kota Asal</label>
                            <input type="text" name="kota_asal" value="{{ old('kota_asal', $wisatawan->kota_asal) }}" class="w-full bg-gray-50 border border-gray-100 rounded-2xl px-5 py-4 focus:bg-white focus:ring-2 focus:ring-brand outline-none font-bold text-gray-800 transition">
                        </div>

                        <div class="md:col-span-2 space-y-1">
                            <label class="text-[10px] text-gray-400 font-black uppercase tracking-widest px-1">Alamat Lengkap</label>
                            <textarea name="alamat" rows="3" class="w-full bg-gray-50 border border-gray-100 rounded-2xl px-5 py-4 focus:bg-white focus:ring-2 focus:ring-brand outline-none font-bold text-gray-800 transition">{{ old('alamat', $wisatawan->alamat) }}</textarea>
                        </div>
                    </div>

                    <div class="lg:col-span-4 space-y-10">
                        <div class="bg-brand rounded-[3rem] p-10 shadow-xl text-white">
                            <h3 class="font-black mb-6 uppercase tracking-widest text-xs"><i class="fas fa-lock mr-2"></i> Ganti Password</h3>
                            <div class="space-y-5">
                                <input type="password" name="password" placeholder="Password Baru" class="w-full bg-white/10 border border-white/20 rounded-2xl px-5 py-4 focus:bg-white focus:text-brand outline-none transition font-bold text-white placeholder-white/40">
                                <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" class="w-full bg-white/10 border border-white/20 rounded-2xl px-5 py-4 focus:bg-white focus:text-brand outline-none transition font-bold text-white placeholder-white/40">
                            </div>
                        </div>

                        <div class="bg-white rounded-[3rem] p-10 shadow-xl border border-gray-50 space-y-4">
                            <button type="submit" name="aksi" value="simpan" class="w-full bg-brand text-white py-5 rounded-2xl font-black shadow-xl hover:bg-brand-dark transition-all hover:-translate-y-1 active:translate-y-0">
                                <i class="fas fa-save mr-2"></i> SIMPAN PERUBAHAN
                            </button>
                            <a href="{{ route('profil') }}" class="w-full block text-center bg-gray-100 text-gray-500 py-5 rounded-2xl font-black text-sm hover:bg-gray-200 transition-all">
                                Batal
                            </a>
                        </div>
                    </div>
                </div>
            </form>

            <div class="mt-12 bg-red-50 rounded-[3rem] p-10 border border-red-100 text-center">
                <h3 class="text-red-800 font-black mb-2">Zona Berbahaya</h3>
                <p class="text-red-600/70 text-sm mb-6 italic">Tindakan ini tidak dapat dibatalkan dan akan menghapus semua data profil Anda.</p>
                <form action="{{ route('hapus.akun') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun secara permanen?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-8 py-4 rounded-2xl font-black text-sm hover:bg-red-700 transition shadow-lg shadow-red-100">
                        <i class="fas fa-user-times mr-2"></i> Hapus Akun Saya
                    </button>
                </form>
            </div>
        </div>
    </main>

    <footer class="bg-brand text-white pt-28 pb-12 text-center">
        <p class="text-white/40 text-[10px] font-black uppercase tracking-[0.5em]">&copy; 2026 Wanderlust Project.</p>
    </footer>

    <script>
        document.getElementById('inputFoto').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('previewFoto');
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    preview.src = event.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>