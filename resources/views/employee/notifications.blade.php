@extends('layouts.employee')

@section('title', 'Notifikasi — RuangHadir')

@section('content')
<header class="px-4 pt-6 pb-3 flex flex-col gap-1">
    <h1 class="font-headline text-headline-lg-mobile text-on-surface">Notifikasi</h1>
</header>

<main class="employee-main">
    @if($notifications->isEmpty())
        <div class="empty-state">
            <span class="material-symbols-outlined text-outline" style="font-size: 28px;">notifications</span>
            <p class="font-body text-body-md text-on-surface-variant">Tidak ada notifikasi.</p>
        </div>
    @else
        <div class="card divide-y divide-outline-variant/60">
            @foreach($notifications as $n)
                <div class="p-4 flex flex-col gap-1">
                    <span class="font-label text-label-lg text-on-surface">{{ $n->title }}</span>
                    @if($n->message)<span class="font-body text-body-md text-on-surface-variant">{{ $n->message }}</span>@endif
                    <span class="font-label text-label-sm text-on-surface-variant">{{ $n->created_at->diffForHumans() }}</span>
                </div>
            @endforeach
        </div>
    @endif
</main>
@endsection