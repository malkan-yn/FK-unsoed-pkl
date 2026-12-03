<?php

namespace Tests\Unit;

use App\Models\Building;
use App\Models\Room;
use App\Models\RoomUnavailability;
use App\Models\TimeSlot;
use App\Models\User;
use App\Services\AvailabilityService;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AvailabilityServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SettingSeeder::class);
    }

    public function test_unavailability_overlap_detection_and_room_status_checks(): void
    {
        $slotMorning = TimeSlot::create([
            'name' => 'Slot 1',
            'start_time' => '07:00:00',
            'end_time' => '09:00:00',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $slotMidday = TimeSlot::create([
            'name' => 'Slot 2',
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $admin = User::factory()->admin()->create();
        $building = Building::factory()->create(['is_active' => true]);
        $room = Room::factory()->create(['building_id' => $building->id, 'status' => Room::STATUS_ACTIVE]);

        $targetDate = now()->addDays(2)->toDateString();

        $partialBlock = RoomUnavailability::create([
            'room_id' => $room->id,
            'start_date' => $targetDate,
            'end_date' => $targetDate,
            'start_time' => '08:00:00',
            'end_time' => '09:00:00',
            'type' => RoomUnavailability::TYPE_MAINTENANCE,
            'reason' => 'Pembersihan ruangan',
            'created_by' => $admin->id,
        ]);

        $this->assertTrue($partialBlock->overlapsTimeSlot($slotMorning));
        $this->assertFalse($partialBlock->overlapsTimeSlot($slotMidday));

        $service = app(AvailabilityService::class);
        $result = $service->getRoomAvailabilityForDate($room, $targetDate, $admin);

        $this->assertTrue($result['room_available']);
        $this->assertFalse($result['slots'][0]['is_available']);
        $this->assertEquals('maintenance', $result['slots'][0]['status']);
        $this->assertTrue($result['slots'][1]['is_available']);
    }
}
