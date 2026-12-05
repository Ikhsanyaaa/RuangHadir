<?php

namespace App\Http\Controllers\Employee;

use App\Exceptions\AttendanceException;
use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Services\LeaveService;
use App\Services\Storage\PhotoStorageInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeaveController extends Controller
{
    public function __construct(
        private LeaveService $leave,
        private PhotoStorageInterface $photos,
    ) {}

    public function index(Request $request): View
    {
        $employee = $request->user()->employee;
        $requests = LeaveRequest::where('employee_id', $employee->id)
            ->orderByDesc('created_at')
            ->get();

        return view('employee.leave', compact('requests'));
    }

    public function store(Request $request): RedirectResponse
    {
        $employee = $request->user()->employee;

        $data = $request->validate([
            'leave_type' => ['required', 'in:cuti,sakit,izin'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['nullable', 'string', 'max:1000'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
        ]);

        $attachmentPath = $request->hasFile('attachment')
            ? $this->photos->storeAttachment($request->file('attachment'))
            : null;

        $this->leave->submit($employee, [
            'leave_type' => $data['leave_type'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'reason' => $data['reason'] ?? null,
            'attachment_path' => $attachmentPath,
        ]);

        return redirect()->route('employee.leave.index')->with('status', 'Pengajuan izin/cuti berhasil dikirim dan menunggu persetujuan.');
    }

    public function attachment(Request $request, LeaveRequest $leaveRequest): StreamedResponse
    {
        abort_unless($leaveRequest->employee_id === $request->user()->employee?->id, 403);

        abort_unless($leaveRequest->attachment_path && Storage::disk('local')->exists($leaveRequest->attachment_path), 404);

        return Storage::disk('local')->response($leaveRequest->attachment_path);
    }
}