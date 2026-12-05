<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body class="bg-surface text-on-surface font-body antialiased">
    <div class="admin-shell">
        @include('partials.admin-sidebar')
        <main class="admin-main">
            @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>
</html>