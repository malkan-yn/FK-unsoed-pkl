<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Room;
use App\Models\TimeSlot;
use App\Models\User;
use App\Services\BookingService;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalendarNotificationReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SettingSeeder::class);
    }

    public function test_calendar_masks_sensitive_requester_details_from_other_users(): void
    {
        $admin = User::factory()->admin()->create();
        $dosen = User::factory()->dosenStaff()->create(['name' => 'dr. Rahasia Khusus']);
        $mahasiswa = User::factory()->mahasiswa()->create();

        $building = Building::factory()->create();
        $room = Room::factory()->create(['building_id' => $building->id, 'capacity' => 50, 'room_type' => 'ruang_kelas']);
        $slot = TimeSlot::create(['name' => 'Slot 1', 'start_time' => '07:00:00', 'end_time' => '09:00:00', 'sort_order' => 1, 'is_active' => true]);

        $booking = app(BookingService::class)->createBooking($dosen, [
            'room_id' => $room->id,
            'booking_date' => now()->addDay()->toDateString(),
            'time_slot_ids' => [$slot->id],
            'activity_name' => 'Rapat Rahasia Senat',
            'participant_count' => 15,
            'purpose' => 'Agenda tertutup',
        ]);

        // Other user sees slot used, not requester name or activity name
        $this->actingAs($mahasiswa)->get(route('calendar.index'))
            ->assertOk()
            ->assertDontSee('dr. Rahasia Khusus')
            ->assertDontSee('Rapat Rahasia Senat');

        // Admin sees full details
        $this->actingAs($admin)->get(route('calendar.index'))
            ->assertOk()
            ->assertSee('Rapat Rahasia Senat');
    }

    public function test_notifications_and_reports_pdf_excel_work(): void
    {
        $admin = User::factory()->admin()->create();
        $dosen = User::factory()->dosenStaff()->create();
        $building = Building::factory()->create();
        $room = Room::factory()->create(['building_id' => $building->id, 'capacity' => 50, 'room_type' => 'ruang_kelas']);
        $slot = TimeSlot::create(['name' => 'Slot 1', 'start_time' => '07:00:00', 'end_time' => '09:00:00', 'sort_order' => 1, 'is_active' => true]);

        $booking = app(BookingService::class)->createBooking($dosen, [
            'room_id' => $room->id,
            'booking_date' => now()->addDay()->toDateString(),
            'time_slot_ids' => [$slot->id],
            'activity_name' => 'Kuliah Uji Coba Laporan',
            'participant_count' => 20,
            'purpose' => 'Keperluan testing laporan',
        ]);

        app(BookingService::class)->approveBooking($booking, $admin);

        // Notifications page & mark all read
        $this->actingAs($dosen)->get(route('notifications.index'))->assertOk();
        $this->actingAs($dosen)->post(route('notifications.read-all'))->assertRedirect();
        $this->assertEquals(0, $dosen->fresh()->unreadNotifications()->count());

        // Reports HTML, PDF, Excel
        $this->actingAs($admin)->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('Kuliah Uji Coba Laporan');

        $pdfResponse = $this->actingAs($admin)->get(route('admin.reports.pdf'));
        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));

        $excelResponse = $this->actingAs($admin)->get(route('admin.reports.excel'));
        $excelResponse->assertOk();
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $excelResponse->headers->get('content-type')
        );
    }
}
