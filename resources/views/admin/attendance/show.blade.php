@extends('layouts.admin')
@section('title', 'Detail Kehadiran — RuangHadir')
@section('content')
<x-admin.page-header title="Detail Kehadiran" subtitle="{{ $attendance->employee->full_name }} • {{ $attendance->work_date->translatedFormat('j F Y') }}">
    <a href="{{ route('admin.attendance.index') }}" class="btn btn-outline">Kembali</a>
</x-admin.page-header>
<x-admin.flash />

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 flex flex-col gap-6">
        <article class="card p-5 flex flex-col gap-3">
            <h2 class="font-headline text-title-md text-on-surface">Bukti Swafoto</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <span class="field-label">Absen Masuk</span>
                    <div class="mt-1 rounded-lg overflow-hidden border border-outline-variant bg-surface-container aspect-[16/10] flex items-center justify-center">
                        @if($attendance->check_in_photo_path)
                            <a href="{{ route('admin.attendance.photo', ['attendance' => $attendance, 'type' => 'check_in']) }}" target="_blank"><img src="{{ route('admin.attendance.photo', ['attendance' => $attendance, 'type' => 'check_in']) }}" alt="Swafoto masuk" class="w-full h-full object-cover"></a>
                        @else <span class="text-on-surface-variant text-label-md">Tidak ada</span>@endif
                    </div>
                    <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ $attendance->check_in_at?->format('H:i:s') ?? '-' }} WITA</span>
                </div>
                <div>
                    <span class="field-label">Absen Keluar</span>
                    <div class="mt-1 rounded-lg overflow-hidden border border-outline-variant bg-surface-container aspect-[16/10] flex items-center justify-center">
                        @if($attendance->check_out_photo_path)
                            <a href="{{ route('admin.attendance.photo', ['attendance' => $attendance, 'type' => 'check_out']) }}" target="_blank"><img src="{{ route('admin.attendance.photo', ['attendance' => $attendance, 'type' => 'check_out']) }}" alt="Swafoto keluar" class="w-full h-full object-cover"></a>
                        @else <span class="text-on-surface-variant text-label-md">Tidak ada</span>@endif
                    </div>
                    <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ $attendance->check_out_at?->format('H:i:s') ?? '-' }} WITA</span>
                </div>
            </div>
        </article>

        @php
            $office = $attendance->schedule?->workLocation;
            $pointMarkers = array_values(array_filter([
                $attendance->check_in_latitude !== null && $attendance->check_in_longitude !== null
                    ? ['lat' => $attendance->check_in_latitude, 'lng' => $attendance->check_in_longitude, 'title' => 'Absen Masuk', 'color' => '#1A73E8']
                    : null,
                $attendance->check_out_latitude !== null && $attendance->check_out_longitude !== null
                    ? ['lat' => $attendance->check_out_latitude, 'lng' => $attendance->check_out_longitude, 'title' => 'Absen Keluar', 'color' => '#1E8E3E']
                    : null,
            ]));
        @endphp
        @if($office)
            <article class="card p-5 flex flex-col gap-2">
                <h2 class="font-headline text-title-md text-on-surface">Lokasi Kehadiran</h2>
                <x-ui.google-map
                    :lat="$office->latitude"
                    :lng="$office->longitude"
                    :markers="$pointMarkers"
                    :radius="$office->allowed_radius_meters"
                    :title="$office->location_name"
                    height="260px" />
                <div class="flex flex-wrap gap-4 font-label text-label-md text-on-surface-variant">
                    <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full" style="background:#642F3B"></span>Kantor</span>
                    <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full" style="background:#1A73E8"></span>Absen Masuk</span>
                    <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full" style="background:#1E8E3E"></span>Absen Keluar</span>
                </div>
            </article>
        @endif

        <article class="card p-5">
            <h2 class="font-headline text-title-md text-on-surface mb-2">Riwayat Event</h2>
            <ul class="divide-y divide-outline-variant/60">
                @forelse($attendance->events as $ev)
                    <li class="py-2 flex items-center justify-between gap-2">
                        <div class="flex flex-col">
                            <span class="font-label text-label-lg text-on-surface">{{ $ev->event_type->label() }}</span>
                            <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ $ev->event_at->format('d/m H:i:s') }} • {{ round($ev->distance_meters ?? 0) }} m • ±{{ round($ev->gps_accuracy ?? 0) }} m</span>
                        </div>
                        <span class="badge {{ $ev->result === 'success' ? 'badge-success' : 'badge-error' }}">{{ $ev->result }}</span>
                    </li>
                @empty
                    <li class="py-2 text-on-surface-variant text-label-md">Tidak ada event.</li>
                @endforelse
            </ul>
        </article>
    </div>

    <div class="flex flex-col gap-6">
        <article class="card p-5 flex flex-col gap-2">
            <h2 class="font-headline text-title-md text-on-surface mb-1">Ringkasan</h2>
            @foreach(['Status' => $attendance->attendance_status->label(), 'Terlambat' => $attendance->late_minutes . ' mnt', 'Durasi' => ($attendance->work_duration_minutes ?? 0) . ' mnt', 'Jarak Masuk' => round($attendance->check_in_distance_meters ?? 0) . ' m', 'Shift' => $attendance->schedule?->shift?->shift_name ?? '-'] as $label => $value)
                <div class="flex items-center justify-between gap-2 py-1.5 border-b border-outline-variant/60">
                    <span class="font-label text-label-md text-on-surface-variant">{{ $label }}</span>
                    <span class="font-label text-label-lg text-on-surface text-right">{{ $value }}</span>
                </div>
            @endforeach
        </article>

        <form method="POST" action="{{ route('admin.attendance.correct', $attendance) }}" class="card p-5 flex flex-col gap-3">
            @csrf @method('PUT')
            <h2 class="font-headline text-title-md text-on-surface">Koreksi Absensi</h2>
            <label class="flex flex-col gap-1.5"><span class="field-label">Status</span>
                <select name="attendance_status" class="select">@foreach(\App\Enums\AttendanceStatus::cases() as $st)<option value="{{ $st->value }}" @selected($attendance->attendance_status->value === $st->value)>{{ $st->label() }}</option>@endforeach</select>
            </label>
            <div class="grid grid-cols-2 gap-3">
                <label class="flex flex-col gap-1.5"><span class="field-label">Masuk</span><input type="datetime-local" name="check_in_at" value="{{ $attendance->check_in_at?->format('Y-m-d\TH:i') }}" class="input"></label>
                <label class="flex flex-col gap-1.5"><span class="field-label">Keluar</span><input type="datetime-local" name="check_out_at" value="{{ $attendance->check_out_at?->format('Y-m-d\TH:i') }}" class="input"></label>
            </div>
            <label class="flex flex-col gap-1.5"><span class="field-label">Terlambat (menit)</span><input type="number" min="0" name="late_minutes" value="{{ $attendance->late_minutes }}" class="input" required></label>
            <label class="flex flex-col gap-1.5"><span class="field-label">Alasan Koreksi</span><textarea name="reason" class="textarea" required placeholder="Wajib diisi untuk audit"></textarea></label>
            <button class="btn btn-primary btn-block">Simpan Koreksi</button>
        </form>
    </div>
</div>
@endsection