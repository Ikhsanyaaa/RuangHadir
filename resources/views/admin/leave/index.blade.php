@extends('layouts.admin')
@section('title', 'Persetujuan Izin — RuangHadir')
@section('content')
<x-admin.page-header title="Persetujuan Izin & Cuti" subtitle="Tinjau dan setujui pengajuan karyawan" />
<x-admin.flash />

<form method="GET" class="no-print flex gap-2">
    <select name="status" class="select sm:w-56" onchange="this.form.submit()">
        <option value="">Semua</option>
        @foreach(\App\Enums\ApprovalStatus::cases() as $st)<option value="{{ $st->value }}" @selected($status === $st->value)>{{ $st->label() }}</option>@endforeach
    </select>
</form>

<div class="table-wrap">
    <table class="table-standard">
        <thead><tr><th>Karyawan</th><th>Jenis</th><th>Tanggal</th><th>Alasan</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
        <tbody>
            @forelse($requests as $r)
                <tr>
                    <td><div class="flex flex-col"><span class="font-label text-label-lg text-on-surface">{{ $r->employee->full_name }}</span><span class="font-body text-label-md text-on-surface-variant">{{ $r->employee->department?->department_name }}</span></div></td>
                    <td>{{ $r->leave_type->label() }}</td>
                    <td class="text-on-surface-variant">{{ $r->start_date->translatedFormat('j M') }} – {{ $r->end_date->translatedFormat('j M Y') }}</td>
                    <td class="text-on-surface-variant max-w-xs truncate">{{ $r->reason ?? '-' }}</td>
                    <td><span class="badge {{ $r->approval_status->badgeClass() }}">{{ $r->approval_status->label() }}</span></td>
                    <td class="text-right"><a href="{{ route('admin.leave.show', $r) }}" class="btn btn-outline btn-sm">Tinjau</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-on-surface-variant py-6">Tidak ada pengajuan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="no-print">{{ $requests->links() }}</div>
@endsection