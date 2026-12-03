# SIMRU FK UNSOED — Sistem Informasi Booking Ruangan Fakultas Kedokteran UNSOED

Aplikasi web manajemen peminjaman ruangan terpadu untuk **Fakultas Kedokteran Universitas Jenderal Soedirman (UNSOED)** menggunakan **Laravel 12, PHP 8.2+, MySQL, Blade, Tailwind CSS v4, Alpine.js, Vite, dan Lucide Icons**.

> **Catatan Data Contoh:** Data gedung, ruangan, jadwal maintenance, dan booking awal yang disertakan di seeder merupakan **data contoh / demonstrasi**, bukan data resmi daftar ruangan FK UNSOED. Admin Fakultas dapat mengubah, menambah, atau menghapus data melalui menu manajemen sistem.

## Fitur Utama

1. **Tiga Role Pengguna & Otorisasi Ketat**
   - **Admin Fakultas (`admin`)**: Manajemen gedung, ruangan, fasilitas, pengguna, slot waktu, jadwal maintenance/blokir ruangan, persetujuan/penolakan pengajuan, kalender penuh, notifikasi, laporan PDF & Excel, serta konfigurasi kebijakan fakultas.
   - **Dosen / Staff (`dosen_staff`)**: Katalog ruangan, pemeriksaan ketersediaan slot, pengajuan multi-slot, pembatalan sesuai batas waktu kebijakan, riwayat & detail booking pribadi, dan kalender ketersediaan.
   - **Mahasiswa (`mahasiswa`)**: Katalog ruangan, ketersediaan slot, pengajuan booking sesuai kebijakan fakultas yang diatur Admin, riwayat & detail booking pribadi, dan kalender ketersediaan.

2. **Sistem Booking Berbasis Slot Waktu & Anti Double-Booking**
   - Slot waktu dikelola dinamis oleh Admin (nama, jam mulai/selesai, urutan, status aktif) dengan validasi anti-overlap.
   - Pemilihan satu atau beberapa slot yang tersedia sekaligus dalam satu pengajuan.
   - Pencegahan *double booking* di backend melalui:
     - `DB::transaction()` atomik
     - Pessimistic row locking (`lockForUpdate()`)
     - Validasi ulang status ruangan, kapasitas, tanggal kebijakan, jadwal maintenance, dan reservasi aktif
     - `UNIQUE KEY (room_id, booking_date, time_slot_id)` pada tabel `room_slot_reservations`
   - Pembatalan atau penolakan otomatis melepaskan reservasi aktif di `room_slot_reservations` tanpa menghapus data booking maupun `booking_logs`.

3. **Kalender, Notifikasi, dan Laporan**
   - Kalender interaktif tampilan Bulanan & Mingguan dengan filter gedung, ruangan, dan status serta perlindungan privasi pemohon untuk pengguna non-admin.
   - Notifikasi internal Laravel Database Notifications (pengajuan baru, menunggu persetujuan, disetujui, ditolak, dibatalkan, pengingat kegiatan mendatang).
   - Laporan dengan filter tanggal, gedung, ruangan, pemohon, dan status serta ekspor **PDF (`dompdf`)** dan **Excel `.xlsx` (`phpoffice/phpspreadsheet`)**.

## Dokumentasi Tambahan

- [Arsitektur Sistem](docs/ARCHITECTURE.md)
- [Entity Relationship Diagram (ERD)](docs/ERD.md)

## Persyaratan Sistem

- PHP >= 8.2 (`pdo_mysql`, `pdo_sqlite`, `gd`, `zip`, `xml`, `mbstring`)
- Composer 2.x
- MySQL 8.x
- Node.js >= 20 & NPM

## Instalasi & Menjalankan Aplikasi

1. **Konfigurasi Environment**
   Pastikan file `.env` mengarah ke database MySQL:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=fk_unsoedbook
   DB_USERNAME=root
   DB_PASSWORD=
   ```

2. **Instalasi Dependensi & Build Aset**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Migrasi Database, Storage Link & Seeding**
   ```bash
   php artisan migrate
   php artisan db:seed
   php artisan storage:link
   ```

4. **Menjalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://127.0.0.1:8000` (atau melalui virtual host Laragon seperti `http://fk_unsoedbook.test`).

5. **Scheduler Pengingat & Penyelesaian Otomatis**
   ```bash
   php artisan bookings:process-scheduled
   ```

## Akun Demonstrasi Bawaan

Semua akun contoh menggunakan kata sandi `password`:

| Role | Email | Keterangan |
| :--- | :--- | :--- |
| Admin Fakultas | `admin@fk.unsoed.ac.id` | Akses penuh administrasi |
| Dosen | `dosen@fk.unsoed.ac.id` | Dosen pengaju ruangan |
| Staff | `staff@fk.unsoed.ac.id` | Staff akademik |
| Mahasiswa | `mahasiswa@mhs.unsoed.ac.id` | Perwakilan organisasi mahasiswa |

## Pengujian Otomatis

Konfigurasi pengujian di `phpunit.xml` menggunakan database testing terpisah (`sqlite :memory:`) sehingga aman dijalankan tanpa memengaruhi database utama MySQL:

```bash
php artisan test
```
