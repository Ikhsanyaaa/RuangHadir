<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsAttendanceWorld;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase, BuildsAttendanceWorld;

    public function test_employee_can_login_with_employee_number(): void
    {
        $employee = $this->makeEmployee(['employee_number' => 'RH-024']);
        $this->makeUser($employee);

        $response = $this->post('/login', ['login' => 'RH-024', 'password' => 'password']);

        $response->assertRedirect(route('employee.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $employee = $this->makeEmployee();
        $this->makeUser($employee);

        $response = $this->from('/login')->post('/login', ['login' => $employee->employee_number, 'password' => 'salah']);

        $response->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_inactive_account_cannot_login(): void
    {
        $employee = $this->makeEmployee();
        $this->makeUser($employee, Role::Employee, ['is_active' => false]);

        $response = $this->from('/login')->post('/login', ['login' => $employee->employee_number, 'password' => 'password']);

        $response->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_employee_cannot_access_admin_area(): void
    {
        $employee = $this->makeEmployee();
        $user = $this->makeUser($employee);

        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = $this->makeAdmin(Role::SuperAdmin);

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/employee/dashboard')->assertRedirect(route('login'));
    }
}