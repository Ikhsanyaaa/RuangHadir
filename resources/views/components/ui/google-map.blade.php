@props([
    'lat',
    'lng',
    'zoom' => 16,
    'markers' => [],
    'radius' => null,
    'clickable' => false,
    'latInput' => null,
    'lngInput' => null,
    'title' => 'Lokasi Kantor',
    'height' => '240px',
    'id' => null,
])

@php($hasKey = (bool) config('services.google_maps.key'))

<div {{ $attributes->merge(['class' => 'relative rounded-lg overflow-hidden border border-outline-variant bg-surface-container']) }} style="height: {{ $height }};">
    <div
        data-map
        @if($id) id="{{ $id }}" @endif
        data-lat="{{ $lat }}"
        data-lng="{{ $lng }}"
        data-zoom="{{ $zoom }}"
        data-title="{{ $title }}"
        data-markers="{{ json_encode($markers) }}"
        @if($radius) data-radius="{{ $radius }}" @endif
        @if($clickable) data-clickable="1" @endif
        @if($latInput) data-lat-input="{{ $latInput }}" @endif
        @if($lngInput) data-lng-input="{{ $lngInput }}" @endif
        style="height: 100%; width: 100%;"></div>
    <div class="map-fallback absolute inset-0 flex items-center justify-center text-center p-3">
        @if($hasKey)
            <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">Memuat peta… {{ $lat }}, {{ $lng }}</span>
        @else
            <div class="flex flex-col items-center gap-1 text-center">
                <span class="material-symbols-outlined text-primary/70" style="font-size: 24px;">map</span>
                <span class="font-label text-label-md text-on-surface">Peta tidak tersedia</span>
                <span class="font-body text-label-md text-on-surface-variant">Google Maps API key belum dikonfigurasi.</span>
                <a href="https://www.google.com/maps?q={{ $lat }},{{ $lng }}" target="_blank" rel="noopener"
                   class="font-label text-label-md text-primary hover:underline">Buka di Google Maps ({{ $lat }}, {{ $lng }})</a>
            </div>
        @endif
    </div>
</div>