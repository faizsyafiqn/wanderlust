<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wanderlust - Wanderings For Wonders</title>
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
        .hero-gradient { background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1505993597083-3bd19fb75e57?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80'); background-size: cover; background-position: center; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <nav class="bg-brand shadow-lg sticky top-0 z-50 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-3 cursor-pointer" onclick="window.location.href='{{ route('home') }}'">
                    <img src="{{ asset('/images/Logos/Wanderlust Logo Circle.png') }}" class="h-12 w-12 border-2 border-white rounded-full bg-white shadow-md" alt="Logo">
                    <span class="text-2xl font-black tracking-tight text-white">Wanderlust</span>
                </div>
                
                <div class="hidden md:flex flex-1 max-w-md mx-8">
                    <form action="{{ route('pencarian') }}" class="w-full relative group">
                        <input type="text" name="kataKunci" placeholder="Cari destinasi wisata..." 
                               class="w-full pl-11 pr-4 py-2.5 bg-white border-none rounded-full text-gray-800 focus:ring-4 focus:ring-white/20 outline-none transition-all shadow-inner placeholder-gray-400 text-sm font-medium">
                        <i class="fas fa-search absolute left-4 top-3.5 text-brand transition-colors"></i>
                    </form>
                </div>

                <div class="flex items-center gap-8 font-bold text-sm">
                    <a href="{{ Auth::check() ? route('transaksi.riwayat') : route('login') }}" class="hover:text-white/80 transition hidden lg:block tracking-wide">Pesan Tiket</a>
                    <a href="{{ Auth::check() ? route('bookmark.index') : route('login') }}" class="hover:text-white/80 transition hidden lg:block tracking-wide">Favorit</a>
                    
                    @auth
                        <div x-data="{ open: false }" @click.away="open = false" class="relative">
                            <button @click="open = !open" class="flex items-center gap-3 focus:outline-none group">
                                <div class="w-11 h-11 rounded-full border-2 border-white overflow-hidden bg-gray-100 shadow-md transition group-hover:scale-105">
                                    {{-- PERBAIKAN: Logika Foto Profil Asli / Cadangan UI-Avatars --}}
                                    @if(Auth::user()->foto_profil)
                                        <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" alt="Profile" class="w-full h-full object-cover">
                                    @else
                                        <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=076F82&color=fff" alt="Profile" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <i class="fas fa-chevron-down text-[10px] transition-transform duration-300" :class="open ? 'rotate-180' : ''"></i>
                            </button>

                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95 transform"
                                 x-transition:enter-end="opacity-100 scale-100 transform"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="opacity-100 scale-100 transform"
                                 x-transition:leave-end="opacity-0 scale-95 transform"
                                 class="absolute right-0 mt-4 w-72 bg-white rounded-3xl shadow-2xl py-3 z-50 text-gray-800 border border-gray-100 overflow-hidden">
                                
                                <div class="px-6 py-4 bg-gray-50/50 border-b border-gray-100 mb-2">
                                    <p class="text-[10px] text-brand font-black uppercase tracking-widest mb-1">Akun Wisatawan</p>
                                    <p class="font-extrabold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                                </div>

                                <div class="px-2">
                                    <a href="{{ route('home') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-brand/5 hover:text-brand transition font-bold text-sm">
                                        <i class="fas fa-th-large w-5 text-gray-400"></i> Dashboard Utama
                                    </a>
                                    <a href="{{ route('profil') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-brand/5 hover:text-brand transition font-bold text-sm">
                                        <i class="fas fa-user-cog w-5 text-gray-400"></i> Pengaturan Akun
                                    </a>
                                    <a href="{{ route('transaksi.riwayat') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-brand/5 hover:text-brand transition font-bold text-sm">
                                        <i class="fas fa-receipt w-5 text-gray-400"></i> Transaksi Saya
                                    </a>
                                    <a href="{{ route('bookmark.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-brand/5 hover:text-brand transition font-bold text-sm">
                                        <i class="fas fa-heart w-5 text-gray-400"></i> Favorit Saya
                                    </a>
                                    <a href="{{ route('penilaian.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-brand/5 hover:text-brand transition font-bold text-sm">
                                        <i class="fas fa-star w-5 text-gray-400"></i> Ulasan Saya
                                    </a>
                                </div>
                                
                                <div class="mt-2 px-2 pt-2 border-t border-gray-100">
                                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
                                       class="flex items-center gap-4 px-4 py-3 rounded-2xl text-red-500 hover:bg-red-50 transition font-black text-sm">
                                        <i class="fas fa-sign-out-alt w-5"></i> Keluar
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="bg-white text-brand px-7 py-2.5 rounded-full hover:bg-gray-50 transition shadow-lg font-extrabold active:scale-95">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="hero-gradient h-[500px] flex items-center justify-center text-center text-white">
        <div class="max-w-4xl px-4">
            <h1 class="text-5xl md:text-6xl font-black mb-6 drop-shadow-2xl leading-tight">Eksplorasi Keindahan Indonesia</h1>
            <p class="text-lg md:text-2xl opacity-90 mb-10 drop-shadow-lg font-medium">Temukan pengalaman tak terlupakan di setiap sudut nusantara bersama Wanderlust.</p>
            <div class="flex flex-wrap justify-center gap-5">
                <button class="bg-white text-brand px-10 py-4 rounded-2xl font-black hover:bg-gray-100 transition shadow-2xl hover:-translate-y-1 active:translate-y-0">Mulai Jelajah</button>
                <button class="bg-brand text-white border-2 border-white/20 px-10 py-4 rounded-2xl font-black hover:bg-brand-dark transition shadow-2xl hover:-translate-y-1 active:translate-y-0">Promo Hari Ini</button>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-16">
        
        <div class="flex items-center gap-4 overflow-x-auto pb-8 no-scrollbar">
            @foreach(['Semua', 'Alam', 'Budaya', 'Edukasi', 'Kuliner', 'Buatan'] as $cat)
                <button class="px-8 py-3 rounded-2xl border-2 border-gray-100 bg-white hover:border-brand hover:text-brand transition whitespace-nowrap font-extrabold shadow-sm active:scale-95 {{ $cat == 'Semua' ? 'border-brand text-brand ring-2 ring-brand/10' : 'text-gray-500' }}">
                    {{ $cat }}
                </button>
            @endforeach
        </div>

        <div class="mt-12">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-4xl font-black text-gray-900 tracking-tight">🔥 Destinasi Populer</h2>
                    <div class="w-24 h-2 bg-brand mt-3 rounded-full"></div>
                </div>
                <a href="#" class="text-brand font-black hover:text-brand-dark transition flex items-center gap-2 group">
                    Lihat Semua <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
                @foreach($populer as $item)
                <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-md hover:shadow-2xl transition-all duration-500 group cursor-pointer border border-gray-50 flex flex-col hover:-translate-y-2">
                    <div class="relative h-64 overflow-hidden">
                        <img src="{{ asset('images/Images/' . $item->foto_utama) }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-1000 ease-in-out" 
                             alt="{{ $item->nama_tempat }}"
                             onerror="this.onerror=null;this.src='https://placehold.co/600x400?text=Gambar+Tidak+Ditemukan';">
                        
                        <div class="absolute top-6 left-6">
                            <span class="bg-white/95 backdrop-blur-md px-5 py-2 rounded-2xl text-[11px] font-black uppercase tracking-widest text-brand shadow-xl">
                                {{ $item->kategori }}
                            </span>
                        </div>
                        <button class="absolute top-6 right-6 w-12 h-12 bg-white/90 backdrop-blur-md rounded-2xl flex items-center justify-center text-gray-300 hover:text-red-500 hover:scale-110 transition shadow-xl">
                            <i class="fa-solid fa-heart"></i>
                        </button>
                    </div>
                    
                    <div class="p-8 flex-1 flex flex-col">
                        <div class="flex items-center gap-2 text-orange-400 text-sm mb-3 font-black">
                            <i class="fas fa-star"></i> {{ number_format($item->rating_rata_rata, 1) }}
                            <span class="text-gray-300 font-bold ml-1 text-xs">/ 5.0</span>
                        </div>
                        <h3 class="font-extrabold text-2xl text-gray-900 mb-3 group-hover:text-brand transition leading-tight">{{ $item->nama_tempat }}</h3>
                        <p class="text-gray-400 text-sm flex items-center gap-2 mb-8 font-medium tracking-wide">
                            <i class="fas fa-location-dot text-brand/40"></i> {{ $item->lokasi_kota }}
                        </p>
                        
                        <div class="mt-auto pt-6 border-t border-gray-50 flex justify-between items-center">
                            <div>
                                <p class="text-[10px] uppercase tracking-[0.2em] text-gray-400 font-black mb-1">Mulai dari</p>
                                <p class="text-brand font-black text-2xl">Rp {{ number_format($item->harga_tiket_mulai, 0, ',', '.') }}</p>
                            </div>
                            <a href="{{ url('/detail/'.$item->id) }}" class="bg-brand w-14 h-14 rounded-2xl flex items-center justify-center text-white hover:bg-brand-dark shadow-xl shadow-brand/20 transition hover:rotate-[-5deg]">
                                <i class="fas fa-chevron-right text-lg"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="mt-32 mb-20">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-4xl font-black text-gray-900 tracking-tight">✨ Rekomendasi Untukmu</h2>
                    <div class="w-24 h-2 bg-brand mt-3 rounded-full"></div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
                @foreach($rekomendasi as $item)
                <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-md hover:shadow-2xl transition-all duration-500 group cursor-pointer border border-gray-50 flex flex-col hover:-translate-y-2">
                    <div class="relative h-64 overflow-hidden">
                        <img src="{{ asset('images/Images/' . $item->foto_utama) }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-1000 ease-in-out" 
                             alt="{{ $item->nama_tempat }}"
                             onerror="this.onerror=null;this.src='https://placehold.co/600x400?text=Gambar+Tidak+Ditemukan';">
                        
                        <div class="absolute top-6 left-6">
                            <span class="bg-white/95 backdrop-blur-md px-5 py-2 rounded-2xl text-[11px] font-black uppercase tracking-widest text-brand shadow-xl">
                                {{ $item->kategori }}
                            </span>
                        </div>
                        <button class="absolute top-6 right-6 w-12 h-12 bg-white/90 backdrop-blur-md rounded-2xl flex items-center justify-center text-gray-300 hover:text-red-500 hover:scale-110 transition shadow-xl">
                            <i class="fa-solid fa-heart"></i>
                        </button>
                    </div>
                    
                    <div class="p-8 flex-1 flex flex-col">
                        <div class="flex items-center gap-2 text-orange-400 text-sm mb-3 font-black">
                            <i class="fas fa-star"></i> {{ number_format($item->rating_rata_rata, 1) }}
                        </div>
                        <h3 class="font-extrabold text-2xl text-gray-900 mb-3 group-hover:text-brand transition leading-tight">{{ $item->nama_tempat }}</h3>
                        <p class="text-gray-400 text-sm flex items-center gap-2 mb-8 font-medium tracking-wide">
                            <i class="fas fa-location-dot text-brand/40"></i> {{ $item->lokasi_kota }}
                        </p>
                        
                        <div class="mt-auto pt-6 border-t border-gray-50 flex justify-between items-center">
                            <div>
                                <p class="text-[10px] uppercase tracking-[0.2em] text-gray-400 font-black mb-1">Mulai dari</p>
                                <p class="text-brand font-black text-2xl">Rp {{ number_format($item->harga_tiket_mulai, 0, ',', '.') }}</p>
                            </div>
                            <a href="{{ url('/detail/'.$item->id) }}" class="bg-brand w-14 h-14 rounded-2xl flex items-center justify-center text-white hover:bg-brand-dark shadow-xl shadow-brand/20 transition">
                                <i class="fas fa-chevron-right text-lg"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <footer class="bg-brand text-white pt-28 pb-12">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-20">
            <div class="col-span-1 md:col-span-1">
                <div class="flex items-center gap-4 mb-10">
                    <img src="{{ asset('/images/Logos/Wanderlust Logo Circle.png') }}" class="h-14 w-14 border-2 border-white rounded-full bg-white shadow-xl" alt="Logo">
                    <span class="text-4xl font-black tracking-tighter">Wanderlust</span>
                </div>
                <p class="text-white/70 text-sm leading-loose mb-10 font-medium">Wanderlust adalah sahabat perjalanan Anda untuk menemukan surga tersembunyi di Indonesia dengan kemudahan pemesanan tiket secara real-time.</p>
                <div class="flex gap-5">
                    <a href="#" class="w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center hover:bg-white hover:text-brand transition duration-300 shadow-2xl hover:-translate-y-1"><i class="fab fa-instagram text-xl"></i></a>
                    <a href="#" class="w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center hover:bg-white hover:text-brand transition duration-300 shadow-2xl hover:-translate-y-1"><i class="fab fa-facebook-f text-lg"></i></a>
                    <a href="#" class="w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center hover:bg-white hover:text-brand transition duration-300 shadow-2xl hover:-translate-y-1"><i class="fab fa-twitter text-lg"></i></a>
                </div>
            </div>
            
            <div>
                <h4 class="font-black text-2xl mb-10 relative inline-block">Layanan<span class="absolute -bottom-3 left-0 w-12 h-1.5 bg-white rounded-full"></span></h4>
                <ul class="text-white/70 space-y-5 text-sm font-bold tracking-wide">
                    <li><a href="#" class="hover:text-white transition-colors">Tiket Wisata Alam</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Panduan Budaya</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Paket Edukasi</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Promo Eksklusif</a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-black text-2xl mb-10 relative inline-block">Bantuan<span class="absolute -bottom-3 left-0 w-12 h-1.5 bg-white rounded-full"></span></h4>
                <ul class="text-white/70 space-y-5 text-sm font-bold tracking-wide">
                    <li><a href="#" class="hover:text-white transition-colors">Pusat Bantuan</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Kebijakan Privasi</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Syarat & Ketentuan</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Hubungi Kami</a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-black text-2xl mb-10 relative inline-block">Newsletter<span class="absolute -bottom-3 left-0 w-12 h-1.5 bg-white rounded-full"></span></h4>
                <p class="text-white/70 text-xs mb-8 font-black uppercase tracking-[0.2em] leading-relaxed">Dapatkan info promo spesial di email Anda</p>
                <form class="flex gap-3">
                    <input type="email" placeholder="Email Anda" class="bg-white/10 border border-white/20 rounded-2xl px-5 py-4 text-sm flex-1 focus:bg-white focus:text-gray-800 outline-none transition-all placeholder-white/40 shadow-inner">
                    <button class="bg-white text-brand px-5 rounded-2xl hover:scale-105 transition shadow-2xl active:scale-95"><i class="fas fa-paper-plane text-lg"></i></button>
                </form>
            </div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 mt-32 pt-12 border-t border-white/10 text-center">
            <p class="text-white/40 text-[10px] font-black uppercase tracking-[0.5em]">&copy; 2026 Wanderlust Project. Developed for Semester 4 Portfolio.</p>
        </div>
    </footer>

</body>
</html>