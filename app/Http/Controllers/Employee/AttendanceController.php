<?php

namespace App\Http\Controllers\Employee;

use App\Enums\ScheduleStatus;
use App\Exceptions\AttendanceException;
use App\Http\Controllers\Controller;
use App\Models\EmployeeSchedule;
use App\Services\AttendanceService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function __construct(private AttendanceService $attendance) {}

    public function index(Request $request): View
    {
        $employee = $request->user()->employee;
        $type = $request->query('type', 'check_in');
        $now = now();

        $schedule = EmployeeSchedule::with(['shift', 'workLocation'])
            ->where('employee_id', $employee->id)
            ->where('schedule_status', ScheduleStatus::Scheduled)
            ->whereBetween('work_date', [$now->copy()->subDay()->toDateString(), $now->copy()->addDay()->toDateString()])
            ->get()
            ->sortByDesc(fn ($s) => $s->start_at)
            ->first(fn ($s) => $now->between($s->start_at->copy()->subMinutes($s->shift->checkin_open_minutes), $s->end_at));

        return view('employee.attendance', compact('employee', 'type', 'schedule', 'now'));
    }

    public function checkIn(Request $request): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $this->attendance->checkIn($request->user()->employee, $data);
        } catch (AttendanceException $e) {
            return response()->json(['message' => $e->getMessage()], $e->status);
        }

        return response()->json($result);
    }

    public function checkOut(Request $request): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $this->attendance->checkOut($request->user()->employee, $data);
        } catch (AttendanceException $e) {
            return response()->json(['message' => $e->getMessage()], $e->status);
        }

        return response()->json($result);
    }

    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'attendance_type' => ['required', 'in:check_in,check_out'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'accuracy' => ['required', 'numeric', 'gt:0'],
            'idempotency_key' => ['nullable', 'string', 'max:100'],
            'selfie' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}