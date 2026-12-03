@extends('layouts.app')

@section('title', 'Maintenance & Blokir Ruangan')
@section('page-eyebrow', 'Kontrol Ketersediaan')
@section('page-title', 'Manajemen Maintenance & Pemblokiran')
@section('page-subtitle', 'Blokir jadwal ruangan pada tanggal atau rentang waktu tertentu untuk pemeliharaan atau agenda khusus.')

@section('content')
<div class="grid gap-6 lg:grid-cols-12" x-data="{ editItem: null }">
    <div class="editorial-card p-6 lg:col-span-4 self-start">
        <p class="eyebrow" x-text="editItem ? 'Sunting Jadwal' : 'Blokir Ruangan'"></p>
        <h2 class="mt-1 font-editorial text-2xl text-[#153D32]" x-text="editItem ? 'Edit Jadwal Blokir' : 'Tambah Maintenance / Blokir'"></h2>
        <p class="mt-1 text-xs text-[#20251F]/65">Kosongkan jam mulai &amp; selesai jika pemblokiran berlaku seharian penuh.</p>

        <form method="POST"
              :action="editItem ? `{{ url('/admin/unavailabilities') }}/${editItem.id}` : '{{ route('admin.unavailabilities.store') }}'"
              class="mt-5 space-y-4">
            @csrf
            <template x-if="editItem">
                <input type="hidden" name="_method" value="PUT">
            </template>

            <div>
                <label for="room_id" class="input-label">Ruangan</label>
                <select id="room_id" name="room_id" required class="input-field" x-bind:value="editItem ? editItem.room_id : '{{ old('room_id') }}'">
                    <option value="">Pilih Ruangan</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}">{{ $room->code }} — {{ $room->name }} ({{ $room->building?->name }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="type" class="input-label">Jenis Pemblokiran</label>
                <select id="type" name="type" required class="input-field" x-bind:value="editItem ? editItem.type : '{{ old('type', 'maintenance') }}'">
                    @foreach($types as $k => $v)
                        <option value="{{ $k }}">{{ $v }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="start_date" class="input-label">Tanggal Mulai</label>
                    <input id="start_date" name="start_date" type="date" required
                           :value="editItem ? editItem.start_date : '{{ old('start_date', now()->toDateString()) }}'"
                           class="input-field">
                </div>
                <div>
                    <label for="end_date" class="input-label">Tanggal Selesai</label>
                    <input id="end_date" name="end_date" type="date" required
                           :value="editItem ? editItem.end_date : '{{ old('end_date', now()->toDateString()) }}'"
                           class="input-field">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="start_time" class="input-label">Jam Mulai (Opsional)</label>
                    <input id="start_time" name="start_time" type="time"
                           :value="editItem ? editItem.start_time : '{{ old('start_time') }}'"
                           class="input-field">
                </div>
                <div>
                    <label for="end_time" class="input-label">Jam Selesai (Opsional)</label>
                    <input id="end_time" name="end_time" type="time"
                           :value="editItem ? editItem.end_time : '{{ old('end_time') }}'"
                           class="input-field">
                </div>
            </div>

            <div>
                <label for="reason" class="input-label">Alasan / Keterangan</label>
                <textarea id="reason" name="reason" rows="3" required
                          x-text="editItem ? editItem.reason : '{{ old('reason') }}'"
                          placeholder="Contoh: Perbaikan AC & kalibrasi alat" class="input-field"></textarea>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <button type="submit" class="btn-primary flex-1 text-xs">
                    <span x-text="editItem ? 'Simpan Perubahan' : 'Simpan Pemblokiran'"></span>
                </button>
                <button type="button" x-show="editItem" @click="editItem = null" class="btn-secondary text-xs">Batal</button>
            </div>
        </form>
    </div>

    <div class="editorial-card overflow-hidden lg:col-span-8">
        <div class="border-b border-[#20251F]/10 p-4">
            <form method="GET" action="{{ route('admin.unavailabilities.index') }}" class="flex flex-wrap items-center gap-3">
                <select name="room_id" class="input-field w-full py-2 text-xs sm:w-56">
                    <option value="">Semua Ruangan</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}" @selected(request('room_id') == $room->id)>{{ $room->code }} — {{ $room->name }}</option>
                    @endforeach
                </select>
                <select name="type" class="input-field w-full py-2 text-xs sm:w-48">
                    <option value="">Semua Jenis</option>
                    @foreach($types as $k => $v)
                        <option value="{{ $k }}" @selected(request('type') == $k)>{{ $v }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-secondary py-2 text-xs">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#F6F4EC] text-[11px] font-bold uppercase tracking-wider text-[#153D32]">
                    <tr>
                        <th class="px-5 py-3.5">Ruangan</th>
                        <th class="px-5 py-3.5">Periode &amp; Jam</th>
                        <th class="px-5 py-3.5">Jenis &amp; Alasan</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#20251F]/10">
                    @forelse($unavailabilities as $item)
                        <tr class="hover:bg-[#F6F4EC]/45">
                            <td class="px-5 py-4">
                                <p class="font-bold text-[#153D32]">{{ $item->room?->name }}</p>
                                <p class="text-xs text-[#20251F]/60">{{ $item->room?->building?->name }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs text-[#20251F]/75 whitespace-nowrap">
                                <p class="font-bold text-[#20251F]">{{ $item->start_date->format('d M Y') }} – {{ $item->end_date->format('d M Y') }}</p>
                                <p class="text-[#20251F]/60">
                                    {{ $item->isFullDay() ? 'Seharian penuh' : substr((string) $item->start_time, 0, 5) . '–' . substr((string) $item->end_time, 0, 5) }}
                                </p>
                            </td>
                            <td class="px-5 py-4 text-xs">
                                <span class="inline-flex rounded-full bg-[#FFDF16]/40 px-2.5 py-0.5 font-bold text-[#20251F]">{{ $item->typeLabel() }}</span>
                                <p class="mt-1 text-[#20251F]/75">{{ $item->reason }}</p>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button"
                                            @click="editItem = {{ Js::from([
                                                'id' => $item->id,
                                                'room_id' => $item->room_id,
                                                'type' => $item->type,
                                                'start_date' => $item->start_date->toDateString(),
                                                'end_date' => $item->end_date->toDateString(),
                                                'start_time' => $item->start_time ? substr((string) $item->start_time, 0, 5) : '',
                                                'end_time' => $item->end_time ? substr((string) $item->end_time, 0, 5) : '',
                                                'reason' => $item->reason,
                                            ]) }}"
                                            class="btn-secondary px-3.5 py-1.5 text-xs">Edit</button>
                                    <form method="POST" action="{{ route('admin.unavailabilities.destroy', $item) }}" onsubmit="return confirm('Hapus jadwal pemblokiran ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger px-3.5 py-1.5 text-xs">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center text-xs text-[#20251F]/60">Belum ada jadwal maintenance atau pemblokiran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($unavailabilities->hasPages())
            <div class="border-t border-[#20251F]/10 px-5 py-3">{{ $unavailabilities->links() }}</div>
        @endif
    </div>
</div>
@endsection
