{{--
    Kleine icoontjes als inline SVG.
    Waarom inline: geen extra icoon-pakket nodig en de kleur volgt de tekst
    (stroke="currentColor"), zodat een actieve tab vanzelf donker kleurt.
    Gebruik: <x-icon name="home" />
--}}
@props(['name', 'size' => 24])

<svg {{ $attributes->merge(['class' => 'icon']) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24"
     fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
     aria-hidden="true" focusable="false">
    @switch($name)
        @case('leaf')
            <path d="M5 19c0-8 5-14 14-14 0 9-6 14-14 14Z"/>
            <path d="M5 19 13 11"/>
            @break
        @case('home')
            <path d="M4 10.5 12 4l8 6.5V20H4z"/>
            <path d="M10 20v-5h4v5"/>
            @break
        @case('scan')
            <path d="M4 8V5a1 1 0 0 1 1-1h3M16 4h3a1 1 0 0 1 1 1v3M20 16v3a1 1 0 0 1-1 1h-3M8 20H5a1 1 0 0 1-1-1v-3"/>
            <path d="M12 8v8M8 12h8"/>
            @break
        @case('box')
            <rect x="5" y="3" width="14" height="18" rx="2"/>
            <path d="M5 10h14M9 6.5v1M9 13v2"/>
            @break
        @case('cook')
            <path d="M7 14a4 4 0 1 1 2-7.5 4 4 0 0 1 6 0A4 4 0 1 1 17 14"/>
            <path d="M7 14v6h10v-6"/>
            @break
        @case('user')
            <circle cx="12" cy="8" r="4"/>
            <path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>
            @break
        @case('bag')
            <path d="M5 8h14l-1 13H6z"/>
            <path d="M9 8V6a3 3 0 0 1 6 0v2"/>
            @break
    @endswitch
</svg>
