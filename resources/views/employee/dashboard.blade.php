@extends('layouts.employee')

@section('title', 'Beranda — RuangHadir')

@php
    $hour = (int) $now->format('G');
    $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
    $firstName = explode(' ', $employee->full_name)[0];

    $hasIn = $attendance && $attendance->check_in_at;
    $hasOut = $attendance && $attendance->check_out_at;
    if ($hasIn && !$hasOut) {
        $statusTitle = 'Sedang Bekerja';
        $statusBadge = 'badge-success'; $statusLabel = 'Hadir'; $cta = 'Catat Absensi Keluar'; $ctaType = 'check_out'; $ctaIcon = 'logout';
    } elseif ($hasIn && $hasOut) {
        $statusTitle = 'Absensi Lengkap';
        $statusBadge = 'badge-success'; $statusLabel = 'Selesai'; $cta = 'Absensi Selesai'; $ctaType = null; $ctaIcon = 'verified';
    } else {
        $statusTitle = 'Belum Absen Masuk';
        $statusBadge = 'badge-warning'; $statusLabel = 'Menunggu'; $cta = 'Catat Absensi Masuk'; $ctaType = 'check_in'; $ctaIcon = 'fingerprint';
    }
@endphp

@section('content')
<header class="employee-header">
    <div class="flex items-center gap-3">
        @if($employee->profile_photo_path)
            <img src="{{ route('employee.profile.photo') }}" alt="Foto {{ $employee->full_name }}" class="avatar w-12 h-12">
        @else
            <div class="avatar w-12 h-12 bg-primary-container text-primary flex items-center justify-center font-label text-label-lg">{{ $employee->initials }}</div>
        @endif
        <div class="flex flex-col">
            <span class="font-label text-label-md text-on-surface-variant">{{ $now->translatedFormat('l, j F Y') }}</span>
            <h1 class="font-headline text-title-lg text-on-surface">{{ $greeting }}, {{ $firstName }}</h1>
            <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ $employee->employee_number }} • {{ $employee->position?->position_name ?? 'Karyawan' }}</span>
        </div>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('employee.leave.index') }}" class="btn btn-outline btn-sm">
            <span class="material-symbols-outlined" style="font-size: 18px;">event_note</span><span>Cuti/Izin</span>
        </a>
        <a href="{{ route('employee.notifications') }}" aria-label="Notifikasi" class="btn-icon relative">
            <span class="material-symbols-outlined" style="font-size: 20px;">notifications</span>
            @if($unread > 0)<span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-secondary"></span>@endif
        </a>
    </div>
</header>

<main class="employee-main">
    {{-- Attendance status hero --}}
    <article class="status-hero">
        <x-ui.lipa-strip />
        <div aria-hidden="true" class="pointer-events-none absolute top-2 -right-4 w-24 h-24 opacity-20 text-outline-variant">
            <svg viewBox="0 0 96 96" fill="none" class="w-full h-full">
                <path d="M48 8L88 48L48 88L8 48L48 8Z" stroke="currentColor" stroke-width="1.5"></path>
                <path d="M48 22L74 48L48 74L22 48L48 22Z" stroke="#B65F45" stroke-opacity="0.55" stroke-width="1.2"></path>
            </svg>
        </div>
        <div class="p-5 flex flex-col gap-4 relative z-10">
            <header class="flex items-start justify-between gap-3">
                <div class="flex flex-col gap-1">
                    <span class="font-label text-label-md text-on-surface-variant">Status Kehadiran Hari Ini</span>
                    <h2 class="font-headline text-headline-md text-on-surface">{{ $statusTitle }}</h2>
                </div>
                <span class="badge {{ $statusBadge }} shrink-0">
                    <span class="badge-dot"></span><span>{{ $statusLabel }}</span>
                </span>
            </header>

            <div class="grid grid-cols-2 gap-3 bg-surface rounded-md p-3.5 border border-outline-variant/70">
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-terracotta shrink-0" style="font-size: 20px;">wb_sunny</span>
                    <div class="flex flex-col">
                        <span class="font-label text-label-md text-on-surface-variant">{{ $schedule?->shift?->shift_name ?? 'Tidak ada shift' }}</span>
                        <span class="font-mono text-mono-sm text-on-surface tabular-nums">{{ $schedule?->shift?->time_range ?? '--:-- – --:--' }}</span>
                    </div>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-primary shrink-0" style="font-size: 20px;">location_on</span>
                    <div class="flex flex-col">
                        <span class="font-label text-label-md text-on-surface-variant">Lokasi Kerja</span>
                        <span class="font-label text-label-md text-on-surface">{{ $schedule?->workLocation?->location_name ?? $employee->workLocation?->location_name ?? 'Belum diatur' }}</span>
                    </div>
                </div>
            </div>

            <footer class="pt-1">
                @if($ctaType)
                    <a href="{{ route('employee.attendance', ['type' => $ctaType]) }}" class="btn btn-primary btn-block">
                        <span class="material-symbols-outlined" style="font-size: 20px;">{{ $ctaIcon }}</span>
                        <span>{{ $cta }}</span>
                    </a>
                @else
                    <button type="button" class="btn btn-outline btn-block" disabled>
                        <span class="material-symbols-outlined" style="font-size: 20px;">{{ $ctaIcon }}</span>
                        <span>{{ $cta }}</span>
                    </button>
                @endif
            </footer>
        </div>
    </article>

    {{-- Monthly summary --}}
    <section class="flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <h2 class="font-headline text-title-md text-on-surface">Ringkasan Bulan {{ $now->translatedFormat('F') }}</h2>
            <span class="font-label text-label-md text-on-surface-variant">1 – {{ $now->format('j M Y') }}</span>
        </div>
        <div class="grid grid-cols-3 gap-3 items-stretch">
            <article class="card p-3.5 flex flex-col gap-1 h-full">
                <span class="font-label text-label-md text-on-surface-variant">Hadir</span>
                <span class="font-headline text-headline-lg-mobile text-success tabular-nums">{{ $summary['present'] }}</span>
                <span class="font-body text-label-md text-on-surface-variant">Tepat waktu</span>
            </article>
            <article class="card p-3.5 flex flex-col gap-1 h-full">
                <span class="font-label text-label-md text-on-surface-variant">Terlambat</span>
                <span class="font-headline text-headline-lg-mobile text-secondary tabular-nums">{{ $summary['late'] }}</span>
                <span class="font-body text-label-md text-on-surface-variant">{{ $summary['late_minutes'] }} menit total</span>
            </article>
            <a href="{{ route('employee.leave.index') }}" class="card p-3.5 flex flex-col gap-1 h-full transition-colors hover:border-primary">
                <span class="font-label text-label-md text-on-surface-variant">Izin / Cuti</span>
                <span class="font-headline text-headline-lg-mobile text-primary tabular-nums">{{ $summary['leave'] }}</span>
                <span class="font-body text-label-md text-on-surface-variant">Sisa cuti: {{ max(0, $leaveBalance - $summary['leave']) }}</span>
            </a>
        </div>
    </section>

    {{-- Recent activity --}}
    <section class="flex flex-col gap-2.5">
        <div class="flex items-center justify-between">
            <h2 class="font-headline text-title-md text-on-surface">Aktivitas Terbaru</h2>
            <a href="{{ route('employee.history') }}" class="font-label text-label-md text-primary hover:underline">Lihat semua</a>
        </div>
        @if($recent->isEmpty())
            <div class="empty-state">
                <span class="material-symbols-outlined text-outline" style="font-size: 28px;">history</span>
                <p class="font-body text-body-md text-on-surface-variant">Belum ada aktivitas kehadiran.</p>
            </div>
        @else
            <div class="card divide-y divide-outline-variant/60">
                @foreach($recent as $r)
                    @php $st = $r->attendance_status; @endphp
                    <div class="p-4 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-md flex items-center justify-center shrink-0 {{ $st->badgeClass() }}">
                                <span class="material-symbols-outlined" style="font-size: 20px;">{{ $r->check_out_at ? 'logout' : 'login' }}</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-label text-label-lg text-on-surface">{{ $r->work_date->translatedFormat('l, j M Y') }}</span>
                                <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ $r->check_in_at?->format('H:i') }} – {{ $r->check_out_at?->format('H:i') ?? '--:--' }} WITA</span>
                            </div>
                        </div>
                        <span class="badge {{ $st->badgeClass() }}">{{ $st->label() }}{{ $st->value === 'late' ? ' ' . $r->late_minutes . 'm' : '' }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</main>
@endsection