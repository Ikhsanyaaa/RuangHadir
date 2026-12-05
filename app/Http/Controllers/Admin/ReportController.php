<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Shift;
use App\Services\Reporting\ExcelReportService;
use App\Services\ReportingService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function __construct(
        private ReportingService $reporting,
        private ExcelReportService $excel,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['start', 'end', 'employee_id', 'department_id', 'shift_id', 'status']);
        $attendances = $this->reporting->filteredAttendance($filters)
            ->when($filters['shift_id'] ?? null, fn ($q, $v) => $q->whereHas('schedule', fn ($s) => $s->where('shift_id', $v)))
            ->get();

        return view('admin.reports.index', [
            'attendances' => $attendances,
            'departments' => Department::orderBy('department_name')->get(),
            'employees' => Employee::orderBy('full_name')->get(),
            'shifts' => Shift::orderBy('shift_name')->get(),
            'filters' => $filters,
        ]);
    }

    public function export(Request $request): BinaryFileResponse
    {
        $filters = $request->only(['start', 'end', 'employee_id', 'department_id', 'shift_id', 'status']);

        // Daily export shortcut (?date=YYYY-MM-DD)
        if ($request->filled('date') && ! $request->filled('start')) {
            $filters['start'] = $request->input('date');
            $filters['end'] = $request->input('date');
        }

        $attendances = $this->reporting->filteredAttendance($filters)
            ->when($filters['shift_id'] ?? null, fn ($q, $v) => $q->whereHas('schedule', fn ($s) => $s->where('shift_id', $v)))
            ->get();

        $period = ($filters['start'] ?? '-') . ' s.d. ' . ($filters['end'] ?? '-');
        $path = $this->excel->build($attendances, 'Rekap Kehadiran Karyawan', $period);
        $filename = 'rekap-kehadiran-' . now()->format('Ymd-His') . '.xlsx';

        return response()->download($path, $filename)->deleteFileAfterSend(true);
    }
}