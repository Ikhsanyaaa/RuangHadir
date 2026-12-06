<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="theme-color" content="#642F3B">
<meta name="description" content="RuangHadir — Presensi Karyawan Terintegrasi">
<link rel="manifest" href="/manifest.json">
<link rel="apple-touch-icon" href="/icons/icon-192.png">
<title>@yield('title', 'RuangHadir')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@500;600;700&amp;family=Source+Code+Pro:wght@500;600&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
<style>
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
</style>
@vite(['resources/css/app.css', 'resources/js/app.js'])
@stack('head')
@php($gmapsKey = config('services.google_maps.key'))
@if($gmapsKey)
    <script>
        window.__ruangHadirMapsReady = false;
        window.initRuangHadirMaps = function () {
            window.__ruangHadirMapsReady = true;
            window.dispatchEvent(new Event('ruanghadir-maps-ready'));
        };
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key={{ $gmapsKey }}&callback=initRuangHadirMaps&loading=async&async" defer></script>
@endif