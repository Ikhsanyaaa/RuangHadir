<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsAttendanceWorld;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase, BuildsAttendanceWorld;

    // ---- Issue #1: supervisor cannot deactivate a Super Admin ----

    public function test_supervisor_cannot_deactivate_super_admin_via_direct_endpoint(): void
    {
        $superAdmin = $this->makeAdmin(Role::SuperAdmin);
        $supervisor = $this->makeAdmin(Role::Supervisor);

        $this->actingAs($supervisor)
            ->delete("/admin/users/{$superAdmin->id}")
            ->assertForbidden();

        $this->assertTrue($superAdmin->fresh()->is_active);
    }

    public function test_hrd_cannot_deactivate_super_admin(): void
    {
        $superAdmin = $this->makeAdmin(Role::SuperAdmin);
        $hrd = $this->makeAdmin(Role::Hrd);

        $this->actingAs($hrd)
            ->delete("/admin/users/{$superAdmin->id}")
            ->assertForbidden();

        $this->assertTrue($superAdmin->fresh()->is_active);
    }

    public function test_super_admin_can_deactivate_another_super_admin(): void
    {
        $actor = $this->makeAdmin(Role::SuperAdmin);
        $target = $this->makeAdmin(Role::SuperAdmin, ['email' => 'super_admin_2@test.id']);

        $this->actingAs($actor)
            ->delete("/admin/users/{$target->id}")
            ->assertRedirect();

        $this->assertFalse($target->fresh()->is_active);
    }

    public function test_super_admin_cannot_deactivate_own_account(): void
    {
        $actor = $this->makeAdmin(Role::SuperAdmin);

        $this->actingAs($actor)
            ->delete("/admin/users/{$actor->id}")
            ->assertStatus(422);

        $this->assertTrue($actor->fresh()->is_active);
    }

    // ---- Issue #2: role-permission matrix ----

    public function test_super_admin_can_view_users_index(): void
    {
        $admin = $this->makeAdmin(Role::SuperAdmin);

        $this->actingAs($admin)->get('/admin/users')->assertOk();
    }

    public function test_supervisor_is_denied_admin_management_pages(): void
    {
        $supervisor = $this->makeAdmin(Role::Supervisor);

        $this->actingAs($supervisor)->get('/admin/users')->assertForbidden();
        $this->actingAs($supervisor)->get('/admin/settings')->assertForbidden();
        $this->actingAs($supervisor)->get('/admin/audit-logs')->assertForbidden();
        $this->actingAs($supervisor)->get('/admin/departments')->assertForbidden();
        $this->actingAs($supervisor)->get('/admin/employees')->assertForbidden();
        $this->actingAs($supervisor)->get('/admin/employees/create')->assertForbidden();
    }

    public function test_hrd_is_denied_super_admin_only_pages(): void
    {
        $hrd = $this->makeAdmin(Role::Hrd);

        $this->actingAs($hrd)->get('/admin/users')->assertForbidden();
        $this->actingAs($hrd)->get('/admin/settings')->assertForbidden();
        $this->actingAs($hrd)->get('/admin/audit-logs')->assertForbidden();
    }

    public function test_hrd_can_manage_employees_and_organization(): void
    {
        $hrd = $this->makeAdmin(Role::Hrd);

        $this->actingAs($hrd)->get('/admin/employees')->assertOk();
        $this->actingAs($hrd)->get('/admin/employees/create')->assertOk();
        $this->actingAs($hrd)->get('/admin/departments')->assertOk();
        $this->actingAs($hrd)->get('/admin/locations')->assertOk();
    }

    public function test_supervisor_can_access_operational_pages(): void
    {
        $supervisor = $this->makeAdmin(Role::Supervisor);

        $this->actingAs($supervisor)->get('/admin/dashboard')->assertOk();
        $this->actingAs($supervisor)->get('/admin/schedules')->assertOk();
        $this->actingAs($supervisor)->get('/admin/attendance')->assertOk();
        $this->actingAs($supervisor)->get('/admin/leave')->assertOk();
        $this->actingAs($supervisor)->get('/admin/reports')->assertOk();
    }

    public function test_supervisor_cannot_correct_attendance(): void
    {
        $employee = $this->makeEmployee();
        $location = $this->makeLocation();
        $shift = $this->makeShift();
        $schedule = $this->makeSchedule($employee, $shift, $location, now()->subHours(9), now()->subHour(), now()->toDateString());
        $attendance = \App\Models\Attendance::create([
            'employee_id' => $employee->id,
            'schedule_id' => $schedule->id,
            'work_date' => now()->toDateString(),
            'check_in_at' => now()->subHours(9),
            'attendance_status' => 'present',
        ]);
        $supervisor = $this->makeAdmin(Role::Supervisor);

        $this->actingAs($supervisor)
            ->put("/admin/attendance/{$attendance->id}/correct", [
                'reason' => 'coba koreksi',
                'attendance_status' => 'late',
                'late_minutes' => 5,
            ])
            ->assertForbidden();
    }

    public function test_supervisor_can_approve_leave(): void
    {
        $employee = $this->makeEmployee();
        $leave = \App\Models\LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type' => 'cuti',
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDay()->toDateString(),
            'approval_status' => 'pending',
        ]);
        $supervisor = $this->makeAdmin(Role::Supervisor);

        $this->actingAs($supervisor)
            ->post("/admin/leave/{$leave->id}/approve", ['approval_note' => 'ok'])
            ->assertRedirect();
    }

    public function test_employee_cannot_reach_admin_pages(): void
    {
        $employee = $this->makeEmployee();
        $user = $this->makeUser($employee);

        $this->actingAs($user)->get('/admin/users')->assertForbidden();
        $this->actingAs($user)->get('/admin/locations')->assertForbidden();
    }

    public function test_deactivated_user_cannot_activate_via_direct_endpoint(): void
    {
        // A non-admin (employee) hitting the users endpoint is forbidden.
        $employee = $this->makeEmployee();
        $user = $this->makeUser($employee);
        $target = $this->makeAdmin(Role::Hrd);

        $this->actingAs($user)
            ->delete("/admin/users/{$target->id}")
            ->assertForbidden();

        $this->assertTrue($target->fresh()->is_active);
    }
}