@extends('layouts.admin')
@section('title', 'Detail Pengajuan — RuangHadir')
@section('content')
<x-admin.page-header title="Detail Pengajuan Izin / Cuti" subtitle="{{ $leaveRequest->employee->full_name }}">
    <a href="{{ route('admin.leave.index') }}" class="btn btn-outline">Kembali</a>
</x-admin.page-header>
<x-admin.flash />

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <article class="card p-5 flex flex-col gap-2 lg:col-span-2">
        @foreach(['Karyawan' => $leaveRequest->employee->full_name, 'Departemen' => $leaveRequest->employee->department?->department_name ?? '-', 'Jenis' => $leaveRequest->leave_type->label(), 'Tanggal' => $leaveRequest->start_date->translatedFormat('j M Y') . ' – ' . $leaveRequest->end_date->translatedFormat('j M Y'), 'Durasi' => $leaveRequest->duration_days . ' hari', 'Status' => $leaveRequest->approval_status->label()] as $label => $value)
            <div class="flex items-center justify-between gap-2 py-2 border-b border-outline-variant/60">
                <span class="font-label text-label-md text-on-surface-variant">{{ $label }}</span>
                <span class="font-label text-label-lg text-on-surface text-right">{{ $value }}</span>
            </div>
        @endforeach
        <div class="py-2">
            <span class="field-label">Alasan</span>
            <p class="font-body text-body-md text-on-surface mt-1">{{ $leaveRequest->reason ?? '-' }}</p>
        </div>
        @if($leaveRequest->attachment_path)
            <a href="{{ route('admin.leave.attachment', $leaveRequest) }}" target="_blank" class="font-label text-label-md text-primary hover:underline">Lihat lampiran</a>
        @endif
        @if($leaveRequest->approval_note)
            <div class="alert alert-info mt-2"><span>Catatan persetujuan: {{ $leaveRequest->approval_note }}</span></div>
        @endif
    </article>

    @if($leaveRequest->approval_status->value === 'pending')
        <div class="flex flex-col gap-4">
            <form method="POST" action="{{ route('admin.leave.approve', $leaveRequest) }}" class="card p-5 flex flex-col gap-3">
                @csrf
                <h2 class="font-headline text-title-md text-on-surface">Setujui</h2>
                <label class="flex flex-col gap-1.5"><span class="field-label">Catatan (opsional)</span><textarea name="approval_note" class="textarea"></textarea></label>
                <button class="btn btn-primary btn-block">Setujui Pengajuan</button>
            </form>
            <form method="POST" action="{{ route('admin.leave.reject', $leaveRequest) }}" class="card p-5 flex flex-col gap-3">
                @csrf
                <h2 class="font-headline text-title-md text-on-surface">Tolak</h2>
                <label class="flex flex-col gap-1.5"><span class="field-label">Catatan (opsional)</span><textarea name="approval_note" class="textarea"></textarea></label>
                <button class="btn btn-danger btn-block">Tolak Pengajuan</button>
            </form>
        </div>
    @endif
</div>
@endsection