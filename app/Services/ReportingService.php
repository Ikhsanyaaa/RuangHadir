<?php

namespace App\Services;

use App\Enums\ApprovalStatus;
use App\Enums\AttendanceStatus;
use App\Enums\ScheduleStatus;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeeSchedule;
use App\Models\LeaveRequest;
use Carbon\Carbon;

class ReportingService
{
    public function dashboardStats(Carbon $date): array
    {
        $totalEmployees = Employee::where('employment_status', 'active')->count();

        $scheduledToday = EmployeeSchedule::whereDate('work_date', $date)
            ->where('schedule_status', ScheduleStatus::Scheduled)
            ->pluck('employee_id')
            ->unique();

        $attendancesToday = Attendance::whereDate('work_date', $date)
            ->get();

        $present = $attendancesToday->whereNotNull('check_in_at')->count();
        $late = $attendancesToday->where('attendance_status', AttendanceStatus::Late)->count();
        $onTime = $attendancesToday->where('attendance_status', AttendanceStatus::Present)->count();

        $leaveToday = LeaveRequest::where('approval_status', ApprovalStatus::Approved)
            ->where('start_date', '<=', $date->toDateString())
            ->where('end_date', '>=', $date->toDateString())
            ->count();

        $checkedInIds = $attendancesToday->whereNotNull('check_in_at')->pluck('employee_id')->unique();
        $absent = $scheduledToday->diff($checkedInIds)->count();

        $avgLate = $late > 0
            ? round($attendancesToday->where('attendance_status', AttendanceStatus::Late)->avg('late_minutes'))
            : 0;

        $onTimePct = $present > 0 ? round($onTime / $present * 100, 1) : 0;

        $departments = \App\Models\Department::where('is_active', true)->count();

        return [
            'total_employees' => $totalEmployees,
            'departments' => $departments,
            'present' => $present,
            'late' => $late,
            'on_time' => $onTime,
            'absent' => $absent,
            'leave' => $leaveToday,
            'avg_late' => $avgLate,
            'on_time_pct' => $onTimePct,
            'scheduled' => $scheduledToday->count(),
            'distribution' => [
                'hadir' => $present,
                'terlambat' => $late,
                'izin_cuti' => $leaveToday,
                'belum_absen' => $absent,
            ],
        ];
    }

    public function weeklyTrend(Carbon $endDate): array
    {
        $start = $endDate->copy()->subDays(6);
        $labels = [];
        $onTime = [];
        $late = [];

        for ($d = $start; $d->lessThanOrEqualTo($endDate); $d->addDay()) {
            $labels[] = $d->translatedFormat('D');
            $onTime[] = Attendance::whereDate('work_date', $d)
                ->where('attendance_status', AttendanceStatus::Present)->count();
            $late[] = Attendance::whereDate('work_date', $d)
                ->where('attendance_status', AttendanceStatus::Late)->count();
        }

        return ['labels' => $labels, 'on_time' => $onTime, 'late' => $late];
    }

    public function recentActivity(Carbon $date, int $limit = 5)
    {
        return Attendance::with(['employee.department', 'schedule.shift'])
            ->whereDate('work_date', $date)
            ->whereNotNull('check_in_at')
            ->orderByDesc('check_in_at')
            ->limit($limit)
            ->get();
    }

    public function notCheckedIn(Carbon $date)
    {
        $scheduledIds = EmployeeSchedule::whereDate('work_date', $date)
            ->where('schedule_status', ScheduleStatus::Scheduled)
            ->pluck('employee_id');

        $checkedInIds = Attendance::whereDate('work_date', $date)
            ->whereNotNull('check_in_at')
            ->pluck('employee_id');

        $missingIds = $scheduledIds->diff($checkedInIds);

        return Employee::with(['department', 'schedules.shift'])
            ->whereIn('id', $missingIds)
            ->get();
    }

    public function incompleteAttendance(Carbon $date)
    {
        return Attendance::with(['employee.department', 'schedule.shift'])
            ->whereDate('work_date', $date)
            ->whereNotNull('check_in_at')
            ->whereNull('check_out_at')
            ->orderByDesc('check_in_at')
            ->get();
    }

    public function monthlySummary(string $employeeId, Carbon $month): array
    {
        $attendances = Attendance::where('employee_id', $employeeId)
            ->whereYear('work_date', $month->year)
            ->whereMonth('work_date', $month->month)
            ->get();

        $present = $attendances->where('attendance_status', AttendanceStatus::Present)->count();
        $late = $attendances->where('attendance_status', AttendanceStatus::Late)->count();
        $lateMinutes = $attendances->sum('late_minutes');
        $leave = $attendances->whereIn('attendance_status', [AttendanceStatus::Leave, AttendanceStatus::Permission, AttendanceStatus::Sick])->count();

        return [
            'present' => $present,
            'late' => $late,
            'late_minutes' => $lateMinutes,
            'leave' => $leave,
            'total' => $attendances->count(),
        ];
    }

    public function filteredAttendance(array $filters)
    {
        $query = Attendance::with(['employee.department', 'schedule.shift']);

        if (! empty($filters['start'])) {
            $query->whereDate('work_date', '>=', $filters['start']);
        }
        if (! empty($filters['end'])) {
            $query->whereDate('work_date', '<=', $filters['end']);
        }
        if (! empty($filters['employee_id'])) {
            $query->where('employee_id', $filters['employee_id']);
        }
        if (! empty($filters['department_id'])) {
            $query->whereHas('employee', fn ($q) => $q->where('department_id', $filters['department_id']));
        }
        if (! empty($filters['status'])) {
            $query->where('attendance_status', $filters['status']);
        }

        return $query->orderByDesc('work_date')->orderByDesc('check_in_at');
    }
}