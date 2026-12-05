@extends('layouts.admin')
@section('title', ($shift->exists ? 'Ubah' : 'Tambah') . ' Shift — RuangHadir')
@section('content')
<x-admin.page-header title="{{ $shift->exists ? 'Ubah Shift' : 'Tambah Shift' }}" />
<x-admin.flash />
<form method="POST" action="{{ $shift->exists ? route('admin.shifts.update', $shift) : route('admin.shifts.store') }}" class="card p-6 flex flex-col gap-4 max-w-2xl">
    @csrf @if($shift->exists) @method('PUT') @endif
    <label class="flex flex-col gap-1.5"><span class="field-label">Nama Shift</span><input name="shift_name" value="{{ old('shift_name', $shift->shift_name) }}" class="input" required></label>
    <div class="grid grid-cols-2 gap-4">
        <label class="flex flex-col gap-1.5"><span class="field-label">Jam Mulai</span><input type="time" name="start_time" value="{{ old('start_time', $shift->start_time ? substr($shift->start_time,0,5) : '') }}" class="input" required></label>
        <label class="flex flex-col gap-1.5"><span class="field-label">Jam Selesai</span><input type="time" name="end_time" value="{{ old('end_time', $shift->end_time ? substr($shift->end_time,0,5) : '') }}" class="input" required></label>
    </div>
    <div class="grid grid-cols-3 gap-4">
        <label class="flex flex-col gap-1.5"><span class="field-label">Toleransi (mnt)</span><input type="number" min="0" name="late_tolerance_minutes" value="{{ old('late_tolerance_minutes', $shift->late_tolerance_minutes) }}" class="input" required></label>
        <label class="flex flex-col gap-1.5"><span class="field-label">Jendela Masuk (mnt)</span><input type="number" min="0" name="checkin_open_minutes" value="{{ old('checkin_open_minutes', $shift->checkin_open_minutes) }}" class="input" required></label>
        <label class="flex flex-col gap-1.5"><span class="field-label">Grace Keluar (mnt)</span><input type="number" min="0" name="checkout_grace_minutes" value="{{ old('checkout_grace_minutes', $shift->checkout_grace_minutes) }}" class="input" required></label>
    </div>
    <div class="flex gap-6">
        <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_overnight" value="1" @checked(old('is_overnight', $shift->is_overnight)) class="rounded border-outline-variant text-primary focus:ring-primary"><span class="field-label">Shift Overnight (lewat tengah malam)</span></label>
        <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $shift->is_active ?? true)) class="rounded border-outline-variant text-primary focus:ring-primary"><span class="field-label">Aktif</span></label>
    </div>
    <div class="flex gap-3"><button class="btn btn-primary">Simpan</button><a href="{{ route('admin.shifts.index') }}" class="btn btn-outline">Batal</a></div>
</form>
@endsection