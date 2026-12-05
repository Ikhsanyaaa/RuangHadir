<?php

namespace App\Services;

use App\Enums\ScheduleStatus;
use App\Exceptions\AttendanceException;
use App\Models\Employee;
use App\Models\EmployeeSchedule;
use App\Models\Shift;
use App\Models\User;
use App\Models\WorkLocation;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SchedulingService
{
    /**
     * Build start_at / end_at full timestamps for a shift on a work date.
     * Overnight shifts (or end <= start) roll the end to the next day.
     */
    public static function buildWindow(Shift $shift, string $workDate): array
    {
        $start = Carbon::parse($workDate . ' ' . substr($shift->start_time, 0, 8));
        $end = Carbon::parse($workDate . ' ' . substr($shift->end_time, 0, 8));
        if ($shift->is_overnight || $end->lessThanOrEqualTo($start)) {
            $end->addDay();
        }

        return ['start_at' => $start, 'end_at' => $end];
    }

    public function assign(
        Employee $employee,
        Shift $shift,
        WorkLocation $location,
        string $workDate,
        ?User $assignedBy = null,
    ): EmployeeSchedule {
        $window = self::buildWindow($shift, $workDate);
        $start = $window['start_at'];
        $end = $window['end_at'];

        return DB::transaction(function () use ($employee, $shift, $location, $workDate, $assignedBy, $start, $end) {
            // Lock the employee row to serialise concurrent schedule writes
            Employee::whereKey($employee->id)->lockForUpdate()->first();

            $overlap = EmployeeSchedule::where('employee_id', $employee->id)
                ->where('schedule_status', ScheduleStatus::Scheduled)
                ->where('start_at', '<', $end)
                ->where('end_at', '>', $start)
                ->exists();

            if ($overlap) {
                throw new AttendanceException('Jadwal tumpang tindih dengan jadwal lain untuk karyawan ini.', 409);
            }

            return EmployeeSchedule::create([
                'employee_id' => $employee->id,
                'shift_id' => $shift->id,
                'work_location_id' => $location->id,
                'work_date' => $workDate,
                'start_at' => $start,
                'end_at' => $end,
                'schedule_status' => ScheduleStatus::Scheduled,
                'assigned_by' => $assignedBy?->id,
            ]);
        });
    }

    public function cancel(EmployeeSchedule $schedule): void
    {
        $schedule->update(['schedule_status' => ScheduleStatus::Cancelled]);
    }
}