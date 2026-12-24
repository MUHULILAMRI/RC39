@php
    $brand = \App\Support\SiteContent::get('brand', config('rc39.brand'));
    $contact = \App\Support\SiteContent::get('contact', config('rc39.contact'));
    $appearance = \App\Support\SiteContent::appearance();
    $pageTitle = trim($__env->yieldContent('title', ($brand['name'] ?? 'Rental Car 39') . ' | ' . ($brand['tagline'] ?? '')));
    $pageDescription = trim($__env->yieldContent('description', $brand['description'] ?? ''));
    $ogImage = trim($__env->yieldContent('og_image', asset($brand['hero_image'] ?? 'images/hero/rc39-hero.jpg')));
    $isHome = request()->routeIs('home');

    $localBusinessSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        'name' => $contact['company_name'],
        'description' => $brand['description'],
        'url' => url('/'),
        'telephone' => $contact['phone'],
        'email' => $contact['email'],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $contact['address'],
            'addressCountry' => 'ID',
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-rc39.jpeg') }}">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $brand['name'] }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">

    <link rel="icon" href="{{ asset('favicon.ico') }}">

    @hasSection('preload_hero')
        <link rel="preload" as="image" href="{{ asset($brand['hero_image']) }}">
    @endif

    <!-- Dynamic Google Fonts from CMS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="{{ \App\Support\SiteContent::googleFontsUrl() }}" rel="stylesheet">

    <!-- Anti-FOUC Theme Initialization -->
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('rc39-theme');
                var defaultMode = @json($appearance['default_theme'] ?? 'system');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                var useDark = saved ? saved === 'dark' : (defaultMode === 'dark' || (defaultMode === 'system' && prefersDark));
                if (useDark) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            } catch (e) {}
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Dynamic CMS Theme Colors & Fonts -->
    <style>
        :root {
            --rc-primary: {{ $appearance['primary_color'] }};
            --rc-primary-hover: {{ $appearance['primary_hover_color'] }};
            --rc-accent: {{ $appearance['accent_color'] }};
            --font-display: '{{ $appearance['display_font'] }}', ui-sans-serif, system-ui, sans-serif;
            --font-sans: '{{ $appearance['body_font'] }}', ui-sans-serif, system-ui, sans-serif;
        }
        body { font-family: var(--font-sans); }
        h1, h2, h3, h4, h5, h6, .font-display { font-family: var(--font-display); }
        html:not(.dark) .bg-\[\#0B2A5B\] { background-color: var(--rc-primary); }
        html:not(.dark) .hover\:bg-\[\#153D78\]:hover { background-color: var(--rc-primary-hover); }
        html:not(.dark) .text-\[\#0B2A5B\] { color: var(--rc-primary); }
        html.dark .dark\:text-\[\#A9C5EB\] { color: var(--rc-accent); }
    </style>

    <script type="application/ld+json">{!! json_encode($localBusinessSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('structured-data')
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-[#0B2A5B] selection:text-white dark:selection:bg-[#416BA8]">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-lg focus:bg-[#0B2A5B] focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
        Lewati ke konten utama
    </a>

    <x-navbar :is-home="$isHome" />

    <main id="main-content" class="page-transition flex-1 {{ $isHome ? '' : 'pt-24' }}">
        @yield('content')
    </main>

    <x-footer />

    <x-whatsapp-button />

    @stack('scripts')
</body>
</html>
