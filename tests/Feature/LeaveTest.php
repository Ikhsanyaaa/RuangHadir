<?php

namespace Tests\Feature;

use App\Enums\ApprovalStatus;
use App\Enums\Role;
use App\Models\LeaveRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsAttendanceWorld;
use Tests\TestCase;

class LeaveTest extends TestCase
{
    use RefreshDatabase, BuildsAttendanceWorld;

    public function test_employee_can_submit_leave_request(): void
    {
        $employee = $this->makeEmployee();
        $user = $this->makeUser($employee);

        $this->actingAs($user)->post('/employee/leave-requests', [
            'leave_type' => 'cuti',
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'reason' => 'Keperluan keluarga',
        ])->assertRedirect(route('employee.leave.index'));

        $this->assertDatabaseHas('leave_requests', [
            'employee_id' => $employee->id,
            'approval_status' => ApprovalStatus::Pending->value,
        ]);
    }

    public function test_hrd_can_approve_leave(): void
    {
        $employee = $this->makeEmployee();
        $request = LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type' => 'izin',
            'start_date' => now()->toDateString(),
            'end_date' => now()->toDateString(),
            'reason' => 'Test',
            'approval_status' => ApprovalStatus::Pending,
        ]);
        $hrd = $this->makeAdmin(Role::Hrd);

        $this->actingAs($hrd)->post("/admin/leave/{$request->id}/approve", ['approval_note' => 'OK'])
            ->assertRedirect();

        $this->assertEquals(ApprovalStatus::Approved, $request->refresh()->approval_status);
    }

    public function test_hrd_can_reject_leave(): void
    {
        $employee = $this->makeEmployee();
        $request = LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type' => 'sakit',
            'start_date' => now()->toDateString(),
            'end_date' => now()->toDateString(),
            'approval_status' => ApprovalStatus::Pending,
        ]);
        $hrd = $this->makeAdmin(Role::Hrd);

        $this->actingAs($hrd)->post("/admin/leave/{$request->id}/reject", ['approval_note' => 'Tidak memenuhi'])
            ->assertRedirect();

        $this->assertEquals(ApprovalStatus::Rejected, $request->refresh()->approval_status);
    }

    public function test_employee_can_view_leave_page(): void
    {
        $employee = $this->makeEmployee();
        $user = $this->makeUser($employee);

        $this->actingAs($user)->get('/employee/leave-requests')->assertOk();
    }

    public function test_submitting_leave_notifies_all_admins(): void
    {
        $employee = $this->makeEmployee();
        $user = $this->makeUser($employee);
        $superAdmin = $this->makeAdmin(Role::SuperAdmin);
        $hrd = $this->makeAdmin(Role::Hrd);
        $supervisor = $this->makeAdmin(Role::Supervisor);

        $this->actingAs($user)->post('/employee/leave-requests', [
            'leave_type' => 'cuti',
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'reason' => 'Keperluan keluarga',
        ])->assertRedirect();

        foreach ([$superAdmin, $hrd, $supervisor] as $admin) {
            $this->assertDatabaseHas('notifications', [
                'user_id' => $admin->id,
                'notification_type' => 'leave_submitted',
            ]);
        }
    }

    public function test_approving_leave_notifies_employee(): void
    {
        $employee = $this->makeEmployee();
        $user = $this->makeUser($employee);
        $request = LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type' => 'izin',
            'start_date' => now()->toDateString(),
            'end_date' => now()->toDateString(),
            'approval_status' => ApprovalStatus::Pending,
        ]);
        $hrd = $this->makeAdmin(Role::Hrd);

        $this->actingAs($hrd)->post("/admin/leave/{$request->id}/approve", ['approval_note' => 'OK'])
            ->assertRedirect();

        $this->assertDatabaseHas('notifications', [
            'user_id' => $user->id,
            'notification_type' => 'leave_approved',
        ]);
    }

    public function test_admin_can_view_notifications_page(): void
    {
        $admin = $this->makeAdmin(Role::Supervisor);

        $this->actingAs($admin)->get('/admin/notifications')->assertOk();
    }

    public function test_employee_cannot_approve_leave(): void
    {
        $employee = $this->makeEmployee();
        $user = $this->makeUser($employee);
        $request = LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type' => 'izin',
            'start_date' => now()->toDateString(),
            'end_date' => now()->toDateString(),
            'approval_status' => ApprovalStatus::Pending,
        ]);

        $this->actingAs($user)->post("/admin/leave/{$request->id}/approve")->assertForbidden();
    }
}