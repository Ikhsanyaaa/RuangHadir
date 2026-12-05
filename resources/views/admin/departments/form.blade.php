@extends('layouts.admin')
@section('title', ($department->exists ? 'Ubah' : 'Tambah') . ' Departemen — RuangHadir')
@section('content')
<x-admin.page-header title="{{ $department->exists ? 'Ubah Departemen' : 'Tambah Departemen' }}" />
<x-admin.flash />

<form method="POST" action="{{ $department->exists ? route('admin.departments.update', $department) : route('admin.departments.store') }}" class="card p-6 flex flex-col gap-4 max-w-2xl">
    @csrf
    @if($department->exists) @method('PUT') @endif
    <label class="flex flex-col gap-1.5">
        <span class="field-label">Nama Departemen</span>
        <input name="department_name" value="{{ old('department_name', $department->department_name) }}" class="input" required>
    </label>
    <label class="flex flex-col gap-1.5">
        <span class="field-label">Deskripsi</span>
        <textarea name="description" class="textarea">{{ old('description', $department->description) }}</textarea>
    </label>
    <label class="inline-flex items-center gap-2">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $department->is_active ?? true)) class="rounded border-outline-variant text-primary focus:ring-primary">
        <span class="field-label">Aktif</span>
    </label>
    <div class="flex gap-3">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.departments.index') }}" class="btn btn-outline">Batal</a>
    </div>
</form>
@endsection