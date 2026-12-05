<?php

namespace App\Services;

use App\Enums\ApprovalStatus;
use App\Enums\LeaveType;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class LeaveService
{
    public function __construct(private AuditService $audit) {}

    public function submit(Employee $employee, array $data): LeaveRequest
    {
        return LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type' => $data['leave_type'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'reason' => $data['reason'] ?? null,
            'attachment_path' => $data['attachment_path'] ?? null,
            'approval_status' => ApprovalStatus::Pending,
        ]);
    }

    public function approve(LeaveRequest $request, User $approver, ?string $note = null): LeaveRequest
    {
        return DB::transaction(function () use ($request, $approver, $note) {
            $old = $request->only(['approval_status', 'approved_by', 'approval_note']);
            $request->update([
                'approval_status' => ApprovalStatus::Approved,
                'approved_by' => $approver->id,
                'approved_at' => now(),
                'approval_note' => $note,
            ]);
            $this->audit->log('leave.approve', 'LeaveRequest', $request->id, $old, $request->only(['approval_status', 'approved_by', 'approval_note']));

            return $request->refresh();
        });
    }

    public function reject(LeaveRequest $request, User $approver, ?string $note = null): LeaveRequest
    {
        return DB::transaction(function () use ($request, $approver, $note) {
            $old = $request->only(['approval_status', 'approved_by', 'approval_note']);
            $request->update([
                'approval_status' => ApprovalStatus::Rejected,
                'approved_by' => $approver->id,
                'approved_at' => now(),
                'approval_note' => $note,
            ]);
            $this->audit->log('leave.reject', 'LeaveRequest', $request->id, $old, $request->only(['approval_status', 'approved_by', 'approval_note']));

            return $request->refresh();
        });
    }
}