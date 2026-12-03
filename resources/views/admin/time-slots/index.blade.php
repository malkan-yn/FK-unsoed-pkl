@extends('layouts.app')

@section('title', 'Manajemen Slot Waktu')
@section('page-eyebrow', 'Konfigurasi Jadwal Baku')
@section('page-title', 'Manajemen Slot Waktu')
@section('page-subtitle', 'Konfigurasi nama slot, jam mulai/selesai, urutan tampil, dan status aktif slot booking.')

@section('content')
<div class="grid gap-6 lg:grid-cols-12" x-data="{ editSlot: null }">
    <div class="editorial-card p-6 lg:col-span-4 self-start">
        <p class="eyebrow" x-text="editSlot ? 'Sunting Slot' : 'Tambah Slot'"></p>
        <h2 class="mt-1 font-editorial text-2xl text-[#153D32]" x-text="editSlot ? 'Edit Slot Waktu' : 'Tambah Slot Waktu'"></h2>
        <p class="mt-1 text-xs text-[#20251F]/65">Pastikan jam mulai lebih kecil dari jam selesai dan tidak bertabrakan dengan slot lain.</p>

        <form method="POST"
              :action="editSlot ? `{{ url('/admin/time-slots') }}/${editSlot.id}` : '{{ route('admin.time-slots.store') }}'"
              class="mt-5 space-y-4">
            @csrf
            <template x-if="editSlot">
                <input type="hidden" name="_method" value="PUT">
            </template>

            <div>
                <label for="name" class="input-label">Nama Slot</label>
                <input id="name" name="name" type="text" required
                       :value="editSlot ? editSlot.name : '{{ old('name') }}'"
                       placeholder="Contoh: Slot 6" class="input-field">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="start_time" class="input-label">Jam Mulai</label>
                    <input id="start_time" name="start_time" type="time" required
                           :value="editSlot ? editSlot.start_time : '{{ old('start_time', '07:00') }}'"
                           class="input-field">
                </div>
                <div>
                    <label for="end_time" class="input-label">Jam Selesai</label>
                    <input id="end_time" name="end_time" type="time" required
                           :value="editSlot ? editSlot.end_time : '{{ old('end_time', '09:00') }}'"
                           class="input-field">
                </div>
            </div>

            <div>
                <label for="sort_order" class="input-label">Urutan Tampil</label>
                <input id="sort_order" name="sort_order" type="number" min="0" required
                       :value="editSlot ? editSlot.sort_order : '{{ old('sort_order', ($timeSlots->max('sort_order') ?? 0) + 1) }}'"
                       class="input-field">
            </div>

            <label class="inline-flex items-center gap-2 text-sm font-medium text-[#20251F] cursor-pointer">
                <input type="checkbox" name="is_active" value="1"
                       :checked="editSlot ? editSlot.is_active : true"
                       class="h-4 w-4 rounded border-[#20251F]/30 text-[#153D32]">
                <span>Slot aktif untuk pemesanan</span>
            </label>

            <div class="flex items-center gap-2 pt-2">
                <button type="submit" class="btn-primary flex-1 text-xs">
                    <span x-text="editSlot ? 'Simpan Perubahan' : 'Tambah Slot'"></span>
                </button>
                <button type="button" x-show="editSlot" @click="editSlot = null" class="btn-secondary text-xs">Batal</button>
            </div>
        </form>
    </div>

    <div class="editorial-card overflow-hidden lg:col-span-8">
        <div class="border-b border-[#20251F]/10 px-6 py-4">
            <h3 class="font-editorial text-xl text-[#153D32]">Daftar Master Slot Waktu</h3>
            <p class="text-xs text-[#20251F]/60">Slot ini digunakan di seluruh formulir pengajuan booking dan pemeriksaan ketersediaan.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#F6F4EC] text-[11px] font-bold uppercase tracking-wider text-[#153D32]">
                    <tr>
                        <th class="px-5 py-3.5">Urutan</th>
                        <th class="px-5 py-3.5">Nama Slot</th>
                        <th class="px-5 py-3.5">Rentang Waktu</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#20251F]/10">
                    @forelse($timeSlots as $slot)
                        <tr class="hover:bg-[#F6F4EC]/45">
                            <td class="px-5 py-4 font-mono text-xs font-bold text-[#285B47]">#{{ $slot->sort_order }}</td>
                            <td class="px-5 py-4 font-bold text-[#153D32]">{{ $slot->name }}</td>
                            <td class="px-5 py-4 font-mono text-xs font-bold text-[#20251F]">{{ $slot->formattedRange() }}</td>
                            <td class="px-5 py-4">
                                <form method="POST" action="{{ route('admin.time-slots.toggle', $slot) }}">
                                    @csrf
                                    <button type="submit" class="inline-flex rounded-full px-3 py-0.5 text-xs font-bold transition cursor-pointer {{ $slot->is_active ? 'bg-[#285B47]/12 text-[#153D32] hover:bg-[#285B47]/20' : 'bg-[#20251F]/10 text-[#20251F]/60 hover:bg-[#20251F]/20' }}">
                                        {{ $slot->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button"
                                            @click="editSlot = {{ Js::from([
                                                'id' => $slot->id,
                                                'name' => $slot->name,
                                                'start_time' => $slot->startTimeShort(),
                                                'end_time' => $slot->endTimeShort(),
                                                'sort_order' => $slot->sort_order,
                                                'is_active' => $slot->is_active,
                                            ]) }}"
                                            class="btn-secondary px-3.5 py-1.5 text-xs">Edit</button>
                                    <form method="POST" action="{{ route('admin.time-slots.destroy', $slot) }}" onsubmit="return confirm('Hapus slot waktu ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger px-3.5 py-1.5 text-xs">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-xs text-[#20251F]/60">Belum ada slot waktu terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
