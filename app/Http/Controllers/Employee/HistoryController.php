<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index(Request $request): View
    {
        $employee = $request->user()->employee;
        $month = $request->query('month', now()->format('Y-m'));
        $status = $request->query('status');

        try {
            $date = \Carbon\Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        } catch (\Throwable $e) {
            $date = now()->startOfMonth();
        }

        $query = Attendance::with('schedule.shift')
            ->where('employee_id', $employee->id)
            ->whereYear('work_date', $date->year)
            ->whereMonth('work_date', $date->month);

        if ($status) {
            $query->where('attendance_status', $status);
        }

        $attendances = $query->orderBy('work_date')->get();
        $byDate = $attendances->keyBy(fn ($a) => $a->work_date->toDateString());

        return view('employee.history', compact('date', 'attendances', 'byDate', 'status'));
    }
}