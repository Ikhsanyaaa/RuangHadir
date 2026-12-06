<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\WorkLocation;
use App\Services\AttendanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsAttendanceWorld;
use Tests\TestCase;

class LocationTest extends TestCase
{
    use RefreshDatabase, BuildsAttendanceWorld;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'location_name' => 'Kantor Baru',
            'address' => 'Jl. Baru 1',
            'latitude' => -5.147665,
            'longitude' => 119.415210,
            'allowed_radius_meters' => 100,
            'max_gps_accuracy_meters' => 50,
            'is_active' => '1',
        ], $overrides);
    }

    public function test_super_admin_can_store_valid_location(): void
    {
        $admin = $this->makeAdmin(Role::SuperAdmin);

        $this->actingAs($admin)
            ->post('/admin/locations', $this->payload())
            ->assertRedirect(route('admin.locations.index'));

        $this->assertDatabaseHas('work_locations', ['location_name' => 'Kantor Baru']);
    }

    public function test_hrd_can_store_location(): void
    {
        $hrd = $this->makeAdmin(Role::Hrd);

        $this->actingAs($hrd)
            ->post('/admin/locations', $this->payload())
            ->assertRedirect();

        $this->assertDatabaseHas('work_locations', ['location_name' => 'Kantor Baru']);
    }

    public function test_supervisor_cannot_store_location(): void
    {
        $supervisor = $this->makeAdmin(Role::Supervisor);

        $this->actingAs($supervisor)
            ->post('/admin/locations', $this->payload())
            ->assertForbidden();

        $this->assertDatabaseMissing('work_locations', ['location_name' => 'Kantor Baru']);
    }

    public function test_latitude_out_of_range_is_rejected(): void
    {
        $admin = $this->makeAdmin(Role::SuperAdmin);

        $this->actingAs($admin)
            ->post('/admin/locations', $this->payload(['latitude' => 200]))
            ->assertSessionHasErrors('latitude');
    }

    public function test_longitude_out_of_range_is_rejected(): void
    {
        $admin = $this->makeAdmin(Role::SuperAdmin);

        $this->actingAs($admin)
            ->post('/admin/locations', $this->payload(['longitude' => 999]))
            ->assertSessionHasErrors('longitude');
    }

    public function test_malformed_coordinates_are_rejected(): void
    {
        $admin = $this->makeAdmin(Role::SuperAdmin);

        $this->actingAs($admin)
            ->post('/admin/locations', $this->payload(['latitude' => 'abc']))
            ->assertSessionHasErrors('latitude');
    }

    public function test_locations_index_renders_a_map(): void
    {
        $this->makeLocation();
        $admin = $this->makeAdmin(Role::SuperAdmin);

        $this->actingAs($admin)
            ->get('/admin/locations')
            ->assertOk()
            ->assertSee('data-map', false);
    }

    public function test_location_form_renders_a_map(): void
    {
        $admin = $this->makeAdmin(Role::SuperAdmin);

        $this->actingAs($admin)
            ->get('/admin/locations/create')
            ->assertOk()
            ->assertSee('data-map', false);
    }

    public function test_employee_cannot_access_admin_locations(): void
    {
        $employee = $this->makeEmployee();
        $user = $this->makeUser($employee);

        $this->actingAs($user)->get('/admin/locations')->assertForbidden();
    }

    public function test_geofence_distance_is_computed_server_side(): void
    {
        $office = $this->makeLocation();

        $inside = AttendanceService::distanceMeters(
            (float) $office->latitude,
            (float) $office->longitude,
            (float) $office->latitude + 0.0005,
            (float) $office->longitude,
        );
        $outside = AttendanceService::distanceMeters(
            (float) $office->latitude,
            (float) $office->longitude,
            (float) $office->latitude + 0.05,
            (float) $office->longitude,
        );

        $this->assertLessThan($office->allowed_radius_meters, $inside);
        $this->assertGreaterThan($office->allowed_radius_meters, $outside);
    }
}