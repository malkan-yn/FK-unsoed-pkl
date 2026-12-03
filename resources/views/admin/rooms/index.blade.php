@extends('layouts.app')

@section('title', 'Manajemen Ruangan')
@section('page-eyebrow', 'Master Ruang Akademik')
@section('page-title', 'Manajemen Ruangan')
@section('page-subtitle', 'Kelola seluruh ruangan, foto, kapasitas, jenis, fasilitas, dan status operasional.')

@section('content')
<div class="space-y-6">
    <div class="editorial-card p-5">
        <form method="GET" action="{{ route('admin.rooms.index') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / kode..." class="input-field py-2 text-xs">
            <select name="building_id" class="input-field py-2 text-xs">
                <option value="">Semua Gedung</option>
                @foreach($buildings as $building)
                    <option value="{{ $building->id }}" @selected(request('building_id') == $building->id)>{{ $building->name }}</option>
                @endforeach
            </select>
            <select name="room_type" class="input-field py-2 text-xs">
                <option value="">Semua Jenis Ruangan</option>
                @foreach($roomTypes as $k => $v)
                    <option value="{{ $k }}" @selected(request('room_type') == $k)>{{ $v }}</option>
                @endforeach
            </select>
            <select name="status" class="input-field py-2 text-xs">
                <option value="">Semua Status</option>
                @foreach($statuses as $k => $v)
                    <option value="{{ $k }}" @selected(request('status') == $k)>{{ $v }}</option>
                @endforeach
            </select>
            <div class="flex items-center gap-2">
                <button type="submit" class="btn-secondary flex-1 py-2 text-xs">Filter</button>
                <a href="{{ route('admin.rooms.create') }}" class="btn-primary flex-1 py-2 text-xs">
                    <i data-lucide="plus" class="h-3.5 w-3.5 text-[#FFDF16]"></i> Tambah
                </a>
            </div>
        </form>
    </div>

    <div class="editorial-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#F6F4EC] text-[11px] font-bold uppercase tracking-wider text-[#153D32]">
                    <tr>
                        <th class="px-5 py-3.5">Ruangan</th>
                        <th class="px-5 py-3.5">Gedung</th>
                        <th class="px-5 py-3.5">Jenis</th>
                        <th class="px-5 py-3.5">Kapasitas</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#20251F]/10">
                    @forelse($rooms as $room)
                        <tr class="hover:bg-[#F6F4EC]/45">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-11 w-16 shrink-0 overflow-hidden rounded-xl border border-[#20251F]/10 bg-[#F6F4EC]">
                                        @if($room->imageUrl())
                                            <img src="{{ $room->imageUrl() }}" alt="{{ $room->name }}" class="h-full w-full object-cover">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center bg-[#153D32] font-mono text-[10px] font-bold text-[#FFDF16]">
                                                {{ $room->code }}
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-bold text-[#153D32]">{{ $room->name }}</p>
                                        <p class="font-mono text-xs text-[#285B47]">{{ $room->code }} &bull; {{ $room->facilities->count() }} fasilitas</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-xs text-[#20251F]/75">{{ $room->building?->name }}</td>
                            <td class="px-5 py-4 text-xs text-[#20251F]/75">{{ $room->roomTypeLabel() }}</td>
                            <td class="px-5 py-4 text-xs font-bold text-[#153D32]">{{ $room->capacity }} orang</td>
                            <td class="px-5 py-4">
                                <x-status-badge :status="$room->status" type="room" />
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('rooms.show', $room) }}" class="btn-secondary px-3 py-1.5 text-xs">Lihat</a>
                                    <a href="{{ route('admin.rooms.edit', $room) }}" class="btn-secondary px-3 py-1.5 text-xs">Edit</a>
                                    <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}" onsubmit="return confirm('Hapus ruangan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger px-3 py-1.5 text-xs">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-xs text-[#20251F]/60">Belum ada data ruangan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($rooms->hasPages())
            <div class="border-t border-[#20251F]/10 px-5 py-3">{{ $rooms->links() }}</div>
        @endif
    </div>
</div>
@endsection
