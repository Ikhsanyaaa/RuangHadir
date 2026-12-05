@extends('layouts.employee')

@section('title', 'Jadwal Kerja — RuangHadir')

@section('content')
<header class="px-4 pt-6 pb-3 flex flex-col gap-1">
    <h1 class="font-headline text-headline-lg-mobile text-on-surface">Jadwal Kerja</h1>
    <span class="font-label text-label-md text-on-surface-variant">{{ $start->translatedFormat('j F') }} – {{ $end->translatedFormat('j F Y') }}</span>
</header>

<main class="employee-main">
    <section class="flex flex-col gap-2.5">
        <h2 class="font-headline text-title-md text-on-surface">Minggu Ini</h2>
        @if($week->isEmpty())
            <div class="empty-state">
                <span class="material-symbols-outlined text-outline" style="font-size: 28px;">schedule</span>
                <p class="font-body text-body-md text-on-surface-variant">Tidak ada jadwal minggu ini.</p>
            </div>
        @else
            <div class="card divide-y divide-outline-variant/60">
                @foreach($week as $s)
                    <div class="p-4 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-md bg-primary-container text-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined" style="font-size: 20px;">{{ $s->shift->is_overnight ? 'bedtime' : 'wb_sunny' }}</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-label text-label-lg text-on-surface">{{ $s->work_date->translatedFormat('l, j M Y') }}</span>
                                <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ $s->shift->shift_name }} • {{ $s->shift->time_range }} WITA</span>
                            </div>
                        </div>
                        <span class="font-label text-label-md text-on-surface-variant text-right">{{ $s->workLocation?->location_name }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <section class="flex flex-col gap-2.5">
        <h2 class="font-headline text-title-md text-on-surface">Jadwal Mendatang</h2>
        @if($upcoming->isEmpty())
            <div class="empty-state">
                <p class="font-body text-body-md text-on-surface-variant">Belum ada jadwal mendatang.</p>
            </div>
        @else
            <div class="card divide-y divide-outline-variant/60">
                @foreach($upcoming as $s)
                    <div class="p-4 flex items-center justify-between gap-3">
                        <div class="flex flex-col">
                            <span class="font-label text-label-lg text-on-surface">{{ $s->work_date->translatedFormat('l, j M Y') }}</span>
                            <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ $s->shift->shift_name }} • {{ $s->shift->time_range }} WITA</span>
                        </div>
                        <span class="font-label text-label-md text-on-surface-variant text-right">{{ $s->workLocation?->location_name }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</main>
@endsection