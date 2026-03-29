<!DOCTYPE html>
<html lang="it" x-data>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    {{-- SEO Meta Tags --}}
    <title>{{ $seo['title'] ?? 'Riparazione iPhone Torino | iPhone Torino' }}</title>
    <meta name="description" content="{{ $seo['description'] ?? 'Centro riparazione iPhone a Torino. Schermo, batteria, fotocamera. Garanzia 12 mesi.' }}">
    <link rel="canonical" href="{{ $seo['canonical'] ?? url()->current() }}">

    {{-- Hreflang --}}
    <link rel="alternate" hreflang="it-IT" href="{{ url()->current() }}">
    <link rel="alternate" hreflang="x-default" href="{{ url('/') }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $seo['title'] ?? 'iPhone Torino' }}">
    <meta property="og:description" content="{{ $seo['description'] ?? 'Centro riparazione iPhone a Torino.' }}">
    <meta property="og:url" content="{{ $seo['canonical'] ?? url()->current() }}">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
    <meta property="og:site_name" content="iPhone Torino">
    <meta property="og:locale" content="it_IT">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo['title'] ?? 'iPhone Torino' }}">
    <meta name="twitter:description" content="{{ $seo['description'] ?? 'Centro riparazione iPhone a Torino.' }}">
    <meta name="twitter:image" content="{{ asset('images/og-image.jpg') }}">

    {{-- Robots --}}
    <meta name="robots" content="{{ $seo['robots'] ?? 'index, follow' }}">

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Schema.org JSON-LD --}}
    @if(isset($seo['schema']))
    <script type="application/ld+json">
        {!! json_encode($seo['schema'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
    @endif

    {{-- Additional head content --}}
    @stack('head')

    {{-- GTM Head --}}
    {{-- <script>/* GTM script here */</script> --}}
</head>
<body class="bg-white font-sans">

    {{-- GTM Body --}}
    {{-- <noscript>GTM noscript here</noscript> --}}

    {{-- Header --}}
    @include('components.header')

    {{-- Breadcrumb --}}
    @if(isset($breadcrumbs) && count($breadcrumbs) > 1)
        @include('components.breadcrumb')
    @endif

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('components.footer')

    {{-- Mobile Sticky CTA --}}
    @include('components.mobile-cta')

    {{-- Exit Intent Popup --}}
    @include('components.exit-popup')

    @stack('scripts')
</body>
</html>
