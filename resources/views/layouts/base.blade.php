@vite(['resources/css/app.css', 'resources/js/app.js'])
<!doctype html>
<html lang="id">
<head>
    @stack('scripts')
    @include('partials.head')
</head>
<body class="min-h-screen bg-gray-100">
    @yield('body')
</body>
</html>
