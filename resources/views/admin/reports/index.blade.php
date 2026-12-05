@extends('layouts.admin')
@section('title', 'Laporan & Analitik — RuangHadir')
@section('content')
<x-admin.page-header title="Laporan & Analitik" subtitle="Rekap kehadiran dan ekspor Excel">
    <a href="{{ route('admin.reports.export', request()->only(['start','end','employee_id','department_id','shift_id','status'])) }}" class="btn btn-primary"><span class="material-symbols-outlined" style="font-size: 18px;">download</span>Unduh Excel</a>
    <button onclick="window.print()" class="btn btn-outline">Cetak</button>
</x-admin.page-header>
<x-admin.flash />

<form method="GET" class="card p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end no-print">
    <label class="flex flex-col gap-1.5"><span class="field-label">Dari</span><input type="date" name="start" value="{{ $filters['start'] ?? '' }}" class="input"></label>
    <label class="flex flex-col gap-1.5"><span class="field-label">Sampai</span><input type="date" name="end" value="{{ $filters['end'] ?? '' }}" class="input"></label>
    <label class="flex flex-col gap-1.5"><span class="field-label">Karyawan</span><select name="employee_id" class="select"><option value="">Semua</option>@foreach($employees as $e)<option value="{{ $e->id }}" @selected(($filters['employee_id'] ?? '') == $e->id)>{{ $e->full_name }}</option>@endforeach</select></label>
    <label class="flex flex-col gap-1.5"><span class="field-label">Departemen</span><select name="department_id" class="select"><option value="">Semua</option>@foreach($departments as $d)<option value="{{ $d->id }}" @selected(($filters['department_id'] ?? '') == $d->id)>{{ $d->department_name }}</option>@endforeach</select></label>
    <label class="flex flex-col gap-1.5"><span class="field-label">Status</span><select name="status" class="select"><option value="">Semua</option>@foreach(\App\Enums\AttendanceStatus::cases() as $st)<option value="{{ $st->value }}" @selected(($filters['status'] ?? '') == $st->value)>{{ $st->label() }}</option>@endforeach</select></label>
    <div class="flex gap-2"><button class="btn btn-outline">Terapkan</button></div>
</form>

<div class="table-wrap">
    <div class="px-5 py-4 border-b border-outline-variant">
        <h2 class="font-headline text-title-lg text-on-surface">Rekap Kehadiran</h2>
        <p class="font-body text-body-md text-on-surface-variant">{{ $attendances->count() }} baris • {{ \App\Models\Setting::get('company_name') }}</p>
    </div>
    <table class="table-standard">
        <thead><tr><th>ID</th><th>Nama</th><th>Departemen</th><th>Tanggal</th><th>Masuk</th><th>Keluar</th><th>Terlambat</th><th>Status</th></tr></thead>
        <tbody>
            @forelse($attendances as $a)
                <tr>
                    <td class="font-mono text-mono-sm tabular-nums">{{ $a->employee->employee_number }}</td>
                    <td>{{ $a->employee->full_name }}</td>
                    <td class="text-on-surface-variant">{{ $a->employee->department?->department_name }}</td>
                    <td class="text-on-surface-variant">{{ $a->work_date->translatedFormat('j M Y') }}</td>
                    <td class="font-mono text-mono-sm tabular-nums">{{ $a->check_in_at?->format('H:i') ?? '-' }}</td>
                    <td class="font-mono text-mono-sm tabular-nums">{{ $a->check_out_at?->format('H:i') ?? '-' }}</td>
                    <td class="tabular-nums">{{ $a->late_minutes }}</td>
                    <td><span class="badge {{ $a->attendance_status->badgeClass() }}">{{ $a->attendance_status->label() }}</span></td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-on-surface-variant py-6">Tidak ada data pada filter ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection