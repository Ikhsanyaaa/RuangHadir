@extends('layouts.admin')
@section('title', 'Manajemen Pengguna — RuangHadir')
@section('content')
<x-admin.page-header title="Manajemen Pengguna" subtitle="Kelola akun dan peran pengguna">
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary @cannot('manageUsers') hidden @endcannot"><span class="material-symbols-outlined" style="font-size: 18px;">person_add</span>Tambah Pengguna</a>
</x-admin.page-header>
<x-admin.flash />
<div class="table-wrap">
    <table class="table-standard">
        <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
        <tbody>
            @forelse($users as $u)
                <tr>
                    <td class="font-label text-label-lg">{{ $u->name }}</td>
                    <td class="text-on-surface-variant">{{ $u->email }}</td>
                    <td><span class="badge badge-primary">{{ $u->role->label() }}</span></td>
                    <td><span class="badge {{ $u->is_active ? 'badge-success' : 'badge-neutral' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td><div class="flex items-center justify-end gap-2">
                        @can('manageUsers')
                            <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-outline btn-sm">Ubah</a>
                            @if($u->is_active && $u->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Nonaktifkan pengguna ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline text-error">Nonaktifkan</button></form>
                            @endif
                        @endcan
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-on-surface-variant py-6">Belum ada pengguna.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="no-print">{{ $users->links() }}</div>
@endsection