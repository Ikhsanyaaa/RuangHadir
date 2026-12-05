<?php

namespace App\Http\Controllers\Employee;

use App\Enums\ScheduleStatus;
use App\Http\Controllers\Controller;
use App\Models\EmployeeSchedule;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $employee = $request->user()->employee;
        $start = now()->startOfWeek();
        $end = now()->endOfWeek();

        $week = EmployeeSchedule::with(['shift', 'workLocation'])
            ->where('employee_id', $employee->id)
            ->where('schedule_status', ScheduleStatus::Scheduled)
            ->whereBetween('work_date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('work_date')
            ->get();

        $upcoming = EmployeeSchedule::with(['shift', 'workLocation'])
            ->where('employee_id', $employee->id)
            ->where('schedule_status', ScheduleStatus::Scheduled)
            ->where('work_date', '>', now()->toDateString())
            ->orderBy('work_date')
            ->limit(5)
            ->get();

        return view('employee.schedule', compact('week', 'upcoming', 'start', 'end'));
    }
}