<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Shift;
use App\Services\AuditService;
use App\Services\ReportingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttendanceAdminController extends Controller
{
    public function __construct(
        private ReportingService $reporting,
        private AuditService $audit,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['start', 'end', 'employee_id', 'department_id', 'shift_id', 'status']);
        $attendances = $this->reporting->filteredAttendance($filters)
            ->when($filters['shift_id'] ?? null, fn ($q, $v) => $q->whereHas('schedule', fn ($s) => $s->where('shift_id', $v)))
            ->paginate(20)
            ->withQueryString();

        return view('admin.attendance.index', [
            'attendances' => $attendances,
            'departments' => Department::orderBy('department_name')->get(),
            'employees' => Employee::orderBy('full_name')->get(),
            'shifts' => Shift::orderBy('shift_name')->get(),
            'filters' => $filters,
        ]);
    }

    public function show(Attendance $attendance): View
    {
        $attendance->load(['employee.department', 'schedule.shift', 'schedule.workLocation', 'events']);

        return view('admin.attendance.show', compact('attendance'));
    }

    public function photo(Attendance $attendance, Request $request): StreamedResponse
    {
        $type = $request->query('type', 'check_in');
        $path = $type === 'check_out' ? $attendance->check_out_photo_path : $attendance->check_in_photo_path;

        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path);
    }

    public function correct(Request $request, Attendance $attendance): RedirectResponse
    {
        $this->authorize('correctAttendance');

        $data = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
            'check_in_at' => ['nullable', 'date'],
            'check_out_at' => ['nullable', 'date'],
            'attendance_status' => ['required', 'in:present,late,permission,sick,leave,absent,incomplete,pending_review'],
            'late_minutes' => ['required', 'integer', 'min:0'],
        ]);

        $old = $attendance->only(['check_in_at', 'check_out_at', 'attendance_status', 'late_minutes']);

        $attendance->update([
            'check_in_at' => $data['check_in_at'] ?? $attendance->check_in_at,
            'check_out_at' => $data['check_out_at'] ?? $attendance->check_out_at,
            'attendance_status' => $data['attendance_status'],
            'late_minutes' => $data['late_minutes'],
            'review_status' => 'corrected',
            'notes' => $data['reason'],
            'corrected_by' => $request->user()->id,
            'corrected_at' => now(),
        ]);

        $this->audit->log('attendance.correct', 'Attendance', $attendance->id, $old, $data);

        return back()->with('status', 'Koreksi absensi disimpan dan dicatat di log audit.');
    }
}