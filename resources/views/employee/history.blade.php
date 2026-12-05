@extends('layouts.employee')

@section('title', 'Riwayat Kehadiran — RuangHadir')

@php
    $statuses = \App\Enums\AttendanceStatus::cases();
    $monthStart = $date->copy()->startOfMonth();
    $monthEnd = $date->copy()->endOfMonth();
    $gridStart = $monthStart->copy()->startOfWeek(Carbon\Carbon::MONDAY);
    $gridEnd = $monthEnd->copy()->endOfWeek(Carbon\Carbon::SUNDAY);
    $cursor = $gridStart->copy();
@endphp

@section('content')
<header class="px-4 pt-6 pb-3 flex flex-col gap-1">
    <h1 class="font-headline text-headline-lg-mobile text-on-surface">Riwayat Kehadiran</h1>
    <span class="font-label text-label-md text-on-surface-variant">Catatan absensi bulanan Anda</span>
</header>

<main class="employee-main">
    {{-- Filters --}}
    <form method="GET" class="card p-4 flex flex-col gap-3">
        <div class="grid grid-cols-2 gap-3">
            <label class="flex flex-col gap-1.5">
                <span class="field-label">Bulan</span>
                <input type="month" name="month" value="{{ $date->format('Y-m') }}" class="input">
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="field-label">Status</span>
                <select name="status" class="select">
                    <option value="">Semua</option>
                    @foreach($statuses as $s)
                        <option value="{{ $s->value }}" @selected($status === $s->value)>{{ $s->label() }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <button type="submit" class="btn btn-outline btn-sm">Terapkan Filter</button>
    </form>

    {{-- Calendar --}}
    <section class="card p-4 flex flex-col gap-2">
        <h2 class="font-headline text-title-md text-on-surface">{{ $date->translatedFormat('F Y') }}</h2>
        <div class="grid grid-cols-7 gap-1 text-center">
            @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $d)
                <span class="font-label text-label-sm text-on-surface-variant py-1">{{ $d }}</span>
            @endforeach
            @while($cursor->lessThanOrEqualTo($gridEnd))
                @php
                    $key = $cursor->toDateString();
                    $rec = $byDate->get($key);
                    $inMonth = $cursor->month === $date->month;
                    $dot = $rec ? match($rec->attendance_status->value) {
                        'present' => 'bg-success', 'late' => 'bg-terracotta',
                        'absent' => 'bg-error', default => 'bg-olive-sage',
                    } : '';
                @endphp
                <div class="aspect-square flex flex-col items-center justify-center rounded-md {{ $inMonth ? '' : 'opacity-30' }} {{ $rec ? 'bg-surface border border-outline-variant/70' : '' }}">
                    <span class="font-mono text-mono-sm text-on-surface tabular-nums">{{ $cursor->day }}</span>
                    @if($rec)<span class="w-1.5 h-1.5 rounded-full {{ $dot }} mt-0.5"></span>@endif
                </div>
                @php $cursor->addDay(); @endphp
            @endwhile
        </div>
    </section>

    {{-- Records list --}}
    <section class="flex flex-col gap-2.5">
        <h2 class="font-headline text-title-md text-on-surface">Detail Catatan</h2>
        @if($attendances->isEmpty())
            <div class="empty-state">
                <span class="material-symbols-outlined text-outline" style="font-size: 28px;">calendar_month</span>
                <p class="font-body text-body-md text-on-surface-variant">Belum ada catatan kehadiran pada periode ini.</p>
            </div>
        @else
            <div class="card divide-y divide-outline-variant/60">
                @foreach($attendances as $r)
                    <div class="p-4 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-md flex items-center justify-center shrink-0 {{ $r->attendance_status->badgeClass() }}">
                                <span class="material-symbols-outlined" style="font-size: 20px;">{{ $r->check_out_at ? 'task_alt' : 'login' }}</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-label text-label-lg text-on-surface">{{ $r->work_date->translatedFormat('l, j M Y') }}</span>
                                <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ $r->check_in_at?->format('H:i') }} – {{ $r->check_out_at?->format('H:i') ?? '--:--' }} WITA</span>
                            </div>
                        </div>
                        <span class="badge {{ $r->attendance_status->badgeClass() }}">{{ $r->attendance_status->label() }}{{ $r->late_minutes > 0 ? ' ' . $r->late_minutes . 'm' : '' }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</main>
@endsection