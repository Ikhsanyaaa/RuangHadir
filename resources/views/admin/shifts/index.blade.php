@extends('layouts.admin')
@section('title', 'Manajemen Shift — RuangHadir')
@section('content')
<x-admin.page-header title="Manajemen Shift" subtitle="Atur jam kerja dan toleransi keterlambatan">
    <a href="{{ route('admin.shifts.create') }}" class="btn btn-primary"><span class="material-symbols-outlined" style="font-size: 18px;">add</span>Tambah Shift</a>
</x-admin.page-header>
<x-admin.flash />
<div class="table-wrap">
    <table class="table-standard">
        <thead><tr><th>Shift</th><th>Jam</th><th>Toleransi</th><th>Jendela Masuk</th><th>Grace Keluar</th><th>Jenis</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
        <tbody>
            @forelse($shifts as $s)
                <tr>
                    <td class="font-label text-label-lg">{{ $s->shift_name }}</td>
                    <td class="font-mono text-mono-sm tabular-nums">{{ $s->time_range }} WITA</td>
                    <td>{{ $s->late_tolerance_minutes }} mnt</td>
                    <td>{{ $s->checkin_open_minutes }} mnt</td>
                    <td>{{ $s->checkout_grace_minutes }} mnt</td>
                    <td><span class="badge {{ $s->is_overnight ? 'badge-primary' : 'badge-neutral' }}">{{ $s->is_overnight ? 'Overnight' : 'Reguler' }}</span></td>
                    <td><span class="badge {{ $s->is_active ? 'badge-success' : 'badge-neutral' }}">{{ $s->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td><div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.shifts.edit', $s) }}" class="btn btn-outline btn-sm">Ubah</a>
                        @if($s->is_active)
                        <form method="POST" action="{{ route('admin.shifts.destroy', $s) }}" onsubmit="return confirm('Nonaktifkan shift ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline text-error">Nonaktifkan</button></form>
                        @endif
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-on-surface-variant py-6">Belum ada shift.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection