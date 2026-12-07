<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <nav class="navigation" aria-label="Hlavní navigace">
        <a href="{{ route('home') }}" @yield('home-link')>Domů</a>
        <a href="{{ route('catalog') }}" @yield('catalog-link')>Katalog postav</a>
    </nav>

    <main>
        @yield('content')
    </main>
</body>
</html>
