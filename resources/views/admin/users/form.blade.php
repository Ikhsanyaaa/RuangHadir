@extends('layouts.admin')
@section('title', ($user->exists ? 'Ubah' : 'Tambah') . ' Pengguna — RuangHadir')
@section('content')
<x-admin.page-header title="{{ $user->exists ? 'Ubah Pengguna' : 'Tambah Pengguna' }}" />
<x-admin.flash />
<form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="card p-6 flex flex-col gap-4 max-w-2xl">
    @csrf @if($user->exists) @method('PUT') @endif
    <label class="flex flex-col gap-1.5"><span class="field-label">Nama</span><input name="name" value="{{ old('name', $user->name) }}" class="input" required></label>
    <label class="flex flex-col gap-1.5"><span class="field-label">Email</span><input type="email" name="email" value="{{ old('email', $user->email) }}" class="input" required></label>
    <label class="flex flex-col gap-1.5"><span class="field-label">Peran</span>
        <select name="role" class="select" required>
            @foreach(\App\Enums\Role::cases() as $r)<option value="{{ $r->value }}" @selected(old('role', $user->role?->value) === $r->value)>{{ $r->label() }}</option>@endforeach
        </select>
    </label>
    <label class="flex flex-col gap-1.5"><span class="field-label">Kata Sandi {{ $user->exists ? '(kosongkan jika tidak diubah)' : '' }}</span><input type="password" name="password" class="input" minlength="8" autocomplete="new-password" placeholder="Min. 8 karakter" @required(!$user->exists)></label>
    <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active ?? true)) class="rounded border-outline-variant text-primary focus:ring-primary"><span class="field-label">Aktif</span></label>
    <div class="flex gap-3"><button class="btn btn-primary">Simpan</button><a href="{{ route('admin.users.index') }}" class="btn btn-outline">Batal</a></div>
</form>
@endsection