<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SettingSeeder::class);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('rooms.catalog'))->assertRedirect(route('login'));
        $this->get(route('admin.buildings.index'))->assertRedirect(route('login'));
    }

    public function test_admin_can_access_admin_pages_and_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin Fakultas');

        $this->actingAs($admin)->get(route('admin.buildings.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.rooms.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.time-slots.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.bookings.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.settings.index'))->assertOk();
    }

    public function test_dosen_and_mahasiswa_cannot_access_admin_routes(): void
    {
        $dosen = User::factory()->dosenStaff()->create();
        $mahasiswa = User::factory()->mahasiswa()->create();

        foreach ([$dosen, $mahasiswa] as $user) {
            $this->actingAs($user)->get(route('dashboard'))
                ->assertOk()
                ->assertSee('Dashboard Peminjaman Ruangan');

            $this->actingAs($user)->get(route('admin.buildings.index'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.rooms.index'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.time-slots.index'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.bookings.index'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.users.index'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.reports.index'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.settings.index'))->assertForbidden();
        }
    }
}
