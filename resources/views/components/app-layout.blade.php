@props([
    'metaTitle' => null,
    'metaDescription' => null,
    'metaImage' => null,
    'ogType' => 'website',
    'schemaOrg' => null,
])
@php
    $documentTitle = \App\Support\PageTitle::for($metaTitle);
    $documentDescription = $metaDescription ?: \App\Models\Setting::get('site_description', '');
    $analyticsId = \App\Support\Analytics::measurementId();
@endphp
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $documentTitle }}</title>
    <meta name="description" content="{{ $documentDescription }}">
    <meta property="og:title" content="{{ $documentTitle }}">
    <meta property="og:description" content="{{ $documentDescription }}">
    @if($metaImage)<meta property="og:image" content="{{ $metaImage }}">@endif
    <meta property="og:type" content="{{ $ogType }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Inter:wght@300;400;500;600&display=swap">
    <script>
        (function() {
            const theme = localStorage.getItem('theme') || 'dark';
            if (theme === 'light') document.documentElement.classList.add('light');
        })();
    </script>
    @if($analyticsId)
    <meta name="ga-measurement-id" content="{{ $analyticsId }}">
    @if(\App\Support\Analytics::hasConsent(request()))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $analyticsId }}"></script>
    @endif
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')

    @if($schemaOrg)
    <script type="application/ld+json">@json($schemaOrg)</script>
    @endif
</head>
<body class="bg-[var(--color-bg)] text-[var(--color-text)] antialiased">
    @include('partials.nav')
    <main id="main-content">
        {{ $slot }}
    </main>
    @include('partials.footer')
    @includeWhen($analyticsId, 'partials.cookie-banner')
    @stack('scripts')
</body>
</html>
