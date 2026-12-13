@php
    $navItems = [
        ['label' => 'Berita', 'href' => route('articles.index', 'berita'), 'active' => request()->is('berita*')],
        ['label' => 'Lore', 'href' => route('articles.index', 'lore'), 'active' => request()->is('lore*')],
        ['label' => 'Panduan', 'href' => route('articles.index', 'guides'), 'active' => request()->is('guides*')],
        ['label' => 'Cheat', 'href' => route('articles.index', 'cheats'), 'active' => request()->is('cheats*')],
        ['label' => 'Forum', 'href' => route('forum.index'), 'active' => request()->is('forum*')],
        ['label' => 'Mod', 'href' => route('mods.index'), 'active' => request()->is('mods*')],
        ['label' => 'Galeri', 'href' => route('gallery.index'), 'active' => request()->is('galeri*')],
        ['label' => 'Peta Leonida', 'href' => route('map.index'), 'active' => request()->is('peta*')],
    ];
@endphp

<header x-data="{ mobileOpen: false, userOpen: false }" class="sticky top-0 z-40 border-b border-[var(--color-border-subtle)] bg-[var(--color-canvas)]/92 backdrop-blur-md">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        {{-- Brand --}}
        <div class="flex items-center gap-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 focus-visible:outline-cyan-400">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-[var(--color-vice)] to-[var(--color-brand)] font-[family-name:var(--font-display)] text-sm font-bold text-white shadow-lg shadow-rose-500/20">
                    VI
                </span>
                <span class="font-[family-name:var(--font-display)] text-lg font-bold tracking-tight text-[var(--color-ink)]">
                    Pusat<span class="text-[var(--color-vice-light)]">GTA6</span><span class="text-xs font-medium text-[var(--color-cyan)]">.id</span>
                </span>
            </a>

            {{-- Desktop Navigation --}}
            <nav aria-label="Navigasi Utama" class="hidden items-center gap-1 lg:flex">
                @foreach ($navItems as $item)
                    <a
                        href="{{ $item['href'] }}"
                        class="rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ $item['active'] ? 'bg-[var(--color-surface-elevated)] text-[var(--color-cyan)]' : 'text-[var(--color-ink-secondary)] hover:bg-[var(--color-surface)] hover:text-[var(--color-ink)]' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>

        {{-- Right Actions --}}
        <div class="flex items-center gap-2 sm:gap-3">
            <a
                href="{{ route('search.index') }}"
                aria-label="Cari di PusatGTA6.id"
                class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-surface)] text-[var(--color-ink-secondary)] transition hover:border-[var(--color-cyan)]/60 hover:text-[var(--color-cyan)]"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18a7.5 7.5 0 006.15-3.35z" />
                </svg>
            </a>

            @auth
                <div class="relative">
                    <button
                        type="button"
                        @click="userOpen = !userOpen"
                        @keydown.escape.window="userOpen = false"
                        :aria-expanded="userOpen"
                        class="inline-flex min-h-11 items-center gap-2.5 rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-surface)] px-3 py-1.5 text-sm font-medium text-[var(--color-ink)] transition hover:border-[var(--color-border-strong)]"
                    >
                        @if (auth()->user()->avatarUrl())
                            <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}" class="h-7 w-7 rounded-full object-cover" width="28" height="28">
                        @else
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[var(--color-brand)]/30 font-[family-name:var(--font-hud)] text-xs font-bold text-[var(--color-brand-light)]">
                                {{ auth()->user()->initials() }}
                            </span>
                        @endif
                        <span class="hidden max-w-[120px] truncate sm:inline">{{ auth()->user()->name }}</span>
                        <svg class="h-4 w-4 text-[var(--color-ink-muted)]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div
                        x-show="userOpen"
                        x-cloak
                        @click.outside="userOpen = false"
                        x-transition.opacity.duration.150ms
                        class="absolute right-0 mt-2 w-64 rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-2 shadow-2xl"
                    >
                        <div class="border-b border-[var(--color-border-subtle)] px-3 py-2.5">
                            <p class="truncate text-sm font-semibold text-[var(--color-ink)]">{{ auth()->user()->name }}</p>
                            <p class="truncate text-xs text-[var(--color-ink-muted)]">{{ '@' . auth()->user()->username }}</p>
                            <div class="mt-2">
                                <x-badge-rank :points="auth()->user()->reputation_points" :show-points="true" />
                            </div>
                        </div>

                        <div class="mt-1 space-y-0.5">
                            <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-2 text-sm text-[var(--color-ink-secondary)] hover:bg-[var(--color-surface-elevated)] hover:text-[var(--color-ink)]">Dashboard Saya</a>
                            <a href="{{ route('profile.show', auth()->user()->username) }}" class="block rounded-lg px-3 py-2 text-sm text-[var(--color-ink-secondary)] hover:bg-[var(--color-surface-elevated)] hover:text-[var(--color-ink)]">Profil Publik</a>
                            <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm text-[var(--color-ink-secondary)] hover:bg-[var(--color-surface-elevated)] hover:text-[var(--color-ink)]">Edit Profil</a>
                            @if (auth()->user()->isStaff())
                                <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 text-sm font-semibold text-[var(--color-cyan)] hover:bg-[var(--color-surface-elevated)]">Panel Admin &amp; Moderasi</a>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-[var(--color-border-subtle)] pt-1">
                            @csrf
                            <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-rose-400 hover:bg-rose-950/50">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a
                    href="{{ route('login') }}"
                    class="inline-flex min-h-11 items-center justify-center rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-surface)] px-3.5 text-sm font-medium text-[var(--color-ink)] transition hover:border-[var(--color-cyan)]/60"
                >
                    Masuk
                </a>
                <a
                    href="{{ route('auth.google.redirect') }}"
                    class="hidden min-h-11 items-center gap-2 rounded-lg bg-[var(--color-vice)] px-4 text-sm font-semibold text-white transition hover:bg-[var(--color-vice-light)] sm:inline-flex"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M21.35 11.1h-9.18v2.98h5.27c-.23 1.38-1.56 4.04-5.27 4.04-3.17 0-5.76-2.63-5.76-5.87s2.59-5.87 5.76-5.87c1.81 0 3.02.77 3.71 1.43l2.53-2.44C16.79 3.85 14.68 3 12.17 3 7.1 3 3 7.12 3 12.25s4.1 9.25 9.17 9.25c5.29 0 8.8-3.72 8.8-8.96 0-.6-.06-1.06-.15-1.44z"/>
                    </svg>
                    <span>Gabung Google</span>
                </a>
            @endauth

            {{-- Mobile Menu Toggle --}}
            <button
                type="button"
                @click="mobileOpen = !mobileOpen"
                :aria-expanded="mobileOpen"
                aria-label="Buka menu navigasi"
                class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-surface)] text-[var(--color-ink)] lg:hidden"
            >
                <svg x-show="!mobileOpen" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
                <svg x-show="mobileOpen" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Drawer --}}
    <div x-show="mobileOpen" x-cloak x-transition.opacity.duration.150ms class="border-t border-[var(--color-border-subtle)] bg-[var(--color-surface)] lg:hidden">
        <nav aria-label="Navigasi Mobile" class="mx-auto max-w-7xl space-y-1 px-4 py-4">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    class="flex min-h-11 items-center rounded-lg px-3.5 text-sm font-medium {{ $item['active'] ? 'bg-[var(--color-surface-elevated)] text-[var(--color-cyan)]' : 'text-[var(--color-ink-secondary)] hover:bg-[var(--color-surface-elevated)]' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach

            @guest
                <div class="pt-3">
                    <a
                        href="{{ route('auth.google.redirect') }}"
                        class="flex min-h-11 w-full items-center justify-center gap-2 rounded-lg bg-[var(--color-vice)] px-4 text-sm font-semibold text-white"
                    >
                        Masuk dengan Google
                    </a>
                </div>
            @endguest
        </nav>
    </div>
</header>
