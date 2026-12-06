@extends('layouts.admin')
@section('title', ($employee->exists ? 'Ubah' : 'Tambah') . ' Karyawan — RuangHadir')
@section('content')
<x-admin.page-header title="{{ $employee->exists ? 'Ubah Karyawan' : 'Tambah Karyawan' }}" />
<x-admin.flash />
<form method="POST" action="{{ $employee->exists ? route('admin.employees.update', $employee) : route('admin.employees.store') }}" class="card p-6 flex flex-col gap-4 max-w-3xl">
    @csrf @if($employee->exists) @method('PUT') @endif
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <label class="flex flex-col gap-1.5"><span class="field-label">ID Karyawan</span><input name="employee_number" value="{{ old('employee_number', $employee->employee_number) }}" class="input" required></label>
        <label class="flex flex-col gap-1.5"><span class="field-label">Nama Lengkap</span><input name="full_name" value="{{ old('full_name', $employee->full_name) }}" class="input" required></label>
        <label class="flex flex-col gap-1.5"><span class="field-label">Email</span><input type="email" name="email" value="{{ old('email', $employee->email) }}" class="input" required></label>
        <label class="flex flex-col gap-1.5"><span class="field-label">Telepon</span><input name="phone" value="{{ old('phone', $employee->phone) }}" class="input"></label>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <label class="flex flex-col gap-1.5"><span class="field-label">Departemen</span><select name="department_id" class="select"><option value="">- Pilih -</option>@foreach($departments as $d)<option value="{{ $d->id }}" @selected(old('department_id', $employee->department_id) == $d->id)>{{ $d->department_name }}</option>@endforeach</select></label>
        <label class="flex flex-col gap-1.5"><span class="field-label">Jabatan</span><select name="position_id" class="select"><option value="">- Pilih -</option>@foreach($positions as $p)<option value="{{ $p->id }}" @selected(old('position_id', $employee->position_id) == $p->id)>{{ $p->position_name }}</option>@endforeach</select></label>
        <label class="flex flex-col gap-1.5"><span class="field-label">Lokasi Kerja</span><select name="work_location_id" class="select"><option value="">- Pilih -</option>@foreach($locations as $l)<option value="{{ $l->id }}" @selected(old('work_location_id', $employee->work_location_id) == $l->id)>{{ $l->location_name }}</option>@endforeach</select></label>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <label class="flex flex-col gap-1.5"><span class="field-label">Tanggal Bergabung</span><input type="date" name="join_date" value="{{ old('join_date', $employee->join_date?->toDateString()) }}" class="input"></label>
        <label class="flex flex-col gap-1.5"><span class="field-label">Status</span><select name="employment_status" class="select"><option value="active" @selected(old('employment_status', $employee->employment_status) === 'active')>Aktif</option><option value="inactive" @selected(old('employment_status', $employee->employment_status) === 'inactive')>Nonaktif</option></select></label>
    </div>
    <div class="rounded-lg border border-outline-variant bg-surface/40 p-4 flex flex-col gap-4">
        <div class="flex flex-col gap-0.5">
            <span class="field-label">Akun Login</span>
            <span class="field-hint">{{ $employee->exists ? 'Kosongkan untuk tidak mengubah kata sandi. Kata sandi tersimpan sebagai hash dan tidak dapat ditampilkan kembali — tetapkan kata sandi baru bila lupa. Email akun mengikuti email karyawan.' : 'Akun login dibuat otomatis. Isi kata sandi (min. 8 karakter) atau biarkan kosong untuk memakai kata sandi default "password". Kata sandi disimpan sebagai hash dan tidak dapat ditampilkan kembali.' }}</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <label class="flex flex-col gap-1.5"><span class="field-label">Kata Sandi {{ $employee->exists ? '(opsional)' : '' }}</span><input type="password" name="password" class="input" autocomplete="new-password" placeholder="Min. 8 karakter"></label>
            <label class="flex flex-col gap-1.5"><span class="field-label">Ulangi Kata Sandi</span><input type="password" name="password_confirmation" class="input" autocomplete="new-password" placeholder="Ulangi kata sandi"></label>
        </div>
    </div>
    <div class="flex gap-3"><button class="btn btn-primary">Simpan</button><a href="{{ route('admin.employees.index') }}" class="btn btn-outline">Batal</a></div>
</form>
@endsection