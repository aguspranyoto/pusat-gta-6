<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <x-seo-meta
        :title="$title ?? 'Masuk Akun'"
        :description="$description ?? 'Masuk atau daftar akun komunitas PusatGTA6.id untuk berdiskusi di forum, mengajukan mod, dan mengunggah fan art.'"
        robots="noindex, nofollow"
    />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[var(--color-canvas)] text-[var(--color-ink)] antialiased">
    <div class="relative flex min-h-screen flex-col items-center justify-center px-4 py-12">
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -top-40 left-1/2 h-96 w-96 -translate-x-1/2 rounded-full bg-[var(--color-brand)]/18 blur-3xl"></div>
            <div class="absolute bottom-0 right-1/4 h-72 w-72 rounded-full bg-[var(--color-vice)]/12 blur-3xl"></div>
        </div>

        <div class="relative z-10 w-full max-w-md">
            <div class="mb-6 text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-[var(--color-vice)] to-[var(--color-brand)] font-[family-name:var(--font-display)] text-base font-bold text-white shadow-lg shadow-rose-500/20">VI</span>
                    <span class="font-[family-name:var(--font-display)] text-2xl font-bold text-[var(--color-ink)]">
                        Pusat<span class="text-[var(--color-vice-light)]">GTA6</span><span class="text-sm text-[var(--color-cyan)]">.id</span>
                    </span>
                </a>
                <p class="mt-2 text-sm text-[var(--color-ink-muted)]">Komunitas GTA 6 Berbahasa Indonesia</p>
            </div>

            <div class="rounded-2xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)]/95 p-6 shadow-2xl sm:p-8">
                {{ $slot }}
            </div>

            <p class="mt-6 text-center text-xs text-[var(--color-ink-muted)]">
                <a href="{{ route('home') }}" class="hover:text-[var(--color-cyan)]">&larr; Kembali ke Beranda PusatGTA6.id</a>
            </p>
        </div>
    </div>

    <x-flash-toast />
</body>
</html>
