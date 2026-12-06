<?php

namespace App\Services;

use App\Enums\ApprovalStatus;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class LeaveService
{
    public function __construct(
        private AuditService $audit,
        private NotificationService $notifications,
    ) {}

    public function submit(Employee $employee, array $data): LeaveRequest
    {
        return DB::transaction(function () use ($employee, $data) {
            $request = LeaveRequest::create([
                'employee_id' => $employee->id,
                'leave_type' => $data['leave_type'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'reason' => $data['reason'] ?? null,
                'attachment_path' => $data['attachment_path'] ?? null,
                'approval_status' => ApprovalStatus::Pending,
            ]);

            $this->audit->log('leave.submit', 'LeaveRequest', $request->id, null, [
                'leave_type' => $request->leave_type->value,
                'start_date' => $request->start_date->toDateString(),
                'end_date' => $request->end_date->toDateString(),
            ]);

            // Notify supervisors and admins above so they can review promptly.
            $this->notifications->notifyAdmins(
                'Pengajuan ' . $request->leave_type->label() . ' baru',
                $employee->full_name . ' mengajukan ' . $request->leave_type->label() . ' (' .
                    $request->start_date->translatedFormat('j M') . ' – ' . $request->end_date->translatedFormat('j M Y') . ').',
                'leave_submitted',
            );

            return $request;
        });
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

            $this->notifications->notifyEmployee(
                $request->employee,
                'Pengajuan ' . $request->leave_type->label() . ' disetujui',
                $approver->name . ' menyetujui pengajuan Anda.' . ($note ? ' Catatan: ' . $note : ''),
                'leave_approved',
            );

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

            $this->notifications->notifyEmployee(
                $request->employee,
                'Pengajuan ' . $request->leave_type->label() . ' ditolak',
                $approver->name . ' menolak pengajuan Anda.' . ($note ? ' Alasan: ' . $note : ''),
                'leave_rejected',
            );

            return $request->refresh();
        });
    }
}