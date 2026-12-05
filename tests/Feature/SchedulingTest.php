<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Enums\ScheduleStatus;
use App\Models\EmployeeSchedule;
use App\Services\SchedulingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsAttendanceWorld;
use Tests\TestCase;

class SchedulingTest extends TestCase
{
    use RefreshDatabase, BuildsAttendanceWorld;

    public function test_admin_can_create_schedule(): void
    {
        $employee = $this->makeEmployee();
        $location = $this->makeLocation();
        $shift = $this->makeShift();
        $admin = $this->makeAdmin(Role::Hrd);

        $this->actingAs($admin)->post('/admin/schedules', [
            'employee_id' => $employee->id,
            'shift_id' => $shift->id,
            'work_location_id' => $location->id,
            'work_date' => now()->addDay()->toDateString(),
        ])->assertRedirect();

        $this->assertDatabaseHas('employee_schedules', [
            'employee_id' => $employee->id,
            'schedule_status' => ScheduleStatus::Scheduled->value,
        ]);
    }

    public function test_overlapping_schedule_is_rejected(): void
    {
        $employee = $this->makeEmployee();
        $location = $this->makeLocation();
        $shiftA = $this->makeShift(['shift_name' => 'A', 'start_time' => '08:00:00', 'end_time' => '17:00:00']);
        $shiftB = $this->makeShift(['shift_name' => 'B', 'start_time' => '09:00:00', 'end_time' => '10:00:00']);
        $admin = $this->makeAdmin(Role::Hrd);
        $date = now()->addDay()->toDateString();

        $this->actingAs($admin)->post('/admin/schedules', [
            'employee_id' => $employee->id, 'shift_id' => $shiftA->id,
            'work_location_id' => $location->id, 'work_date' => $date,
        ])->assertRedirect();

        $this->actingAs($admin)->from('/admin/schedules')->post('/admin/schedules', [
            'employee_id' => $employee->id, 'shift_id' => $shiftB->id,
            'work_location_id' => $location->id, 'work_date' => $date,
        ])->assertSessionHasErrors('schedule');

        $this->assertSame(1, EmployeeSchedule::where('employee_id', $employee->id)->count());
    }

    public function test_overnight_window_rolls_to_next_day(): void
    {
        $shift = $this->makeShift(['start_time' => '23:00:00', 'end_time' => '07:00:00', 'is_overnight' => true]);

        $window = SchedulingService::buildWindow($shift, '2026-01-01');

        $this->assertEquals('2026-01-01 23:00:00', $window['start_at']->format('Y-m-d H:i:s'));
        $this->assertEquals('2026-01-02 07:00:00', $window['end_at']->format('Y-m-d H:i:s'));
    }
}