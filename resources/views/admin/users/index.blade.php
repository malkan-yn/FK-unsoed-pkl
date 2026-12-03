@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page-eyebrow', 'Direktori Sivitas Akademika')
@section('page-title', 'Manajemen Pengguna')
@section('page-subtitle', 'Kelola akun Admin Fakultas, Dosen/Staff, dan Mahasiswa FK UNSOED.')

@section('content')
<div class="space-y-6">
    <div class="editorial-card p-5">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3 flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, NIP/NIM, unit..." class="input-field py-2 text-xs sm:w-72">
                <select name="role" class="input-field py-2 text-xs sm:w-48">
                    <option value="">Semua Role</option>
                    @foreach($roles as $k => $v)
                        <option value="{{ $k }}" @selected(request('role') == $k)>{{ $v }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-secondary py-2 text-xs">Filter</button>
            </div>
            <a href="{{ route('admin.users.create') }}" class="btn-primary py-2 text-xs">
                <i data-lucide="user-plus" class="h-4 w-4 text-[#FFDF16]"></i>
                <span>Tambah Pengguna</span>
            </a>
        </form>
    </div>

    <div class="editorial-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#F6F4EC] text-[11px] font-bold uppercase tracking-wider text-[#153D32]">
                    <tr>
                        <th class="px-5 py-3.5">Pengguna</th>
                        <th class="px-5 py-3.5">NIP / NIM &amp; Unit</th>
                        <th class="px-5 py-3.5">Role</th>
                        <th class="px-5 py-3.5">Booking</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#20251F]/10">
                    @forelse($users as $u)
                        <tr class="hover:bg-[#F6F4EC]/45">
                            <td class="px-5 py-4">
                                <p class="font-bold text-[#153D32]">{{ $u->name }}</p>
                                <p class="text-xs text-[#20251F]/60">{{ $u->email }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs text-[#20251F]/75">
                                <p class="font-mono font-semibold">{{ $u->identity_number ?: '-' }}</p>
                                <p class="text-[#20251F]/60">{{ $u->unit ?: '-' }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold {{ $u->isAdmin() ? 'bg-[#153D32] text-[#FFDF16]' : ($u->isDosenStaff() ? 'bg-[#285B47]/15 text-[#153D32]' : 'bg-[#F6F4EC] text-[#20251F]') }}">
                                    {{ $u->roleLabel() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-xs font-bold text-[#153D32]">{{ $u->bookings_count }}</td>
                            <td class="px-5 py-4">
                                <form method="POST" action="{{ route('admin.users.toggle', $u) }}">
                                    @csrf
                                    <button type="submit" class="inline-flex rounded-full px-3 py-0.5 text-xs font-bold cursor-pointer {{ $u->is_active ? 'bg-[#285B47]/12 text-[#153D32]' : 'bg-rose-100 text-rose-800' }}">
                                        {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.users.edit', $u) }}" class="btn-secondary px-3.5 py-1.5 text-xs">Edit</a>
                                    @if(auth()->id() !== $u->id)
                                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus akun pengguna ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger px-3.5 py-1.5 text-xs">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-xs text-[#20251F]/60">Belum ada pengguna ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="border-t border-[#20251F]/10 px-5 py-3">{{ $users->links() }}</div>
        @endif
    </div>
</div>
@endsection
