<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#134E2A">
    <title>@yield('title', config('portfolio.seo.title'))</title>
    <meta name="description" content="@yield('description', config('portfolio.seo.description'))">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', config('portfolio.seo.title'))">
    <meta property="og:description" content="@yield('description', config('portfolio.seo.description'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="Satria Darzkine">
    @php($ogImage = $og_image ?? (file_exists(public_path('assets/og-cover.png')) ? asset('assets/og-cover.png').'?v='.filemtime(public_path('assets/og-cover.png')) : null))
    @if ($ogImage)
        <meta property="og:image" content="{{ $ogImage }}">
        <meta property="og:image:type" content="image/png">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="Satria Darzkine, Full-Stack Web & Mobile Developer di Medan">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:image" content="{{ $ogImage }}">
    @endif

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    @php($fontFile = 'assets/fonts/plus-jakarta-sans-latin.woff2')
    @if (file_exists(public_path($fontFile)))
        <link rel="preload" href="{{ asset($fontFile) }}" as="font" type="font/woff2" crossorigin>
        <style>
            @font-face {
                font-family: "Plus Jakarta Sans";
                src: url("{{ asset($fontFile) }}") format("woff2");
                font-weight: 200 800;
                font-style: normal;
                font-display: swap;
            }
        </style>
    @endif

    <script>
        document.documentElement.classList.add('js');
        setTimeout(function () {
            if (!window.__portfolioReady) document.documentElement.classList.remove('js');
        }, 2500);
    </script>
    @vite(['resources/css/app.css', 'resources/js/portfolio.js'])
</head>
<body class="bg-paper font-sans text-charcoal antialiased">
    <a href="#konten" class="btn-lime sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60]">Lewati ke konten</a>

    @include('layouts.navbar')

    <main id="konten" tabindex="-1" class="focus:outline-none">
        @yield('content')
    </main>

    @include('layouts.footer')
</body>
</html>
