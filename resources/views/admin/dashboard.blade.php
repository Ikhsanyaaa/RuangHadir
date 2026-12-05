@extends('layouts.admin')

@section('title', 'Dasbor Kehadiran — RuangHadir')

@php
    $terdata = $stats['present'] + $stats['late'] + $stats['leave'];
    $terdataPct = $stats['total_employees'] > 0 ? round($terdata / $stats['total_employees'] * 100, 1) : 0;
@endphp

@section('content')
<header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-on-surface">Ringkasan Kehadiran Hari Ini</h1>
        <p class="font-body text-body-md text-on-surface-variant">{{ \App\Models\Setting::get('company_name') }} • {{ $stats['total_employees'] }} karyawan aktif terdaftar</p>
    </div>
    <div class="flex flex-wrap items-center gap-3 no-print">
        <form method="GET" class="inline-flex items-center gap-2 bg-surface-container-lowest border border-outline-variant rounded px-3.5 py-2 shadow-sm">
            <span class="material-symbols-outlined text-primary" style="font-size: 18px;">calendar_today</span>
            <input type="date" name="date" value="{{ $date->toDateString() }}" aria-label="Filter tanggal kehadiran" class="border-0 bg-transparent p-0 font-label text-label-lg text-on-surface focus:ring-0">
            <button type="submit" class="font-label text-label-md text-primary">Terapkan</button>
        </form>
        <a href="{{ route('admin.reports.export', ['date' => $date->toDateString()]) }}" class="btn btn-primary">
            <span class="material-symbols-outlined" style="font-size: 18px;">download</span><span>Unduh Rekap Harian</span>
        </a>
    </div>
</header>

{{-- Overview stats --}}
<section class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-5 gap-4 items-stretch" aria-label="Statistik kehadiran">
    <article class="stat-card">
        <div class="flex items-center justify-between">
            <span class="font-label text-label-md text-on-surface-variant">Total Karyawan</span>
            <span class="stat-icon bg-primary-container text-primary"><span class="material-symbols-outlined" style="font-size: 18px;">groups</span></span>
        </div>
        <div class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $stats['total_employees'] }}</div>
        <span class="font-body text-label-md text-on-surface-variant">{{ $stats['departments'] }} departemen aktif</span>
    </article>
    <article class="stat-card">
        <div class="flex items-center justify-between">
            <span class="font-label text-label-md text-on-surface-variant">Hadir Hari Ini</span>
            <span class="stat-icon bg-success-container text-success"><span class="material-symbols-outlined" style="font-size: 18px;">check_circle</span></span>
        </div>
        <div class="font-headline text-headline-lg text-success tabular-nums">{{ $stats['present'] }}</div>
        <span class="font-body text-label-md text-on-surface-variant">{{ $stats['on_time_pct'] }}% tepat waktu</span>
    </article>
    <article class="stat-card">
        <div class="flex items-center justify-between">
            <span class="font-label text-label-md text-on-surface-variant">Terlambat</span>
            <span class="stat-icon bg-secondary-container text-secondary"><span class="material-symbols-outlined" style="font-size: 18px;">schedule</span></span>
        </div>
        <div class="font-headline text-headline-lg text-secondary tabular-nums">{{ $stats['late'] }}</div>
        <span class="font-body text-label-md text-on-surface-variant">Rata-rata {{ $stats['avg_late'] }} menit</span>
    </article>
    <article class="stat-card">
        <div class="flex items-center justify-between">
            <span class="font-label text-label-md text-on-surface-variant">Tidak Hadir</span>
            <span class="stat-icon bg-error-container text-error"><span class="material-symbols-outlined" style="font-size: 18px;">cancel</span></span>
        </div>
        <div class="font-headline text-headline-lg text-error tabular-nums">{{ $stats['absent'] }}</div>
        <span class="font-body text-label-md text-on-surface-variant">Belum ada keterangan</span>
    </article>
    <article class="stat-card col-span-2 sm:col-span-1">
        <div class="flex items-center justify-between">
            <span class="font-label text-label-md text-on-surface-variant">Izin & Cuti</span>
            <span class="stat-icon bg-surface text-on-surface-variant border border-outline-variant/60"><span class="material-symbols-outlined" style="font-size: 18px;">event_busy</span></span>
        </div>
        <div class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $stats['leave'] }}</div>
        <span class="font-body text-label-md text-on-surface-variant">Disetujui hari ini</span>
    </article>
</section>

{{-- Charts row --}}
<section class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">
    <article class="chart-card lg:col-span-2">
        <header class="flex items-center justify-between gap-2 flex-wrap">
            <div>
                <h2 class="font-headline text-title-lg text-on-surface">Tren Kehadiran Mingguan</h2>
                <p class="font-body text-body-md text-on-surface-variant text-balance">Perbandingan hadir tepat waktu dan terlambat</p>
            </div>
            <div class="flex items-center gap-4">
                <span class="inline-flex items-center gap-1.5 font-label text-label-md text-on-surface-variant"><span class="w-2.5 h-2.5 rounded-full bg-primary"></span>Tepat Waktu</span>
                <span class="inline-flex items-center gap-1.5 font-label text-label-md text-on-surface-variant"><span class="w-2.5 h-2.5 rounded-full bg-terracotta"></span>Terlambat</span>
            </div>
        </header>
        <div class="w-full pt-2"><canvas id="weekly-chart" height="176"></canvas></div>
    </article>

    <article class="chart-card">
        <header>
            <h2 class="font-headline text-title-lg text-on-surface">Distribusi Hari Ini</h2>
            <p class="font-body text-body-md text-on-surface-variant">Komposisi status {{ $stats['total_employees'] }} karyawan</p>
        </header>
        <div class="flex items-center justify-center py-2">
            <div class="relative w-36 h-36 flex items-center justify-center">
                <canvas id="distribution-chart" width="144" height="144"></canvas>
                <div class="absolute flex flex-col items-center pointer-events-none">
                    <span class="font-headline text-headline-md text-on-surface tabular-nums">{{ $terdataPct }}%</span>
                    <span class="font-label text-label-md text-on-surface-variant">Terdata</span>
                </div>
            </div>
        </div>
        <ul class="flex flex-col gap-2 text-body-md">
            @foreach(['hadir' => ['Hadir', 'bg-primary'], 'terlambat' => ['Terlambat', 'bg-terracotta'], 'izin_cuti' => ['Izin / Cuti', 'bg-olive-sage'], 'belum_absen' => ['Belum Absen', 'bg-surface-container']] as $key => $meta)
                <li class="flex items-center justify-between">
                    <span class="flex items-center gap-2 text-on-surface"><span class="w-2.5 h-2.5 rounded-full {{ $meta[1] }}"></span>{{ $meta[0] }}</span>
                    <span class="font-mono text-mono-sm tabular-nums text-on-surface">{{ $stats['distribution'][$key] }}</span>
                </li>
            @endforeach
        </ul>
    </article>
</section>

{{-- Bottom grid --}}
<section class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
    <div class="table-wrap xl:col-span-2">
        <div class="px-5 py-4 border-b border-outline-variant flex items-center justify-between gap-3">
            <div>
                <h2 class="font-headline text-title-lg text-on-surface">Aktivitas Absensi Terbaru</h2>
                <p class="font-body text-body-md text-on-surface-variant">Verifikasi GPS dan swafoto real-time</p>
            </div>
            <a href="{{ route('admin.attendance.index') }}" class="font-label text-label-md text-primary hover:underline no-print">Buka pemantauan</a>
        </div>
        <table class="table-standard">
            <thead><tr><th>Karyawan</th><th>Shift</th><th>Masuk</th><th>Verifikasi</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($recent as $r)
                    <tr>
                        <td>
                            <div class="flex items-center gap-2.5 min-w-0">
                                @if($r->employee->profile_photo_path)
                                    <img src="{{ route('admin.attendance.photo', ['attendance' => $r, 'type' => 'profile']) }}" alt="" class="avatar w-8 h-8 shrink-0">
                                @else
                                    <div class="avatar w-8 h-8 bg-primary-container text-primary flex items-center justify-center font-label text-label-sm shrink-0">{{ $r->employee->initials }}</div>
                                @endif
                                <div class="flex flex-col min-w-0">
                                    <span class="font-label text-label-lg text-on-surface">{{ $r->employee->full_name }}</span>
                                    <span class="font-body text-label-md text-on-surface-variant">{{ $r->employee->department?->department_name }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="text-on-surface-variant">{{ $r->schedule?->shift?->shift_name ?? '-' }}</td>
                        <td class="font-mono text-mono-sm tabular-nums">{{ $r->check_in_at?->format('H:i') ?? '-' }}</td>
                        <td><span class="inline-flex items-center gap-1 font-label text-label-md text-success"><span class="material-symbols-outlined" style="font-size: 16px;">verified</span>GPS & Foto</span></td>
                        <td><span class="badge {{ $r->attendance_status->badgeClass() }}">{{ $r->attendance_status->label() }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-on-surface-variant py-6">Belum ada aktivitas pada tanggal ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex flex-col gap-4">
        <article class="card p-4 flex flex-col gap-3">
            <header class="flex items-center justify-between">
                <h2 class="font-headline text-title-md text-on-surface">Belum Absen Masuk</h2>
                <span class="badge badge-error tabular-nums">{{ $notCheckedIn->count() }}</span>
            </header>
            @if($notCheckedIn->isEmpty())
                <p class="font-body text-label-md text-on-surface-variant">Semua karyawan terjadwal sudah absen masuk.</p>
            @else
                <ul class="divide-y divide-outline-variant/60">
                    @foreach($notCheckedIn as $e)
                        <li class="py-2.5 flex items-center justify-between gap-2">
                            <div class="flex flex-col">
                                <span class="font-label text-label-lg text-on-surface">{{ $e->full_name }}</span>
                                <span class="font-body text-label-md text-on-surface-variant">{{ $e->department?->department_name }}</span>
                            </div>
                            <span class="font-label text-label-md text-error">Belum hadir</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </article>

        <article class="card p-4 flex flex-col gap-3">
            <header class="flex items-center justify-between">
                <h2 class="font-headline text-title-md text-on-surface">Absensi Belum Lengkap</h2>
                <span class="badge badge-warning tabular-nums">{{ $incomplete->count() }}</span>
            </header>
            @if($incomplete->isEmpty())
                <p class="font-body text-label-md text-on-surface-variant">Tidak ada absensi yang belum lengkap.</p>
            @else
                @foreach($incomplete as $r)
                    <div class="py-1 flex items-center justify-between gap-2">
                        <div class="flex flex-col">
                            <span class="font-label text-label-lg text-on-surface">{{ $r->employee->full_name }}</span>
                            <span class="font-body text-label-md text-on-surface-variant">{{ $r->work_date->translatedFormat('D, j M') }}: Tidak ada absen keluar</span>
                        </div>
                        <a href="{{ route('admin.attendance.show', $r) }}" class="btn btn-outline btn-sm no-print">Tinjau</a>
                    </div>
                @endforeach
            @endif
        </article>
    </div>
</section>
@endsection

@push('scripts')
<script>
    (function () {
        const weekly = @json($weekly);
        const dist = @json($stats['distribution']);
        const primary = '#642F3B', terracotta = '#B65F45', olive = '#747A62', grid = '#EDE0DC', text = '#655C5A';

        if (window.Chart && document.getElementById('weekly-chart')) {
            new Chart(document.getElementById('weekly-chart'), {
                type: 'bar',
                data: {
                    labels: weekly.labels,
                    datasets: [
                        { label: 'Tepat Waktu', data: weekly.on_time, backgroundColor: primary, borderRadius: 6, stack: 's' },
                        { label: 'Terlambat', data: weekly.late, backgroundColor: terracotta, borderRadius: 5, stack: 's' },
                    ],
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { stacked: true, grid: { display: false }, ticks: { color: text } },
                        y: { stacked: true, beginAtZero: true, grid: { color: grid }, ticks: { color: text, precision: 0 } },
                    },
                },
            });
        }

        if (window.Chart && document.getElementById('distribution-chart')) {
            new Chart(document.getElementById('distribution-chart'), {
                type: 'doughnut',
                data: {
                    labels: ['Hadir', 'Terlambat', 'Izin/Cuti', 'Belum Absen'],
                    datasets: [{ data: [dist.hadir, dist.terlambat, dist.izin_cuti, dist.belum_absen], backgroundColor: [primary, terracotta, olive, '#EDE0DC'], borderWidth: 0 }],
                },
                options: { responsive: false, cutout: '78%', plugins: { legend: { display: false } } },
            });
        }
    })();
</script>
@endpush