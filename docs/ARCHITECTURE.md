# Arsitektur Sistem — SIMRU FK UNSOED

**Sistem Informasi Booking Ruangan Fakultas Kedokteran Universitas Jenderal Soedirman (UNSOED)**

## 1. Gambaran Umum
Aplikasi ini dibangun dengan Laravel 12, PHP 8.2+, MySQL 8, Blade, Tailwind CSS v4, Alpine.js, dan Lucide Icons dengan arsitektur berlapis (*Layered Service-Oriented MVC*) agar logika bisnis terpisah dari controller dan view.

## 2. Lapisan Arsitektur

```
HTTP Request
  ├── Middleware (auth, active, role:admin|dosen_staff|mahasiswa)
  ├── FormRequest (Validasi input & sanitasi)
  ├── Policy (Otorisasi berbasis model & kepemilikan data)
  ├── Controller (Tipis: orkestrasi request -> service -> response)
  └── Service Layer
        ├── AvailabilityService   (Cek slot tersedia, maintenance, kapasitas, aturan waktu)
        ├── ReservationService    (Locking baris & unique constraint pada room_slot_reservations)
        ├── BookingService        (Transaksi pengajuan, approval, reject, cancel, log)
        ├── NotificationService   (Notifikasi database Laravel & pengingat jadwal)
        ├── ReportService         (Agregasi statistik, ekspor PDF & Excel .xlsx)
        └── SettingService        (Konfigurasi kebijakan fakultas dinamis)
```

## 3. Aturan Bisnis Utama & Alur Status Booking

```
[Pengguna memilih Gedung -> Ruangan -> Tanggal -> >=1 Slot Aktif]
        │
        ▼ (DB::transaction + lockForUpdate + UNIQUE constraint)
   [ PENDING ] ──► Slot ditahan di `room_slot_reservations`
        │
        ├──► Admin Setuju (approve) ──► [ APPROVED ] (Slot tetap terkunci, catat approved_by & approved_at)
        │         │
        │         ├──► Tanggal kegiatan lewat / selesai ──► [ COMPLETED ]
        │         └──► Pembatalan sesuai kebijakan ───────► [ CANCELLED ] (Lepas reservasi)
        │
        ├──► Admin Tolak (reject + wajib alasan) ──► [ REJECTED ] (Lepas reservasi)
        │
        └──► Pemohon Batal (cancel) ───────────────► [ CANCELLED ] (Lepas reservasi)
```

## 4. Strategi Pencegahan Double Booking
1. **Validasi Ketersediaan Real-time (`AvailabilityService`)**: Memeriksa status ruangan aktif, jadwal `room_unavailabilities`, `time_slots` aktif, kapasitas ruangan, dan `room_slot_reservations` yang sudah ada.
2. **Database Transaction (`DB::transaction`)**: Seluruh proses pembuatan `bookings`, `booking_time_slots`, `room_slot_reservations`, dan `booking_logs` dijalankan secara atomik.
3. **Pessimistic Row Locking (`lockForUpdate`)**: Saat transaksi berjalan, baris `rooms` dikunci sementara dan pengecekan ulang dilakukan pada `room_slot_reservations` serta `room_unavailabilities`.
4. **Database-Level Unique Constraint**: Tabel `room_slot_reservations` memiliki `UNIQUE KEY (room_id, booking_date, time_slot_id)`. Jika dua request paralel menembus pengecekan secara bersamaan, MySQL/SQLite melempar *Integrity Constraint Violation* sehingga transaksi kedua otomatis *rollback* tanpa meninggalkan data parsial.

## 5. Peran Pengguna & Hak Akses
- **Admin (`admin`)**: Pengelolaan gedung, ruangan, fasilitas, pengguna, slot waktu, maintenance/blokir ruangan, persetujuan/penolakan booking, kalender penuh, notifikasi, laporan PDF/Excel, dan konfigurasi kebijakan fakultas.
- **Dosen / Staff (`dosen_staff`)**: Katalog ruangan, detail & ketersediaan slot, pengajuan multi-slot, pembatalan sesuai batas waktu kebijakan, riwayat & detail booking pribadi, kalender ketersediaan (data pemohon lain disamarkan).
- **Mahasiswa (`mahasiswa`)**: Katalog ruangan, detail & ketersediaan slot, pengajuan booking sesuai kebijakan fakultas (dapat diatur oleh Admin melalui Pengaturan Sistem), pembatalan sesuai batas waktu kebijakan, riwayat & detail booking pribadi, kalender ketersediaan.
