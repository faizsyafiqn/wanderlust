@extends('layouts.admin')

@section('content')
{{-- Global Inter Font --}}
<style>
    body { font-family: 'Inter', sans-serif; }
</style>

<div class="max-w-7xl mx-auto py-8" x-data="{ open: false, blockUserId: null }">
    <div class="bg-white border border-gray-200 rounded-xl p-6">
        {{-- Header & Filters --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
            <h1 class="text-2xl font-semibold text-gray-800 mb-3 md:mb-0">Manajemen Pengguna</h1>
            <div class="flex items-center space-x-3">
                {{-- Role Capsules --}}
                @php
                    $roles = ['wisatawan' => 'Wisatawan', 'admin' => 'Admin', 'pemilik' => 'Pemilik'];
                @endphp
                @foreach($roles as $key => $label)
                    @php $active = request('role') === $key; @endphp
                    <a href="{{ route('admin.users.index', array_merge(request()->except('page'), ['role' => $key])) }}"
                       class="{{ $active ? 'bg-[#076F82] text-white' : 'bg-gray-100 text-gray-700' }}
                              px-4 py-1.5 rounded-full hover:bg-gray-200 transition-colors">
                        {{ $label }}
                    </a>
                @endforeach
                {{-- Search Box --}}
                <form method="GET" action="{{ route('admin.users.index') }}" class="relative">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nama atau email…"
                           class="border border-gray-300 rounded-lg px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-[#054454]"/>
                    {{-- Preserve role filter when searching --}}
                    @if(request('role'))
                        <input type="hidden" name="role" value="{{ request('role') }}"/>
                    @endif
                </form>
            </div>
        </div>

        {{-- Users Table --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Peran</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                @forelse($users as $user)
                    <tr>
                        <td class="px-4 py-2">{{ $user->name }}</td>
                        <td class="px-4 py-2">{{ $user->email }}</td>
                        <td class="px-4 py-2 capitalize">{{ $user->role }}</td>
                        <td class="px-4 py-2">
                            @php
                                $status = $user->status ?? 'aktif';
                            @endphp
                            @if($status === 'aktif')
                                <span class="inline-block bg-green-50 text-green-600 border border-green-200 px-2.5 py-1 rounded-full text-xs font-semibold">Aktif</span>
                            @elseif($status === 'suspended')
                                <span class="inline-block bg-rose-50 text-rose-600 border border-rose-200 px-2.5 py-1 rounded-full text-xs font-semibold">Ditangguhkan</span>
                            @else
                                <span class="inline-block bg-amber-50 text-amber-600 border border-amber-200 px-2.5 py-1 rounded-full text-xs font-semibold">{{ ucfirst($status) }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 text-center">
                            <a href="{{ route('admin.users.show', $user->id_user) }}" class="bg-[#054454] text-white px-3 py-1 rounded-lg hover:bg-[#076F82] transition-colors mr-2">Tinjau Akun</a>
                            @if($status === 'suspended')
                                <form method="POST" action="{{ route('admin.unblockUser', $user->id_user) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin membuka blokir akun ini?');">
                                    @csrf
                                    <button type="submit" class="bg-emerald-600 text-white hover:bg-emerald-700 px-3 py-1.5 rounded-xl text-xs font-medium">Aktifkan Akun</button>
                                </form>
                            @else
                                <button type="button"
                                        @click="open = true; blockUserId = {{ $user->id_user }}"
                                        class="bg-rose-600 text-white px-3 py-1 rounded-lg hover:bg-rose-700 transition-colors">
                                    Blokir
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-4 text-center text-gray-500">Tidak ada pengguna.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">{{ $users->links() }}</div>
    </div>

    {{-- Block User Modal (shadow‑free) --}}
<div x-show="open" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-30" style="display:none;">
    <div class="bg-white border border-gray-200 rounded-xl p-6 w-full max-w-md mx-4" @click.away="open = false">
        <h2 class="text-lg font-semibold mb-3">Alasan Pemblokiran</h2>
        <form method="POST" :action="'{{ route('admin.blockUser', ['id' => 'ID_PENGGUNA']) }}'.replace('ID_PENGGUNA', blockUserId)">
            @csrf
            <div class="mb-4">
                <textarea name="alasan_pemblokiran" rows="4" required
                          class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-[#054454]"></textarea>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" @click="open = false"
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 bg-rose-600 text-white rounded-lg hover:bg-rose-700 transition-colors">
                    Blokir
                </button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
