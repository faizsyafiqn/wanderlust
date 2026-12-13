<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wanderlust - Wanderings For Wonders</title>
    <meta name="description" content="Temukan dan pesan tiket destinasi wisata terbaik di Indonesia dengan Wanderlust. Eksplorasi alam, budaya, kuliner, dan lebih banyak lagi.">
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
                        sans: ['"Inter"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        body *:not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands):not([class*="fa-"]) {
            font-family: 'Inter', sans-serif !important;
        }
        .hero-bg {
            background-color: #2d3748;
            background-image: url('https://images.unsplash.com/photo-1588668214407-6ea9a6d8c26e?q=80&w=1920&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .destination-card {
            transition: all 0.3s ease;
        }
        .destination-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
        }
        /* Price range slider */
        .price-range { -webkit-appearance: none; appearance: none; width: 100%; height: 5px;
            background: linear-gradient(to right, #076F82 0%, #076F82 50%, #e5e7eb 50%, #e5e7eb 100%);
            border-radius: 99px; outline: none; }
        .price-range::-webkit-slider-thumb { -webkit-appearance: none; width: 18px; height: 18px;
            border-radius: 50%; background: #076F82; cursor: pointer;
            box-shadow: 0 2px 8px rgba(7,111,130,0.35); border: 2px solid white; }
        .price-range::-moz-range-thumb { width: 18px; height: 18px; border-radius: 50%;
            background: #076F82; cursor: pointer; border: 2px solid white; }
        /* Rating stars */
        .star-btn { cursor: pointer; font-size: 1.1rem; transition: transform 0.15s; }
        .star-btn:hover, .star-btn.active-star { transform: scale(1.25); }
        /* Active filter badge */
        .active-filter-badge {
            display: inline-flex; align-items: center; gap: 0.35rem;
            background: #f0fafb; color: #076F82; border: 1px solid #b2e0e8;
            border-radius: 99px; padding: 0.2rem 0.7rem;
            font-size: 0.7rem; font-weight: 800;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased font-sans">

    @php
        $resolvePublicImage = function (?string $rawPath, string $defaultFolder = 'images/attractions') {
            if (!empty($rawPath) && !str_contains($rawPath, 'placehold.co')) {
                if (str_starts_with($rawPath, 'http://') || str_starts_with($rawPath, 'https://')) {
                    return $rawPath;
                }

                $clean = ltrim($rawPath, '/');
                $withoutStorage = preg_replace('#^storage/#', '', $clean);
                $candidates = [
                    $clean,
                    $withoutStorage,
                    $defaultFolder . '/' . basename($withoutStorage),
                ];

                foreach (array_unique(array_filter($candidates)) as $candidate) {
                    if (file_exists(public_path($candidate))) {
                        return asset($candidate);
                    }
                }
            }

            return null;
        };

        $getPlaceholderImage = function($item) use ($resolvePublicImage) {
            $resolved = $resolvePublicImage($item->foto_utama ?? null, 'images/attractions');
            if ($resolved) {
                return $resolved;
            }

            // Fallbacks based on name
            $name = strtolower($item->nama_tempat ?? '');
            if (str_contains($name, 'bromo')) {
                return 'https://images.unsplash.com/photo-1588668214407-6ea9a6d8c26e?auto=format&fit=crop&w=600&q=80';
            }
            if (str_contains($name, 'borobudur')) {
                return 'https://images.unsplash.com/photo-1584810359583-96fc3448beaa?auto=format&fit=crop&w=600&q=80';
            }
            if (str_contains($name, 'komodo') || str_contains($name, 'bajo')) {
                return 'https://images.unsplash.com/photo-1516690561799-46d8f74f9abf?auto=format&fit=crop&w=600&q=80';
            }
            if (str_contains($name, 'prambanan')) {
                return 'https://images.unsplash.com/photo-1625724338274-122e23b817c1?auto=format&fit=crop&w=600&q=80';
            }
            if (str_contains($name, 'kawah putih')) {
                return 'https://images.unsplash.com/photo-1542856391-010fb87dcfed?auto=format&fit=crop&w=600&q=80';
            }
            if (str_contains($name, 'raja ampat')) {
                return 'https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=600&q=80';
            }
            if (str_contains($name, 'museum')) {
                return 'https://images.unsplash.com/photo-1582555762489-77a5be513ad5?auto=format&fit=crop&w=600&q=80';
            }
            if (str_contains($name, 'braga') || str_contains($name, 'kuliner')) {
                return 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=600&q=80';
            }
            if (str_contains($name, 'dufan') || str_contains($name, 'trans studio')) {
                return 'https://images.unsplash.com/photo-1513885045260-6b358ae178c7?auto=format&fit=crop&w=600&q=80';
            }
            if (str_contains($name, 'pantai') || str_contains($name, 'laut') || str_contains($name, 'beach')) {
                return 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=600&q=80';
            }
            if (($item->kategori ?? '') == 'Alam') {
                return 'https://images.unsplash.com/photo-1472214222541-d510753a8707?auto=format&fit=crop&w=600&q=80';
            }
            if (($item->kategori ?? '') == 'Budaya') {
                return 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=600&q=80';
            }
            return 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=600&q=80';
        };
    @endphp

    <!-- HEADER / NAVBAR -->
    <nav class="bg-brand shadow-sm sticky top-0 z-50 text-white font-sans">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <!-- Left Branding Container -->
                <div class="flex items-center gap-3 cursor-pointer shrink-0 flex-nowrap" onclick="window.location.href='{{ route('home') }}'">
                    <img src="{{ asset('/images/Logos/Wanderlust Logo Circle.png') }}" class="h-10 w-10 border border-white/50 rounded-full bg-white shrink-0" alt="Logo">
                    <span class="text-xl font-bold tracking-tight whitespace-nowrap">Wanderlust</span>
                </div>

                <!-- Center Search Container -->
                <div class="flex-1 max-w-md mx-auto">
                    <form action="{{ route('home') }}" method="GET" class="relative">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari destinasi wisata..."
                            class="w-full bg-white text-gray-800 placeholder-gray-400 pl-10 pr-4 py-2 rounded-full text-xs focus:outline-none focus:ring-2 focus:ring-white/20 transition-all font-normal border-0"
                        >
                        <div class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="fas fa-search text-xs"></i>
                        </div>
                    </form>
                </div>

                <!-- Right Navigation & Profile Container -->
                <div class="flex items-center gap-6 text-xs font-semibold shrink-0">
                    <a href="{{ url('/') }}" class="hover:text-white/80 transition tracking-wide">Pesan Tiket</a>
                    <a href="{{ Auth::check() ? route('bookmark.index') : route('login') }}" class="hover:text-white/80 transition tracking-wide">Favorit</a>

                    @auth
                        <a href="{{ route('topup.index') }}" class="inline-flex items-center gap-2 bg-gray-50 border border-gray-200 px-3 py-1.5 rounded-full hover:bg-gray-100 transition mr-4" type="button">
                            <i class="fas fa-wallet text-[#076F82] text-sm"></i>
                            <span class="text-xs font-bold text-gray-700">Rp{{ number_format(Auth::user()->saldo ?? 0, 0, ',', '.') }}</span>
                            <i class="fas fa-plus-circle text-[#076F82] text-xs"></i>
                        </a>

                        <div x-data="{ open: false }" @click.away="open = false" class="relative">
                            <button @click="open = !open" class="flex items-center gap-2 focus:outline-none group">
                                <div class="w-8 h-8 rounded-full border border-white/50 overflow-hidden bg-gray-100 transition group-hover:scale-105">
                                    @php
                                        $avatarUrl = $resolvePublicImage(Auth::user()->foto_profil ?? null, 'profile_photos')
                                            ?? $resolvePublicImage(Auth::user()->foto_profil ?? null, 'foto_profil')
                                            ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=076F82&color=fff';
                                    @endphp
                                    <img src="{{ $avatarUrl }}" alt="Profile" class="w-full h-full object-cover">
                                </div>
                                <span class="text-[9px] text-white/80 select-none">▼</span>
                            </button>

                            <div x-show="open"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95 transform"
                                 x-transition:enter-end="opacity-100 scale-100 transform"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="opacity-100 scale-100 transform"
                                 x-transition:leave-end="opacity-0 scale-95 transform"
                                 class="absolute right-0 mt-3 w-56 bg-white rounded-xl shadow-xl py-2 z-50 text-gray-800 border border-gray-100 overflow-hidden font-normal">

                                <div class="px-4 py-2 border-b border-gray-100 mb-1">
                                    <p class="text-[9px] text-brand font-bold uppercase tracking-wider mb-0.5">Akun Wisatawan</p>
                                    <p class="font-semibold text-gray-900 truncate text-xs">{{ Auth::user()->name }}</p>
                                    <p class="text-[10px] text-gray-400 truncate">{{ Auth::user()->email }}</p>
                                </div>

                                <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-brand/5 hover:text-brand transition font-medium text-xs">
                                    <i class="fas fa-th-large w-4 text-gray-400"></i> Dashboard Utama
                                </a>
                                <a href="{{ route('profil') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-brand/5 hover:text-brand transition font-medium text-xs">
                                    <i class="fas fa-user-cog w-4 text-gray-400"></i> Pengaturan Akun
                                </a>
                                <a href="{{ route('transaksi.riwayat') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-brand/5 hover:text-brand transition font-medium text-xs">
                                    <i class="fas fa-receipt w-4 text-gray-400"></i> Riwayat Tiket
                                </a>
                                <a href="{{ route('bookmark.index') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-brand/5 hover:text-brand transition font-medium text-xs">
                                    <i class="fas fa-heart w-4 text-gray-400"></i> Favorit Saya
                                </a>
                                <a href="{{ route('penilaian.index') }}" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-brand/5 hover:text-brand transition font-medium text-xs">
                                    <i class="fas fa-star w-4 text-gray-400"></i> Ulasan Saya
                                </a>

                                <div class="mt-1 px-1 pt-1 border-t border-gray-100">
                                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                       class="flex items-center gap-3 px-4 py-2 rounded-lg text-red-500 hover:bg-red-50 transition font-bold text-xs">
                                        <i class="fas fa-sign-out-alt w-4"></i> Keluar
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="bg-white text-brand px-5 py-1.5 rounded-full hover:bg-gray-50 transition shadow font-bold text-xs">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
<div class="relative overflow-hidden min-h-[350px] md:min-h-[450px] w-full flex flex-col items-center justify-center text-center text-white px-4 py-16">
    <!-- Background Image -->
    <img src="{{ asset('images/Images/gunung_bromo.jpg') }}" class="absolute inset-0 w-full h-full object-cover z-0 pointer-events-none" alt="Gunung Bromo">

    <!-- Dark overlay -->
    <div class="absolute inset-0 bg-black/35 pointer-events-none z-[1]"></div>

        <!-- Hero Text -->
        <div class="relative z-10 max-w-4xl mx-auto">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-4 drop-shadow-md leading-tight tracking-tight">
                Temukan Keajaiban di<br>Setiap Perjalanan
            </h1>
            <p class="text-sm md:text-base text-white/90 mb-8 max-w-2xl mx-auto leading-relaxed font-normal">
                Dari pegunungan megah hingga surga tersembunyi, wujudkan petualangan impianmu di ribuan destinasi terbaik Nusantara.
            </p>

            <!-- Quick search tags -->
            <div class="flex flex-wrap justify-center gap-3">
                @foreach(['Bali', 'Raja Ampat', 'Lombok', 'Yogyakarta'] as $tag)
                    <a href="{{ route('home') }}?search={{ urlencode($tag) }}" class="bg-black/35 text-white/95 text-xs font-normal border border-white/20 px-5 py-1.5 rounded-full hover:bg-white/20 transition-all duration-300">
                        {{ $tag }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Image Caption -->
        <div class="absolute bottom-4 right-6 z-10">
            <p class="text-white/80 text-[10px] font-medium tracking-wide drop-shadow-sm flex items-center gap-1.5">
                <i class="fas fa-camera text-white/60"></i> Gunung Bromo - Jawa Timur
            </p>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="max-w-7xl mx-auto px-4 py-12">

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl p-3 mb-6 flex items-center gap-2">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @php
            $isSearching = request()->hasAny(['search','kategori','lokasi_kabupaten','min_price','max_price','rating']);
            $lokasiList = \App\Models\TempatWisata::where('status','Approved')->select('lokasi_kota')->distinct()->orderBy('lokasi_kota')->pluck('lokasi_kota');
            $allKategori = ['Alam','Budaya','Edukasi','Kuliner','Buatan'];
        @endphp

        @if($isSearching)
        {{-- ============================================================ --}}
        {{-- SEARCH / FILTER MODE: 2-column layout                        --}}
        {{-- ============================================================ --}}
        <div class="flex gap-8 items-start">

            {{-- ===== LEFT: FILTER SIDEBAR (25%) ===== --}}
            <aside class="w-72 shrink-0 bg-white border border-gray-200 rounded-2xl p-6 shadow-sm sticky top-20" id="filter-sidebar">

                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-base font-bold text-gray-900 flex items-center gap-2">
                        <i class="fas fa-sliders text-brand text-sm"></i> Filter
                    </h2>
                    <a href="{{ route('home') }}" class="text-[11px] font-bold text-red-500 hover:text-red-700 flex items-center gap-1 transition">
                        <i class="fas fa-xmark"></i> Reset
                    </a>
                </div>

                <form action="{{ route('home') }}" method="GET" id="sidebar-filter-form">
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif

                    {{-- Active filter badges --}}
                    @php
                        $activeFilters = array_filter([
                            'search' => request('search'),
                            'kategori' => request('kategori') ? implode(', ', (array)request('kategori')) : null,
                            'lokasi' => request('lokasi_kabupaten'),
                            'min_price' => request('min_price') ? 'Min Rp '.number_format(request('min_price'),0,',','.') : null,
                            'rating' => request('rating') ? '⭐ '.request('rating').'+' : null,
                        ]);
                    @endphp
                    @if(count($activeFilters))
                    <div class="flex flex-wrap gap-1 mb-4">
                        @foreach($activeFilters as $key => $val)
                        <span class="active-filter-badge text-[10px]">
                            <i class="fas fa-tag text-[8px]"></i> {{ $val }}
                        </span>
                        @endforeach
                    </div>
                    @endif

                    <hr class="border-gray-100 mb-4">

                    {{-- === KATEGORI === --}}
                    <div class="mb-5">
                        <p class="text-[10px] font-bold text-brand uppercase tracking-wider mb-2"><i class="fas fa-layer-group mr-1"></i>Kategori</p>
                        <div class="space-y-1">
                            @foreach($allKategori as $kat)
                            <label class="flex items-center gap-2 cursor-pointer text-xs text-gray-600 hover:text-brand transition py-0.5">
                                <input type="checkbox" name="kategori[]" value="{{ $kat }}"
                                    {{ in_array($kat, (array)request('kategori', [])) ? 'checked' : '' }}
                                    onchange="document.getElementById('sidebar-filter-form').submit()"
                                    class="accent-brand rounded border-gray-300 text-brand focus:ring-brand w-3.5 h-3.5"
                                >
                                <span>{{ $kat }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <hr class="border-gray-100 mb-5">

                    {{-- === LOKASI === --}}
                    <div class="mb-5">
                        <p class="text-[10px] font-bold text-brand uppercase tracking-wider mb-2"><i class="fas fa-location-dot mr-1"></i>Lokasi / Kota</p>
                        <select name="lokasi_kabupaten"
                            onchange="document.getElementById('sidebar-filter-form').submit()"
                            class="w-full text-xs font-medium text-gray-600 border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand transition bg-white"
                        >
                            <option value="">-- Semua Lokasi --</option>
                            @foreach($lokasiList as $kota)
                                <option value="{{ $kota }}" {{ request('lokasi_kabupaten') == $kota ? 'selected' : '' }}>
                                    {{ $kota }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <hr class="border-gray-100 mb-5">

                    {{-- === HARGA === --}}
                    <div class="mb-5">
                        <p class="text-[10px] font-bold text-brand uppercase tracking-wider mb-2"><i class="fas fa-tag mr-1"></i>Harga Tiket (Maks)</p>
                        <div class="px-1">
                            <input type="range" name="max_price" id="price-slider"
                                class="price-range"
                                min="0" max="1000000" step="25000"
                                value="{{ request('max_price', 1000000) }}"
                                oninput="updatePriceLabel(this.value)"
                            >
                            <div class="flex justify-between mt-2">
                                <span class="text-[9px] font-medium text-gray-400">Rp 0</span>
                                <span id="price-label" class="text-[11px] font-bold text-brand">
                                    Rp {{ number_format(request('max_price', 1000000), 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                        <button type="button" onclick="document.getElementById('sidebar-filter-form').submit()"
                            class="mt-3 w-full text-[10px] font-bold text-brand border border-brand/20 rounded-lg py-1.5 hover:bg-brand hover:text-white transition"
                        >
                            Terapkan Harga
                        </button>
                    </div>

                    <hr class="border-gray-100 mb-5">

                    {{-- === RATING === --}}
                    <div class="mb-2">
                        <p class="text-[10px] font-bold text-brand uppercase tracking-wider mb-2"><i class="fas fa-star mr-1"></i>Rating Minimum</p>
                        <div class="flex gap-1 items-center" id="star-rating-row">
                            @for($s = 1; $s <= 5; $s++)
                            <button type="button"
                                class="star-btn text-gray-300 {{ request('rating') >= $s ? 'text-amber-400 active-star' : '' }}"
                                data-val="{{ $s }}"
                                onclick="setRating({{ $s }})"
                            >
                                ★
                            </button>
                            @endfor
                            <input type="hidden" name="rating" id="rating-input" value="{{ request('rating', '') }}">
                        </div>
                        <p class="text-[9px] text-gray-400 mt-1 font-medium" id="rating-label">
                            {{ request('rating') ? '≥ '.request('rating').' bintang' : 'Pilih minimal bintang' }}
                        </p>
                    </div>

                </form>
            </aside>

            {{-- ===== RIGHT: SEARCH RESULTS (75%) ===== --}}
            <div class="flex-1 min-w-0">

                {{-- Results Header --}}
                <div class="flex items-center justify-between mb-6">
                    <div>
                        @if(request('search'))
                        <p class="text-brand font-bold text-[10px] uppercase tracking-wider mb-1">Hasil Pencarian</p>
                        <h2 class="text-xl font-bold text-gray-900">“{{ request('search') }}”</h2>
                        @else
                        <p class="text-brand font-bold text-[10px] uppercase tracking-wider mb-1">Filter Aktif</p>
                        <h2 class="text-xl font-bold text-gray-900">Destinasi Tersaring</h2>
                        @endif
                        <p class="text-gray-400 text-xs font-normal mt-0.5">
                            {{ $destinasi->count() }} destinasi ditemukan
                        </p>
                    </div>
                    <a href="{{ route('home') }}" class="flex items-center gap-2 text-xs font-bold text-gray-400 hover:text-brand transition">
                        <i class="fas fa-house"></i> <span class="hidden sm:inline">Kembali ke Home</span>
                    </a>
                </div>

                @if($destinasi->isEmpty())
                {{-- EMPTY STATE --}}
                <div class="flex flex-col items-center justify-center py-16 px-6 text-center">
                    <div class="mb-6">
                        <div class="w-20 h-20 rounded-2xl bg-brand/5 flex items-center justify-center border border-brand/10">
                            <i class="fas fa-search-minus text-brand text-3xl"></i>
                        </div>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Destinasi Tidak Ditemukan</h3>
                    <p class="text-gray-400 font-normal text-xs max-w-xs leading-relaxed mb-6">
                        Tidak ada destinasi yang cocok dengan kriteria pencarianmu. Coba kata kunci lain atau ubah filternya.
                    </p>
                    <div class="flex gap-3 justify-center">
                        <a href="{{ route('home') }}" class="bg-brand text-white font-bold px-5 py-2 rounded-xl hover:bg-brand-dark transition text-xs">
                            Ke Beranda
                        </a>
                    </div>
                </div>
                @else
                {{-- RESULT CARDS GRID --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($destinasi as $index => $item)
                    <div class="destination-card bg-white rounded-[16px] overflow-hidden border border-gray-150 flex flex-col relative group">
                        <div class="relative h-44 w-full overflow-hidden bg-gray-100">
                            <img src="{{ $getPlaceholderImage($item) }}" class="w-full h-full object-cover transition duration-700 ease-in-out group-hover:scale-105" alt="{{ $item->nama_tempat }}">
                            <!-- Rating top-left -->
                            <div class="absolute top-3 left-3 bg-white/95 backdrop-blur-sm px-2 py-0.5 rounded-md text-[10px] font-bold text-gray-800 flex items-center gap-0.5 shadow-sm">
                                <span class="text-amber-500">★</span> {{ number_format($item->rating_rata_rata, 1) }}
                            </div>
                            <!-- Heart top-right -->
                            <form action="{{ route('favorit.toggle', $item->id) }}" method="POST" class="absolute top-3 right-3">
                                @csrf
                                @php
                                    $isFavorited = Auth::check() && Auth::user()->bookmarks->contains('tempat_wisata_id', $item->id);
                                @endphp
                                <button type="submit" class="w-7 h-7 bg-white/95 backdrop-blur-sm rounded-full flex items-center justify-center shadow-sm transition {{ $isFavorited ? 'text-red-500' : 'text-gray-400 hover:text-red-500' }}">
                                    <i class="{{ $isFavorited ? 'fas fa-heart text-red-500' : 'far fa-heart text-gray-400' }} text-xs"></i>
                                </button>
                            </form>
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="font-bold text-gray-900 text-sm mb-1 group-hover:text-brand transition line-clamp-1">{{ $item->nama_tempat }}</h3>
                                <p class="text-gray-400 text-[11px] flex items-center gap-1 mb-3 font-normal">
                                    <i class="fas fa-location-dot text-gray-300"></i> {{ $item->lokasi_kota }}
                                </p>
                            </div>
                            <div class="pt-3 border-t border-gray-100 flex justify-between items-center">
                                <div>
                                    <p class="text-[8px] uppercase tracking-wider text-gray-400 font-semibold mb-0.5">Mulai dari</p>
                                    <p class="text-brand font-bold text-sm">Rp {{ number_format($item->harga_tiket_mulai, 0, ',', '.') }}</p>
                                </div>
                                <a href="{{ url('/detail/'.$item->id) }}" class="bg-brand w-8 h-8 rounded-lg flex items-center justify-center text-white hover:bg-brand-dark transition">
                                    <i class="fas fa-arrow-right text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif

            </div>
        </div>

        @else
        {{-- ============================================================ --}}
        {{-- DEFAULT HOME MODE: Popular + Recommended                     --}}
        {{-- ============================================================ --}}

        <!-- POPULAR DESTINATIONS -->
        <div class="mt-4" id="section-populer">
            <div class="flex justify-between items-end mb-6">
                <div>
                    <h2 class="text-xl font-bold text-gray-900 font-sans">Destinasi Populer</h2>
                    <p class="text-gray-400 text-xs mt-1 font-normal font-sans">Pilihan favorit para petualang minggu ini.</p>
                </div>
                <a href="{{ route('destinasi.index') }}" class="text-brand font-bold hover:text-brand-dark transition flex items-center gap-1 text-xs font-sans">
                    Lihat Semua <span class="text-[10px]">→</span>
                </a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" id="grid-populer">
                @foreach($populer as $item)
                <div class="destination-card bg-white rounded-[16px] overflow-hidden border border-gray-200 flex flex-col relative group">
                    <div class="relative h-44 w-full overflow-hidden bg-gray-100">
                        <img src="{{ $getPlaceholderImage($item) }}" class="w-full h-full object-cover transition duration-700 ease-in-out group-hover:scale-105" alt="{{ $item->nama_tempat }}">
                        <!-- Rating top-left -->
                        <div class="absolute top-3 left-3 bg-white/95 backdrop-blur-sm px-2 py-0.5 rounded-md text-[10px] font-bold text-gray-800 flex items-center gap-0.5 shadow-sm">
                            <span class="text-amber-500">★</span> {{ number_format($item->rating_rata_rata, 1) }}
                        </div>
                        <!-- Heart top-right -->
                        <form action="{{ route('favorit.toggle', $item->id) }}" method="POST" class="absolute top-3 right-3">
                            @csrf
                            @php
                                $isFavorited = Auth::check() && Auth::user()->bookmarks->contains('tempat_wisata_id', $item->id);
                            @endphp
                            <button type="submit" class="w-7 h-7 bg-white/95 backdrop-blur-sm rounded-full flex items-center justify-center shadow-sm transition {{ $isFavorited ? 'text-red-500' : 'text-gray-400 hover:text-red-500' }}">
                                <i class="{{ $isFavorited ? 'fas fa-heart text-red-500' : 'far fa-heart text-gray-400' }} text-xs"></i>
                            </button>
                        </form>
                    </div>
                    <div class="p-4 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-gray-900 text-sm mb-1 group-hover:text-brand transition line-clamp-1">{{ $item->nama_tempat }}</h3>
                            <p class="text-gray-400 text-[11px] flex items-center gap-1 mb-3 font-normal">
                                <i class="fas fa-location-dot text-gray-300"></i> {{ $item->lokasi_kota }}
                            </p>
                        </div>
                        <div class="pt-3 border-t border-gray-100 flex justify-between items-center">
                            <div>
                                <p class="text-[8px] uppercase tracking-wider text-gray-400 font-semibold mb-0.5">Mulai dari</p>
                                <p class="text-brand font-bold text-sm">Rp {{ number_format($item->harga_tiket_mulai, 0, ',', '.') }}</p>
                            </div>
                            <a href="{{ url('/detail/'.$item->id) }}" class="bg-brand w-8 h-8 rounded-lg flex items-center justify-center text-white hover:bg-brand-dark transition">
                                <i class="fas fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- RECOMMENDATIONS -->
        <div class="mt-16 mb-8" id="section-rekomendasi">
            <div class="flex justify-between items-end mb-6">
                <div>
                    <h2 class="text-xl font-bold text-gray-900 font-sans">Rekomendasi Destinasi</h2>
                    <p class="text-gray-400 text-xs mt-1 font-normal font-sans">Eksplorasi pilihan terbaik berdasarkan preferensi Anda.</p>
                </div>
                <a href="{{ route('destinasi.index') }}" class="text-brand font-bold hover:text-brand-dark transition flex items-center gap-1 text-xs font-sans">
                    Lihat Semua <span class="text-[10px]">→</span>
                </a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" id="grid-rekomendasi">
                @foreach($rekomendasi as $item)
                <div class="destination-card bg-white rounded-[16px] overflow-hidden border border-gray-200 flex flex-col relative group">
                    <div class="relative h-44 w-full overflow-hidden bg-gray-100">
                        <img src="{{ $getPlaceholderImage($item) }}" class="w-full h-full object-cover transition duration-700 ease-in-out group-hover:scale-105" alt="{{ $item->nama_tempat }}">
                        <!-- Rating top-left -->
                        <div class="absolute top-3 left-3 bg-white/95 backdrop-blur-sm px-2 py-0.5 rounded-md text-[10px] font-bold text-gray-800 flex items-center gap-0.5 shadow-sm">
                            <span class="text-amber-500">★</span> {{ number_format($item->rating_rata_rata, 1) }}
                        </div>
                        <!-- Heart top-right -->
                        <form action="{{ route('favorit.toggle', $item->id) }}" method="POST" class="absolute top-3 right-3">
                            @csrf
                            @php
                                $isFavorited = Auth::check() && Auth::user()->bookmarks->contains('tempat_wisata_id', $item->id);
                            @endphp
                            <button type="submit" class="w-7 h-7 bg-white/95 backdrop-blur-sm rounded-full flex items-center justify-center shadow-sm transition {{ $isFavorited ? 'text-red-500' : 'text-gray-400 hover:text-red-500' }}">
                                <i class="{{ $isFavorited ? 'fas fa-heart text-red-500' : 'far fa-heart text-gray-400' }} text-xs"></i>
                            </button>
                        </form>
                    </div>
                    <div class="p-4 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-gray-900 text-sm mb-1 group-hover:text-brand transition line-clamp-1">{{ $item->nama_tempat }}</h3>
                            <p class="text-gray-400 text-[11px] flex items-center gap-1 mb-3 font-normal">
                                <i class="fas fa-location-dot text-gray-300"></i> {{ $item->lokasi_kota }}
                            </p>
                        </div>
                        <div class="pt-3 border-t border-gray-100 flex justify-between items-center">
                            <div>
                                <p class="text-[8px] uppercase tracking-wider text-gray-400 font-semibold mb-0.5">Mulai dari</p>
                                <p class="text-brand font-bold text-sm">Rp {{ number_format($item->harga_tiket_mulai, 0, ',', '.') }}</p>
                            </div>
                            <a href="{{ url('/detail/'.$item->id) }}" class="bg-brand w-8 h-8 rounded-lg flex items-center justify-center text-white hover:bg-brand-dark transition">
                                <i class="fas fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        @endif
    </div>

    <!-- FOOTER -->
    <footer class="bg-brand text-white pt-16 pb-8 font-sans">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-12 gap-8 mb-12">
            <!-- Column 1 -->
            <div class="md:col-span-5 flex flex-col">
                <div class="flex items-center gap-3 mb-4 flex-nowrap">
                    <img src="{{ asset('/images/Logos/Wanderlust Logo Circle.png') }}" class="h-10 w-10 border border-white/55 rounded-full bg-white shrink-0" alt="Logo">
                    <span class="text-xl font-bold tracking-tight whitespace-nowrap shrink-0">Wanderlust</span>
                </div>
                <p class="text-white/80 text-xs leading-relaxed mb-6 max-w-sm font-normal">
                    Sahabat perjalanan Anda untuk menemukan surga tersembunyi di Indonesia dengan kemudahan pemesanan tiket secara real-time.
                </p>
                <div class="flex gap-3">
                    <a href="#" class="w-8 h-8 rounded-full border border-white/30 flex items-center justify-center hover:bg-white hover:text-brand transition duration-300">
                        <i class="fas fa-share-alt text-xs"></i>
                    </a>
                    <a href="#" class="w-8 h-8 rounded-full border border-white/30 flex items-center justify-center hover:bg-white hover:text-brand transition duration-300">
                        <i class="far fa-envelope text-xs"></i>
                    </a>
                    <a href="#" class="w-8 h-8 rounded-full border border-white/30 flex items-center justify-center hover:bg-white hover:text-brand transition duration-300">
                        <i class="fas fa-globe text-xs"></i>
                    </a>
                </div>
            </div>

            <!-- Column 2 -->
            <div class="md:col-span-2">
                <h4 class="font-bold text-xs mb-4 uppercase tracking-wider text-white">Layanan</h4>
                <ul class="text-white/80 space-y-2.5 text-xs font-normal">
                    <li><a href="#" class="hover:text-white transition">Tiket Wisata Alam</a></li>
                    <li><a href="#" class="hover:text-white transition">Panduan Budaya</a></li>
                    <li><a href="#" class="hover:text-white transition">Paket Edukasi</a></li>
                    <li><a href="#" class="hover:text-white transition">Promo Eksklusif</a></li>
                </ul>
            </div>

            <!-- Column 3 -->
            <div class="md:col-span-2">
                <h4 class="font-bold text-xs mb-4 uppercase tracking-wider text-white">Bantuan</h4>
                <ul class="text-white/80 space-y-2.5 text-xs font-normal">
                    <li><a href="#" class="hover:text-white transition">FAQ / Pusat Bantuan</a></li>
                    <li><a href="#" class="hover:text-white transition">Kebijakan Privasi</a></li>
                    <li><a href="#" class="hover:text-white transition">Syarat & Ketentuan</a></li>
                    <li><a href="#" class="hover:text-white transition">Hubungi Kami</a></li>
                </ul>
            </div>

            <!-- Column 4 -->
            <div class="md:col-span-3">
                <h4 class="font-bold text-xs mb-4 uppercase tracking-wider text-white">Newsletter</h4>
                <p class="text-white/80 text-xs mb-4 leading-relaxed font-normal">Dapatkan info promo spesial langsung di email Anda.</p>
                <form class="space-y-2">
                    <input type="email" placeholder="Email Anda" class="w-full bg-white/10 border border-white/20 rounded-lg px-3.5 py-2 text-xs text-white focus:bg-white focus:text-gray-800 outline-none transition-all placeholder-white/40 border-0">
                    <button type="submit" class="w-full bg-white text-[#076F82] py-2 rounded-lg font-bold hover:bg-gray-50 transition text-xs">SEND</button>
                </form>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 pt-6 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-4 text-[10px] text-white/50 font-normal uppercase tracking-wider">
            <p>© 2026 Wanderlust. All rights reserved.</p>
            <div class="flex gap-4">
                <a href="#" class="hover:text-white transition">Facebook</a>
                <a href="#" class="hover:text-white transition">Instagram</a>
                <a href="#" class="hover:text-white transition">Twitter</a>
            </div>
        </div>
    </footer>

    <script>
        /* ===== Price slider label ===== */
        function updatePriceLabel(val) {
            const label = document.getElementById('price-label');
            if (!label) return;
            const num = parseInt(val);
            label.textContent = 'Rp ' + num.toLocaleString('id-ID');
            // Update gradient track
            const slider = document.getElementById('price-slider');
            if (slider) {
                const pct = ((num - slider.min) / (slider.max - slider.min)) * 100;
                slider.style.background = `linear-gradient(to right, #076F82 0%, #076F82 ${pct}%, #e5e7eb ${pct}%, #e5e7eb 100%)`;
            }
        }

        /* ===== Star rating selector ===== */
        function setRating(val) {
            document.getElementById('rating-input').value = val;
            const stars = document.querySelectorAll('.star-btn');
            stars.forEach((s, i) => {
                if (i < val) {
                    s.classList.add('text-amber-400', 'active-star');
                    s.classList.remove('text-gray-300');
                } else {
                    s.classList.remove('text-amber-400', 'active-star');
                    s.classList.add('text-gray-300');
                }
            });
            const lbl = document.getElementById('rating-label');
            if (lbl) lbl.textContent = '\u2265 ' + val + ' bintang';
            // Auto submit
            document.getElementById('sidebar-filter-form').submit();
        }

        /* ===== Init slider on load ===== */
        document.addEventListener('DOMContentLoaded', function() {
            const slider = document.getElementById('price-slider');
            if (slider) updatePriceLabel(slider.value);
        });
    </script>
</body>
</html>