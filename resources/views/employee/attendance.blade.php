@extends('layouts.employee')

@section('title', ($type === 'check_out' ? 'Absensi Keluar' : 'Absensi Masuk') . ' — RuangHadir')

@php
    $isCheckout = $type === 'check_out';
    $title = $isCheckout ? 'Absensi Keluar' : 'Absensi Masuk';
    $submitUrl = $isCheckout ? route('employee.attendance.check-out') : route('employee.attendance.check-in');
    $location = $schedule?->workLocation;
@endphp

@section('content')
<header class="px-4 pt-6 pb-3 flex items-center justify-between gap-2">
    <div class="flex items-center gap-2">
        <a href="{{ route('employee.dashboard') }}" aria-label="Kembali ke Beranda" class="btn-icon w-9 h-9">
            <span class="material-symbols-outlined" style="font-size: 20px;">arrow_back</span>
        </a>
        <div class="flex flex-col">
            <h1 class="font-headline text-title-lg text-on-surface">{{ $title }}</h1>
            <span class="font-label text-label-md text-on-surface-variant">{{ $schedule?->shift?->shift_name ?? 'Tidak ada jadwal' }} • {{ $schedule?->shift?->time_range ?? '--:-- – --:--' }} WITA</span>
        </div>
    </div>
</header>

<main class="px-4 flex flex-col gap-4">
    @if(! $schedule || ! $location)
        <div class="empty-state">
            <span class="material-symbols-outlined text-outline" style="font-size: 32px;">event_busy</span>
            @if($upcoming)
                <p class="font-headline text-title-md text-on-surface">Belum waktunya absen</p>
                <p class="font-body text-body-md text-on-surface-variant">
                    Jadwal berikutnya: <span class="font-label text-label-lg text-on-surface">{{ $upcoming->shift?->shift_name }}</span>
                    ({{ $upcoming->shift?->time_range ?? '--:-- – --:--' }} WITA).
                </p>
                @if($opensAt && $opensAt->greaterThan($now))
                    <p class="font-body text-body-md text-on-surface-variant">
                        Absen masuk dibuka pukul <span class="font-label text-label-lg text-primary">{{ $opensAt->translatedFormat('H:i') }} WITA</span>
                        pada {{ $upcoming->work_date->translatedFormat('l, j F Y') }}.
                    </p>
                @else
                    <p class="font-body text-body-md text-on-surface-variant">Silakan buka halaman ini kembali saat jadwal berlangsung.</p>
                @endif
                <a href="{{ route('employee.dashboard') }}" class="btn btn-outline btn-sm mt-2">Kembali ke Beranda</a>
            @else
                <p class="font-headline text-title-md text-on-surface">Tidak ada jadwal kerja aktif</p>
                <p class="font-body text-body-md text-on-surface-variant">Anda tidak memiliki jadwal yang berlaku saat ini. Hubungi HRD jika ini keliru.</p>
                <a href="{{ route('employee.dashboard') }}" class="btn btn-outline btn-sm mt-2">Kembali ke Beranda</a>
            @endif
        </div>
    @else
        <div id="attendance-app"
             data-submit-url="{{ $submitUrl }}"
             data-type="{{ $type }}"
             data-lat="{{ $location->latitude }}"
             data-lng="{{ $location->longitude }}"
             data-radius="{{ $location->allowed_radius_meters }}"
             data-max-accuracy="{{ $location->max_gps_accuracy_meters }}"
             data-location="{{ $location->location_name }}"
             data-csrf="{{ csrf_token() }}"
             class="flex flex-col gap-4">

            {{-- Live clock banner --}}
            <section class="clock-banner">
                <div aria-hidden="true" class="pointer-events-none absolute -right-4 -bottom-6 w-36 h-36 opacity-15 text-outline-variant">
                    <svg viewBox="0 0 120 120" fill="none" class="w-full h-full">
                        <path d="M60 10L110 60L60 110L10 60L60 10Z" stroke="currentColor" stroke-width="1.5"></path>
                        <path d="M60 28L92 60L60 92L28 60L60 28Z" stroke="#B65F45" stroke-width="1.2"></path>
                    </svg>
                </div>
                <div class="flex flex-col gap-1 relative z-10">
                    <span class="font-label text-label-md text-primary-container">Waktu Server Terkini</span>
                    <div id="live-clock" class="font-mono text-mono-lg tabular-nums tracking-tight">--:--:-- WITA</div>
                    <span class="font-body text-body-md text-primary-container">{{ $now->translatedFormat('l, j F Y') }}</span>
                </div>
                <div class="w-12 h-12 rounded-full bg-terracotta/30 border border-outline-variant/40 flex items-center justify-center shrink-0 relative z-10">
                    <span class="material-symbols-outlined" style="font-size: 26px;">schedule</span>
                </div>
            </section>

            {{-- Step progress --}}
            <div class="grid grid-cols-3 gap-2 text-center">
                <div id="step1-pill" class="step-pill step-pill-active">
                    <span id="step1-icon" class="material-symbols-outlined text-primary" style="font-size: 16px;">my_location</span>
                    <span class="font-label text-label-md">1. Lokasi</span>
                </div>
                <div id="step2-pill" class="step-pill step-pill-idle">
                    <span id="step2-icon" class="material-symbols-outlined text-on-surface-variant" style="font-size: 16px;">radio_button_unchecked</span>
                    <span class="font-label text-label-md">2. Swafoto</span>
                </div>
                <div id="step3-pill" class="step-pill step-pill-idle">
                    <span id="step3-icon" class="material-symbols-outlined text-on-surface-variant" style="font-size: 16px;">radio_button_unchecked</span>
                    <span class="font-label text-label-md">3. Kirim</span>
                </div>
            </div>

            {{-- STEP 1: GPS --}}
            <article class="card card-pad flex flex-col gap-3">
                <header class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary" style="font-size: 20px;">my_location</span>
                        <h2 class="font-headline text-title-md text-on-surface">1. Verifikasi Lokasi GPS</h2>
                    </div>
                    <span id="gps-status-badge" class="badge badge-neutral">
                        <span class="badge-dot"></span><span id="gps-status-text">Belum diverifikasi</span>
                    </span>
                </header>

                <div class="flex flex-col gap-1.5 bg-surface rounded-md p-3.5 border border-outline-variant/70">
                    <span id="gps-address" class="font-label text-label-lg text-on-surface">{{ $location->location_name }} • {{ $location->address }}</span>
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span id="gps-coords" class="font-mono text-mono-sm text-on-surface-variant tabular-nums">Belum ada koordinat</span>
                        <span id="gps-accuracy" class="font-label text-label-md text-on-surface-variant tabular-nums">Radius {{ $location->allowed_radius_meters }} m • Akurasi maks. {{ $location->max_gps_accuracy_meters }} m</span>
                    </div>
                </div>

                <div id="gps-error-alert" class="hidden alert alert-error" role="alert">
                    <span class="material-symbols-outlined shrink-0 mt-0.5" style="font-size: 18px;">location_off</span>
                    <div class="flex flex-col gap-0.5">
                        <span class="font-label text-label-md" data-gps-error-text>Gagal memverifikasi lokasi.</span>
                    </div>
                </div>

                <x-ui.google-map
                    id="attendance-map"
                    :lat="$location->latitude"
                    :lng="$location->longitude"
                    :radius="$location->allowed_radius_meters"
                    :title="$location->location_name"
                    height="180px" />
                <p class="font-body text-label-md text-on-surface-variant">Peta menampilkan lokasi kantor (panah) dan posisi Anda (biru) setelah lokasi diverifikasi. Akurasi ditampilkan sebagai lingkaran biru.</p>

                <button type="button" id="gps-fetch-btn" class="btn btn-outline btn-block">
                    <span class="material-symbols-outlined" style="font-size: 18px;">my_location</span>
                    <span data-btn-text>Verifikasi Lokasi</span>
                </button>
            </article>

            {{-- STEP 2: Selfie --}}
            <article class="card card-pad flex flex-col gap-3">
                <header class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary" style="font-size: 20px;">photo_camera</span>
                        <h2 class="font-headline text-title-md text-on-surface">2. Pratinjau Swafoto</h2>
                    </div>
                    <button type="button" id="retake-btn" class="btn btn-outline btn-sm hidden">
                        <span class="material-symbols-outlined" style="font-size: 16px;">refresh</span><span>Ambil Ulang</span>
                    </button>
                </header>

                <div id="camera-error" class="hidden alert alert-error" role="alert">
                    <span class="material-symbols-outlined shrink-0 mt-0.5" style="font-size: 18px;">videocam_off</span>
                    <span data-camera-error-text>Izin kamera diperlukan.</span>
                </div>

                <div class="relative rounded-lg overflow-hidden border border-outline-variant bg-surface-container aspect-[16/10] flex items-center justify-center">
                    <video id="camera-preview" autoplay playsinline muted class="w-full h-full object-cover"></video>
                    <img id="selfie-preview" alt="Pratinjau swafoto" class="hidden w-full h-full object-cover">
                </div>
                <button type="button" id="capture-btn" class="btn btn-primary btn-block">
                    <span class="material-symbols-outlined" style="font-size: 18px;">camera_alt</span><span>Ambil Swafoto</span>
                </button>
            </article>

            {{-- STEP 3: Submit --}}
            <section class="flex flex-col gap-2.5">
                <button id="submit-attendance-btn" type="button" class="btn btn-primary btn-block py-4">
                    <span class="material-symbols-outlined" style="font-size: 20px;">cloud_upload</span>
                    <span id="submit-btn-text">Kirim {{ $isCheckout ? 'Absensi Keluar' : 'Absensi Masuk' }}</span>
                </button>

                <p id="server-note" class="font-body text-label-md text-on-surface-variant text-center text-pretty">
                    Kehadiran baru tercatat resmi setelah server mengonfirmasi data lokasi dan swafoto Anda.
                </p>

                <div id="submit-success" class="hidden alert alert-success" role="status">
                    <span class="material-symbols-outlined shrink-0 mt-0.5" style="font-size: 22px;">verified</span>
                    <div class="flex flex-col gap-0.5">
                        <span class="font-headline text-title-md">Absensi Dikonfirmasi Server</span>
                        <span class="font-body text-body-md" data-success-detail></span>
                    </div>
                </div>

                <div id="submit-error" class="hidden alert alert-error" role="alert">
                    <span class="material-symbols-outlined shrink-0 mt-0.5" style="font-size: 20px;">error</span>
                    <span class="font-body text-body-md" data-submit-error-text></span>
                </div>
            </section>
        </div>
    @endif
</main>
@endsection