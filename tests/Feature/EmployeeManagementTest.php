<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\BuildsAttendanceWorld;
use Tests\TestCase;

class EmployeeManagementTest extends TestCase
{
    use RefreshDatabase, BuildsAttendanceWorld;

    private function payload(array $overrides = []): array
    {
        static $n = 0;
        $n++;

        return array_merge([
            'employee_number' => 'RH-' . str_pad((string) $n, 3, '0', STR_PAD_LEFT),
            'full_name' => 'Karyawan Baru ' . $n,
            'email' => 'baru' . $n . '@test.id',
            'phone' => '0812' . $n,
            'employment_status' => 'active',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ], $overrides);
    }

    public function test_creating_employee_creates_account_with_password(): void
    {
        $admin = $this->makeAdmin(Role::SuperAdmin);
        $data = $this->payload();

        $this->actingAs($admin)->post('/admin/employees', $data)->assertRedirect();

        $user = User::where('email', $data['email'])->first();
        $this->assertNotNull($user);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
    }

    public function test_creating_employee_without_password_uses_default(): void
    {
        $admin = $this->makeAdmin(Role::SuperAdmin);
        $data = $this->payload(['password' => null, 'password_confirmation' => null]);

        $this->actingAs($admin)->post('/admin/employees', $data)->assertRedirect();

        $user = User::where('email', $data['email'])->first();
        $this->assertTrue(Hash::check('password', $user->password));
    }

    public function test_short_password_is_rejected(): void
    {
        $admin = $this->makeAdmin(Role::SuperAdmin);

        $response = $this->actingAs($admin)
            ->post('/admin/employees', $this->payload(['password' => '123', 'password_confirmation' => '123']));

        $response->assertSessionHasErrors('password');
        $message = session('errors')->default->first('password');
        $this->assertStringContainsString('minimal 8', $message);
    }

    public function test_created_account_password_is_shown_in_flash(): void
    {
        $admin = $this->makeAdmin(Role::SuperAdmin);
        $data = $this->payload(['password' => 'rahasia123', 'password_confirmation' => 'rahasia123']);

        $this->actingAs($admin)->post('/admin/employees', $data);

        $this->assertStringContainsString('rahasia123', (string) session('status'));
    }

    public function test_updating_employee_can_reset_account_password(): void
    {
        $admin = $this->makeAdmin(Role::SuperAdmin);
        $employee = $this->makeEmployee();
        $user = $this->makeUser($employee);

        $this->actingAs($admin)->put("/admin/employees/{$employee->id}", [
            'employee_number' => $employee->employee_number,
            'full_name' => $employee->full_name,
            'email' => $employee->email,
            'employment_status' => 'active',
            'password' => 'barubaru123',
            'password_confirmation' => 'barubaru123',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('barubaru123', $user->fresh()->password));
    }
}