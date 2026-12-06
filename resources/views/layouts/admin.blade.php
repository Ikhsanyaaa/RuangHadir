<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body class="bg-surface text-on-surface font-body antialiased">
    @include('partials.app-loader')
    <div class="admin-shell">
        @include('partials.admin-sidebar')
        <button type="button" id="admin-overlay" class="admin-overlay" aria-label="Tutup menu" tabindex="-1"></button>
        <main class="admin-main">
            <header class="admin-topbar lg:hidden">
                <button type="button" id="admin-menu-btn" class="btn-icon" aria-label="Buka menu" aria-controls="admin-sidebar" aria-expanded="false">
                    <span class="material-symbols-outlined" style="font-size: 22px;">menu</span>
                </button>
                <div class="flex items-center gap-2">
                    <span class="flex w-8 h-8 rounded-md bg-white/15 text-white items-center justify-center">
                        <x-ui.pinisi-logo class="w-5 h-5" />
                    </span>
                    <span class="font-headline text-title-md text-white">RuangHadir</span>
                </div>
            </header>
            <div class="page-transition">
                @yield('content')
            </div>
        </main>
    </div>
    @stack('scripts')
</body>
</html>