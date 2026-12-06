<?php

namespace Tests\Feature;

use App\Enums\AttendanceStatus;
use App\Enums\Role;
use App\Models\Attendance;
use App\Models\AuditLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\Concerns\BuildsAttendanceWorld;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase, BuildsAttendanceWorld;

    private function activeSchedule($employee, array $shiftOverrides = [], int $startOffsetMinutes = -5)
    {
        $location = $this->makeLocation();
        $shift = $this->makeShift($shiftOverrides);
        $start = now()->copy()->addMinutes($startOffsetMinutes);
        $end = now()->copy()->addHours(8);
        $schedule = $this->makeSchedule($employee, $shift, $location, $start, $end);

        return [$location, $shift, $schedule];
    }

    public function test_valid_check_in_creates_present_attendance(): void
    {
        $employee = $this->makeEmployee();
        $user = $this->makeUser($employee);
        [$location, $shift, $schedule] = $this->activeSchedule($employee);

        $response = $this->actingAs($user)->postJson('/employee/attendance/check-in', $this->checkInPayload());

        $response->assertOk()->assertJson(['success' => true]);
        $attendance = Attendance::where('schedule_id', $schedule->id)->first();
        $this->assertNotNull($attendance);
        $this->assertEquals(AttendanceStatus::Present, $attendance->attendance_status);
        $this->assertNotNull($attendance->check_in_photo_path);
    }

    public function test_duplicate_check_in_with_new_key_is_rejected(): void
    {
        $employee = $this->makeEmployee();
        $user = $this->makeUser($employee);
        $this->activeSchedule($employee);

        $this->actingAs($user)->postJson('/employee/attendance/check-in', $this->checkInPayload())->assertOk();
        $this->actingAs($user)->postJson('/employee/attendance/check-in', $this->checkInPayload([
            'idempotency_key' => 'different-key',
        ]))->assertStatus(409);
    }

    public function test_replayed_idempotency_returns_existing(): void
    {
        $employee = $this->makeEmployee();
        $user = $this->makeUser($employee);
        $this->activeSchedule($employee);

        $payload = $this->checkInPayload(['idempotency_key' => 'same-key']);
        $this->actingAs($user)->postJson('/employee/attendance/check-in', $payload)->assertOk();
        $this->actingAs($user)->postJson('/employee/attendance/check-in', $payload)
            ->assertOk()->assertJson(['replayed' => true]);
    }

    public function test_check_out_without_check_in_is_rejected(): void
    {
        $employee = $this->makeEmployee();
        $user = $this->makeUser($employee);
        $this->activeSchedule($employee);

        $this->actingAs($user)->postJson('/employee/attendance/check-out', $this->checkInPayload([
            'attendance_type' => 'check_out',
        ]))->assertStatus(409);
    }

    public function test_gps_outside_radius_is_rejected(): void
    {
        $employee = $this->makeEmployee();
        $user = $this->makeUser($employee);
        $this->activeSchedule($employee);

        $this->actingAs($user)->postJson('/employee/attendance/check-in', $this->checkInPayload([
            'latitude' => 0.0,
            'longitude' => 0.0,
        ]))->assertStatus(422);
    }

    public function test_poor_gps_accuracy_is_rejected(): void
    {
        $employee = $this->makeEmployee();
        $user = $this->makeUser($employee);
        $this->activeSchedule($employee);

        $this->actingAs($user)->postJson('/employee/attendance/check-in', $this->checkInPayload([
            'accuracy' => 200,
        ]))->assertStatus(422);
    }

    public function test_missing_selfie_is_rejected(): void
    {
        $employee = $this->makeEmployee();
        $user = $this->makeUser($employee);
        $this->activeSchedule($employee);

        $payload = $this->checkInPayload();
        unset($payload['selfie']);

        $this->actingAs($user)->postJson('/employee/attendance/check-in', $payload)->assertStatus(422);
    }

    public function test_invalid_image_type_is_rejected(): void
    {
        $employee = $this->makeEmployee();
        $user = $this->makeUser($employee);
        $this->activeSchedule($employee);

        $this->actingAs($user)->postJson('/employee/attendance/check-in', $this->checkInPayload([
            'selfie' => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf'),
        ]))->assertStatus(422);
    }

    public function test_missing_schedule_is_rejected(): void
    {
        $employee = $this->makeEmployee();
        $user = $this->makeUser($employee);

        $this->actingAs($user)->postJson('/employee/attendance/check-in', $this->checkInPayload())
            ->assertStatus(422);
    }

    public function test_late_check_in_sets_late_status(): void
    {
        $employee = $this->makeEmployee();
        $user = $this->makeUser($employee);
        [$location, $shift, $schedule] = $this->activeSchedule($employee, [], -15);

        $this->actingAs($user)->postJson('/employee/attendance/check-in', $this->checkInPayload())->assertOk();

        $attendance = Attendance::where('schedule_id', $schedule->id)->first();
        $this->assertEquals(AttendanceStatus::Late, $attendance->attendance_status);
        $this->assertGreaterThanOrEqual(10, $attendance->late_minutes);
    }

    public function test_overnight_shift_check_in_works(): void
    {
        $employee = $this->makeEmployee();
        $user = $this->makeUser($employee);
        [$location, $shift, $schedule] = $this->activeSchedule($employee, ['is_overnight' => true, 'start_time' => '23:00:00', 'end_time' => '07:00:00']);

        $this->actingAs($user)->postJson('/employee/attendance/check-in', $this->checkInPayload())->assertOk();
        $this->assertNotNull(Attendance::where('schedule_id', $schedule->id)->first());
    }

    public function test_incomplete_attendance_after_reconciliation(): void
    {
        $employee = $this->makeEmployee();
        $location = $this->makeLocation();
        $shift = $this->makeShift();
        $start = now()->copy()->subHours(10);
        $end = now()->copy()->subHours(2);
        $schedule = $this->makeSchedule($employee, $shift, $location, $start, $end, now()->toDateString());

        Attendance::create([
            'employee_id' => $employee->id,
            'schedule_id' => $schedule->id,
            'work_date' => now()->toDateString(),
            'check_in_at' => $start->copy()->addMinutes(5),
            'attendance_status' => AttendanceStatus::Present,
        ]);

        $this->artisan('attendance:reconcile', ['--date' => now()->toDateString()])->assertSuccessful();

        $attendance = Attendance::where('schedule_id', $schedule->id)->first();
        $this->assertEquals(AttendanceStatus::Incomplete, $attendance->attendance_status);
    }

    public function test_absent_after_reconciliation(): void
    {
        $employee = $this->makeEmployee();
        $location = $this->makeLocation();
        $shift = $this->makeShift();
        $start = now()->copy()->subHours(10);
        $end = now()->copy()->subHours(2);
        $schedule = $this->makeSchedule($employee, $shift, $location, $start, $end, now()->toDateString());

        $this->artisan('attendance:reconcile', ['--date' => now()->toDateString()])->assertSuccessful();

        $attendance = Attendance::where('schedule_id', $schedule->id)->first();
        $this->assertEquals(AttendanceStatus::Absent, $attendance->attendance_status);
    }

    public function test_employee_attendance_page_renders_map(): void
    {
        $employee = $this->makeEmployee();
        $user = $this->makeUser($employee);
        $this->activeSchedule($employee);

        $this->actingAs($user)
            ->get('/employee/attendance?type=check_in')
            ->assertOk()
            ->assertSee('data-map', false);
    }

    public function test_admin_attendance_show_renders_map(): void
    {
        $employee = $this->makeEmployee();
        $location = $this->makeLocation();
        $shift = $this->makeShift();
        $schedule = $this->makeSchedule($employee, $shift, $location, now()->copy()->subHours(9), now()->copy()->subHour(), now()->toDateString());
        $attendance = Attendance::create([
            'employee_id' => $employee->id,
            'schedule_id' => $schedule->id,
            'work_date' => now()->toDateString(),
            'check_in_at' => now()->copy()->subHours(9),
            'check_in_latitude' => $location->latitude,
            'check_in_longitude' => $location->longitude,
            'attendance_status' => AttendanceStatus::Present,
        ]);
        $admin = $this->makeAdmin(Role::Hrd);

        $this->actingAs($admin)
            ->get("/admin/attendance/{$attendance->id}")
            ->assertOk()
            ->assertSee('data-map', false);
    }

    public function test_attendance_correction_writes_audit_log(): void
    {
        $employee = $this->makeEmployee();
        $location = $this->makeLocation();
        $shift = $this->makeShift();
        $schedule = $this->makeSchedule($employee, $shift, $location, now()->copy()->subHours(9), now()->copy()->subHour(), now()->toDateString());
        $attendance = Attendance::create([
            'employee_id' => $employee->id,
            'schedule_id' => $schedule->id,
            'work_date' => now()->toDateString(),
            'check_in_at' => now()->copy()->subHours(9),
            'attendance_status' => AttendanceStatus::Present,
        ]);
        $admin = $this->makeAdmin(Role::Hrd);

        $this->actingAs($admin)->put("/admin/attendance/{$attendance->id}/correct", [
            'reason' => 'Koreksi data salah input',
            'attendance_status' => 'late',
            'late_minutes' => 12,
        ])->assertRedirect();

        $this->assertDatabaseHas('audit_logs', ['action' => 'attendance.correct', 'entity_id' => $attendance->id]);
    }
}