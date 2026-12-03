@extends('layouts.app')

@section('title', $building->exists ? 'Edit Gedung' : 'Tambah Gedung')
@section('page-eyebrow', 'Master Infrastruktur')
@section('page-title', $building->exists ? 'Edit Data Gedung' : 'Tambah Gedung Baru')
@section('page-subtitle', 'Lengkapi informasi gedung fasilitas Fakultas Kedokteran UNSOED.')

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="mb-4">
        <a href="{{ route('admin.buildings.index') }}" class="btn-secondary px-4 py-2 text-xs">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i> Kembali
        </a>
    </div>

    <form method="POST"
          action="{{ $building->exists ? route('admin.buildings.update', $building) : route('admin.buildings.store') }}"
          class="editorial-card space-y-5 p-6 sm:p-8">
        @csrf
        @if($building->exists)
            @method('PUT')
        @endif

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label for="code" class="input-label">Kode Gedung</label>
                <input id="code" name="code" type="text" value="{{ old('code', $building->code) }}" required placeholder="GD-A" class="input-field font-mono">
            </div>
            <div class="sm:col-span-2">
                <label for="name" class="input-label">Nama Gedung</label>
                <input id="name" name="name" type="text" value="{{ old('name', $building->name) }}" required placeholder="Gedung Dekanat & Akademik" class="input-field">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label for="floors" class="input-label">Jumlah Lantai</label>
                <input id="floors" name="floors" type="number" min="1" max="30" value="{{ old('floors', $building->floors) }}" required class="input-field">
            </div>
            <div class="sm:col-span-2">
                <label for="address" class="input-label">Lokasi / Alamat</label>
                <input id="address" name="address" type="text" value="{{ old('address', $building->address) }}" placeholder="Jl. Dr. Gumbreg No. 1, Purwokerto" class="input-field">
            </div>
        </div>

        <div>
            <label for="description" class="input-label">Deskripsi</label>
            <textarea id="description" name="description" rows="3" class="input-field">{{ old('description', $building->description) }}</textarea>
        </div>

        <label class="inline-flex items-center gap-2.5 text-sm font-medium text-[#20251F] cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $building->is_active)) class="h-4 w-4 rounded border-[#20251F]/30 text-[#153D32]">
            <span>Gedung aktif dan ruangan dapat dipinjam</span>
        </label>

        <div class="flex items-center justify-end gap-3 border-t border-[#20251F]/10 pt-4">
            <a href="{{ route('admin.buildings.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">
                <i data-lucide="save" class="h-4 w-4 text-[#FFDF16]"></i>
                <span>{{ $building->exists ? 'Simpan Perubahan' : 'Simpan Gedung' }}</span>
            </button>
        </div>
    </form>
</div>
@endsection
