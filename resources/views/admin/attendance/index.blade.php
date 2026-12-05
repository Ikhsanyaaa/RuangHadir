@extends('layouts.admin')
@section('title', 'Pantau Kehadiran — RuangHadir')
@section('content')
<x-admin.page-header title="Pantau Kehadiran" subtitle="Verifikasi GPS dan swafoto karyawan">
    <a href="{{ route('admin.reports.export', request()->only(['start','end','employee_id','department_id','shift_id','status'])) }}" class="btn btn-primary"><span class="material-symbols-outlined" style="font-size: 18px;">download</span>Ekspor</a>
</x-admin.page-header>
<x-admin.flash />

<form method="GET" class="card p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end no-print">
    <label class="flex flex-col gap-1.5"><span class="field-label">Dari</span><input type="date" name="start" value="{{ $filters['start'] ?? '' }}" class="input"></label>
    <label class="flex flex-col gap-1.5"><span class="field-label">Sampai</span><input type="date" name="end" value="{{ $filters['end'] ?? '' }}" class="input"></label>
    <label class="flex flex-col gap-1.5"><span class="field-label">Karyawan</span><select name="employee_id" class="select"><option value="">Semua</option>@foreach($employees as $e)<option value="{{ $e->id }}" @selected(($filters['employee_id'] ?? '') == $e->id)>{{ $e->full_name }}</option>@endforeach</select></label>
    <label class="flex flex-col gap-1.5"><span class="field-label">Departemen</span><select name="department_id" class="select"><option value="">Semua</option>@foreach($departments as $d)<option value="{{ $d->id }}" @selected(($filters['department_id'] ?? '') == $d->id)>{{ $d->department_name }}</option>@endforeach</select></label>
    <label class="flex flex-col gap-1.5"><span class="field-label">Status</span><select name="status" class="select"><option value="">Semua</option>@foreach(\App\Enums\AttendanceStatus::cases() as $st)<option value="{{ $st->value }}" @selected(($filters['status'] ?? '') == $st->value)>{{ $st->label() }}</option>@endforeach</select></label>
    <div class="flex gap-2"><button class="btn btn-outline">Filter</button><a href="{{ route('admin.attendance.index') }}" class="btn btn-ghost">Reset</a></div>
</form>

<div class="table-wrap">
    <table class="table-standard">
        <thead><tr><th>Karyawan</th><th>Tanggal</th><th>Masuk</th><th>Keluar</th><th>Terlambat</th><th>Jarak</th><th>Swafoto</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
        <tbody>
            @forelse($attendances as $a)
                <tr>
                    <td>
                        <div class="flex flex-col min-w-0">
                            <span class="font-label text-label-lg text-on-surface">{{ $a->employee->full_name }}</span>
                            <span class="font-body text-label-md text-on-surface-variant">{{ $a->employee->department?->department_name }}</span>
                        </div>
                    </td>
                    <td class="text-on-surface-variant">{{ $a->work_date->translatedFormat('j M Y') }}</td>
                    <td class="font-mono text-mono-sm tabular-nums">{{ $a->check_in_at?->format('H:i') ?? '-' }}</td>
                    <td class="font-mono text-mono-sm tabular-nums">{{ $a->check_out_at?->format('H:i') ?? '-' }}</td>
                    <td class="tabular-nums">{{ $a->late_minutes > 0 ? $a->late_minutes . ' mnt' : '-' }}</td>
                    <td class="tabular-nums">{{ $a->check_in_distance_meters !== null ? round($a->check_in_distance_meters) . ' m' : '-' }}</td>
                    <td>
                        @if($a->check_in_photo_path)
                            <a href="{{ route('admin.attendance.photo', ['attendance' => $a, 'type' => 'check_in']) }}" target="_blank" class="font-label text-label-md text-primary hover:underline">Lihat</a>
                        @else '-'
                        @endif
                    </td>
                    <td><span class="badge {{ $a->attendance_status->badgeClass() }}">{{ $a->attendance_status->label() }}</span></td>
                    <td class="text-right"><a href="{{ route('admin.attendance.show', $a) }}" class="btn btn-outline btn-sm">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-on-surface-variant py-6">Tidak ada data kehadiran.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="no-print">{{ $attendances->links() }}</div>
@endsection