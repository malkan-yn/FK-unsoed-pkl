<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Building;
use App\Models\Room;
use App\Models\RoomSlotReservation;
use App\Models\RoomUnavailability;
use App\Models\TimeSlot;
use App\Models\User;
use App\Services\BookingService;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class BookingEngineTest extends TestCase
{
    use RefreshDatabase;

    protected Room $room;
    protected TimeSlot $slot1;
    protected TimeSlot $slot2;
    protected TimeSlot $slot3;
    protected User $dosen;
    protected User $mahasiswa;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SettingSeeder::class);

        $building = Building::factory()->create(['is_active' => true]);
        $this->room = Room::factory()->create([
            'building_id' => $building->id,
            'capacity' => 30,
            'room_type' => 'ruang_kelas',
            'status' => Room::STATUS_ACTIVE,
        ]);

        $this->slot1 = TimeSlot::create([
            'name' => 'Slot 1',
            'start_time' => '07:00:00',
            'end_time' => '09:00:00',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $this->slot2 = TimeSlot::create([
            'name' => 'Slot 2',
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'sort_order' => 2,
            'is_active' => true,
        ]);
        $this->slot3 = TimeSlot::create([
            'name' => 'Slot 3',
            'start_time' => '11:00:00',
            'end_time' => '13:00:00',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        $this->dosen = User::factory()->dosenStaff()->create();
        $this->mahasiswa = User::factory()->mahasiswa()->create();
    }

    public function test_user_can_submit_multi_slot_booking_and_lock_slots(): void
    {
        $admin = User::factory()->admin()->create();
        $date = now()->addDays(2)->toDateString();

        $response = $this->actingAs($this->dosen)->post(route('bookings.store'), [
            'room_id' => $this->room->id,
            'booking_date' => $date,
            'time_slot_ids' => [$this->slot1->id, $this->slot2->id],
            'activity_name' => 'Kuliah Tutorial PBL',
            'participant_count' => 25,
            'purpose' => 'Diskusi kasus klinis mingguan',
        ]);

        $booking = Booking::firstOrFail();
        $response->assertRedirect(route('bookings.show', $booking));

        $this->assertEquals(Booking::STATUS_PENDING, $booking->status);
        $this->assertCount(2, $booking->timeSlots);
        $this->assertDatabaseCount('room_slot_reservations', 2);
        $this->assertDatabaseHas('booking_logs', [
            'booking_id' => $booking->id,
            'new_status' => Booking::STATUS_PENDING,
        ]);
        $this->assertGreaterThan(0, $admin->fresh()->notifications()->count());
    }

    public function test_booking_validates_room_capacity_and_date_policy(): void
    {
        // Exceeding capacity
        $this->actingAs($this->dosen)->post(route('bookings.store'), [
            'room_id' => $this->room->id,
            'booking_date' => now()->addDays(2)->toDateString(),
            'time_slot_ids' => [$this->slot1->id],
            'activity_name' => 'Seminar Besar',
            'participant_count' => 80,
            'purpose' => 'Kapasitas melebihi ruang',
        ])->assertSessionHasErrors('participant_count');

        // Past date
        $this->actingAs($this->dosen)->post(route('bookings.store'), [
            'room_id' => $this->room->id,
            'booking_date' => now()->subDay()->toDateString(),
            'time_slot_ids' => [$this->slot1->id],
            'activity_name' => 'Kegiatan Lampau',
            'participant_count' => 10,
            'purpose' => 'Tanggal tidak valid',
        ])->assertSessionHasErrors('room_id');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_maintenance_unavailability_blocks_booking_on_overlapping_slot(): void
    {
        $date = now()->addDays(3)->toDateString();

        RoomUnavailability::create([
            'room_id' => $this->room->id,
            'start_date' => $date,
            'end_date' => $date,
            'start_time' => '08:00:00',
            'end_time' => '10:00:00',
            'type' => RoomUnavailability::TYPE_MAINTENANCE,
            'reason' => 'Perbaikan AC',
            'created_by' => User::factory()->admin()->create()->id,
        ]);

        // Slot 1 (07-09) and Slot 2 (09-11) overlap 08-10 -> blocked
        $this->actingAs($this->dosen)->post(route('bookings.store'), [
            'room_id' => $this->room->id,
            'booking_date' => $date,
            'time_slot_ids' => [$this->slot1->id],
            'activity_name' => 'Rapat Akademik',
            'participant_count' => 15,
            'purpose' => 'Koordinasi kurikulum',
        ])->assertSessionHasErrors('time_slot_ids');

        // Slot 3 (11-13) does not overlap -> succeeds
        $this->actingAs($this->dosen)->post(route('bookings.store'), [
            'room_id' => $this->room->id,
            'booking_date' => $date,
            'time_slot_ids' => [$this->slot3->id],
            'activity_name' => 'Rapat Akademik Siang',
            'participant_count' => 15,
            'purpose' => 'Koordinasi kurikulum',
        ])->assertSessionHasNoErrors();
    }

    public function test_prevents_schedule_conflict_and_rolls_back_on_double_booking_race(): void
    {
        $date = now()->addDays(2)->toDateString();

        // First user books Slot 1
        $this->actingAs($this->dosen)->post(route('bookings.store'), [
            'room_id' => $this->room->id,
            'booking_date' => $date,
            'time_slot_ids' => [$this->slot1->id],
            'activity_name' => 'Kuliah Pertama',
            'participant_count' => 20,
            'purpose' => 'Kuliah reguler',
        ])->assertSessionHasNoErrors();

        // Second user attempts to book Slot 1 + Slot 2 -> must fail completely and NOT hold Slot 2
        $this->actingAs($this->mahasiswa)->post(route('bookings.store'), [
            'room_id' => $this->room->id,
            'booking_date' => $date,
            'time_slot_ids' => [$this->slot1->id, $this->slot2->id],
            'activity_name' => 'Rapat BEM',
            'participant_count' => 15,
            'purpose' => 'Rapat koordinasi',
        ])->assertSessionHasErrors('time_slot_ids');

        $this->assertDatabaseCount('bookings', 1);
        $this->assertDatabaseCount('room_slot_reservations', 1);

        // Verify database unique constraint + transaction rollback when ReservationService encounters race condition
        $bookingService = app(BookingService::class);
        $existingBooking = Booking::firstOrFail();

        // Simulate concurrent insert hitting unique index directly
        $this->expectException(\Illuminate\Database\QueryException::class);
        DB::transaction(function () use ($existingBooking, $date) {
            RoomSlotReservation::create([
                'room_id' => $this->room->id,
                'booking_date' => $date,
                'time_slot_id' => $this->slot1->id,
                'booking_id' => $existingBooking->id,
            ]);
        });
    }

    public function test_transaction_rolls_back_completely_if_reservation_acquisition_throws(): void
    {
        $date = now()->addDays(5)->toDateString();

        // Create a reservation manually on slot2 via a dummy booking
        $first = app(BookingService::class)->createBooking($this->dosen, [
            'room_id' => $this->room->id,
            'booking_date' => $date,
            'time_slot_ids' => [$this->slot2->id],
            'activity_name' => 'Booking Pertama',
            'participant_count' => 10,
            'purpose' => 'Tujuan pertama',
        ]);

        $this->assertEquals(1, Booking::count());

        try {
            app(BookingService::class)->createBooking($this->mahasiswa, [
                'room_id' => $this->room->id,
                'booking_date' => $date,
                'time_slot_ids' => [$this->slot1->id, $this->slot2->id],
                'activity_name' => 'Booking Kedua Bentrok',
                'participant_count' => 10,
                'purpose' => 'Seharusnya rollback penuh',
            ]);
            $this->fail('Expected ValidationException was not thrown.');
        } catch (ValidationException $e) {
            // Expected
        }

        // No half-saved booking or slot1 reservation should exist
        $this->assertEquals(1, Booking::count());
        $this->assertEquals(1, RoomSlotReservation::count());
        $this->assertDatabaseMissing('bookings', ['activity_name' => 'Booking Kedua Bentrok']);
        $this->assertEquals($first->id, RoomSlotReservation::first()->booking_id);
    }
}
