<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BuildingManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_buildings(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.buildings.store'), [
            'code' => 'GD-TEST',
            'name' => 'Gedung Penelitian FK',
            'address' => 'Kampus Gumbreg',
            'floors' => 3,
            'description' => 'Gedung riset terpadu',
            'is_active' => '1',
        ])->assertRedirect(route('admin.buildings.index'));

        $building = Building::where('code', 'GD-TEST')->firstOrFail();
        $this->assertEquals('Gedung Penelitian FK', $building->name);

        $this->actingAs($admin)->put(route('admin.buildings.update', $building), [
            'code' => 'GD-TEST',
            'name' => 'Gedung Penelitian Terpadu',
            'address' => 'Kampus Gumbreg',
            'floors' => 4,
            'is_active' => '1',
        ])->assertRedirect(route('admin.buildings.index'));

        $this->assertEquals('Gedung Penelitian Terpadu', $building->fresh()->name);
        $this->assertEquals(4, $building->fresh()->floors);

        $this->actingAs($admin)->delete(route('admin.buildings.destroy', $building))
            ->assertRedirect(route('admin.buildings.index'));

        $this->assertDatabaseMissing('buildings', ['id' => $building->id]);
    }
}
