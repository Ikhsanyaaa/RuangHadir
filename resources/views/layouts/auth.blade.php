<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body class="bg-surface text-on-surface font-body antialiased">
    @yield('content')
    @stack('scripts')
</body>
</html>