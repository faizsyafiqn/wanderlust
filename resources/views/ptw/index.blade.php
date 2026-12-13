@extends('layouts.ptw')
@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Daftar Tempat Wisata Saya</h1>
        <a href="{{ route('ptw.wisata.create') }}" class="bg-[#076F82] text-white px-5 py-2 rounded-xl font-bold"> + Tambah Wisata </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="p-4">Foto</th>
                    <th class="p-4">Nama Wisata</th>
                    <th class="p-4">Kota</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($properties as $item)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-4"><img src="{{ \App\Support\MediaUrl::destination($item->foto_utama, $item->nama_tempat, $item->kategori) }}" class="w-20 h-12 object-cover rounded-lg shadow-sm"></td>
                    <td class="p-4 font-bold">{{ $item->nama_tempat }}</td>
                    <td class="p-4">{{ $item->lokasi_kota }}</td>
                    <td class="p-4">
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $item->status == 'Aktif' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td class="p-4 flex gap-4">
                        <a href="{{ route('ptw.wisata.edit', $item->id) }}" class="text-blue-500 hover:scale-110 transition"><i class="fas fa-edit"></i> Edit</a>
                        <form action="{{ route('ptw.wisata.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus wisata ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:scale-110 transition"><i class="fas fa-trash"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
