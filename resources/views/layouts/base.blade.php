<!doctype html>
<html lang="id">
<head>
    @include('partials.head')

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('scripts')
</head>
<body class="min-h-screen bg-gray-100">
    @yield('body')
</body>
</html>
