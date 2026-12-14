{{--
    Hoofdlayout van GoTickIT. Elke pagina gebruikt deze via @extends('layouts.app').
    Zo staan de header en de onderbalk op één plek en hoeft niemand die per pagina te kopiëren.
--}}
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    {{-- viewport-fit=cover: op gsm's met een notch mag de app tot in de hoeken tekenen --}}
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Vandaag') · GoTickIT</title>

    {{-- Maakt de app installeerbaar op gsm --}}
    <link rel="manifest" href="/manifest.json">
    {{-- Kleur van de statusbalk bovenaan op Android, zelfde als onze onderbalk --}}
    <meta name="theme-color" content="#20282b">

    {{-- iPhones negeren een deel van het manifest, daarom deze extra regels voor iOS --}}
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
                <span class="brand-logo"><x-icon name="leaf" size="22" /></span>
                <span class="brand-name">GoTickIT</span>
            </a>
            {{-- Profielrondje: in Figma gaat dit naar Instellingen --}}
            <a href="{{ route('instellingen') }}" class="avatar-button" aria-label="Instellingen">
                <x-icon name="user" size="24" />
            </a>
        </header>

        <main class="app-main">
            @yield('content')
        </main>

        {{--
            Onderbalk met de 4 hoofdschermen, zelfde volgorde als in Figma.
            Wil je een tab toevoegen of hernoemen? Dan pas je alleen dit lijstje aan.
        --}}
        @php
            $tabs = [
                ['route' => 'home', 'label' => 'Vandaag', 'icon' => 'home'],
                ['route' => 'scan', 'label' => 'Scan', 'icon' => 'scan'],
                ['route' => 'voorraad', 'label' => 'Voorraad', 'icon' => 'box'],
                ['route' => 'koken', 'label' => 'Koken', 'icon' => 'cook'],
            ];
        @endphp
        <nav class="bottom-nav" aria-label="Hoofdmenu">
            @foreach ($tabs as $tab)
                {{-- routeIs() checkt op welke pagina je nu zit, die tab kleurt dan lime --}}
                @php($active = request()->routeIs($tab['route']))
                {{-- aria-current zodat een schermlezer ook zegt welke tab open staat --}}
                <a href="{{ route($tab['route']) }}"
                   class="bottom-nav-item {{ $active ? 'is-active' : '' }}"
                   @if ($active) aria-current="page" @endif>
                    <x-icon :name="$tab['icon']" size="23" />
                    <span>{{ $tab['label'] }}</span>
                </a>
            @endforeach
        </nav>
    </div>
</body>
</html>
