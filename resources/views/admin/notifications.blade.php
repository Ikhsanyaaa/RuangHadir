@extends('layouts.admin')
@section('title', 'Notifikasi — RuangHadir')
@section('content')
<x-admin.page-header title="Notifikasi" subtitle="Pemberitahuan pengajuan dan aktivitas terbaru" />
<x-admin.flash />

@if($notifications->isEmpty())
    <div class="empty-state">
        <span class="material-symbols-outlined text-outline" style="font-size: 32px;">notifications_none</span>
        <p class="font-headline text-title-md text-on-surface">Belum ada notifikasi</p>
        <p class="font-body text-body-md text-on-surface-variant">Pengajuan cuti/izin dari karyawan akan muncul di sini.</p>
    </div>
@else
    <div class="card divide-y divide-outline-variant/60">
        @foreach($notifications as $n)
            <div class="p-4 flex items-start gap-3 {{ $n->read_at ? '' : 'bg-primary-container/30' }}">
                <span class="material-symbols-outlined text-primary shrink-0" style="font-size: 20px;">{{ $n->notification_type === 'leave_submitted' ? 'event_note' : 'notifications' }}</span>
                <div class="flex flex-col min-w-0">
                    <span class="font-label text-label-lg text-on-surface">{{ $n->title }}</span>
                    @if($n->message)<span class="font-body text-body-md text-on-surface-variant">{{ $n->message }}</span>@endif
                    <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ $n->created_at->translatedFormat('d M Y • H:i') }} WITA</span>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection