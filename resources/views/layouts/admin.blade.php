<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title ?? 'Panel Admin' }} — Admin PusatGTA6.id</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600;700&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-[var(--color-canvas)] text-[var(--color-ink)] antialiased">
    @php
        $adminLinks = [
            ['label' => 'Ringkasan', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard')],
            ['label' => 'Artikel & Lore', 'route' => 'admin.articles.index', 'active' => request()->routeIs('admin.articles.*')],
            ['label' => 'Moderasi Mod', 'route' => 'admin.mods.index', 'active' => request()->routeIs('admin.mods.*')],
            ['label' => 'Moderasi Fan Art', 'route' => 'admin.fan-arts.index', 'active' => request()->routeIs('admin.fan-arts.*')],
            ['label' => 'Forum & Laporan', 'route' => 'admin.forum.index', 'active' => request()->routeIs('admin.forum.*')],
            ['label' => 'Peta Leonida', 'route' => 'admin.map-markers.index', 'active' => request()->routeIs('admin.map-markers.*')],
            ['label' => 'Pengguna', 'route' => 'admin.users.index', 'active' => request()->routeIs('admin.users.*')],
        ];
    @endphp

    <div x-data="{ sidebarOpen: false }" class="flex min-h-screen">
        {{-- Sidebar Desktop --}}
        <aside class="hidden w-64 shrink-0 flex-col border-r border-[var(--color-border-subtle)] bg-[#0c0e1c] lg:flex">
            <div class="flex h-16 items-center justify-between border-b border-[var(--color-border-subtle)] px-5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 font-[family-name:var(--font-display)] text-base font-bold">
                    <span class="flex h-7 w-7 items-center justify-center rounded-md bg-[var(--color-vice)] text-xs text-white">VI</span>
                    <span>Admin PusatGTA6</span>
                </a>
            </div>
            <nav aria-label="Menu Admin" class="flex-1 space-y-1 p-3">
                @foreach ($adminLinks as $link)
                    <a
                        href="{{ route($link['route']) }}"
                        class="flex min-h-11 items-center rounded-lg px-3.5 text-sm font-medium transition {{ $link['active'] ? 'bg-[var(--color-surface-elevated)] text-[var(--color-cyan)]' : 'text-[var(--color-ink-secondary)] hover:bg-[var(--color-surface)] hover:text-white' }}"
                    >
                        {{ $link['label'] }}
                    </a>
                @endforeach
                @if (auth()->user()?->isAdmin())
                    <a
                        href="{{ route('admin.sponsored-slots.index') }}"
                        class="flex min-h-11 items-center rounded-lg px-3.5 text-sm font-medium transition {{ request()->routeIs('admin.sponsored-slots.*') ? 'bg-[var(--color-surface-elevated)] text-[var(--color-cyan)]' : 'text-[var(--color-ink-secondary)] hover:bg-[var(--color-surface)] hover:text-white' }}"
                    >
                        Sponsor &amp; Afiliasi
                    </a>
                @endif
            </nav>
            <div class="border-t border-[var(--color-border-subtle)] p-4 text-xs text-[var(--color-ink-muted)]">
                <p class="font-semibold text-[var(--color-ink)]">{{ auth()->user()?->name }}</p>
                <p class="mt-0.5 uppercase text-[var(--color-cyan)]">{{ auth()->user()?->role?->label() }}</p>
                <a href="{{ route('home') }}" class="mt-3 inline-block text-[var(--color-ink-secondary)] hover:text-[var(--color-cyan)]">&larr; Lihat Portal Publik</a>
            </div>
        </aside>

        {{-- Main Column --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex h-16 items-center justify-between border-b border-[var(--color-border-subtle)] bg-[var(--color-surface)]/80 px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="sidebarOpen = !sidebarOpen"
                        aria-label="Toggle sidebar admin"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[var(--color-border-subtle)] lg:hidden"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                    <h1 class="text-lg font-bold text-[var(--color-ink)]">{{ $title ?? 'Panel Admin' }}</h1>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" class="hidden rounded-lg border border-[var(--color-border-subtle)] px-3 py-1.5 text-xs font-medium text-[var(--color-ink-secondary)] hover:text-white sm:inline-block">
                        Buka Situs
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg bg-rose-950/70 px-3 py-1.5 text-xs font-semibold text-rose-300 hover:bg-rose-900/70">
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            {{-- Mobile Nav Drawer --}}
            <div x-show="sidebarOpen" x-cloak class="border-b border-[var(--color-border-subtle)] bg-[#0c0e1c] p-3 lg:hidden">
                <nav class="grid grid-cols-2 gap-1.5">
                    @foreach ($adminLinks as $link)
                        <a href="{{ route($link['route']) }}" class="rounded-lg px-3 py-2 text-sm {{ $link['active'] ? 'bg-[var(--color-surface-elevated)] text-[var(--color-cyan)]' : 'text-[var(--color-ink-secondary)]' }}">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                    @if (auth()->user()?->isAdmin())
                        <a href="{{ route('admin.sponsored-slots.index') }}" class="rounded-lg px-3 py-2 text-sm {{ request()->routeIs('admin.sponsored-slots.*') ? 'bg-[var(--color-surface-elevated)] text-[var(--color-cyan)]' : 'text-[var(--color-ink-secondary)]' }}">
                            Sponsor &amp; Afiliasi
                        </a>
                    @endif
                </nav>
            </div>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                {{ $slot }}
            </main>
        </div>
    </div>

    <x-flash-toast />
    @stack('scripts')
</body>
</html>
