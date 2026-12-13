<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111110">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title ?? 'Panel Admin' }} — Admin PusatGTA6.id</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-[var(--ground)] text-[var(--ink)] antialiased">
    <div class="koval-raster" aria-hidden="true"></div>

    @php
        $adminLinks = [
            ['label' => '/ringkasan', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard')],
            ['label' => '/artikel', 'route' => 'admin.articles.index', 'active' => request()->routeIs('admin.articles.*')],
            ['label' => '/mod-queue', 'route' => 'admin.mods.index', 'active' => request()->routeIs('admin.mods.*')],
            ['label' => '/galeri-queue', 'route' => 'admin.fan-arts.index', 'active' => request()->routeIs('admin.fan-arts.*')],
            ['label' => '/forum-mod', 'route' => 'admin.forum.index', 'active' => request()->routeIs('admin.forum.*')],
            ['label' => '/peta-pins', 'route' => 'admin.map-markers.index', 'active' => request()->routeIs('admin.map-markers.*')],
            ['label' => '/pengguna', 'route' => 'admin.users.index', 'active' => request()->routeIs('admin.users.*')],
        ];
    @endphp

    <div x-data="{ sidebarOpen: false }" class="flex min-h-screen">
        {{-- Sidebar Desktop --}}
        <aside class="hidden w-64 shrink-0 flex-col border-r border-[var(--border)] bg-[var(--ground)] lg:flex">
            <div class="flex h-16 items-center border-b border-[var(--hairline)] px-5">
                <a href="{{ route('admin.dashboard') }}" class="koval-mono inline-flex items-center gap-1.5 border border-[var(--ink)] bg-[var(--ink)] px-2.5 py-1 text-xs font-medium text-[var(--ground)]">
                    <span class="opacity-65">adm</span>
                    <span>/</span>
                    <span>pusatgta6.id</span>
                </a>
            </div>
            <nav aria-label="Menu Admin" class="flex-1 space-y-1 p-3">
                @foreach ($adminLinks as $link)
                    <a
                        href="{{ route($link['route']) }}"
                        class="koval-mono flex min-h-10 items-center justify-between border px-3 text-xs transition {{ $link['active'] ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-transparent text-[var(--quiet)] hover:border-[var(--border)] hover:text-[var(--ink)]' }}"
                    >
                        <span>{{ $link['label'] }}</span>
                        <span aria-hidden="true">&#8599;</span>
                    </a>
                @endforeach
                @if (auth()->user()?->isAdmin())
                    <a
                        href="{{ route('admin.sponsored-slots.index') }}"
                        class="koval-mono flex min-h-10 items-center justify-between border px-3 text-xs transition {{ request()->routeIs('admin.sponsored-slots.*') ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-transparent text-[var(--quiet)] hover:border-[var(--border)] hover:text-[var(--ink)]' }}"
                    >
                        <span>/sponsor</span>
                        <span aria-hidden="true">&#8599;</span>
                    </a>
                @endif
            </nav>
            <div class="border-t border-[var(--hairline)] p-4 koval-mono text-xs text-[var(--quiet)]">
                <p class="font-semibold text-[var(--ink)]">{{ auth()->user()?->name }}</p>
                <p class="mt-0.5 uppercase">{{ auth()->user()?->role?->label() }}</p>
                <a href="{{ route('home') }}" class="mt-3 inline-block koval-link text-[var(--ink)]">lihat situs &#8599;</a>
            </div>
        </aside>

        {{-- Main Column --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex h-16 items-center justify-between border-b border-[var(--hairline)] bg-[var(--ground)]/92 px-4 backdrop-blur-sm sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="sidebarOpen = !sidebarOpen"
                        aria-label="Toggle sidebar admin"
                        class="inline-flex h-10 w-10 items-center justify-center border border-[var(--border)] lg:hidden"
                    >
                        <span class="koval-mono text-xs">[=]</span>
                    </button>
                    <h1 class="text-base font-semibold text-[var(--ink)] sm:text-lg">{{ $title ?? 'Panel Admin' }}</h1>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" class="hidden koval-mono text-xs text-[var(--quiet)] hover:text-[var(--ink)] sm:inline-block">
                        /portal &#8599;
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="koval-mono border border-[var(--border)] bg-[var(--ground)] px-3 py-1.5 text-xs font-medium text-[var(--ink)] hover:bg-[var(--ink)] hover:text-[var(--ground)]">
                            keluar
                        </button>
                    </form>
                </div>
            </header>

            <div x-show="sidebarOpen" x-cloak class="border-b border-[var(--border)] bg-[var(--light)] p-3 lg:hidden">
                <nav class="grid grid-cols-2 gap-1.5">
                    @foreach ($adminLinks as $link)
                        <a href="{{ route($link['route']) }}" class="koval-mono border px-3 py-2 text-xs {{ $link['active'] ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--hairline)] bg-[var(--ground)] text-[var(--ink)]' }}">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                    @if (auth()->user()?->isAdmin())
                        <a href="{{ route('admin.sponsored-slots.index') }}" class="koval-mono border px-3 py-2 text-xs {{ request()->routeIs('admin.sponsored-slots.*') ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--hairline)] bg-[var(--ground)] text-[var(--ink)]' }}">
                            /sponsor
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
