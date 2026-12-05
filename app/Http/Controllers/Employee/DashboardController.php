<?php

namespace App\Http\Controllers\Employee;

use App\Enums\ScheduleStatus;
use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\EmployeeSchedule;
use App\Models\Setting;
use App\Services\ReportingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request, ReportingService $reporting): View
    {
        $user = $request->user();
        $employee = $user->employee;
        $now = now();

        $schedule = EmployeeSchedule::with(['shift', 'workLocation'])
            ->where('employee_id', $employee->id)
            ->where('schedule_status', ScheduleStatus::Scheduled)
            ->whereBetween('work_date', [$now->copy()->subDay()->toDateString(), $now->copy()->addDay()->toDateString()])
            ->get()
            ->sortByDesc(fn ($s) => $s->start_at)
            ->first(fn ($s) => $now->between($s->start_at->copy()->subMinutes($s->shift->checkin_open_minutes), $s->end_at))
            ?? EmployeeSchedule::with(['shift', 'workLocation'])
                ->where('employee_id', $employee->id)
                ->where('schedule_status', ScheduleStatus::Scheduled)
                ->whereDate('work_date', $now->toDateString())
                ->first();

        $attendance = $schedule
            ? Attendance::where('schedule_id', $schedule->id)->first()
            : Attendance::where('employee_id', $employee->id)->whereDate('work_date', $now->toDateString())->first();

        $summary = $reporting->monthlySummary($employee->id, $now->copy()->startOfMonth());

        $recent = Attendance::with('schedule.shift')
            ->where('employee_id', $employee->id)
            ->whereNotNull('check_in_at')
            ->orderByDesc('check_in_at')
            ->limit(3)
            ->get();

        $unread = $user->appNotifications()->whereNull('read_at')->count();

        $leaveBalance = (int) Setting::get('annual_leave_balance', 12);

        return view('employee.dashboard', compact(
            'employee', 'now', 'schedule', 'attendance', 'summary', 'recent', 'unread', 'leaveBalance'
        ));
    }
}