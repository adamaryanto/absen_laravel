<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', landing('site_title'))</title>
    <meta name="description" content="{{ landing('site_description') }}">
    <meta name="theme-color" content="{{ landing('color_primary') }}">
    <link rel="canonical" href="{{ url('/') }}">
    <link rel="icon" href="{{ landing_media(landing('favicon_path')) }}">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ landing('brand_name') }}">
    <meta property="og:title" content="@yield('title', landing('site_title'))">
    <meta property="og:description" content="{{ landing('site_description') }}">
    <meta property="og:image" content="{{ landing_media(landing('logo_path')) }}">
    <meta name="twitter:card" content="summary">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">

    <style>
        :root {
            --c-primary: {{ landing('color_primary', '#4353C7') }};
            --c-primary-dark: {{ landing('color_primary_dark', '#2F3C9E') }};
            --c-accent: {{ landing('color_accent', '#0A7F69') }};
            --c-ink: {{ landing('color_ink', '#17203A') }};
            --c-paper: {{ landing('color_paper', '#F4F6FB') }};
            --c-line: {{ landing('color_line', '#E2E6F0') }};
            --c-muted: {{ landing('color_muted', '#5B6478') }};
        }
    </style>
</head>
<body>
    <a class="skip-link" href="#konten">Lewati ke konten</a>

    @include('site.partials.header')

    <main id="konten">
        @yield('content')
    </main>

    @include('site.partials.footer')

    <script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}" defer></script>
</body>
</html>
