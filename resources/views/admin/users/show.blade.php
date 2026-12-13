@extends('layouts.admin')

@section('content')
<style>
    body { font-family: 'Inter', sans-serif; }
</style>

@php $status = $user->status ?? 'aktif'; @endphp

<div class="max-w-4xl mx-auto py-8" x-data="{ open: false }">



    {{-- User Identity Card --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6">
        <h2 class="text-2xl font-semibold text-gray-800 mb-4">Detail Akun Pengguna</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-gray-600"><span class="font-medium">Nama:</span> {{ $user->name }}</p>
                <p class="text-gray-600"><span class="font-medium">Email:</span> {{ $user->email }}</p>
                <p class="text-gray-600"><span class="font-medium">Peran:</span> {{ ucfirst($user->role) }}</p>
            </div>
            <div>
                <p class="text-gray-600"><span class="font-medium">Status:</span>
                    @if($status === 'aktif')
                        <span class="inline-block bg-green-50 text-green-600 border border-green-200 px-2.5 py-1 rounded-full text-xs font-semibold">Aktif</span>
                    @elseif($status === 'suspended')
                        <span class="inline-block bg-rose-50 text-rose-600 border border-rose-200 px-2.5 py-1 rounded-full text-xs font-semibold">Ditangguhkan</span>
                    @else
                        <span class="inline-block bg-amber-50 text-amber-600 border border-amber-200 px-2.5 py-1 rounded-full text-xs font-semibold">{{ ucfirst($status) }}</span>
                    @endif
                </p>
                @if($status === 'suspended')
                    <p class="text-gray-600 mt-2"><span class="font-medium">Alasan Pemblokiran:</span> {{ $user->alasan_pemblokiran }}</p>
                @endif
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="mt-4 flex space-x-3">
            <a href="{{ route('admin.users.index') }}" class="bg-[#054454] text-white px-4 py-2 rounded-lg hover:bg-[#076F82] transition-colors">Kembali</a>

            @if($status === 'suspended')
                {{-- Unblock: JS confirm then POST --}}
                <form method="POST" action="{{ route('admin.unblockUser', $user->id_user) }}" class="inline"
                      onsubmit="return confirm('Apakah Anda yakin ingin membuka blokir akun ini?');">
                    @csrf
                    <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition-colors text-sm font-medium">
                        Aktifkan Akun
                    </button>
                </form>
            @else
                {{-- Block: opens Alpine modal --}}
                <button type="button"
                        @click="open = true"
                        class="bg-rose-600 text-white px-4 py-2 rounded-lg hover:bg-rose-700 transition-colors text-sm font-medium">
                    Blokir
                </button>
            @endif
        </div>
    </div>

    {{-- Activity Log --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Log Aktivitas Sesi</h3>
        @if(isset($user->activities) && $user->activities->count())
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Waktu</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Detail</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach($user->activities as $activity)
                        <tr>
                            <td class="px-4 py-2">{{ $activity->created_at }}</td>
                            <td class="px-4 py-2">{{ $activity->type }}</td>
                            <td class="px-4 py-2">{{ $activity->description }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-500">Tidak ada aktivitas tercatat.</p>
        @endif
    </div>

    {{-- Block User Modal --}}
    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-30 z-50"
         style="display:none;">
        <div class="bg-white border border-gray-200 rounded-xl p-6 w-full max-w-md mx-4" @click.away="open = false">
            <h2 class="text-lg font-semibold mb-1 text-gray-800">Alasan Pemblokiran</h2>
            <p class="text-sm text-gray-500 mb-4">Isi alasan pemblokiran untuk akun <strong>{{ $user->name }}</strong>.</p>
            <form method="POST" action="{{ route('admin.blockUser', $user->id_user) }}">
                @csrf
                <div class="mb-4">
                    <textarea name="alasan_pemblokiran" rows="4" required
                              placeholder="Tulis alasan pemblokiran (minimal 10 karakter)..."
                              class="w-full border border-gray-300 rounded-lg p-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#054454] resize-none"></textarea>
                    @error('alasan_pemblokiran')
                        <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" @click="open = false"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors text-sm">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-rose-600 text-white rounded-lg hover:bg-rose-700 transition-colors text-sm font-medium">
                        Blokir Akun
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
