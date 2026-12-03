<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Building;
use App\Models\Room;
use App\Models\RoomSlotReservation;
use App\Models\TimeSlot;
use App\Models\User;
use App\Services\BookingService;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class BookingApprovalAndAccessTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $dosen;
    protected User $otherUser;
    protected Room $room;
    protected TimeSlot $slot1;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SettingSeeder::class);

        $this->admin = User::factory()->admin()->create();
        $this->dosen = User::factory()->dosenStaff()->create();
        $this->otherUser = User::factory()->mahasiswa()->create();

        $building = Building::factory()->create();
        $this->room = Room::factory()->create([
            'building_id' => $building->id,
            'capacity' => 40,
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
    }

    public function test_admin_can_approve_booking_and_keep_reservation_locked(): void
    {
        $booking = app(BookingService::class)->createBooking($this->dosen, [
            'room_id' => $this->room->id,
            'booking_date' => now()->addDays(2)->toDateString(),
            'time_slot_ids' => [$this->slot1->id],
            'activity_name' => 'Kuliah Anatomi',
            'participant_count' => 30,
            'purpose' => 'Perkuliahan wajib',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.bookings.approve', $booking))
            ->assertSessionHasNoErrors();

        $booking->refresh();
        $this->assertEquals(Booking::STATUS_APPROVED, $booking->status);
        $this->assertEquals($this->admin->id, $booking->approved_by);
        $this->assertNotNull($booking->approved_at);
        $this->assertDatabaseCount('room_slot_reservations', 1);
        $this->assertDatabaseHas('booking_logs', [
            'booking_id' => $booking->id,
            'old_status' => Booking::STATUS_PENDING,
            'new_status' => Booking::STATUS_APPROVED,
        ]);
    }

    public function test_admin_cannot_approve_booking_if_reservation_was_removed(): void
    {
        $booking = app(BookingService::class)->createBooking($this->dosen, [
            'room_id' => $this->room->id,
            'booking_date' => now()->addDays(2)->toDateString(),
            'time_slot_ids' => [$this->slot1->id],
            'activity_name' => 'Kuliah Anatomi',
            'participant_count' => 30,
            'purpose' => 'Perkuliahan wajib',
        ]);

        RoomSlotReservation::where('booking_id', $booking->id)->delete();

        $this->expectException(ValidationException::class);
        app(BookingService::class)->approveBooking($booking, $this->admin);
    }

    public function test_admin_reject_requires_reason_and_releases_reservation_while_keeping_history(): void
    {
        $date = now()->addDays(2)->toDateString();

        $booking = app(BookingService::class)->createBooking($this->dosen, [
            'room_id' => $this->room->id,
            'booking_date' => $date,
            'time_slot_ids' => [$this->slot1->id],
            'activity_name' => 'Seminar Blok',
            'participant_count' => 25,
            'purpose' => 'Diskusi blok',
        ]);

        // Empty rejection reason fails validation
        $this->actingAs($this->admin)
            ->post(route('admin.bookings.reject', $booking), ['rejection_reason' => ''])
            ->assertSessionHasErrors('rejection_reason');

        // Valid rejection releases slot
        $this->actingAs($this->admin)
            ->post(route('admin.bookings.reject', $booking), [
                'rejection_reason' => 'Ruangan digunakan untuk akreditasi fakultas.',
            ])
            ->assertSessionHasNoErrors();

        $booking->refresh();
        $this->assertEquals(Booking::STATUS_REJECTED, $booking->status);
        $this->assertEquals('Ruangan digunakan untuk akreditasi fakultas.', $booking->rejection_reason);
        $this->assertDatabaseCount('room_slot_reservations', 0);
        $this->assertDatabaseHas('bookings', ['id' => $booking->id]);

        // Slot is available again for another user
        $newBooking = app(BookingService::class)->createBooking($this->otherUser, [
            'room_id' => $this->room->id,
            'booking_date' => $date,
            'time_slot_ids' => [$this->slot1->id],
            'activity_name' => 'Diskusi Mahasiswa',
            'participant_count' => 15,
            'purpose' => 'Diskusi ilmiah',
        ]);

        $this->assertEquals(Booking::STATUS_PENDING, $newBooking->status);
    }

    public function test_owner_can_cancel_and_release_slot_while_other_user_is_forbidden(): void
    {
        $booking = app(BookingService::class)->createBooking($this->dosen, [
            'room_id' => $this->room->id,
            'booking_date' => now()->addDays(3)->toDateString(),
            'time_slot_ids' => [$this->slot1->id],
            'activity_name' => 'Rapat Departemen',
            'participant_count' => 20,
            'purpose' => 'Evaluasi semester',
        ]);

        // Another non-admin user cannot view or cancel
        $this->actingAs($this->otherUser)->get(route('bookings.show', $booking))->assertForbidden();
        $this->actingAs($this->otherUser)->post(route('bookings.cancel', $booking))->assertForbidden();

        // Owner cancels
        $this->actingAs($this->dosen)
            ->post(route('bookings.cancel', $booking), ['cancellation_reason' => 'Agenda dijadwalkan ulang'])
            ->assertSessionHasNoErrors();

        $booking->refresh();
        $this->assertEquals(Booking::STATUS_CANCELLED, $booking->status);
        $this->assertDatabaseCount('room_slot_reservations', 0);
        $this->assertDatabaseHas('booking_logs', [
            'booking_id' => $booking->id,
            'new_status' => Booking::STATUS_CANCELLED,
        ]);

        // Owner still sees booking in history
        $this->actingAs($this->dosen)
            ->get(route('bookings.index'))
            ->assertOk()
            ->assertSee($booking->booking_code);
    }
}
