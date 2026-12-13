@extends('layouts.ptw')

@section('title', 'Edit Tempat Wisata - Wanderlust Partner')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
    body, html, input, select, textarea, button {
        font-family: 'Inter', sans-serif !important;
    }
</style>

<div class="p-8 space-y-6">

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4">
            <p class="font-semibold mb-2"><i class="fas fa-exclamation-circle mr-2"></i>Terdapat kesalahan input:</p>
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Tempat Wisata</h1>
            <p class="text-gray-500 text-sm mt-1">Perbarui konten dan detail destinasi: <span class="text-[#076F82] font-semibold">{{ $property->nama_tempat }}</span></p>
        </div>
        <a href="{{ route('properties.ptw') }}" class="inline-flex items-center gap-2 border border-gray-300 text-gray-600 hover:bg-gray-50 font-semibold px-4 py-2 rounded-xl transition-colors text-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form method="POST" action="{{ route('ptw.wisata.update', $property->id) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        {{-- 1. Bagian Media Galeri --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
            <h2 class="text-sm font-bold text-[#076F82] uppercase tracking-widest border-b border-gray-150 pb-3">
                <i class="fas fa-images mr-2"></i>1. Bagian Media Galeri
            </h2>

            {{-- Existing Photos --}}
            @if($property->fotos && $property->fotos->count() > 0)
            <div class="space-y-2">
                <p class="text-xs font-semibold text-gray-500">Galeri Foto Saat Ini:</p>
                <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-3">
                    @foreach($property->fotos as $foto)
                    <div class="relative rounded-lg overflow-hidden border border-gray-200 aspect-square bg-gray-50 group">
                        <img src="{{ \App\Support\MediaUrl::gallery($foto->foto_wisata) ?? \App\Support\MediaUrl::destination($property->foto_utama, $property->nama_tempat, $property->kategori) }}" alt="Foto Destinasi" class="w-full h-full object-cover">
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <p class="text-xs text-gray-400 pt-2">Upload foto baru untuk menambah koleksi galeri. Format: JPG, PNG. Maks. 10MB per file.</p>
            
            <label class="block border-2 border-dashed border-gray-300 rounded-xl p-8 text-center cursor-pointer hover:border-[#076F82] transition-colors group">
                <input type="file" name="foto[]" multiple accept="image/jpeg,image/png,image/jpg" class="hidden" id="fotoInput" onchange="previewFiles(this)">
                <i class="fas fa-cloud-upload-alt text-4xl text-gray-300 group-hover:text-[#076F82] transition-colors mb-3 block"></i>
                <p class="text-sm font-semibold text-gray-500 group-hover:text-[#076F82] transition-colors">Tambah Foto Baru</p>
                <p class="text-xs text-gray-400 mt-1">Klik untuk memilih tambahan foto galeri</p>
            </label>
            
            <div id="fotoPreview" class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-3 mt-2"></div>
        </div>

        {{-- 2. Bagian Deskripsi & Narasi --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-6">
            <h2 class="text-sm font-bold text-[#076F82] uppercase tracking-widest border-b border-gray-150 pb-3">
                <i class="fas fa-align-left mr-2"></i>2. Bagian Deskripsi & Narasi
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Tempat Wisata <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_wisata" value="{{ old('nama_wisata', $property->nama_tempat) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#076F82] focus:ring-0 transition-colors"
                           placeholder="Contoh: Danau Toba" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                    <select name="category" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#076F82] focus:ring-0 transition-colors bg-white" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ old('category', $property->kategori) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kota / Lokasi <span class="text-red-500">*</span></label>
                    <input type="text" name="lokasi_kota" value="{{ old('lokasi_kota', $property->lokasi_kota) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#076F82] focus:ring-0 transition-colors"
                           placeholder="Contoh: Samosir, Sumatera Utara" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Harga Tiket Masuk Mulai (IDR) <span class="text-red-500">*</span></label>
                    <input type="number" name="harga_tiket_mulai" value="{{ old('harga_tiket_mulai', $property->harga_tiket_mulai) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#076F82] focus:ring-0 transition-colors"
                           placeholder="0" min="0" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi, Sejarah & Keunikan Wisata <span class="text-red-500">*</span></label>
                <textarea name="deskripsi" rows="8"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#076F82] focus:ring-0 transition-colors resize-none"
                          placeholder="Tuliskan narasi yang menceritakan nilai sejarah, daya tarik, keunikan khas destinasi ini..." required>{{ old('deskripsi', $property->deskripsi) }}</textarea>
            </div>
        </div>

        {{-- 3. Bagian Detail Fasilitas --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
            <h2 class="text-sm font-bold text-[#076F82] uppercase tracking-widest border-b border-gray-150 pb-3">
                <i class="fas fa-list-ul mr-2"></i>3. Bagian Detail Fasilitas
            </h2>
            <p class="text-xs text-gray-400 mb-2">Pilih fasilitas umum yang tersedia secara memadai di sekitar lokasi destinasi wisata.</p>
            
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 pt-2">
                @php
                    $fasilitasList = ['Toilet', 'Musholla', 'Parkir', 'Wifi', 'Restoran'];
                    $existingFasilitas = old('fasilitas', $property->fasilitas ? explode(',', $property->fasilitas) : []);
                @endphp
                @foreach($fasilitasList as $fas)
                <label class="flex items-center gap-3 cursor-pointer group p-3 border border-gray-200 rounded-xl hover:border-[#076F82] transition-colors bg-gray-50/50">
                    <input type="checkbox" name="fasilitas[]" value="{{ $fas }}"
                           {{ in_array($fas, $existingFasilitas) ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-gray-300 text-[#076F82] focus:ring-0 accent-[#076F82]">
                    <span class="text-sm font-medium text-gray-700 group-hover:text-[#076F82] transition-colors">{{ $fas }}</span>
                </label>
                @endforeach
            </div>
        </div>

        {{-- 4. Bagian Jam Operasional --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
            <h2 class="text-sm font-bold text-[#076F82] uppercase tracking-widest border-b border-gray-150 pb-3">
                <i class="fas fa-clock mr-2"></i>4. Bagian Jam Operasional
            </h2>
            <p class="text-xs text-gray-400">Atur rentang jam operasional buka dan tutup harian untuk destinasi ini.</p>
            
            @php
                $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
                $existingJamBuka = $property->jam_buka ? json_decode($property->jam_buka, true) : [];
                $existingJamTutup = $property->jam_tutup ? json_decode($property->jam_tutup, true) : [];
                $defaultOpen = ['Senin'=>'08:00','Selasa'=>'08:00','Rabu'=>'08:00','Kamis'=>'08:00','Jumat'=>'08:00','Sabtu'=>'07:00','Minggu'=>'07:00'];
                $defaultClose = ['Senin'=>'17:00','Selasa'=>'17:00','Rabu'=>'17:00','Kamis'=>'17:00','Jumat'=>'17:00','Sabtu'=>'18:00','Minggu'=>'18:00'];
            @endphp
            
            <div class="grid grid-cols-1 md:grid-cols-7 gap-4 pt-2">
                @foreach($days as $day)
                <div class="border border-gray-200 rounded-xl p-3 bg-gray-50/50 space-y-2">
                    <span class="block text-xs font-bold text-[#076F82] uppercase tracking-wider text-center border-b border-gray-200 pb-1">{{ $day }}</span>
                    <div>
                        <label class="block text-[10px] text-gray-400 uppercase font-semibold">Buka</label>
                        <input type="time" name="jam_buka[{{ $day }}]" value="{{ old('jam_buka.'.$day, $existingJamBuka[$day] ?? $defaultOpen[$day]) }}"
                               class="w-full border border-gray-300 rounded-lg px-2 py-1 text-xs focus:outline-none focus:border-[#076F82] focus:ring-0 transition-colors bg-white">
                    </div>
                    <div>
                        <label class="block text-[10px] text-gray-400 uppercase font-semibold">Tutup</label>
                        <input type="time" name="jam_tutup[{{ $day }}]" value="{{ old('jam_tutup.'.$day, $existingJamTutup[$day] ?? $defaultClose[$day]) }}"
                               class="w-full border border-gray-300 rounded-lg px-2 py-1 text-xs focus:outline-none focus:border-[#076F82] focus:ring-0 transition-colors bg-white">
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- 5. Bagian Alamat & Titik Koordinat --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
            <h2 class="text-sm font-bold text-[#076F82] uppercase tracking-widest border-b border-gray-150 pb-3">
                <i class="fas fa-map-marked-alt mr-2"></i>5. Bagian Alamat & Titik Koordinat
            </h2>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Fisik Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="alamat_wisata" value="{{ old('alamat_wisata', $property->alamat_lengkap) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#076F82] focus:ring-0 transition-colors"
                           placeholder="Masukkan nama jalan, dusun/desa, kecamatan, kabupaten, kode pos" required>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Garis Lintang (Latitude)</label>
                        <input type="text" name="latitude" value="{{ old('latitude', $property->latitude) }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#076F82] focus:ring-0 transition-colors font-mono"
                               placeholder="Contoh: -2.5489">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Garis Bujur (Longitude)</label>
                        <input type="text" name="longitude" value="{{ old('longitude', $property->longitude) }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#076F82] focus:ring-0 transition-colors font-mono"
                               placeholder="Contoh: 118.0149">
                    </div>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('properties.ptw') }}" class="border border-gray-300 text-gray-600 hover:bg-gray-50 font-semibold px-6 py-2.5 rounded-xl transition-colors text-sm">
                Batal
            </a>
            <button type="submit" class="bg-[#076F82] hover:bg-[#065A6A] text-white font-bold px-8 py-2.5 rounded-xl transition-colors text-sm flex items-center gap-2">
                <i class="fas fa-save"></i>
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function previewFiles(input) {
        const preview = document.getElementById('fotoPreview');
        preview.innerHTML = '';
        if (input.files) {
            Array.from(input.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const div = document.createElement('div');
                    div.className = 'relative rounded-lg overflow-hidden border border-gray-200 aspect-square bg-gray-50';
                    div.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        }
    }
</script>
@endpush
@endsection
