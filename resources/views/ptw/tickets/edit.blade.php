@extends('layouts.ptw')

@section('title', 'Edit Tiket - Wanderlust Partner')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
    body, html, input, select, textarea, button { font-family: 'Inter', sans-serif !important; }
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
        <div class="flex items-center gap-4">
            <a href="{{ route('properties.ptw.tickets', $property->id) }}" class="w-10 h-10 rounded-xl bg-white border border-gray-200 flex items-center justify-center text-gray-500 hover:text-[#076F82] hover:border-[#076F82] transition-colors">
                <i class="fas fa-arrow-left text-sm"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Edit Paket Tiket</h1>
                <p class="text-gray-500 text-sm mt-0.5">Perbarui tiket <span class="text-[#076F82] font-semibold">{{ $ticket->nama_tiket }}</span> untuk <span class="font-medium text-gray-600">{{ $property->nama_tempat }}</span></p>
            </div>
        </div>
    </div>

    <form action="{{ route('tickets.ptw.update', $ticket->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        {{-- Section 1: Kategori Pengunjung --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
            <h2 class="text-sm font-bold text-[#076F82] uppercase tracking-widest border-b border-gray-100 pb-3">
                <i class="fas fa-users mr-2"></i>1. Kategori Pengunjung
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Destinasi (readonly) --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Destinasi Wisata</label>
                    <div class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-500 font-medium flex items-center gap-2">
                        <i class="fas fa-map-marker-alt text-[#076F82]"></i>
                        {{ $property->nama_tempat }}
                    </div>
                    <p class="text-[11px] text-gray-400 mt-1"><i class="fas fa-info-circle"></i> Tiket ini otomatis terikat pada destinasi di atas.</p>
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori Pengunjung <span class="text-red-500">*</span></label>
                    <select name="kategori" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:border-[#076F82] focus:ring-0 transition-colors appearance-none">
                        <option value="" disabled>-- Pilih Kategori --</option>
                        <option value="Dewasa"            {{ old('kategori', $ticket->kategori) == 'Dewasa' ? 'selected' : '' }}>Dewasa</option>
                        <option value="Anak-anak"         {{ old('kategori', $ticket->kategori) == 'Anak-anak' ? 'selected' : '' }}>Anak-anak</option>
                        <option value="Turis Mancanegara" {{ old('kategori', $ticket->kategori) == 'Turis Mancanegara' ? 'selected' : '' }}>Turis Mancanegara</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Section 2: Detail & Penentuan Harga --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
            <h2 class="text-sm font-bold text-[#076F82] uppercase tracking-widest border-b border-gray-100 pb-3">
                <i class="fas fa-tag mr-2"></i>2. Detail & Penentuan Harga
            </h2>

            {{-- Nama Tiket --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Paket Tiket <span class="text-red-500">*</span></label>
                <input type="text" name="nama_tiket" value="{{ old('nama_tiket', $ticket->nama_tiket) }}" required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#076F82] focus:ring-0 transition-colors"
                       placeholder="Contoh: Tiket Masuk Dewasa, VIP Pass...">
            </div>

            {{-- Harga Side-by-Side --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Harga Reguler <span class="text-xs text-gray-400 font-normal">(Weekday)</span>
                        <span class="text-red-500">*</span>
                    </label>
                    <div class="relative flex items-center">
                        <span class="absolute left-3 text-sm font-bold text-[#076F82]">Rp</span>
                        <input type="number" name="harga" value="{{ old('harga', $ticket->harga) }}" required min="0"
                               class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-[#076F82] focus:ring-0 transition-colors"
                               placeholder="0">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Harga Libur <span class="text-xs text-gray-400 font-normal">(Weekend)</span>
                        <span class="text-gray-400 text-xs font-normal ml-1">— opsional</span>
                    </label>
                    <div class="relative flex items-center">
                        <span class="absolute left-3 text-sm font-bold text-amber-500">Rp</span>
                        <input type="number" name="harga_weekend" value="{{ old('harga_weekend', $ticket->harga_weekend) }}" min="0"
                               class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-[#076F82] focus:ring-0 transition-colors"
                               placeholder="0">
                    </div>
                    <p class="text-[11px] text-gray-400 mt-1"><i class="fas fa-info-circle"></i> Kosongkan jika harga weekend sama dengan weekday.</p>
                </div>
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Ketentuan & Deskripsi Tiket <span class="text-red-500">*</span></label>
                <textarea name="deskripsi" rows="4" required
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#076F82] focus:ring-0 transition-colors resize-none"
                          placeholder="Sebutkan fasilitas tiket, syarat khusus, jam berlaku, dll...">{{ old('deskripsi', $ticket->deskripsi) }}</textarea>
            </div>
        </div>

        {{-- Section 3: Manajemen Kuota --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
            <h2 class="text-sm font-bold text-[#076F82] uppercase tracking-widest border-b border-gray-100 pb-3">
                <i class="fas fa-layer-group mr-2"></i>3. Manajemen Kuota
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Stok Kuota Harian <span class="text-red-500">*</span></label>
                    <input type="number" name="jumlah" value="{{ old('jumlah', $ticket->jumlah) }}" required min="0"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#076F82] focus:ring-0 transition-colors"
                           placeholder="0">
                    <p class="text-[11px] text-gray-400 mt-1"><i class="fas fa-info-circle"></i> Jumlah maksimum tiket yang tersedia untuk dipesan.</p>
                </div>

                {{-- Foto Tiket --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Foto / Brosur Tiket <span class="text-gray-400 text-xs font-normal">— opsional</span></label>
                    <div class="flex items-center gap-4 p-4 border-2 border-dashed border-gray-300 rounded-xl hover:border-[#076F82] transition-colors">
                        @php
                            $ticketPhotoUrl = \App\Support\MediaUrl::resolve($ticket->foto_tiket, ['images/tickets']);
                        @endphp
                        <div class="w-16 h-16 bg-gray-50 rounded-xl overflow-hidden border border-gray-200 flex items-center justify-center flex-shrink-0">
                            <img id="ticket-preview"
                                 src="{{ $ticketPhotoUrl ?? '' }}"
                                 class="w-full h-full object-cover {{ $ticketPhotoUrl ? '' : 'hidden' }}"
                                 alt="Preview">
                            <i id="ticket-icon" class="fas fa-image text-gray-300 text-2xl {{ $ticketPhotoUrl ? 'hidden' : '' }}"></i>
                        </div>
                        <div>
                            <input type="file" name="foto_tiket" accept="image/jpeg,image/png,image/jpg,image/webp"
                                   class="block text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#076F82]/10 file:text-[#076F82] hover:file:bg-[#076F82]/20 cursor-pointer"
                                   onchange="previewTicketImage(this)">
                            <p class="text-[11px] text-gray-400 mt-1">Biarkan kosong jika tidak ingin mengubah foto. JPG, PNG, WEBP. Maks. 2MB.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 4: Status Aktifasi Tiket --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <h2 class="text-sm font-bold text-[#076F82] uppercase tracking-widest border-b border-gray-100 pb-3 mb-4">
                <i class="fas fa-toggle-on mr-2"></i>4. Status Aktifasi Tiket
            </h2>
            <div class="flex items-center justify-between p-4 bg-gray-50 border border-gray-200 rounded-xl">
                <div class="space-y-1">
                    <h3 class="text-sm font-bold text-gray-800">Aktifkan Paket Tiket</h3>
                    <p class="text-xs text-gray-400">Tiket akan langsung dapat dipesan oleh pengunjung jika diaktifkan.</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer select-none">
                    <input type="hidden" name="status_aktif" value="0">
                    <input type="checkbox" name="status_aktif" value="1"
                           {{ old('status_aktif', $ticket->status_aktif ?? $ticket->is_active) ? 'checked' : '' }}
                           class="sr-only peer">
                    <div class="w-12 h-6 bg-gray-300 peer-focus:outline-none rounded-full peer
                                peer-checked:bg-[#076F82]
                                after:content-[''] after:absolute after:top-[3px] after:left-[3px]
                                after:bg-white after:border after:border-gray-300 after:rounded-full
                                after:h-[18px] after:w-[18px] after:transition-all
                                peer-checked:after:translate-x-6 peer-checked:after:border-white">
                    </div>
                </label>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('properties.ptw.tickets', $property->id) }}" class="border border-gray-300 text-gray-600 hover:bg-gray-50 font-semibold px-6 py-2.5 rounded-xl transition-colors text-sm">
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
    function previewTicketImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('ticket-preview');
                const icon = document.getElementById('ticket-icon');
                img.src = e.target.result;
                img.classList.remove('hidden');
                icon.classList.add('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
@endsection
