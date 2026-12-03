@extends('layouts.app')

@section('title', $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('page-eyebrow', 'Direktori Sivitas Akademika')
@section('page-title', $user->exists ? 'Edit Akun: ' . $user->name : 'Tambah Pengguna Baru')
@section('page-subtitle', 'Atur peran, unit kerja, dan kredensial akun sivitas akademika.')

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="mb-4">
        <a href="{{ route('admin.users.index') }}" class="btn-secondary px-4 py-2 text-xs">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i> Kembali
        </a>
    </div>

    <form method="POST"
          action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}"
          class="editorial-card space-y-5 p-6 sm:p-8">
        @csrf
        @if($user->exists)
            @method('PUT')
        @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="name" class="input-label">Nama Lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="input-field">
            </div>
            <div>
                <label for="identity_number" class="input-label">NIP / NIDN / NIM</label>
                <input id="identity_number" name="identity_number" type="text" value="{{ old('identity_number', $user->identity_number) }}" class="input-field">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="email" class="input-label">Email Institusi</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="input-field">
            </div>
            <div>
                <label for="role" class="input-label">Role Akses</label>
                <select id="role" name="role" required class="input-field">
                    @foreach($roles as $k => $v)
                        <option value="{{ $k }}" @selected(old('role', $user->role) == $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="unit" class="input-label">Unit / Bagian / Ormawa</label>
                <input id="unit" name="unit" type="text" value="{{ old('unit', $user->unit) }}" class="input-field">
            </div>
            <div>
                <label for="phone" class="input-label">Nomor Telepon / WhatsApp</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" class="input-field">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 border-t border-[#20251F]/10 pt-4">
            <div>
                <label for="password" class="input-label">{{ $user->exists ? 'Kata Sandi Baru (Opsional)' : 'Kata Sandi' }}</label>
                <input id="password" name="password" type="password" @if(!$user->exists) required @endif class="input-field">
            </div>
            <div>
                <label for="password_confirmation" class="input-label">Konfirmasi Kata Sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" @if(!$user->exists) required @endif class="input-field">
            </div>
        </div>

        <label class="inline-flex items-center gap-2.5 text-sm font-medium text-[#20251F] cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active)) class="h-4 w-4 rounded border-[#20251F]/30 text-[#153D32]">
            <span>Akun aktif (diizinkan masuk ke sistem)</span>
        </label>

        <div class="flex items-center justify-end gap-3 border-t border-[#20251F]/10 pt-4">
            <a href="{{ route('admin.users.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">
                <i data-lucide="save" class="h-4 w-4 text-[#FFDF16]"></i>
                <span>{{ $user->exists ? 'Simpan Perubahan' : 'Buat Akun' }}</span>
            </button>
        </div>
    </form>
</div>
@endsection
