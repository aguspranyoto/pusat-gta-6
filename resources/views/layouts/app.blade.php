<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111110">
    @auth
        <meta name="csrf-token" content="{{ csrf_token() }}">
    @endauth

    <x-seo-meta
        :title="$title ?? null"
        :description="$description ?? null"
        :og-image="$ogImage ?? null"
        :og-type="$ogType ?? 'website'"
        :canonical="$canonical ?? null"
        :robots="$robots ?? 'index, follow'"
    />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')

    <x-json-ld :schema="$jsonLd ?? null" />
</head>
<body class="{{ ($viewportLock ?? false) ? 'flex h-dvh flex-col overflow-hidden bg-[#15b3cd] text-[var(--ink)] antialiased' : 'min-h-screen bg-[var(--ground)] text-[var(--ink)] antialiased' }}">
    @unless ($viewportLock ?? false)
        <div class="koval-raster" aria-hidden="true"></div>
    @endunless

    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:border focus:border-[var(--ink)] focus:bg-[var(--ink)] focus:px-4 focus:py-2 focus:font-mono focus:text-xs focus:text-[var(--ground)]">
        Lewati ke konten utama
    </a>

    <x-navbar />

    <main id="main-content" class="{{ ($viewportLock ?? false) ? 'min-h-0 flex-1 overflow-hidden' : (($fullBleed ?? false) ? '' : 'site-container py-10 md:py-14') }}">
        {{ $slot }}
    </main>

    @unless ($hideFooter ?? false)
        <x-footer />
    @endunless
    <x-flash-toast />
    @stack('scripts')
</body>
</html>
