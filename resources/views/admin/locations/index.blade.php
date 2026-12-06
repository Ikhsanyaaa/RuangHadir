@extends('layouts.admin')
@section('title', 'Lokasi Kerja — RuangHadir')
@section('content')
<x-admin.page-header title="Lokasi Kerja" subtitle="Kelola titik lokasi dan radius geofence">
    <a href="{{ route('admin.locations.create') }}" class="btn btn-primary"><span class="material-symbols-outlined" style="font-size: 18px;">add</span>Tambah Lokasi</a>
</x-admin.page-header>
<x-admin.flash />
@php
    $activeLocations = $locations->where('is_active', true);
    $mapMarkers = $activeLocations->map(fn ($l) => [
        'lat' => $l->latitude,
        'lng' => $l->longitude,
        'title' => $l->location_name,
        'color' => '#642F3B',
    ])->values()->all();
    $mapCenter = $activeLocations->first();
@endphp
@if($mapCenter)
    <div class="mb-4">
        <x-ui.google-map
            :lat="$mapCenter->latitude"
            :lng="$mapCenter->longitude"
            :markers="$mapMarkers"
            :radius="$mapCenter->allowed_radius_meters"
            :title="$mapCenter->location_name"
            height="280px" />
    </div>
@endif
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
    @forelse($locations as $l)
        <article class="card overflow-hidden flex flex-col">
            <div class="h-32 bg-surface-container relative flex items-center justify-center">
                <span class="material-symbols-outlined text-primary/60" style="font-size: 40px;">location_on</span>
                <span class="absolute bottom-2 right-2 font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ $l->latitude }}, {{ $l->longitude }}</span>
            </div>
            <div class="p-4 flex flex-col gap-2">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="font-headline text-title-md text-on-surface">{{ $l->location_name }}</h2>
                    <span class="badge {{ $l->is_active ? 'badge-success' : 'badge-neutral' }}">{{ $l->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                </div>
                <p class="font-body text-label-md text-on-surface-variant">{{ $l->address ?? '-' }}</p>
                <div class="flex gap-3 font-label text-label-md text-on-surface-variant">
                    <span>Radius {{ $l->allowed_radius_meters }} m</span><span>Akurasi ≤ {{ $l->max_gps_accuracy_meters }} m</span>
                </div>
                <div class="flex gap-2 mt-1">
                    <a href="{{ route('admin.locations.edit', $l) }}" class="btn btn-outline btn-sm">Ubah</a>
                    @if($l->is_active)
                    <form method="POST" action="{{ route('admin.locations.destroy', $l) }}" onsubmit="return confirm('Nonaktifkan lokasi ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline text-error">Nonaktifkan</button></form>
                    @endif
                </div>
            </div>
        </article>
    @empty
        <p class="text-on-surface-variant">Belum ada lokasi kerja.</p>
    @endforelse
</div>
@endsection