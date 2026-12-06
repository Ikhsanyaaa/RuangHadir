<?php

namespace Tests\Concerns;

use App\Enums\Role;
use App\Enums\ScheduleStatus;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeSchedule;
use App\Models\Position;
use App\Models\Shift;
use App\Models\User;
use App\Models\WorkLocation;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;

trait BuildsAttendanceWorld
{
    protected function makeLocation(array $overrides = []): WorkLocation
    {
        return WorkLocation::create(array_merge([
            'location_name' => 'Kantor Uji',
            'address' => 'Jl. Test No. 1',
            'latitude' => -5.147665,
            'longitude' => 119.415210,
            'allowed_radius_meters' => 100,
            'max_gps_accuracy_meters' => 50,
            'is_active' => true,
        ], $overrides));
    }

    protected function makeShift(array $overrides = []): Shift
    {
        return Shift::create(array_merge([
            'shift_name' => 'Shift Uji',
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
            'late_tolerance_minutes' => 10,
            'checkin_open_minutes' => 120,
            'checkout_grace_minutes' => 60,
            'is_overnight' => false,
            'is_active' => true,
        ], $overrides));
    }

    protected function makeEmployee(array $overrides = []): Employee
    {
        static $n = 0;
        $n++;
        $dept = Department::firstOrCreate(['department_name' => 'Operasional'], ['is_active' => true]);
        $pos = Position::firstOrCreate(['position_name' => 'Staf'], ['is_active' => true]);

        return Employee::create(array_merge([
            'employee_number' => 'RH-' . str_pad((string) $n, 3, '0', STR_PAD_LEFT),
            'full_name' => 'Karyawan ' . $n,
            'email' => 'karyawan' . $n . '@test.id',
            'phone' => '0812' . $n,
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'join_date' => now()->subMonths(3)->toDateString(),
            'employment_status' => 'active',
        ], $overrides));
    }

    protected function makeUser(Employee $employee, Role $role = Role::Employee, array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => $employee->full_name,
            'email' => $employee->email,
            'employee_number' => $employee->employee_number,
            'employee_id' => $employee->id,
            'password' => 'password',
            'role' => $role,
            'is_active' => true,
        ], $overrides));
    }

    protected function makeAdmin(Role $role = Role::Hrd, array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'Admin ' . $role->value,
            'email' => $role->value . '@test.id',
            'password' => 'password',
            'role' => $role,
            'is_active' => true,
        ], $overrides));
    }

    protected function makeSchedule(
        Employee $employee,
        Shift $shift,
        WorkLocation $location,
        Carbon $start,
        Carbon $end,
        ?string $workDate = null,
    ): EmployeeSchedule {
        return EmployeeSchedule::create([
            'employee_id' => $employee->id,
            'shift_id' => $shift->id,
            'work_location_id' => $location->id,
            'work_date' => $workDate ?? $start->toDateString(),
            'start_at' => $start,
            'end_at' => $end,
            'schedule_status' => ScheduleStatus::Scheduled,
        ]);
    }

    protected function selfie(): UploadedFile
    {
        return UploadedFile::fake()->image('selfie.jpg', 120, 120);
    }

    protected function checkInPayload(array $overrides = []): array
    {
        return array_merge([
            'attendance_type' => 'check_in',
            'latitude' => -5.147665,
            'longitude' => 119.415210,
            'accuracy' => 10,
            'idempotency_key' => 'idem-' . uniqid(),
            'selfie' => $this->selfie(),
        ], $overrides);
    }
}