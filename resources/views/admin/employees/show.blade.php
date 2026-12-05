@extends('layouts.admin')
@section('title', $employee->full_name . ' — RuangHadir')
@section('content')
<x-admin.page-header title="{{ $employee->full_name }}" subtitle="{{ $employee->employee_number }} • {{ $employee->department?->department_name ?? '-' }}">
    <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-outline">Ubah Data</a>
    <a href="{{ route('admin.employees.index') }}" class="btn btn-primary">Kembali</a>
</x-admin.page-header>
<x-admin.flash />

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <article class="card overflow-hidden">
        <x-ui.lipa-strip />
        <div class="p-5 flex items-center gap-4">
            @if($employee->profile_photo_path)
                <div class="avatar w-16 h-16 bg-primary-container"></div>
            @else
                <div class="avatar w-16 h-16 bg-primary-container text-primary flex items-center justify-center font-headline text-headline-md">{{ $employee->initials }}</div>
            @endif
            <div class="flex flex-col">
                <span class="font-headline text-title-lg text-on-surface">{{ $employee->full_name }}</span>
                <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ $employee->employee_number }}</span>
            </div>
        </div>
        <dl class="px-5 pb-5 grid grid-cols-1 gap-3">
            @foreach(['Email' => $employee->email, 'Telepon' => $employee->phone ?? '-', 'Jabatan' => $employee->position?->position_name ?? '-', 'Lokasi' => $employee->workLocation?->location_name ?? '-', 'Bergabung' => $employee->join_date?->translatedFormat('j F Y') ?? '-', 'Status' => $employee->employment_status === 'active' ? 'Aktif' : 'Nonaktif'] as $label => $value)
                <div class="flex items-center justify-between gap-3 py-2 border-b border-outline-variant/60">
                    <dt class="font-label text-label-md text-on-surface-variant">{{ $label }}</dt>
                    <dd class="font-label text-label-lg text-on-surface text-right">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    </article>

    <div class="lg:col-span-2 flex flex-col gap-6">
        <div class="table-wrap">
            <div class="px-5 py-4 border-b border-outline-variant"><h2 class="font-headline text-title-lg text-on-surface">Riwayat Kehadiran Terakhir</h2></div>
            <table class="table-standard">
                <thead><tr><th>Tanggal</th><th>Shift</th><th>Masuk</th><th>Keluar</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($attendances as $a)
                        <tr>
                            <td>{{ $a->work_date->translatedFormat('j M Y') }}</td>
                            <td class="text-on-surface-variant">{{ $a->schedule?->shift?->shift_name ?? '-' }}</td>
                            <td class="font-mono text-mono-sm tabular-nums">{{ $a->check_in_at?->format('H:i') ?? '-' }}</td>
                            <td class="font-mono text-mono-sm tabular-nums">{{ $a->check_out_at?->format('H:i') ?? '-' }}</td>
                            <td><span class="badge {{ $a->attendance_status->badgeClass() }}">{{ $a->attendance_status->label() }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-on-surface-variant py-6">Belum ada riwayat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-wrap">
            <div class="px-5 py-4 border-b border-outline-variant"><h2 class="font-headline text-title-lg text-on-surface">Pengajuan Izin / Cuti</h2></div>
            <table class="table-standard">
                <thead><tr><th>Jenis</th><th>Tanggal</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($leaveRequests as $r)
                        <tr>
                            <td>{{ $r->leave_type->label() }}</td>
                            <td class="text-on-surface-variant">{{ $r->start_date->translatedFormat('j M') }} – {{ $r->end_date->translatedFormat('j M Y') }}</td>
                            <td><span class="badge {{ $r->approval_status->badgeClass() }}">{{ $r->approval_status->label() }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-on-surface-variant py-6">Belum ada pengajuan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection