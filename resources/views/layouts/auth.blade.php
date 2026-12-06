<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body class="bg-surface text-on-surface font-body antialiased">
    @include('partials.app-loader')
    <div class="page-transition">
        @yield('content')
    </div>
    @stack('scripts')
</body>
</html>