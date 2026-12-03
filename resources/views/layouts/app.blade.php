<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="container">
            <h1 class="brand">✔ {{ config('app.name') }}</h1>
            <span class="env env-{{ app()->environment() }}">{{ app()->environment() }}</span>
        </div>
    </header>

    <main class="container">
        @if (session('status'))
            <p class="alert">{{ session('status') }}</p>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            {{-- Canvi per al vídeo: afig ací el teu nom i cognoms --}}
            <p>Desplegament d'Aplicacions Web · 2n DAW · CIPFP Batoi</p>
        </div>
    </footer>
</body>
</html>
