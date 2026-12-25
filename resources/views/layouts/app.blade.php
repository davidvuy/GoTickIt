<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') · GoTickIT</title>

    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#20282b">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="GoTickIT">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="app">
        <header class="app-header">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-logo"><x-icon name="leaf-dark" size="25" /></span>
                <span class="brand-name">GoTickIT</span>
            </a>
            <a href="{{ route('instellingen') }}" class="avatar-button" aria-label="Instellingen">
                <x-icon name="user-dark" size="25" />
            </a>
        </header>

        <main class="app-main">
            @yield('content')
        </main>

        @php
            $tabs = [
                ['route' => 'home', 'label' => 'Vandaag', 'icon' => 'home'],
                ['route' => 'scan', 'label' => 'Scan', 'icon' => 'scan'],
                ['route' => 'voorraad', 'label' => 'Voorraad', 'icon' => 'box'],
            ];
        @endphp
        <nav class="bottom-nav" aria-label="Hoofdmenu">
            @foreach ($tabs as $tab)
                @php($active = request()->routeIs($tab['route']))
                <a href="{{ route($tab['route']) }}" class="bottom-nav-item"
                   @if ($active) aria-current="page" @endif>
                    <x-icon :name="$tab['icon'] . ($active ? '-dark' : '-light')" size="23" />
                    <span>{{ $tab['label'] }}</span>
                </a>
            @endforeach
        </nav>
    </div>
</body>
</html>
