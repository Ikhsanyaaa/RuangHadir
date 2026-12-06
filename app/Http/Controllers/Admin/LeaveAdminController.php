<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApprovalStatus;
use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Services\LeaveService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeaveAdminController extends Controller
{
    public function __construct(private LeaveService $leave) {}

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $requests = LeaveRequest::with(['employee.department'])
            ->when($status, fn ($q) => $q->where('approval_status', $status))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.leave.index', compact('requests', 'status'));
    }

    public function show(LeaveRequest $leaveRequest): View
    {
        $leaveRequest->load(['employee.department', 'approvedBy']);

        return view('admin.leave.show', compact('leaveRequest'));
    }

    public function approve(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $this->authorize('approveLeave');

        $data = $request->validate(['approval_note' => ['nullable', 'string', 'max:500']]);
        $this->leave->approve($leaveRequest, $request->user(), $data['approval_note'] ?? null);

        return back()->with('status', 'Pengajuan disetujui.');
    }

    public function reject(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $this->authorize('approveLeave');

        $data = $request->validate([
            'approval_note' => ['nullable', 'string', 'max:500'],
        ]);
        $this->leave->reject($leaveRequest, $request->user(), $data['approval_note'] ?? null);

        return back()->with('status', 'Pengajuan ditolak.');
    }

    public function attachment(LeaveRequest $leaveRequest): StreamedResponse
    {
        abort_unless($leaveRequest->attachment_path && Storage::disk('local')->exists($leaveRequest->attachment_path), 404);

        return Storage::disk('local')->response($leaveRequest->attachment_path);
    }
}