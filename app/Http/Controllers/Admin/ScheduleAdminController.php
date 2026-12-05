<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ScheduleStatus;
use App\Exceptions\AttendanceException;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeSchedule;
use App\Models\Shift;
use App\Models\WorkLocation;
use App\Services\SchedulingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleAdminController extends Controller
{
    public function __construct(private SchedulingService $scheduling) {}

    public function index(Request $request): View
    {
        $month = $request->query('month', now()->format('Y-m'));
        $start = \Carbon\Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $schedules = EmployeeSchedule::with(['employee', 'shift', 'workLocation'])
            ->whereBetween('work_date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('work_date')
            ->get();

        $events = $schedules->map(fn ($s) => [
            'id' => $s->id,
            'title' => $s->employee->full_name . ' • ' . $s->shift->shift_name,
            'start' => $s->start_at->toIso8601String(),
            'end' => $s->end_at->toIso8601String(),
            'backgroundColor' => $s->shift->is_overnight ? '#747A62' : '#642F3B',
            'borderColor' => $s->shift->is_overnight ? '#747A62' : '#642F3B',
        ]);

        return view('admin.schedules.index', [
            'schedules' => $schedules,
            'events' => $events,
            'employees' => Employee::where('employment_status', 'active')->orderBy('full_name')->get(),
            'shifts' => Shift::where('is_active', true)->get(),
            'locations' => WorkLocation::where('is_active', true)->get(),
            'month' => $month,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'shift_id' => ['required', 'exists:shifts,id'],
            'work_location_id' => ['required', 'exists:work_locations,id'],
            'work_date' => ['required', 'date'],
        ]);

        try {
            $this->scheduling->assign(
                Employee::findOrFail($data['employee_id']),
                Shift::findOrFail($data['shift_id']),
                WorkLocation::findOrFail($data['work_location_id']),
                $data['work_date'],
                $request->user(),
            );
        } catch (AttendanceException $e) {
            return back()->withErrors(['schedule' => $e->getMessage()])->withInput();
        }

        return back()->with('status', 'Jadwal berhasil ditambahkan.');
    }

    public function destroy(EmployeeSchedule $schedule): RedirectResponse
    {
        $this->scheduling->cancel($schedule);

        return back()->with('status', 'Jadwal dibatalkan.');
    }
}