@extends('layouts.admin')
@section('title', 'Pengaturan Sistem — RuangHadir')
@section('content')
<x-admin.page-header title="Pengaturan Sistem" subtitle="Konfigurasi perusahaan dan aturan kehadiran" />
<x-admin.flash />
<form method="POST" action="{{ route('admin.settings.update') }}" class="card p-6 flex flex-col gap-4 max-w-3xl">
    @csrf
    <h2 class="font-headline text-title-md text-on-surface">Profil Perusahaan</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <label class="flex flex-col gap-1.5"><span class="field-label">Nama Perusahaan</span><input name="company_name" value="{{ old('company_name', $settings['company_name']->setting_value ?? '') }}" class="input" required></label>
        <label class="flex flex-col gap-1.5"><span class="field-label">Kota</span><input name="company_city" value="{{ old('company_city', $settings['company_city']->setting_value ?? '') }}" class="input"></label>
    </div>
    <label class="flex flex-col gap-1.5 sm:max-w-xs"><span class="field-label">Zona Waktu</span><input name="app_timezone" value="{{ old('app_timezone', $settings['app_timezone']->setting_value ?? 'Asia/Makassar') }}" class="input" required></label>

    <h2 class="font-headline text-title-md text-on-surface mt-4">Aturan Kehadiran Default</h2>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <label class="flex flex-col gap-1.5"><span class="field-label">Radius (m)</span><input type="number" min="10" name="default_allowed_radius_meters" value="{{ old('default_allowed_radius_meters', $settings['default_allowed_radius_meters']->setting_value ?? 100) }}" class="input" required></label>
        <label class="flex flex-col gap-1.5"><span class="field-label">Akurasi Maks (m)</span><input type="number" min="5" name="default_max_gps_accuracy_meters" value="{{ old('default_max_gps_accuracy_meters', $settings['default_max_gps_accuracy_meters']->setting_value ?? 50) }}" class="input" required></label>
        <label class="flex flex-col gap-1.5"><span class="field-label">Toleransi (mnt)</span><input type="number" min="0" name="default_late_tolerance_minutes" value="{{ old('default_late_tolerance_minutes', $settings['default_late_tolerance_minutes']->setting_value ?? 10) }}" class="input" required></label>
    </div>
    <label class="flex flex-col gap-1.5 sm:max-w-xs"><span class="field-label">Jatah Cuti Tahunan</span><input type="number" min="0" name="annual_leave_balance" value="{{ old('annual_leave_balance', $settings['annual_leave_balance']->setting_value ?? 12) }}" class="input" required></label>

    <div><button class="btn btn-primary">Simpan Pengaturan</button></div>
</form>
@endsection