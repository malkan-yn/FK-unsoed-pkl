<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingLog;
use App\Models\Building;
use App\Models\Facility;
use App\Models\Room;
use App\Models\RoomSlotReservation;
use App\Models\RoomUnavailability;
use App\Models\TimeSlot;
use App\Models\User;
use App\Notifications\BookingStatusNotification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(SettingSeeder::class);

        // 1. Default Users (Admin, Dosen/Staff, Mahasiswa)
        $admin = User::updateOrCreate(
            ['email' => 'admin@fk.unsoed.ac.id'],
            [
                'name' => 'Admin Fakultas FK UNSOED',
                'identity_number' => '198501012010121001',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'unit' => 'Subbagian Umum & Akademik FK UNSOED',
                'phone' => '08112600001',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $dosen = User::updateOrCreate(
            ['email' => 'dosen@fk.unsoed.ac.id'],
            [
                'name' => 'dr. Pratama Wijaya, M.Med.Ed',
                'identity_number' => '198804152015041002',
                'password' => Hash::make('password'),
                'role' => User::ROLE_DOSEN_STAFF,
                'unit' => 'Departemen Pendidikan Kedokteran',
                'phone' => '081234567890',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $staff = User::updateOrCreate(
            ['email' => 'staff@fk.unsoed.ac.id'],
            [
                'name' => 'Siti Rahmawati, S.KM',
                'identity_number' => '199109202018032004',
                'password' => Hash::make('password'),
                'role' => User::ROLE_DOSEN_STAFF,
                'unit' => 'Bagian Akademik & Kemahasiswaan',
                'phone' => '081298765432',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $mahasiswa = User::updateOrCreate(
            ['email' => 'mahasiswa@mhs.unsoed.ac.id'],
            [
                'name' => 'Nadia Kusuma Putri',
                'identity_number' => 'G1A023001',
                'password' => Hash::make('password'),
                'role' => User::ROLE_MAHASISWA,
                'unit' => 'BEM Fakultas Kedokteran UNSOED',
                'phone' => '085712345678',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // 2. Time Slots (Demonstrasi awal, dapat dikelola oleh Admin)
        $slotDefinitions = [
            ['name' => 'Slot 1', 'start_time' => '07:00:00', 'end_time' => '09:00:00', 'sort_order' => 1, 'is_active' => true],
            ['name' => 'Slot 2', 'start_time' => '09:00:00', 'end_time' => '11:00:00', 'sort_order' => 2, 'is_active' => true],
            ['name' => 'Slot 3', 'start_time' => '11:00:00', 'end_time' => '13:00:00', 'sort_order' => 3, 'is_active' => true],
            ['name' => 'Slot 4', 'start_time' => '13:00:00', 'end_time' => '15:00:00', 'sort_order' => 4, 'is_active' => true],
            ['name' => 'Slot 5', 'start_time' => '15:00:00', 'end_time' => '17:00:00', 'sort_order' => 5, 'is_active' => true],
        ];

        $slots = collect();
        foreach ($slotDefinitions as $def) {
            $slots->push(TimeSlot::updateOrCreate(
                ['name' => $def['name']],
                $def
            ));
        }

        // 3. Facilities
        $facilityList = [
            ['name' => 'Proyektor LCD / Smart TV', 'icon' => 'monitor', 'description' => 'Layar presentasi resolusi tinggi'],
            ['name' => 'Pendingin Ruangan (AC)', 'icon' => 'wind', 'description' => 'AC sentral / split terawat'],
            ['name' => 'Sistem Audio & Mikrofon', 'icon' => 'mic', 'description' => 'Speaker ruangan dan mikrofon nirkabel'],
            ['name' => 'Wi-Fi Kampus UNSOED', 'icon' => 'wifi', 'description' => 'Akses internet kecepatan tinggi'],
            ['name' => 'Papan Tulis / Whiteboard', 'icon' => 'pen-tool', 'description' => 'Papan tulis kaca beserta spidol'],
            ['name' => 'Kamera Video Conference', 'icon' => 'video', 'description' => 'Peralatan kuliah/rapat hybrid'],
            ['name' => 'Peralatan Lab / Manekin Medis', 'icon' => 'stethoscope', 'description' => 'Alat peraga dan simulasi klinis'],
        ];

        $facilities = collect();
        foreach ($facilityList as $f) {
            $facilities->put($f['name'], Facility::updateOrCreate(['name' => $f['name']], $f));
        }

        // 4. Buildings (Data contoh/demonstrasi untuk FK UNSOED)
        $buildingsData = [
            [
                'code' => 'GD-A',
                'name' => 'Gedung Dekanat & Akademik (Contoh)',
                'description' => 'Data contoh gedung pusat administrasi, ruang rapat, dan seminar Fakultas Kedokteran.',
                'address' => 'Jl. Dr. Gumbreg No. 1, Mersi, Purwokerto',
                'floors' => 3,
                'is_active' => true,
            ],
            [
                'code' => 'GD-B',
                'name' => 'Gedung Kuliah & OSCE Center (Contoh)',
                'description' => 'Data contoh gedung perkuliahan terpadu, tutorial PBL, dan ruang simulasi klinis.',
                'address' => 'Kompleks FK UNSOED Kampus Gumbreg',
                'floors' => 4,
                'is_active' => true,
            ],
            [
                'code' => 'GD-C',
                'name' => 'Gedung Laboratorium Terpadu (Contoh)',
                'description' => 'Data contoh gedung laboratorium biomedik dan ruang riset mahasiswa/dosen.',
                'address' => 'Kompleks FK UNSOED Kampus Gumbreg',
                'floors' => 3,
                'is_active' => true,
            ],
        ];

        $buildings = collect();
        foreach ($buildingsData as $b) {
            $buildings->put($b['code'], Building::updateOrCreate(['code' => $b['code']], $b));
        }

        // 5. Rooms (Data contoh/demonstrasi, bukan daftar resmi FK UNSOED)
        $roomsData = [
            [
                'building_code' => 'GD-A',
                'code' => 'A-101',
                'name' => 'Auditorium Utama FK (Contoh)',
                'floor' => 'Lantai 1',
                'capacity' => 200,
                'room_type' => 'auditorium',
                'description' => 'Ruang auditorium berkapasitas besar untuk kuliah umum, yudisium, dan seminar nasional.',
                'status' => Room::STATUS_ACTIVE,
                'facilities' => ['Proyektor LCD / Smart TV', 'Pendingin Ruangan (AC)', 'Sistem Audio & Mikrofon', 'Wi-Fi Kampus UNSOED', 'Kamera Video Conference'],
            ],
            [
                'building_code' => 'GD-A',
                'code' => 'A-201',
                'name' => 'Ruang Rapat Senat (Contoh)',
                'floor' => 'Lantai 2',
                'capacity' => 35,
                'room_type' => 'ruang_rapat',
                'description' => 'Ruang rapat pimpinan, koordinasi blok, dan rapat senat fakultas.',
                'status' => Room::STATUS_ACTIVE,
                'facilities' => ['Proyektor LCD / Smart TV', 'Pendingin Ruangan (AC)', 'Sistem Audio & Mikrofon', 'Wi-Fi Kampus UNSOED', 'Kamera Video Conference'],
            ],
            [
                'building_code' => 'GD-A',
                'code' => 'A-301',
                'name' => 'Ruang Seminar Biomedik (Contoh)',
                'floor' => 'Lantai 3',
                'capacity' => 60,
                'room_type' => 'ruang_seminar',
                'description' => 'Ruang seminar skripsi, ujian tesis, dan presentasi ilmiah.',
                'status' => Room::STATUS_ACTIVE,
                'facilities' => ['Proyektor LCD / Smart TV', 'Pendingin Ruangan (AC)', 'Sistem Audio & Mikrofon', 'Wi-Fi Kampus UNSOED', 'Papan Tulis / Whiteboard'],
            ],
            [
                'building_code' => 'GD-B',
                'code' => 'B-102',
                'name' => 'Ruang Kuliah Terpadu 1 (Contoh)',
                'floor' => 'Lantai 1',
                'capacity' => 100,
                'room_type' => 'ruang_kelas',
                'description' => 'Ruang kuliah pakar berkapasitas 100 mahasiswa.',
                'status' => Room::STATUS_ACTIVE,
                'facilities' => ['Proyektor LCD / Smart TV', 'Pendingin Ruangan (AC)', 'Sistem Audio & Mikrofon', 'Wi-Fi Kampus UNSOED', 'Papan Tulis / Whiteboard'],
            ],
            [
                'building_code' => 'GD-B',
                'code' => 'B-204',
                'name' => 'Ruang Tutorial PBL 1 (Contoh)',
                'floor' => 'Lantai 2',
                'capacity' => 18,
                'room_type' => 'ruang_kelas',
                'description' => 'Ruang diskusi kelompok kecil (Problem-Based Learning) mahasiswa kedokteran.',
                'status' => Room::STATUS_ACTIVE,
                'facilities' => ['Proyektor LCD / Smart TV', 'Pendingin Ruangan (AC)', 'Wi-Fi Kampus UNSOED', 'Papan Tulis / Whiteboard'],
            ],
            [
                'building_code' => 'GD-B',
                'code' => 'B-301',
                'name' => 'Ruang OSCE & Skill Lab A (Contoh)',
                'floor' => 'Lantai 3',
                'capacity' => 24,
                'room_type' => 'ruang_osce',
                'description' => 'Ruang pelatihan keterampilan klinis dan ujian OSCE.',
                'status' => Room::STATUS_ACTIVE,
                'facilities' => ['Pendingin Ruangan (AC)', 'Wi-Fi Kampus UNSOED', 'Peralatan Lab / Manekin Medis'],
            ],
            [
                'building_code' => 'GD-C',
                'code' => 'C-101',
                'name' => 'Laboratorium Anatomi & Histologi (Contoh)',
                'floor' => 'Lantai 1',
                'capacity' => 45,
                'room_type' => 'laboratorium',
                'description' => 'Ruang praktikum anatomi dan histologi terpadu.',
                'status' => Room::STATUS_ACTIVE,
                'facilities' => ['Proyektor LCD / Smart TV', 'Pendingin Ruangan (AC)', 'Peralatan Lab / Manekin Medis', 'Papan Tulis / Whiteboard'],
            ],
        ];

        $rooms = collect();
        foreach ($roomsData as $r) {
            $building = $buildings->get($r['building_code']);
            $facilityNames = $r['facilities'];
            unset($r['building_code'], $r['facilities']);

            $room = Room::updateOrCreate(
                ['code' => $r['code']],
                array_merge($r, ['building_id' => $building->id])
            );

            $syncData = [];
            foreach ($facilityNames as $name) {
                if ($fac = $facilities->get($name)) {
                    $syncData[$fac->id] = ['quantity' => 1];
                }
            }
            $room->facilities()->sync($syncData);
            $rooms->put($room->code, $room);
        }

        // 6. Sample Maintenance / Room Unavailability
        $labRoom = $rooms->get('C-101');
        if ($labRoom && RoomUnavailability::count() === 0) {
            RoomUnavailability::create([
                'room_id' => $labRoom->id,
                'start_date' => now()->addDays(4)->toDateString(),
                'end_date' => now()->addDays(4)->toDateString(),
                'start_time' => '07:00:00',
                'end_time' => '11:00:00',
                'type' => RoomUnavailability::TYPE_MAINTENANCE,
                'reason' => 'Kalibrasi mikroskop dan sterilisasi berkala laboratorium',
                'created_by' => $admin->id,
            ]);
        }

        // 7. Sample Bookings (Only if empty)
        if (Booking::count() === 0) {
            $slot1 = $slots[0];
            $slot2 = $slots[1];
            $slot3 = $slots[2];
            $slot4 = $slots[3];

            $dateTomorrow = now()->addDay()->toDateString();
            $dateTwoDays = now()->addDays(2)->toDateString();
            $dateThreeDays = now()->addDays(3)->toDateString();

            // Approved booking (Dosen)
            $approvedBooking = Booking::create([
                'booking_code' => 'BK-' . now()->format('Ymd') . '-0001',
                'user_id' => $dosen->id,
                'room_id' => $rooms->get('B-102')->id,
                'booking_date' => $dateTomorrow,
                'activity_name' => 'Kuliah Pakar Blok Kardiovaskular',
                'participant_count' => 85,
                'purpose' => 'Perkuliahan blok semester ganjil untuk mahasiswa tingkat 2.',
                'notes' => 'Mohon disiapkan 2 mikrofon nirkabel.',
                'status' => Booking::STATUS_APPROVED,
                'approved_by' => $admin->id,
                'approved_at' => now()->subHours(3),
            ]);
            $approvedBooking->timeSlots()->attach([$slot1->id, $slot2->id]);
            foreach ([$slot1->id, $slot2->id] as $slotId) {
                RoomSlotReservation::create([
                    'room_id' => $approvedBooking->room_id,
                    'booking_date' => $approvedBooking->booking_date->toDateString(),
                    'time_slot_id' => $slotId,
                    'booking_id' => $approvedBooking->id,
                ]);
            }
            BookingLog::create([
                'booking_id' => $approvedBooking->id,
                'user_id' => $dosen->id,
                'old_status' => null,
                'new_status' => Booking::STATUS_PENDING,
                'description' => 'Pengajuan booking dibuat oleh pemohon.',
            ]);
            BookingLog::create([
                'booking_id' => $approvedBooking->id,
                'user_id' => $admin->id,
                'old_status' => Booking::STATUS_PENDING,
                'new_status' => Booking::STATUS_APPROVED,
                'description' => 'Pengajuan disetujui oleh Admin Fakultas.',
            ]);

            // Pending booking (Mahasiswa)
            $pendingBooking = Booking::create([
                'booking_code' => 'BK-' . now()->format('Ymd') . '-0002',
                'user_id' => $mahasiswa->id,
                'room_id' => $rooms->get('A-301')->id,
                'booking_date' => $dateTwoDays,
                'activity_name' => 'Seminar Kesehatan Masyarakat & Edukasi Stunting',
                'participant_count' => 50,
                'purpose' => 'Kegiatan program kerja BEM FK UNSOED bekerja sama dengan departemen IKM.',
                'notes' => 'Memerlukan proyektor dan kamera hybrid.',
                'status' => Booking::STATUS_PENDING,
            ]);
            $pendingBooking->timeSlots()->attach([$slot3->id, $slot4->id]);
            foreach ([$slot3->id, $slot4->id] as $slotId) {
                RoomSlotReservation::create([
                    'room_id' => $pendingBooking->room_id,
                    'booking_date' => $pendingBooking->booking_date->toDateString(),
                    'time_slot_id' => $slotId,
                    'booking_id' => $pendingBooking->id,
                ]);
            }
            BookingLog::create([
                'booking_id' => $pendingBooking->id,
                'user_id' => $mahasiswa->id,
                'old_status' => null,
                'new_status' => Booking::STATUS_PENDING,
                'description' => 'Pengajuan booking dibuat dan menunggu persetujuan Admin Fakultas.',
            ]);

            // Rejected booking (Staff - no active reservation!)
            $rejectedBooking = Booking::create([
                'booking_code' => 'BK-' . now()->format('Ymd') . '-0003',
                'user_id' => $staff->id,
                'room_id' => $rooms->get('A-101')->id,
                'booking_date' => $dateThreeDays,
                'activity_name' => 'Rapat Koordinasi Panitia Dies Natalis',
                'participant_count' => 25,
                'purpose' => 'Rapat internal panitia.',
                'status' => Booking::STATUS_REJECTED,
                'rejection_reason' => 'Jumlah peserta (25 orang) lebih sesuai menggunakan Ruang Rapat Senat (A-201), Auditorium diprioritaskan untuk kegiatan >100 peserta.',
                'approved_by' => $admin->id,
                'approved_at' => now()->subDay(),
            ]);
            $rejectedBooking->timeSlots()->attach([$slot2->id]);
            BookingLog::create([
                'booking_id' => $rejectedBooking->id,
                'user_id' => $staff->id,
                'old_status' => null,
                'new_status' => Booking::STATUS_PENDING,
                'description' => 'Pengajuan booking dibuat.',
            ]);
            BookingLog::create([
                'booking_id' => $rejectedBooking->id,
                'user_id' => $admin->id,
                'old_status' => Booking::STATUS_PENDING,
                'new_status' => Booking::STATUS_REJECTED,
                'description' => 'Ditolak: ' . $rejectedBooking->rejection_reason,
            ]);

            // Initial unread notification for Admin & Dosen
            $admin->notify(new BookingStatusNotification(
                booking: $pendingBooking,
                title: 'Pengajuan Booking Baru Menunggu Persetujuan',
                message: "{$mahasiswa->name} mengajukan {$pendingBooking->room->name} pada {$pendingBooking->booking_date->format('d M Y')}.",
                category: 'pending_approval'
            ));

            $dosen->notify(new BookingStatusNotification(
                booking: $approvedBooking,
                title: 'Pengajuan Booking Disetujui',
                message: "Pengajuan {$approvedBooking->booking_code} untuk {$approvedBooking->room->name} telah disetujui.",
                category: 'approved'
            ));
        }
    }
}
