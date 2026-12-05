<?php

namespace Database\Seeders;

use App\Enums\ApprovalStatus;
use App\Enums\AttendanceStatus;
use App\Enums\LeaveType;
use App\Enums\Role;
use App\Enums\ScheduleStatus;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeSchedule;
use App\Models\LeaveRequest;
use App\Models\Position;
use App\Models\Shift;
use App\Models\User;
use App\Models\WorkLocation;
use App\Services\SchedulingService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $dept = fn (string $n) => Department::where('department_name', $n)->first();
        $pos = fn (string $n) => Position::where('position_name', $n)->first();
        $loc = WorkLocation::where('location_name', 'Kantor Pusat Makassar')->first();
        $shift = fn (string $n) => Shift::where('shift_name', $n)->first();

        // ---- Administrative accounts ----
        $this->admin('Administrator', 'admin@celebeskarya.id', Role::SuperAdmin);
        $this->admin('Siti Rahmawati', 'hrd@celebeskarya.id', Role::Hrd);
        $this->admin('Hendra Wijaya', 'supervisor@celebeskarya.id', Role::Supervisor);

        // ---- Employees ----
        $employees = [
            ['number' => 'RH-024', 'name' => 'Andi Pratama', 'dept' => 'Operasional', 'pos' => 'Staf Operasional', 'shift' => 'Shift Pagi'],
            ['number' => 'RH-025', 'name' => 'Dewi Sartika', 'dept' => 'Keuangan', 'pos' => 'Analis Keuangan', 'shift' => 'Shift Pagi'],
            ['number' => 'RH-026', 'name' => 'Budi Santoso', 'dept' => 'Teknologi', 'pos' => 'Developer', 'shift' => 'Shift Pagi'],
            ['number' => 'RH-027', 'name' => 'Rizky Ramadhan', 'dept' => 'Logistik', 'pos' => 'Staf Logistik', 'shift' => 'Shift Siang'],
            ['number' => 'RH-028', 'name' => 'Nadia Putri', 'dept' => 'Pemasaran', 'pos' => 'Staf Pemasaran', 'shift' => 'Shift Pagi'],
            ['number' => 'RH-029', 'name' => 'Fajar Hidayat', 'dept' => 'Teknologi', 'pos' => 'Developer', 'shift' => 'Shift Malam'],
        ];

        $created = [];
        foreach ($employees as $e) {
            $employee = Employee::firstOrCreate(
                ['employee_number' => $e['number']],
                [
                    'full_name' => $e['name'],
                    'email' => strtolower(str_replace(' ', '.', $e['name'])) . '@celebeskarya.id',
                    'phone' => '08' . random_int(1000000000, 9999999999),
                    'department_id' => $dept($e['dept'])->id,
                    'position_id' => $pos($e['pos'])->id,
                    'work_location_id' => $loc->id,
                    'join_date' => now()->subMonths(6)->toDateString(),
                    'employment_status' => 'active',
                ],
            );

            User::firstOrCreate(
                ['email' => $employee->email],
                [
                    'name' => $employee->full_name,
                    'employee_number' => $employee->employee_number,
                    'employee_id' => $employee->id,
                    'password' => 'password',
                    'role' => Role::Employee,
                    'is_active' => true,
                ],
            );

            $created[] = ['employee' => $employee, 'shift' => $e['shift']];
        }

        $this->seedSchedulesAndAttendance($created, $loc);
        $this->seedLeave($created);
    }

    private function admin(string $name, string $email, Role $role): void
    {
        User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'employee_number' => null,
                'employee_id' => null,
                'password' => 'password',
                'role' => $role,
                'is_active' => true,
            ],
        );
    }

    private function seedSchedulesAndAttendance(array $created, WorkLocation $loc): void
    {
        $today = Carbon::today();

        foreach ($created as $c) {
            $employee = $c['employee'];
            $shift = Shift::where('shift_name', $c['shift'])->first();

            for ($offset = -6; $offset <= 2; $offset++) {
                $date = $today->copy()->addDays($offset);
                if ($date->isSunday()) {
                    continue; // minggu libur
                }
                $window = SchedulingService::buildWindow($shift, $date->toDateString());
                $start = $window['start_at'];
                $end = $window['end_at'];

                $schedule = EmployeeSchedule::firstOrCreate(
                    ['employee_id' => $employee->id, 'work_date' => $date->toDateString()],
                    [
                        'shift_id' => $shift->id,
                        'work_location_id' => $loc->id,
                        'start_at' => $start,
                        'end_at' => $end,
                        'schedule_status' => ScheduleStatus::Scheduled,
                    ],
                );

                // Seed attendance only for past days (offset < 0)
                if ($offset < 0) {
                    $r = random_int(0, 100);
                    $status = $r < 80 ? AttendanceStatus::Present : AttendanceStatus::Late;
                    $lateMinutes = $status === AttendanceStatus::Late ? random_int(5, 20) : 0;
                    $checkIn = $status === AttendanceStatus::Late
                        ? $start->copy()->addMinutes($lateMinutes)
                        : $start->copy()->subMinutes(random_int(3, 12));
                    $checkOut = $end->copy()->subMinutes(random_int(3, 10));

                    Attendance::firstOrCreate(
                        ['schedule_id' => $schedule->id],
                        [
                            'employee_id' => $employee->id,
                            'work_date' => $date->toDateString(),
                            'check_in_at' => $checkIn,
                            'check_in_latitude' => $loc->latitude,
                            'check_in_longitude' => $loc->longitude,
                            'check_in_accuracy' => random_int(5, 15),
                            'check_in_distance_meters' => random_int(10, 60),
                            'check_out_at' => $checkOut,
                            'check_out_latitude' => $loc->latitude,
                            'check_out_longitude' => $loc->longitude,
                            'check_out_accuracy' => random_int(5, 15),
                            'check_out_distance_meters' => random_int(10, 60),
                            'attendance_status' => $status,
                            'late_minutes' => $lateMinutes,
                            'work_duration_minutes' => (int) $checkIn->diffInMinutes($checkOut),
                        ],
                    );
                }
            }
        }
    }

    private function seedLeave(array $created): void
    {
        $approver = User::where('email', 'hrd@celebeskarya.id')->first();

        LeaveRequest::firstOrCreate(
            ['employee_id' => $created[0]['employee']->id, 'start_date' => now()->addDays(3)->toDateString()],
            [
                'leave_type' => LeaveType::Cuti,
                'start_date' => now()->addDays(3)->toDateString(),
                'end_date' => now()->addDays(4)->toDateString(),
                'reason' => 'Keperluan keluarga di luar kota.',
                'approval_status' => ApprovalStatus::Pending,
            ],
        );

        LeaveRequest::firstOrCreate(
            ['employee_id' => $created[1]['employee']->id, 'start_date' => now()->addDay()->toDateString()],
            [
                'leave_type' => LeaveType::Sakit,
                'start_date' => now()->addDay()->toDateString(),
                'end_date' => now()->addDay()->toDateString(),
                'reason' => 'Demam dan istirahat sesuai anjuran dokter.',
                'approval_status' => ApprovalStatus::Pending,
            ],
        );

        LeaveRequest::firstOrCreate(
            ['employee_id' => $created[2]['employee']->id, 'start_date' => now()->subDays(3)->toDateString()],
            [
                'leave_type' => LeaveType::Izin,
                'start_date' => now()->subDays(3)->toDateString(),
                'end_date' => now()->subDays(3)->toDateString(),
                'reason' => 'Mengurus dokumen di kantor pajak.',
                'approval_status' => ApprovalStatus::Approved,
                'approved_by' => $approver?->id,
                'approved_at' => now()->subDays(2),
                'approval_note' => 'Disetujui, terima kasih.',
            ],
        );
    }
}