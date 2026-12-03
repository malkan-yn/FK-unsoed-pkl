<?php

namespace Tests\Feature;

use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TimeSlotManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_non_overlapping_time_slots_and_prevent_overlaps(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.time-slots.store'), [
            'name' => 'Slot Pagi',
            'start_time' => '07:00',
            'end_time' => '09:00',
            'sort_order' => 1,
            'is_active' => '1',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('time_slots', ['name' => 'Slot Pagi']);

        // Overlapping slot must fail
        $this->actingAs($admin)->post(route('admin.time-slots.store'), [
            'name' => 'Slot Tabrakan',
            'start_time' => '08:00',
            'end_time' => '10:00',
            'sort_order' => 2,
            'is_active' => '1',
        ])->assertSessionHasErrors('start_time');

        // Start >= End must fail
        $this->actingAs($admin)->post(route('admin.time-slots.store'), [
            'name' => 'Slot Invalid',
            'start_time' => '12:00',
            'end_time' => '10:00',
            'sort_order' => 3,
            'is_active' => '1',
        ])->assertSessionHasErrors('end_time');

        $slot = TimeSlot::firstOrFail();
        $this->actingAs($admin)->post(route('admin.time-slots.toggle', $slot))
            ->assertSessionHasNoErrors();

        $this->assertFalse($slot->fresh()->is_active);
    }
}
