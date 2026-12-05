<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\LeaveRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsAttendanceWorld;
use Tests\TestCase;

class EmployeeAccessTest extends TestCase
{
    use RefreshDatabase, BuildsAttendanceWorld;

    public function test_employee_can_view_own_profile(): void
    {
        $employee = $this->makeEmployee();
        $user = $this->makeUser($employee);

        $this->actingAs($user)->get('/employee/profile')->assertOk();
    }

    public function test_employee_cannot_view_another_employees_leave_attachment(): void
    {
        $owner = $this->makeEmployee();
        $other = $this->makeEmployee();
        $otherUser = $this->makeUser($other);

        $request = LeaveRequest::create([
            'employee_id' => $owner->id,
            'leave_type' => 'cuti',
            'start_date' => now()->toDateString(),
            'end_date' => now()->toDateString(),
            'approval_status' => 'pending',
        ]);

        $this->actingAs($otherUser)
            ->get("/employee/leave-requests/{$request->id}/attachment")
            ->assertForbidden();
    }

    public function test_admin_can_manage_employees(): void
    {
        $admin = $this->makeAdmin(Role::SuperAdmin);

        $this->actingAs($admin)->get('/admin/employees')->assertOk();
        $this->actingAs($admin)->get('/admin/employees/create')->assertOk();
    }
}