<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Facility;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RoomManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_rooms_with_facilities_and_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $building = Building::factory()->create();
        $facility = Facility::factory()->create(['name' => 'Proyektor HD']);

        $response = $this->actingAs($admin)->post(route('admin.rooms.store'), [
            'building_id' => $building->id,
            'code' => 'LAB-01',
            'name' => 'Lab Mikrobiologi',
            'floor' => 'Lantai 2',
            'capacity' => 40,
            'room_type' => 'laboratorium',
            'description' => 'Lab praktikum mikrobiologi',
            'status' => Room::STATUS_ACTIVE,
            'facilities' => [$facility->id],
            'image' => UploadedFile::fake()->image('lab.jpg'),
        ]);

        $response->assertRedirect(route('admin.rooms.index'));

        $room = Room::where('code', 'LAB-01')->firstOrFail();
        $this->assertEquals(40, $room->capacity);
        $this->assertTrue($room->facilities->contains($facility));
        $this->assertNotNull($room->image);
        Storage::disk('public')->assertExists($room->image);

        $this->actingAs($admin)->put(route('admin.rooms.update', $room), [
            'building_id' => $building->id,
            'code' => 'LAB-01',
            'name' => 'Lab Mikrobiologi Klinik',
            'floor' => 'Lantai 2',
            'capacity' => 45,
            'room_type' => 'laboratorium',
            'status' => Room::STATUS_ACTIVE,
            'facilities' => [$facility->id],
        ])->assertRedirect(route('admin.rooms.index'));

        $this->assertEquals('Lab Mikrobiologi Klinik', $room->fresh()->name);
        $this->assertEquals(45, $room->fresh()->capacity);

        $this->actingAs($admin)->delete(route('admin.rooms.destroy', $room))
            ->assertRedirect(route('admin.rooms.index'));

        $this->assertDatabaseMissing('rooms', ['id' => $room->id]);
    }
}
