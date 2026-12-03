<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key' => 'faculty_name',
                'value' => 'Fakultas Kedokteran Universitas Jenderal Soedirman',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Nama Fakultas / Institusi',
                'description' => 'Nama institusi yang tampil pada kop laporan dan header aplikasi.',
            ],
            [
                'key' => 'faculty_short_name',
                'value' => 'FK UNSOED',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Singkatan Institusi',
                'description' => 'Label singkat institusi pada sidebar dan halaman login.',
            ],
            [
                'key' => 'max_slots_per_booking',
                'value' => '4',
                'type' => 'integer',
                'group' => 'booking',
                'label' => 'Maksimal Slot per Pengajuan',
                'description' => 'Batas maksimal jumlah slot waktu yang dapat dipilih dalam satu pengajuan booking.',
            ],
            [
                'key' => 'min_booking_days_ahead',
                'value' => '0',
                'type' => 'integer',
                'group' => 'booking',
                'label' => 'Minimal Hari Sebelum Pemakaian (H-n)',
                'description' => '0 berarti peminjaman pada hari yang sama diperbolehkan selama jam slot belum dimulai.',
            ],
            [
                'key' => 'max_booking_days_ahead',
                'value' => '30',
                'type' => 'integer',
                'group' => 'booking',
                'label' => 'Maksimal Hari ke Depan',
                'description' => 'Batas maksimal tanggal booking di masa mendatang dari hari ini.',
            ],
            [
                'key' => 'cancellation_deadline_hours',
                'value' => '2',
                'type' => 'integer',
                'group' => 'booking',
                'label' => 'Batas Pembatalan (Jam Sebelum Mulai)',
                'description' => 'Pengguna hanya dapat membatalkan booking yang disetujui maksimal N jam sebelum slot dimulai.',
            ],
            [
                'key' => 'allow_mahasiswa_booking',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'booking',
                'label' => 'Izinkan Mahasiswa Mengajukan Booking',
                'description' => 'Mengaktifkan atau menonaktifkan hak pengajuan booking untuk role Mahasiswa.',
            ],
            [
                'key' => 'mahasiswa_allowed_room_types',
                'value' => json_encode(['ruang_kelas', 'ruang_seminar', 'auditorium', 'ruang_rapat', 'ruang_lainnya']),
                'type' => 'json',
                'group' => 'booking',
                'label' => 'Jenis Ruangan yang Dapat Dipinjam Mahasiswa',
                'description' => 'Kebijakan jenis ruangan yang diizinkan untuk pengajuan oleh Mahasiswa.',
            ],
            [
                'key' => 'notify_admin_on_new_booking',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'notification',
                'label' => 'Notifikasi Admin Saat Pengajuan Baru',
                'description' => 'Kirim notifikasi internal ke semua Admin Fakultas ketika ada pengajuan baru.',
            ],
            [
                'key' => 'notify_user_on_status_change',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'notification',
                'label' => 'Notifikasi Pemohon Saat Status Berubah',
                'description' => 'Kirim notifikasi internal ke pemohon ketika booking disetujui, ditolak, atau dibatalkan.',
            ],
            [
                'key' => 'upcoming_reminder_hours',
                'value' => '24',
                'type' => 'integer',
                'group' => 'notification',
                'label' => 'Pengingat Kegiatan Mendatang (Jam)',
                'description' => 'Rentang waktu (jam) untuk mengirim pengingat kegiatan yang telah disetujui.',
            ],
        ];

        foreach ($settings as $item) {
            Setting::updateOrCreate(['key' => $item['key']], $item);
        }
    }
}
