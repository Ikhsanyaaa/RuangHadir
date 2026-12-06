@extends('layouts.employee')

@section('title', 'Izin & Cuti — RuangHadir')

@section('content')
<header class="px-4 pt-6 pb-3 flex flex-col gap-1">
    <h1 class="font-headline text-headline-lg-mobile text-on-surface">Izin & Cuti</h1>
    <span class="font-label text-label-md text-on-surface-variant">Ajukan dan pantau pengajuan Anda</span>
</header>

<main class="employee-main">
    @if(session('status'))
        <div class="alert alert-success" role="status">
            <span class="material-symbols-outlined" style="font-size: 18px;">check_circle</span><span>{{ session('status') }}</span>
        </div>
    @endif

    <div class="alert alert-info" role="note">
        <span class="material-symbols-outlined shrink-0" style="font-size: 18px;">info</span>
        <span>Keterlambatan dicatat otomatis saat absen masuk melewati toleransi shift. Gunakan formulir berikut untuk mengajukan <strong>Cuti, Sakit, atau Izin</strong>.</span>
    </div>

    {{-- New request --}}
    <form method="POST" action="{{ route('employee.leave.store') }}" enctype="multipart/form-data" class="card p-5 flex flex-col gap-4">
        @csrf
        <h2 class="font-headline text-title-md text-on-surface">Ajukan Izin / Cuti</h2>
        <label class="flex flex-col gap-1.5">
            <span class="field-label">Jenis</span>
            <select name="leave_type" class="select" required>
                <option value="cuti">Cuti</option>
                <option value="sakit">Sakit</option>
                <option value="izin">Izin</option>
            </select>
        </label>
        <div class="grid grid-cols-2 gap-3">
            <label class="flex flex-col gap-1.5">
                <span class="field-label">Tanggal Mulai</span>
                <input type="date" name="start_date" class="input" required>
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="field-label">Tanggal Selesai</span>
                <input type="date" name="end_date" class="input" required>
            </label>
        </div>
        <label class="flex flex-col gap-1.5">
            <span class="field-label">Alasan</span>
            <textarea name="reason" class="textarea" placeholder="Tuliskan alasan pengajuan..."></textarea>
        </label>
        <label class="flex flex-col gap-1.5">
            <span class="field-label">Lampiran (opsional)</span>
            <input type="file" name="attachment" accept="image/*,application/pdf" class="input">
            <span class="field-hint">JPG/PNG/WebP/PDF, maks. 4 MB.</span>
        </label>
        @if($errors->any())
            <div class="alert alert-error"><span>{{ $errors->first() }}</span></div>
        @endif
        <button type="submit" class="btn btn-primary btn-block">Kirim Pengajuan</button>
    </form>

    {{-- History --}}
    <section class="flex flex-col gap-2.5">
        <h2 class="font-headline text-title-md text-on-surface">Riwayat Pengajuan</h2>
        @if($requests->isEmpty())
            <div class="empty-state">
                <span class="material-symbols-outlined text-outline" style="font-size: 28px;">event_note</span>
                <p class="font-body text-body-md text-on-surface-variant">Belum ada pengajuan.</p>
            </div>
        @else
            <div class="card divide-y divide-outline-variant/60">
                @foreach($requests as $r)
                    <div class="p-4 flex flex-col gap-2">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex flex-col">
                                <span class="font-label text-label-lg text-on-surface">{{ $r->leave_type->label() }} • {{ $r->duration_days }} hari</span>
                                <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ $r->start_date->translatedFormat('j M') }} – {{ $r->end_date->translatedFormat('j M Y') }}</span>
                            </div>
                            <span class="badge {{ $r->approval_status->badgeClass() }}">{{ $r->approval_status->label() }}</span>
                        </div>
                        @if($r->reason)<p class="font-body text-body-md text-on-surface-variant">{{ $r->reason }}</p>@endif
                        @if($r->approval_note)<p class="font-body text-label-md text-on-surface-variant">Catatan: {{ $r->approval_note }}</p>@endif
                        @if($r->attachment_path)
                            <a href="{{ route('employee.leave.attachment', $r) }}" class="font-label text-label-md text-primary hover:underline">Lihat lampiran</a>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</main>
@endsection