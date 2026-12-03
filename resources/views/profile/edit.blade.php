@extends('layouts.app')

@section('title', 'Pengaturan Profil')
@section('page-eyebrow', 'Identitas & Keamanan Akun')
@section('page-title', 'Pengaturan Profil')
@section('page-subtitle', 'Kelola informasi pribadi, unit kerja, serta kata sandi akun Anda.')

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <div class="editorial-card p-6 sm:p-8 lg:col-span-7">
        <p class="eyebrow">Data Diri</p>
        <h2 class="mt-1 font-editorial text-2xl text-[#153D32]">Informasi Pribadi</h2>
        <p class="mt-1 text-xs text-[#20251F]/65">Peran akun: <strong class="text-[#153D32]">{{ $user->roleLabel() }}</strong></p>

        <form method="POST" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="input-label">Nama Lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="input-field">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="identity_number" class="input-label">NIP / NIDN / NIM</label>
                    <input id="identity_number" name="identity_number" type="text" value="{{ old('identity_number', $user->identity_number) }}" class="input-field">
                </div>
                <div>
                    <label for="phone" class="input-label">Nomor Telepon / WhatsApp</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" class="input-field">
                </div>
            </div>

            <div>
                <label for="email" class="input-label">Email Institusi</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="input-field">
            </div>

            <div>
                <label for="unit" class="input-label">Unit / Bagian / Program Studi</label>
                <input id="unit" name="unit" type="text" value="{{ old('unit', $user->unit) }}" class="input-field">
            </div>

            <div class="pt-2">
                <button type="submit" class="btn-primary">
                    <i data-lucide="save" class="h-4 w-4 text-[#FFDF16]"></i>
                    <span>Simpan Perubahan Profil</span>
                </button>
            </div>
        </form>
    </div>

    <div class="editorial-card p-6 sm:p-8 lg:col-span-5 self-start">
        <p class="eyebrow">Keamanan</p>
        <h2 class="mt-1 font-editorial text-2xl text-[#153D32]">Ubah Kata Sandi</h2>
        <p class="mt-1 text-xs text-[#20251F]/65">Gunakan kata sandi minimal 8 karakter yang kuat.</p>

        <form method="POST" action="{{ route('profile.password') }}" class="mt-5 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="input-label">Kata Sandi Saat Ini</label>
                <input id="current_password" name="current_password" type="password" required class="input-field">
            </div>

            <div>
                <label for="password" class="input-label">Kata Sandi Baru</label>
                <input id="password" name="password" type="password" required class="input-field">
            </div>

            <div>
                <label for="password_confirmation" class="input-label">Konfirmasi Kata Sandi Baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required class="input-field">
            </div>

            <div class="pt-2">
                <button type="submit" class="btn-accent">
                    <i data-lucide="key-round" class="h-4 w-4"></i>
                    <span>Perbarui Kata Sandi</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
