@extends('layouts.app')

@section('title', 'Master Fasilitas')
@section('page-eyebrow', 'Master Infrastruktur')
@section('page-title', 'Master Fasilitas Ruangan')
@section('page-subtitle', 'Kelola daftar fasilitas yang dapat dipasangkan ke setiap ruangan fakultas.')

@section('content')
<div class="grid gap-6 lg:grid-cols-12" x-data="{ editFacility: null }">
    <div class="editorial-card p-6 lg:col-span-4 self-start">
        <p class="eyebrow" x-text="editFacility ? 'Sunting Data' : 'Tambah Data'"></p>
        <h2 class="mt-1 font-editorial text-2xl text-[#153D32]" x-text="editFacility ? 'Edit Fasilitas' : 'Tambah Fasilitas'"></h2>
        <p class="mt-1 text-xs text-[#20251F]/65">Gunakan nama ikon Lucide (misal: monitor, wifi, mic, wind).</p>

        <form method="POST"
              :action="editFacility ? `{{ url('/admin/facilities') }}/${editFacility.id}` : '{{ route('admin.facilities.store') }}'"
              class="mt-5 space-y-4">
            @csrf
            <template x-if="editFacility">
                <input type="hidden" name="_method" value="PUT">
            </template>

            <div>
                <label for="name" class="input-label">Nama Fasilitas</label>
                <input id="name" name="name" type="text" required
                       :value="editFacility ? editFacility.name : '{{ old('name') }}'"
                       placeholder="Contoh: Proyektor LCD" class="input-field">
            </div>

            <div>
                <label for="icon" class="input-label">Nama Ikon (Lucide)</label>
                <input id="icon" name="icon" type="text"
                       :value="editFacility ? editFacility.icon : '{{ old('icon', 'check-circle') }}'"
                       placeholder="monitor" class="input-field font-mono text-xs">
            </div>

            <div>
                <label for="description" class="input-label">Keterangan</label>
                <input id="description" name="description" type="text"
                       :value="editFacility ? editFacility.description : '{{ old('description') }}'"
                       class="input-field">
            </div>

            <div class="flex items-center gap-2 pt-2">
                <button type="submit" class="btn-primary flex-1 text-xs">
                    <span x-text="editFacility ? 'Simpan Perubahan' : 'Tambah Fasilitas'"></span>
                </button>
                <button type="button" x-show="editFacility" @click="editFacility = null" class="btn-secondary text-xs">Batal</button>
            </div>
        </form>
    </div>

    <div class="editorial-card overflow-hidden lg:col-span-8">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#F6F4EC] text-[11px] font-bold uppercase tracking-wider text-[#153D32]">
                    <tr>
                        <th class="px-5 py-3.5">Fasilitas</th>
                        <th class="px-5 py-3.5">Ikon</th>
                        <th class="px-5 py-3.5">Dipakai</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#20251F]/10">
                    @forelse($facilities as $facility)
                        <tr class="hover:bg-[#F6F4EC]/45">
                            <td class="px-5 py-4">
                                <p class="font-bold text-[#153D32]">{{ $facility->name }}</p>
                                <p class="text-xs text-[#20251F]/60">{{ $facility->description ?: '-' }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#F6F4EC] px-3 py-1 font-mono text-xs text-[#153D32]">
                                    <i data-lucide="{{ $facility->icon ?: 'check-circle' }}" class="h-3.5 w-3.5 text-[#285B47]"></i>
                                    {{ $facility->icon ?: 'check-circle' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-xs font-bold text-[#20251F]">{{ $facility->rooms_count }} ruang</td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button"
                                            @click="editFacility = {{ Js::from($facility->only(['id', 'name', 'icon', 'description'])) }}"
                                            class="btn-secondary px-3.5 py-1.5 text-xs">Edit</button>
                                    <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" onsubmit="return confirm('Hapus fasilitas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger px-3.5 py-1.5 text-xs">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center text-xs text-[#20251F]/60">Belum ada data fasilitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($facilities->hasPages())
            <div class="border-t border-[#20251F]/10 px-5 py-3">{{ $facilities->links() }}</div>
        @endif
    </div>
</div>
@endsection
