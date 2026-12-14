{{--
    Hoofdlayout van GoTickIT. Elke pagina gebruikt deze via @extends('layouts.app').
    Zo staat de header op één plek en hoeft niemand die per pagina te kopiëren.
--}}
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    {{-- viewport-fit=cover: op gsm's met een notch mag de app tot in de hoeken tekenen --}}
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Vandaag') · GoTickIT</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="app">
        <header class="app-header">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-logo"><x-icon name="leaf" size="22" /></span>
                <span class="brand-name">GoTickIT</span>
            </a>
            {{-- Wordt een link naar Instellingen zodra die pagina bestaat --}}
            <span class="avatar-button" aria-label="Profiel">
                <x-icon name="user" size="24" />
            </span>
        </header>

        <main class="app-main">
            @yield('content')
        </main>
    </div>
</body>
</html>
