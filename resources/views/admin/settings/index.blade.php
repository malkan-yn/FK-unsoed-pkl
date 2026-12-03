@extends('layouts.app')

@section('title', 'Konfigurasi Sistem')
@section('page-eyebrow', 'Kebijakan & Pengaturan Dekanat')
@section('page-title', 'Konfigurasi Kebijakan & Notifikasi')
@section('page-subtitle', 'Sesuaikan kebijakan peminjaman fakultas dan preferensi notifikasi secara dinamis.')

@section('content')
@inject('settingService', 'App\Services\SettingService')

<div class="grid gap-6 lg:grid-cols-12">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6 lg:col-span-8">
        @csrf
        @method('PUT')

        <div class="editorial-card p-6 sm:p-8 space-y-4">
            <h2 class="font-editorial text-2xl text-[#153D32]">Identitas Institusi</h2>
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="sm:col-span-2">
                    <label for="faculty_name" class="input-label">Nama Fakultas / Institusi</label>
                    <input id="faculty_name" name="faculty_name" type="text" value="{{ old('faculty_name', $settingService->facultyName()) }}" required class="input-field">
                </div>
                <div>
                    <label for="faculty_short_name" class="input-label">Singkatan</label>
                    <input id="faculty_short_name" name="faculty_short_name" type="text" value="{{ old('faculty_short_name', $settingService->facultyShortName()) }}" required class="input-field">
                </div>
            </div>
        </div>

        <div class="editorial-card p-6 sm:p-8 space-y-5">
            <div>
                <h2 class="font-editorial text-2xl text-[#153D32]">Kebijakan Peminjaman Ruangan</h2>
                <p class="text-xs text-[#20251F]/60">Parameter ini dapat disesuaikan mengikuti peraturan terbaru Dekanat FK UNSOED.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="max_slots_per_booking" class="input-label">Maksimal Slot per Pengajuan</label>
                    <input id="max_slots_per_booking" name="max_slots_per_booking" type="number" min="1" max="12" value="{{ old('max_slots_per_booking', $settingService->maxSlotsPerBooking()) }}" required class="input-field">
                </div>
                <div>
                    <label for="cancellation_deadline_hours" class="input-label">Batas Pembatalan (Jam Sebelum Mulai)</label>
                    <input id="cancellation_deadline_hours" name="cancellation_deadline_hours" type="number" min="0" max="72" value="{{ old('cancellation_deadline_hours', $settingService->cancellationDeadlineHours()) }}" required class="input-field">
                </div>
                <div>
                    <label for="min_booking_days_ahead" class="input-label">Minimal Hari Pemesanan (H-n)</label>
                    <input id="min_booking_days_ahead" name="min_booking_days_ahead" type="number" min="0" max="30" value="{{ old('min_booking_days_ahead', $settingService->minBookingDaysAhead()) }}" required class="input-field">
                </div>
                <div>
                    <label for="max_booking_days_ahead" class="input-label">Maksimal Hari ke Depan</label>
                    <input id="max_booking_days_ahead" name="max_booking_days_ahead" type="number" min="1" max="365" value="{{ old('max_booking_days_ahead', $settingService->maxBookingDaysAhead()) }}" required class="input-field">
                </div>
            </div>

            <div class="border-t border-[#20251F]/10 pt-4 space-y-3">
                <label class="inline-flex items-center gap-2.5 text-sm font-bold text-[#153D32] cursor-pointer">
                    <input type="checkbox" name="allow_mahasiswa_booking" value="1" @checked(old('allow_mahasiswa_booking', $settingService->allowMahasiswaBooking())) class="h-4 w-4 rounded border-[#20251F]/30 text-[#153D32]">
                    <span>Izinkan role Mahasiswa mengajukan booking ruangan</span>
                </label>

                <div>
                    <span class="input-label">Jenis Ruangan yang Diizinkan untuk Mahasiswa</span>
                    <div class="mt-2 grid gap-2 sm:grid-cols-2">
                        @foreach($roomTypes as $k => $label)
                            <label class="flex items-center gap-2 rounded-xl border border-[#20251F]/12 bg-[#F6F4EC]/50 px-3 py-2 text-xs font-medium text-[#20251F] cursor-pointer">
                                <input type="checkbox" name="mahasiswa_allowed_room_types[]" value="{{ $k }}" @checked(in_array($k, $allowedMahasiswaRoomTypes)) class="h-4 w-4 rounded border-[#20251F]/30 text-[#153D32]">
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="editorial-card p-6 sm:p-8 space-y-4">
            <h2 class="font-editorial text-2xl text-[#153D32]">Pengaturan Notifikasi Internal</h2>

            <div class="space-y-3">
                <label class="flex items-center gap-2.5 text-sm font-medium text-[#20251F] cursor-pointer">
                    <input type="checkbox" name="notify_admin_on_new_booking" value="1" @checked(old('notify_admin_on_new_booking', $settingService->notifyAdminOnNewBooking())) class="h-4 w-4 rounded border-[#20251F]/30 text-[#153D32]">
                    <span>Kirim notifikasi ke Admin saat ada pengajuan booking baru atau pembatalan</span>
                </label>
                <label class="flex items-center gap-2.5 text-sm font-medium text-[#20251F] cursor-pointer">
                    <input type="checkbox" name="notify_user_on_status_change" value="1" @checked(old('notify_user_on_status_change', $settingService->notifyUserOnStatusChange())) class="h-4 w-4 rounded border-[#20251F]/30 text-[#153D32]">
                    <span>Kirim notifikasi ke pemohon saat status booking berubah</span>
                </label>
            </div>

            <div class="max-w-xs">
                <label for="upcoming_reminder_hours" class="input-label">Jendela Pengingat Kegiatan (Jam)</label>
                <input id="upcoming_reminder_hours" name="upcoming_reminder_hours" type="number" min="1" max="168" value="{{ old('upcoming_reminder_hours', $settingService->upcomingReminderHours()) }}" required class="input-field">
            </div>

            <div class="flex justify-end border-t border-[#20251F]/10 pt-4">
                <button type="submit" class="btn-primary">
                    <i data-lucide="save" class="h-4 w-4 text-[#FFDF16]"></i>
                    <span>Simpan Seluruh Konfigurasi</span>
                </button>
            </div>
        </div>
    </form>

    <div class="space-y-6 lg:col-span-4">
        <div class="editorial-card bg-[#153D32] p-6 text-[#F6F4EC] space-y-4">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#FFDF16]">Otomasi Pengingat</p>
            <h3 class="font-editorial text-2xl text-white">Kirim Pengingat Jadwal</h3>
            <p class="text-xs leading-relaxed text-[#F6F4EC]/75">
                Kirim notifikasi pengingat untuk kegiatan berstatus <strong>Disetujui</strong> yang akan berlangsung dalam {{ $settingService->upcomingReminderHours() }} jam ke depan.
            </p>
            <form method="POST" action="{{ route('admin.settings.reminders') }}">
                @csrf
                <button type="submit" class="btn-unsoed w-full text-xs">
                    <i data-lucide="bell-ring" class="h-4 w-4"></i>
                    <span>Kirim Pengingat Sekarang</span>
                </button>
            </form>
            <p class="text-[11px] text-[#F6F4EC]/55">
                Perintah Artisan: <code class="font-mono text-[#FFDF16]">php artisan bookings:process-scheduled</code>
            </p>
        </div>
    </div>
</div>
@endsection
