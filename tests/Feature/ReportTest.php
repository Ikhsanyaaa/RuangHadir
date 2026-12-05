<?php

namespace Tests\Feature;

use App\Enums\AttendanceStatus;
use App\Enums\Role;
use App\Models\Attendance;
use App\Services\ReportingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsAttendanceWorld;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase, BuildsAttendanceWorld;

    public function test_date_filtering_returns_only_matching_records(): void
    {
        $employee = $this->makeEmployee();
        $location = $this->makeLocation();
        $shift = $this->makeShift();

        $s1 = $this->makeSchedule($employee, $shift, $location, now()->subDay(), now()->subDay()->addHours(8), now()->subDay()->toDateString());
        $s2 = $this->makeSchedule($employee, $shift, $location, now()->subDays(5), now()->subDays(5)->addHours(8), now()->subDays(5)->toDateString());

        Attendance::create(['employee_id' => $employee->id, 'schedule_id' => $s1->id, 'work_date' => now()->subDay()->toDateString(), 'check_in_at' => now()->subDay(), 'attendance_status' => AttendanceStatus::Present]);
        Attendance::create(['employee_id' => $employee->id, 'schedule_id' => $s2->id, 'work_date' => now()->subDays(5)->toDateString(), 'check_in_at' => now()->subDays(5), 'attendance_status' => AttendanceStatus::Late]);

        $service = app(ReportingService::class);
        $filtered = $service->filteredAttendance(['start' => now()->subDay()->toDateString(), 'end' => now()->subDay()->toDateString()])->get();

        $this->assertCount(1, $filtered);
        $this->assertEquals(now()->subDay()->toDateString(), $filtered->first()->work_date->toDateString());
    }

    public function test_dashboard_totals_are_correct(): void
    {
        $employee = $this->makeEmployee();
        $location = $this->makeLocation();
        $shift = $this->makeShift();
        $schedule = $this->makeSchedule($employee, $shift, $location, now()->subMinutes(5), now()->addHours(8), now()->toDateString());
        Attendance::create(['employee_id' => $employee->id, 'schedule_id' => $schedule->id, 'work_date' => now()->toDateString(), 'check_in_at' => now(), 'attendance_status' => AttendanceStatus::Present]);

        $stats = app(ReportingService::class)->dashboardStats(now());

        $this->assertGreaterThanOrEqual(1, $stats['present']);
    }

    public function test_excel_export_downloads_a_file(): void
    {
        $employee = $this->makeEmployee();
        $location = $this->makeLocation();
        $shift = $this->makeShift();
        $schedule = $this->makeSchedule($employee, $shift, $location, now()->subMinutes(5), now()->addHours(8), now()->toDateString());
        Attendance::create(['employee_id' => $employee->id, 'schedule_id' => $schedule->id, 'work_date' => now()->toDateString(), 'check_in_at' => now(), 'attendance_status' => AttendanceStatus::Present]);
        $admin = $this->makeAdmin(Role::Hrd);

        $response = $this->actingAs($admin)->get('/admin/reports/export?date=' . now()->toDateString());

        $response->assertOk();
        $this->assertStringContainsString('spreadsheetml', $response->headers->get('content-type'));
    }
}