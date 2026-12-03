<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Room;
use App\Models\TimeSlot;
use App\Models\User;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditorialPagesRenderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SettingSeeder::class);
    }

    public function test_all_redesigned_editorial_and_admin_pages_render_without_errors(): void
    {
        $admin = User::factory()->admin()->create();
        $dosen = User::factory()->dosenStaff()->create();
        $building = Building::factory()->create(['is_active' => true]);
        $room = Room::factory()->create(['building_id' => $building->id, 'status' => Room::STATUS_ACTIVE]);
        TimeSlot::create([
            'name' => 'Slot 1',
            'start_time' => '07:00:00',
            'end_time' => '09:00:00',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // Public editorial homepage
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Find Your Space.')
            ->assertSee('Make Your Moment.');

        // User editorial pages
        $this->actingAs($dosen)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Find Your Space.');

        $this->actingAs($dosen)->get(route('rooms.catalog'))
            ->assertOk()
            ->assertSee($room->name);

        $this->actingAs($dosen)->get(route('rooms.show', $room))
            ->assertOk()
            ->assertSee($room->code);

        $this->actingAs($dosen)->get(route('bookings.create'))
            ->assertOk()
            ->assertSee('Pilih Tanggal Pemakaian');

        $this->actingAs($dosen)->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Pengaturan Profil');

        // Admin workspace & CRUD pages
        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin Fakultas');

        $this->actingAs($admin)->get(route('admin.facilities.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.unavailabilities.index'))->assertOk();
    }
}
