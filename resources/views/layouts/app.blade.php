<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600;700&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')

    <x-json-ld :schema="$jsonLd ?? null" />
</head>
<body class="min-h-screen bg-[var(--color-canvas)] text-[var(--color-ink)] antialiased selection:bg-[var(--color-vice)]/30 selection:text-white">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-[var(--color-cyan)] focus:px-4 focus:py-2 focus:text-sm focus:font-bold focus:text-slate-950">
        Lewati ke konten utama
    </a>

    <x-navbar />

    <main id="main-content" class="{{ ($fullBleed ?? false) ? '' : 'mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8' }}">
        {{ $slot }}
    </main>

    <x-footer />
    <x-flash-toast />
    @stack('scripts')
</body>
</html>
