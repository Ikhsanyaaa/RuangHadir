<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body class="bg-surface text-on-surface font-body antialiased">
    <div class="employee-shell">
        @yield('content')
    </div>

    @include('partials.employee-nav')
    @stack('scripts')
</body>
</html>