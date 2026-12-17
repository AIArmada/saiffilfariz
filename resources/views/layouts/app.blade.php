<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

    <title>{{ $title ?? 'Saiffil Fariz' }}</title>
    <meta name="description" content="{{ $description ?? config('site.positioning.description') }}">

    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title ?? 'Saiffil Fariz' }}">
    <meta property="og:description" content="{{ $description ?? config('site.positioning.description') }}">
    <meta property="og:site_name" content="Saiffil Fariz">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ rtrim(config('app.url'), '/').'/images/og-default.jpg' }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="A ribbon of gold light sweeping over a dark landscape">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="theme-color" content="#061325">

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/identity/monogram.svg') }}">
    <link rel="preload" href="{{ asset('fonts/dm-sans-400-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/playfair-display-400-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('fonts/fonts.css') }}">

    @php
        $heroAtmosphere = match (request()->route()?->getName()) {
            'story', 'series' => 'archive',
            'creations' => 'studio',
            'speaking', 'speaking-service' => 'stage',
            'work' => 'conversation',
            'build' => 'systems',
            'consulting' => 'strategy',
            'programmes' => 'learning',
            default => null,
        };
    @endphp
    @if ($heroAtmosphere !== null)
        <link rel="preload" as="image" type="image/svg+xml" href="{{ asset('images/identity/hero-'.$heroAtmosphere.'.svg') }}" fetchpriority="high">
    @endif
    @vite(['resources/css/site.css', 'resources/css/approved-v3.css', 'resources/js/app.js'], 'app')
    @livewireStyles
    <noscript><style>
        body:not([data-header-revealed]):not([data-menu="open"]) .site-header--v3:not(:has(:focus-visible)){transform:none;opacity:1}
        body:not([data-header-revealed]):not([data-menu="open"]) .site-header--v3:not(:has(:focus-visible)) :is(a,button){pointer-events:auto}
        @media (max-width:900px){
            .site-header--v3 .burger{display:none}
            .mobile-fallback{display:block}
            body[data-hero-header="standard"]{--page-header-clearance:0px}
            body[data-hero-header="overlay"] .v3-page--home .hero--connected{--home-hero-header:0px}
            body[data-hero-header="overlay"] .v3-page--home .hero--connected .hero__inner{padding-top:8px}
        }
    </style></noscript>
</head>
<body data-menu="closed" data-hero-header="{{ request()->routeIs('home') ? 'overlay' : 'standard' }}">
    <a class="skip" href="#main">Skip to content</a>

    <x-site-header />

    <main id="main" tabindex="-1">
        {{ $slot }}
    </main>

    <x-site-footer />

    @livewireScripts
    @signalsTracker
</body>
</html>
