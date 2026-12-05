@extends('layouts.admin')
@section('title', ($position->exists ? 'Ubah' : 'Tambah') . ' Jabatan — RuangHadir')
@section('content')
<x-admin.page-header title="{{ $position->exists ? 'Ubah Jabatan' : 'Tambah Jabatan' }}" />
<x-admin.flash />
<form method="POST" action="{{ $position->exists ? route('admin.positions.update', $position) : route('admin.positions.store') }}" class="card p-6 flex flex-col gap-4 max-w-2xl">
    @csrf @if($position->exists) @method('PUT') @endif
    <label class="flex flex-col gap-1.5"><span class="field-label">Nama Jabatan</span><input name="position_name" value="{{ old('position_name', $position->position_name) }}" class="input" required></label>
    <label class="flex flex-col gap-1.5"><span class="field-label">Deskripsi</span><textarea name="description" class="textarea">{{ old('description', $position->description) }}</textarea></label>
    <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $position->is_active ?? true)) class="rounded border-outline-variant text-primary focus:ring-primary"><span class="field-label">Aktif</span></label>
    <div class="flex gap-3"><button class="btn btn-primary">Simpan</button><a href="{{ route('admin.positions.index') }}" class="btn btn-outline">Batal</a></div>
</form>
@endsection