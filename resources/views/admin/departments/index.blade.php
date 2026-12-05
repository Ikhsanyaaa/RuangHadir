@extends('layouts.admin')
@section('title', 'Departemen — RuangHadir')
@section('content')
<x-admin.page-header title="Manajemen Departemen" subtitle="Kelola departemen perusahaan">
    <a href="{{ route('admin.departments.create') }}" class="btn btn-primary"><span class="material-symbols-outlined" style="font-size: 18px;">add</span>Tambah Departemen</a>
</x-admin.page-header>

<x-admin.flash />

<div class="table-wrap">
    <table class="table-standard">
        <thead><tr><th>Nama Departemen</th><th>Deskripsi</th><th>Karyawan</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
        <tbody>
            @forelse($departments as $d)
                <tr>
                    <td class="font-label text-label-lg">{{ $d->department_name }}</td>
                    <td class="text-on-surface-variant">{{ $d->description ?? '-' }}</td>
                    <td class="tabular-nums">{{ $d->employees_count }}</td>
                    <td><span class="badge {{ $d->is_active ? 'badge-success' : 'badge-neutral' }}">{{ $d->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td>
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.departments.edit', $d) }}" class="btn btn-outline btn-sm">Ubah</a>
                            @if($d->is_active)
                                <form method="POST" action="{{ route('admin.departments.destroy', $d) }}" onsubmit="return confirm('Nonaktifkan departemen ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline text-error">Nonaktifkan</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-on-surface-variant py-6">Belum ada departemen.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection