@extends('layouts.app')

@section('title', $room->exists ? 'Edit Ruangan' : 'Tambah Ruangan')
@section('page-eyebrow', 'Master Ruang Akademik')
@section('page-title', $room->exists ? 'Edit Ruangan: ' . $room->name : 'Tambah Ruangan Baru')
@section('page-subtitle', 'Atur kapasitas, jenis ruangan, fasilitas, foto ruang, dan status operasional.')

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="mb-4">
        <a href="{{ route('admin.rooms.index') }}" class="btn-secondary px-4 py-2 text-xs">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i> Kembali ke Manajemen Ruangan
        </a>
    </div>

    <form method="POST"
          action="{{ $room->exists ? route('admin.rooms.update', $room) : route('admin.rooms.store') }}"
          enctype="multipart/form-data"
          class="editorial-card space-y-5 p-6 sm:p-8">
        @csrf
        @if($room->exists)
            @method('PUT')
        @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="building_id" class="input-label">Gedung</label>
                <select id="building_id" name="building_id" required class="input-field">
                    <option value="">Pilih Gedung</option>
                    @foreach($buildings as $building)
                        <option value="{{ $building->id }}" @selected(old('building_id', $room->building_id) == $building->id)>{{ $building->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="code" class="input-label">Kode Ruangan</label>
                <input id="code" name="code" type="text" value="{{ old('code', $room->code) }}" required placeholder="A-101" class="input-field font-mono">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="sm:col-span-2">
                <label for="name" class="input-label">Nama Ruangan</label>
                <input id="name" name="name" type="text" value="{{ old('name', $room->name) }}" required placeholder="Auditorium Utama" class="input-field">
            </div>
            <div>
                <label for="floor" class="input-label">Lantai</label>
                <input id="floor" name="floor" type="text" value="{{ old('floor', $room->floor) }}" placeholder="Lantai 1" class="input-field">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label for="room_type" class="input-label">Jenis Ruangan</label>
                <select id="room_type" name="room_type" required class="input-field">
                    @foreach($roomTypes as $k => $v)
                        <option value="{{ $k }}" @selected(old('room_type', $room->room_type) == $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="capacity" class="input-label">Kapasitas (Orang)</label>
                <input id="capacity" name="capacity" type="number" min="1" max="2000" value="{{ old('capacity', $room->capacity) }}" required class="input-field">
            </div>
            <div>
                <label for="status" class="input-label">Status Operasional</label>
                <select id="status" name="status" required class="input-field">
                    @foreach($statuses as $k => $v)
                        <option value="{{ $k }}" @selected(old('status', $room->status) == $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="description" class="input-label">Deskripsi Ruangan</label>
            <textarea id="description" name="description" rows="3" class="input-field">{{ old('description', $room->description) }}</textarea>
        </div>

        <div>
            <span class="input-label">Fasilitas Tersedia</span>
            @php $selectedFacilities = old('facilities', $room->exists ? $room->facilities->pluck('id')->all() : []); @endphp
            <div class="mt-2 grid gap-2.5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($facilities as $facility)
                    <label class="flex items-center gap-2.5 rounded-xl border border-[#20251F]/12 bg-[#F6F4EC]/45 px-3 py-2.5 text-xs font-medium text-[#20251F] hover:border-[#153D32] cursor-pointer">
                        <input type="checkbox" name="facilities[]" value="{{ $facility->id }}" @checked(in_array($facility->id, $selectedFacilities)) class="h-4 w-4 rounded border-[#20251F]/30 text-[#153D32]">
                        <span>{{ $facility->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <label for="image" class="input-label">Foto Ruangan (JPG/PNG/WEBP, Maks 2MB)</label>
            @if($room->imageUrl())
                <div class="mb-3 flex items-center gap-4">
                    <img src="{{ $room->imageUrl() }}" alt="{{ $room->name }}" class="h-20 w-32 rounded-xl border border-[#20251F]/15 object-cover">
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-rose-700 cursor-pointer">
                        <input type="checkbox" name="remove_image" value="1" class="h-4 w-4 rounded border-rose-300 text-rose-700">
                        <span>Hapus foto saat ini</span>
                    </label>
                </div>
            @endif
            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-[#20251F]/70 file:mr-4 file:rounded-full file:border-0 file:bg-[#153D32] file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-[#285B47]">
        </div>

        <div class="flex items-center justify-end gap-3 border-t border-[#20251F]/10 pt-4">
            <a href="{{ route('admin.rooms.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">
                <i data-lucide="save" class="h-4 w-4 text-[#FFDF16]"></i>
                <span>{{ $room->exists ? 'Simpan Perubahan' : 'Simpan Ruangan' }}</span>
            </button>
        </div>
    </form>
</div>
@endsection
