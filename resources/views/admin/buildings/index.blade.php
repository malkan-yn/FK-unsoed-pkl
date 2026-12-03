@extends('layouts.app')

@section('title', 'Manajemen Gedung')
@section('page-eyebrow', 'Master Infrastruktur')
@section('page-title', 'Manajemen Gedung')
@section('page-subtitle', 'Kelola daftar gedung di lingkungan Fakultas Kedokteran UNSOED.')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <form method="GET" action="{{ route('admin.buildings.index') }}" class="flex w-full max-w-md items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau kode gedung..." class="input-field py-2 text-xs">
            <button type="submit" class="btn-secondary py-2 text-xs">Cari</button>
        </form>
        <a href="{{ route('admin.buildings.create') }}" class="btn-primary text-xs">
            <i data-lucide="plus" class="h-4 w-4 text-[#FFDF16]"></i>
            <span>Tambah Gedung</span>
        </a>
    </div>

    <div class="editorial-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#F6F4EC] text-[11px] font-bold uppercase tracking-wider text-[#153D32]">
                    <tr>
                        <th class="px-5 py-3.5">Kode</th>
                        <th class="px-5 py-3.5">Nama Gedung</th>
                        <th class="px-5 py-3.5">Lantai</th>
                        <th class="px-5 py-3.5">Ruangan</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#20251F]/10">
                    @forelse($buildings as $building)
                        <tr class="hover:bg-[#F6F4EC]/45">
                            <td class="px-5 py-4 font-mono text-xs font-bold text-[#153D32]">{{ $building->code }}</td>
                            <td class="px-5 py-4">
                                <p class="font-bold text-[#20251F]">{{ $building->name }}</p>
                                <p class="text-xs text-[#20251F]/60">{{ $building->address ?: '-' }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs text-[#20251F]/70">{{ $building->floors }} lantai</td>
                            <td class="px-5 py-4 text-xs font-bold text-[#153D32]">{{ $building->rooms_count }} ruang</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold {{ $building->is_active ? 'bg-[#285B47]/12 text-[#153D32]' : 'bg-[#20251F]/10 text-[#20251F]/60' }}">
                                    {{ $building->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.buildings.edit', $building) }}" class="btn-secondary px-3.5 py-1.5 text-xs">Edit</a>
                                    <form method="POST" action="{{ route('admin.buildings.destroy', $building) }}" onsubmit="return confirm('Hapus gedung ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger px-3.5 py-1.5 text-xs">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-xs text-[#20251F]/60">Belum ada data gedung.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($buildings->hasPages())
            <div class="border-t border-[#20251F]/10 px-5 py-3">{{ $buildings->links() }}</div>
        @endif
    </div>
</div>
@endsection
