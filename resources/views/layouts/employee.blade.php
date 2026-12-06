<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body class="bg-surface text-on-surface font-body antialiased">
    @include('partials.app-loader')
    <div class="employee-shell page-transition">
        @yield('content')
    </div>

    @include('partials.employee-nav')
    @stack('scripts')
</body>
</html>