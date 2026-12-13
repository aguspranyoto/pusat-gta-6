<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111110">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <x-seo-meta
        :title="$title ?? 'Masuk Akun'"
        :description="$description ?? 'Masuk atau daftar akun komunitas PusatGTA6.id.'"
        robots="noindex, nofollow"
    />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[var(--ground)] text-[var(--ink)] antialiased">
    <div class="koval-raster" aria-hidden="true"></div>

    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">
            <div class="mb-6 flex items-center justify-between border-b border-[var(--hairline)] pb-4">
                <a href="{{ route('home') }}" class="koval-mono inline-flex items-center gap-1.5 border border-[var(--ink)] bg-[var(--ink)] px-2.5 py-1 text-xs font-medium text-[var(--ground)]">
                    <span class="opacity-65">www</span>
                    <span>/</span>
                    <span>pusatgta6.id</span>
                </a>
                <span class="koval-label">AUTH // ACCESS</span>
            </div>

            <div class="koval-sheet p-6 sm:p-8">
                {{ $slot }}
            </div>

            <p class="mt-6 text-center koval-mono text-xs text-[var(--quiet)]">
                <a href="{{ route('home') }}" class="koval-link text-[var(--ink)]">&larr; kembali ke /beranda</a>
            </p>
        </div>
    </div>

    <x-flash-toast />
</body>
</html>
