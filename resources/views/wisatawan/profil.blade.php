<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Wanderlust</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            DEFAULT: '#076F82',
                            light: '#0a8ca3',
                            dark: '#05515e',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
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
            height: 320px;
            border-radius: 0 0 4rem 4rem;
        }
    </style>
</head>
<body class="bg-[#F8FAFB] text-gray-800 no-scrollbar">

    <nav class="bg-brand shadow-lg sticky top-0 z-50 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-3 cursor-pointer" onclick="window.location.href='{{ route('home') }}'">
                    <img src="{{ asset('/images/Logos/Wanderlust Logo Circle.png') }}" class="h-12 w-12 border-2 border-white rounded-full bg-white shadow-md" alt="Logo">
                    <span class="text-2xl font-black tracking-tight">Wanderlust</span>
                </div>

                <div class="flex items-center gap-8 font-bold text-sm">
                    @auth
                        <div x-data="{ open: false }" @click.away="open = false" class="relative">
                            <button @click="open = !open" class="flex items-center gap-3 focus:outline-none group">
                                <div class="w-11 h-11 rounded-full border-2 border-white overflow-hidden bg-gray-100 shadow-md transition group-hover:scale-105">
                                    {{-- LOGIKA FOTO NAVBAR --}}
                                    @if(Auth::user()->foto_profil)
                                        <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" alt="Profile" class="w-full h-full object-cover">
                                    @else
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=076F82&color=fff" alt="Profile" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <i class="fas fa-chevron-down text-[10px] transition-transform duration-300" :class="open ? 'rotate-180' : ''"></i>
                            </button>
                            <div x-show="open" class="absolute right-0 mt-4 w-72 bg-white rounded-3xl shadow-2xl py-3 z-50 text-gray-800 border border-gray-100 overflow-hidden" x-cloak>
                                <div class="px-6 py-4 bg-gray-50/50 border-b border-gray-100 mb-2">
                                    <p class="text-[10px] text-brand font-black uppercase tracking-widest mb-1">Wisatawan</p>
                                    <p class="font-extrabold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                                </div>
                                <div class="px-2 text-left">
                                    <a href="{{ route('home') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-brand/5 hover:text-brand transition font-bold text-sm"><i class="fas fa-th-large w-5"></i> Beranda</a>
                                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center gap-4 px-4 py-3 rounded-2xl text-red-500 hover:bg-red-50 transition font-black text-sm"><i class="fas fa-sign-out-alt w-5"></i> Keluar</a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                                </div>
                            </div>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="relative">
        <div class="profile-cover"></div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-48 pb-24 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                
                <div class="lg:col-span-4 space-y-8">
                    <div class="bg-white rounded-[3.5rem] shadow-2xl p-10 text-center border border-white relative overflow-hidden group">
                        <div class="absolute top-0 left-0 w-full h-2 bg-brand"></div>
                        
                        <div class="relative inline-block mb-8">
                            <div class="w-44 h-44 rounded-[2.5rem] border-[6px] border-white shadow-2xl overflow-hidden mx-auto bg-gray-50">
                                @if($user->foto_profil)
                                    <img src="{{ asset('storage/' . $user->foto_profil) }}" alt="Avatar" class="w-full h-full object-cover">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&size=200&background=076F82&color=fff" alt="Avatar" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="absolute -bottom-2 -right-2 bg-brand text-white w-12 h-12 rounded-2xl flex items-center justify-center shadow-xl border-4 border-white">
                                <i class="fas fa-award"></i>
                            </div>
                        </div>

                        <h1 class="text-3xl font-black text-gray-900 mb-2 tracking-tight">{{ $user->name }}</h1>
                        <p class="text-brand font-bold tracking-widest text-xs uppercase mb-8 leading-relaxed">{{ $user->peran }} Wanderlust</p>
                        
                        <div class="grid grid-cols-2 gap-4 mb-10 pt-8 border-t border-gray-50">
                            <div class="bg-gray-50/50 rounded-3xl py-4 transition-colors hover:bg-brand/5">
                                <p class="text-[10px] text-gray-400 font-black uppercase tracking-widest mb-1">Poin</p>
                                <p class="text-xl font-black text-brand">1,250</p>
                            </div>
                            <div class="bg-gray-50/50 rounded-3xl py-4 transition-colors hover:bg-brand/5">
                                <p class="text-[10px] text-gray-400 font-black uppercase tracking-widest mb-1">Level</p>
                                <p class="text-xl font-black text-brand">Gold</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <a href="{{ route('edit-profil') }}" class="flex items-center justify-center gap-3 w-full bg-brand text-white py-5 rounded-[2rem] font-black text-sm shadow-xl shadow-brand/20 hover:bg-brand-dark transition-all hover:-translate-y-1 active:translate-y-0">
                                <i class="fas fa-user-edit text-xs"></i> Edit Profil
                            </a>
                            <a href="{{ route('bookmark.index') }}" class="flex items-center justify-center gap-3 w-full bg-gray-50 text-gray-600 py-5 rounded-[2rem] font-black text-sm hover:bg-gray-100 transition-all">
                                <i class="fas fa-bookmark text-xs"></i> Disimpan
                            </a>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-8 space-y-10">
                    
                    <div class="bg-white rounded-[4rem] shadow-xl p-12 border border-gray-50 relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-8 opacity-5">
                            <i class="fas fa-quote-right text-8xl text-brand"></i>
                        </div>
                        <h3 class="text-2xl font-black text-gray-900 mb-8 flex items-center gap-4">
                            <span class="w-10 h-10 bg-brand/10 rounded-xl flex items-center justify-center text-brand text-sm">
                                <i class="fas fa-info-circle"></i>
                            </span>
                            Tentang Saya
                        </h3>
                        <p class="text-gray-500 leading-relaxed font-medium text-lg italic">
                            {{ $user->bio ?? 'Belum ada bio singkat. Ceritakan sedikit tentang petualangan Anda!' }}
                        </p>
                    </div>

                    <div class="bg-white rounded-[4rem] shadow-xl p-12 border border-gray-50">
                        <h3 class="text-2xl font-black text-gray-900 mb-10 flex items-center gap-4">
                            <span class="w-10 h-10 bg-brand/10 rounded-xl flex items-center justify-center text-brand text-sm">
                                <i class="fas fa-id-card"></i>
                            </span>
                            Informasi Pribadi
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-y-10 gap-x-16">
                            <div class="group">
                                <p class="text-[10px] text-gray-400 font-black uppercase tracking-[0.2em] mb-2 group-hover:text-brand transition-colors">Jenis Kelamin</p>
                                <p class="font-extrabold text-gray-800 text-lg border-b border-gray-100 pb-2">
                                    @php $jk = strtoupper($wisatawan->jenis_kelamin ?? ''); @endphp
                                    @if($jk == 'L') Laki-laki @elseif($jk == 'P') Perempuan @else <span class="text-gray-300">Belum diisi</span> @endif
                                </p>
                            </div>

                            <div class="group">
                                <p class="text-[10px] text-gray-400 font-black uppercase tracking-[0.2em] mb-2 group-hover:text-brand transition-colors">Tanggal Lahir</p>
                                <p class="font-extrabold text-gray-800 text-lg border-b border-gray-100 pb-2">
                                    {{ $wisatawan && $wisatawan->tanggal_lahir ? \Carbon\Carbon::parse($wisatawan->tanggal_lahir)->translatedFormat('d F Y') : 'Belum diisi' }}
                                </p>
                            </div>

                            <div class="group">
                                <p class="text-[10px] text-gray-400 font-black uppercase tracking-[0.2em] mb-2 group-hover:text-brand transition-colors">Usia Saat Ini</p>
                                <p class="font-extrabold text-gray-800 text-lg border-b border-gray-100 pb-2">
                                    {{ $usia ? $usia . ' Tahun' : 'Belum diisi' }}
                                </p>
                            </div>

                            <div class="group">
                                <p class="text-[10px] text-gray-400 font-black uppercase tracking-[0.2em] mb-2 group-hover:text-brand transition-colors">Kota Asal</p>
                                <p class="font-extrabold text-gray-800 text-lg border-b border-gray-100 pb-2">
                                    {{ $wisatawan->kota_asal ?? 'Belum diisi' }}
                                </p>
                            </div>

                            <div class="md:col-span-2 group">
                                <p class="text-[10px] text-gray-400 font-black uppercase tracking-[0.2em] mb-2 group-hover:text-brand transition-colors">Alamat Lengkap</p>
                                <p class="font-extrabold text-gray-800 text-lg border-b border-gray-100 pb-2 leading-relaxed">
                                    {{ $wisatawan->alamat ?? 'Belum melengkapi alamat tinggal.' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-brand text-white pt-28 pb-12">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-16">
            <div class="md:col-span-2">
                <div class="flex items-center gap-4 mb-10">
                    <img src="{{ asset('/images/Logos/Wanderlust Logo Circle.png') }}" class="h-14 w-14 border-2 border-white rounded-full bg-white shadow-xl" alt="Logo">
                    <span class="text-4xl font-black tracking-tighter">Wanderlust</span>
                </div>
                <p class="text-white/60 leading-relaxed font-bold max-w-md">Menjelajahi keindahan Indonesia dengan pengalaman yang tak terlupakan melalui layanan perjalanan terbaik kami.</p>
            </div>
            
            <div>
                <h4 class="font-black text-2xl mb-10 relative inline-block">Menu Cepat<span class="absolute -bottom-3 left-0 w-12 h-1.5 bg-white rounded-full"></span></h4>
                <ul class="text-white/70 space-y-5 text-sm font-bold tracking-wide">
                    <li><a href="#" class="hover:text-white transition-colors">Panduan Budaya</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Destinasi Populer</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Tips Perjalanan</a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-black text-2xl mb-10 relative inline-block">Bantuan<span class="absolute -bottom-3 left-0 w-12 h-1.5 bg-white rounded-full"></span></h4>
                <ul class="text-white/70 space-y-5 text-sm font-bold tracking-wide">
                    <li><a href="#" class="hover:text-white transition-colors">Pusat Bantuan</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Kebijakan Privasi</a></li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 mt-32 pt-12 border-t border-white/10 text-center">
            <p class="text-white/40 text-[10px] font-black uppercase tracking-[0.5em]">&copy; 2026 Wanderlust Project.</p>
        </div>
    </footer>

</body>
</html>