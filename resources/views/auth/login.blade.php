@extends('layouts.guest')

@section('title', 'Masuk Sistem')

@section('content')
<div class="grid min-h-screen lg:grid-cols-12">
    <!-- Left Deep Forest Institutional Editorial Panel -->
    <div class="relative hidden flex-col justify-between overflow-hidden bg-[#153D32] bg-scientific-grid-dark p-12 text-[#F6F4EC] lg:col-span-5 lg:flex xl:p-14">
        <svg viewBox="0 0 400 400" fill="none" class="pointer-events-none absolute -right-24 -bottom-24 h-96 w-96 opacity-15" aria-hidden="true">
            <circle cx="200" cy="200" r="160" stroke="#F6F4EC" stroke-width="1.2"/>
            <circle cx="200" cy="200" r="110" stroke="#FFDF16" stroke-width="1"/>
            <path d="M200 40V360M40 200H360" stroke="#F6F4EC" stroke-width="0.8" stroke-dasharray="4 4"/>
        </svg>

        <div class="relative">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <x-brand-mark size="md" :light="true" />
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-[#FFDF16]">FK UNSOED</p>
                    <p class="text-xs font-semibold text-[#F6F4EC]/85">Space Reservation System</p>
                </div>
            </a>

            <h1 class="mt-14 font-editorial text-5xl leading-[0.98] text-white">
                Medical Space.<br>
                <span class="italic text-[#FFDF16]">Curated Precision.</span>
            </h1>
            <p class="mt-5 max-w-md text-sm leading-relaxed text-[#F6F4EC]/75">
                Portal terpadu peminjaman ruang kuliah, ruang tutorial, ruang seminar, laboratorium biomedik, OSCE center, dan auditorium Fakultas Kedokteran Universitas Jenderal Soedirman.
            </p>
        </div>

        <div class="relative space-y-4 border-t border-white/15 pt-6 text-xs text-[#F6F4EC]/75">
            <div class="flex items-center gap-3">
                <span class="h-2 w-2 rounded-full bg-[#FFDF16]"></span>
                <span>Slot waktu baku dengan kunci transaksi anti double-booking</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="h-2 w-2 rounded-full bg-[#FFDF16]"></span>
                <span>Persetujuan berjenjang oleh Admin Fakultas &amp; jejak audit lengkap</span>
            </div>
        </div>
    </div>

    <!-- Right Warm Ivory Login Canvas -->
    <div class="flex flex-col justify-center bg-[#F6F4EC] px-6 py-12 sm:px-12 lg:col-span-7 xl:px-24">
        <div class="mx-auto w-full max-w-md">
            <div class="mb-8 flex items-center justify-between lg:hidden">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <x-brand-mark size="sm" />
                    <span class="text-xs font-extrabold uppercase tracking-[0.16em] text-[#153D32]">FK UNSOED</span>
                </a>
                <a href="{{ route('home') }}" class="text-xs font-semibold text-[#285B47]">Beranda</a>
            </div>

            <p class="eyebrow">Akses Sivitas Akademika</p>
            <h2 class="mt-2 font-editorial text-4xl text-[#153D32]">Masuk ke Akun Anda</h2>
            <p class="mt-2 text-sm text-[#20251F]/65">Silakan masuk menggunakan kredensial institusi FK UNSOED.</p>

            <div class="mt-6">
                <x-alert-banner />
            </div>

            <form method="POST" action="{{ route('login.attempt') }}" class="editorial-card mt-4 space-y-5 p-7 sm:p-8">
                @csrf

                <div>
                    <label for="email" class="input-label">Email Institusi</label>
                    <div class="relative">
                        <input id="email"
                               name="email"
                               type="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               placeholder="nama@fk.unsoed.ac.id"
                               class="input-field pl-10">
                        <i data-lucide="mail" class="pointer-events-none absolute top-3 left-3.5 h-4 w-4 text-[#20251F]/40"></i>
                    </div>
                </div>

                <div>
                    <label for="password" class="input-label">Kata Sandi</label>
                    <div class="relative">
                        <input id="password"
                               name="password"
                               type="password"
                               required
                               placeholder="Masukkan kata sandi"
                               class="input-field pl-10">
                        <i data-lucide="lock" class="pointer-events-none absolute top-3 left-3.5 h-4 w-4 text-[#20251F]/40"></i>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-[#20251F]/75 cursor-pointer">
                        <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-[#20251F]/30 text-[#153D32] focus:ring-[#285B47]">
                        <span>Ingat sesi saya</span>
                    </label>
                </div>

                <button type="submit" class="btn-primary w-full py-3">
                    <span>Masuk ke Portal</span>
                    <i data-lucide="arrow-right" class="h-4 w-4 text-[#FFDF16]"></i>
                </button>
            </form>

            <!-- Demo Accounts Reference -->
            <div class="mt-6 rounded-2xl border border-[#20251F]/12 bg-white/80 p-4 text-xs text-[#20251F]/75">
                <p class="flex items-center gap-1.5 font-bold text-[#153D32]">
                    <i data-lucide="info" class="h-4 w-4 text-[#285B47]"></i>
                    <span>Akun Demonstrasi Lokal (Password: <code class="rounded bg-[#F6F4EC] px-1.5 py-0.5 font-mono text-[#153D32]">password</code>)</span>
                </p>
                <div class="mt-3 grid gap-2 sm:grid-cols-3">
                    <div class="rounded-xl bg-[#F6F4EC] p-2.5 border border-[#20251F]/10">
                        <p class="font-bold text-[#153D32]">Admin</p>
                        <p class="truncate font-mono text-[10px] mt-0.5">admin@fk.unsoed.ac.id</p>
                    </div>
                    <div class="rounded-xl bg-[#F6F4EC] p-2.5 border border-[#20251F]/10">
                        <p class="font-bold text-[#153D32]">Dosen / Staff</p>
                        <p class="truncate font-mono text-[10px] mt-0.5">dosen@fk.unsoed.ac.id</p>
                    </div>
                    <div class="rounded-xl bg-[#F6F4EC] p-2.5 border border-[#20251F]/10">
                        <p class="font-bold text-[#153D32]">Mahasiswa</p>
                        <p class="truncate font-mono text-[10px] mt-0.5">mahasiswa@mhs.unsoed.ac.id</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
