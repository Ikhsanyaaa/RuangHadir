@extends('layouts.admin')
@section('title', 'Data Karyawan — RuangHadir')
@section('content')
<x-admin.page-header title="Data Karyawan" subtitle="Kelola data karyawan dan penugasan">
    <a href="{{ route('admin.employees.create') }}" class="btn btn-primary"><span class="material-symbols-outlined" style="font-size: 18px;">person_add</span>Tambah Karyawan</a>
</x-admin.page-header>
<x-admin.flash />

<form method="GET" class="card p-4 flex flex-col sm:flex-row gap-3 items-end no-print">
    <label class="flex flex-col gap-1.5 flex-1"><span class="field-label">Cari</span><input name="q" value="{{ $search }}" placeholder="Nama / ID / email" class="input"></label>
    <label class="flex flex-col gap-1.5 sm:w-56"><span class="field-label">Departemen</span>
        <select name="department_id" class="select"><option value="">Semua</option>
            @foreach($departments as $d)<option value="{{ $d->id }}" @selected($departmentId == $d->id)>{{ $d->department_name }}</option>@endforeach
        </select>
    </label>
    <button class="btn btn-outline">Filter</button>
</form>

<div class="table-wrap">
    <table class="table-standard">
        <thead><tr><th>ID Karyawan</th><th>Nama</th><th>Departemen</th><th>Jabatan</th><th>Lokasi</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
        <tbody>
            @forelse($employees as $e)
                <tr>
                    <td class="font-mono text-mono-sm tabular-nums">{{ $e->employee_number }}</td>
                    <td><a href="{{ route('admin.employees.show', $e) }}" class="font-label text-label-lg text-primary hover:underline">{{ $e->full_name }}</a></td>
                    <td class="text-on-surface-variant">{{ $e->department?->department_name ?? '-' }}</td>
                    <td class="text-on-surface-variant">{{ $e->position?->position_name ?? '-' }}</td>
                    <td class="text-on-surface-variant">{{ $e->workLocation?->location_name ?? '-' }}</td>
                    <td><span class="badge {{ $e->employment_status === 'active' ? 'badge-success' : 'badge-neutral' }}">{{ $e->employment_status === 'active' ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td><div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.employees.edit', $e) }}" class="btn btn-outline btn-sm">Ubah</a>
                        @if($e->employment_status === 'active')
                        <form method="POST" action="{{ route('admin.employees.destroy', $e) }}" onsubmit="return confirm('Nonaktifkan karyawan ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline text-error">Nonaktifkan</button></form>
                        @endif
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-on-surface-variant py-6">Tidak ada karyawan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="no-print">{{ $employees->links() }}</div>
@endsection