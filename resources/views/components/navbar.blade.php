@php
    $navItems = [
        ['label' => '/berita', 'href' => route('articles.index', 'berita'), 'active' => request()->is('berita*')],
        ['label' => '/lore', 'href' => route('articles.index', 'lore'), 'active' => request()->is('lore*')],
        ['label' => '/guides', 'href' => route('articles.index', 'guides'), 'active' => request()->is('guides*')],
        ['label' => '/cheats', 'href' => route('articles.index', 'cheats'), 'active' => request()->is('cheats*')],
        ['label' => '/forum', 'href' => route('forum.index'), 'active' => request()->is('forum*')],
        ['label' => '/mods', 'href' => route('mods.index'), 'active' => request()->is('mods*')],
        ['label' => '/galeri', 'href' => route('gallery.index'), 'active' => request()->is('galeri*')],
        ['label' => '/peta', 'href' => route('map.index'), 'active' => request()->is('peta*')],
    ];
@endphp

<header x-data="{ mobileOpen: false, userOpen: false }" class="sticky top-0 z-40 border-b border-[var(--hairline)] bg-[var(--ground)]/95 backdrop-blur-sm">
    <div class="site-container flex h-16 items-center justify-between gap-4">
        {{-- Left: [ www / pusatgta6.id ] + slash links --}}
        <div class="flex min-w-0 items-center gap-2 sm:gap-3">
            <a
                href="{{ route('home') }}"
                class="koval-mono inline-flex shrink-0 items-center gap-1.5 border border-[var(--ink)] bg-[var(--ink)] px-2.5 py-1 text-xs font-medium text-[var(--ground)] transition-colors hover:bg-[var(--body)]"
            >
                <span class="opacity-65">www</span>
                <span>/</span>
                <span>pusatgta6.id</span>
            </a>

            <nav aria-label="Navigasi Utama" class="hidden items-center gap-0.5 lg:flex">
                @foreach ($navItems as $item)
                    <a
                        href="{{ $item['href'] }}"
                        class="koval-mono border px-2 py-1 text-xs transition-colors {{ $item['active'] ? 'border-[var(--ink)] bg-[var(--light)] text-[var(--ink)] font-medium' : 'border-transparent text-[var(--quiet)] hover:border-[var(--border)] hover:text-[var(--ink)]' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>

        {{-- Right: utility links + monogram box --}}
        <div class="flex shrink-0 items-center gap-2.5 sm:gap-3">
            <a
                href="{{ route('search.index') }}"
                class="koval-mono hidden text-xs text-[var(--quiet)] transition-colors hover:text-[var(--ink)] sm:inline-block"
            >
                /cari
            </a>

            @auth
                <div class="relative">
                    <button
                        type="button"
                        @click="userOpen = !userOpen"
                        @keydown.escape.window="userOpen = false"
                        :aria-expanded="userOpen"
                        class="flex items-center gap-2"
                    >
                        <span class="koval-mono hidden text-xs text-[var(--quiet)] hover:text-[var(--ink)] md:inline">{{ '@' . auth()->user()->username }}</span>
                        <span class="koval-mono flex h-9 w-9 items-center justify-center border border-[var(--ink)] bg-[var(--ground)] text-xs font-semibold text-[var(--ink)] transition-colors hover:bg-[var(--ink)] hover:text-[var(--ground)]">
                            {{ auth()->user()->initials() }}
                        </span>
                    </button>

                    <div
                        x-show="userOpen"
                        x-cloak
                        @click.outside="userOpen = false"
                        class="koval-sheet absolute! right-0 top-full z-50 mt-2 w-64 p-3 shadow-[4px_4px_0_#111110]"
                    >
                        <div class="border-b border-[var(--hairline)] pb-3">
                            <p class="truncate text-sm font-semibold text-[var(--ink)]">{{ auth()->user()->name }}</p>
                            <p class="koval-mono truncate text-xs text-[var(--quiet)]">{{ '@' . auth()->user()->username }}</p>
                            <div class="mt-2">
                                <x-badge-rank :points="auth()->user()->reputation_points" :show-points="true" />
                            </div>
                        </div>

                        <div class="mt-2 space-y-1">
                            <a href="{{ route('dashboard') }}" class="koval-mono flex items-center justify-between px-2 py-1.5 text-xs text-[var(--body)] hover:bg-[var(--light)] hover:text-[var(--ink)]">
                                <span>/dashboard</span><span aria-hidden="true">&#8599;</span>
                            </a>
                            <a href="{{ route('profile.show', auth()->user()->username) }}" class="koval-mono flex items-center justify-between px-2 py-1.5 text-xs text-[var(--body)] hover:bg-[var(--light)] hover:text-[var(--ink)]">
                                <span>/profil-publik</span><span aria-hidden="true">&#8599;</span>
                            </a>
                            <a href="{{ route('profile.edit') }}" class="koval-mono flex items-center justify-between px-2 py-1.5 text-xs text-[var(--body)] hover:bg-[var(--light)] hover:text-[var(--ink)]">
                                <span>/profil/edit</span><span aria-hidden="true">&#8599;</span>
                            </a>
                            @if (auth()->user()->isStaff())
                                <a href="{{ route('admin.dashboard') }}" class="koval-mono flex items-center justify-between border border-dashed border-[var(--border)] px-2 py-1.5 text-xs font-semibold text-[var(--ink)] hover:bg-[var(--ink)] hover:text-[var(--ground)]">
                                    <span>/admin</span><span aria-hidden="true">&#8599;</span>
                                </a>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('logout') }}" class="mt-2 border-t border-[var(--hairline)] pt-2">
                            @csrf
                            <button type="submit" class="koval-mono w-full px-2 py-1.5 text-left text-xs font-medium text-[var(--ink)] hover:bg-[var(--ink)] hover:text-[var(--ground)]">
                                keluar &rarr;
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a
                    href="{{ route('login') }}"
                    class="cut-button"
                    style="min-height: 0; padding: 0.25rem 0.625rem; font-size: 0.75rem; line-height: 1rem;"
                >
                    <span>Masuk</span>
                    <span aria-hidden="true">&#8599;</span>
                </a>
                <!-- <a
                    href="{{ route('auth.google.redirect') }}"
                    title="Masuk dengan Google"
                    class="koval-mono flex h-9 items-center justify-center border border-[var(--ink)] bg-[var(--ground)] px-2.5 text-xs font-semibold text-[var(--ink)] transition-colors hover:bg-[var(--ink)] hover:text-[var(--ground)]"
                >
                    VI
                </a> -->
            @endauth

            {{-- Mobile Menu Toggle --}}
            <button
                type="button"
                @click="mobileOpen = !mobileOpen"
                :aria-expanded="mobileOpen"
                aria-label="Buka menu navigasi"
                class="koval-mono inline-flex h-9 w-9 items-center justify-center border border-[var(--border)] text-xs text-[var(--ink)] lg:hidden"
            >
                <span x-show="!mobileOpen">[+]</span>
                <span x-show="mobileOpen" x-cloak>[x]</span>
            </button>
        </div>
    </div>

    {{-- Mobile Drawer --}}
    <div x-show="mobileOpen" x-cloak class="border-t border-[var(--hairline)] bg-[var(--ground)] lg:hidden">
        <nav aria-label="Navigasi Mobile" class="site-container divide-y divide-[var(--hairline)] py-3">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    class="koval-mono flex min-h-11 items-center justify-between text-xs {{ $item['active'] ? 'font-semibold text-[var(--ink)]' : 'text-[var(--body)]' }}"
                >
                    <span>{{ $item['label'] }}</span>
                    <span aria-hidden="true">&#8599;</span>
                </a>
            @endforeach
            <a href="{{ route('search.index') }}" class="koval-mono flex min-h-11 items-center justify-between text-xs text-[var(--body)]">
                <span>/cari</span>
                <span aria-hidden="true">&#8599;</span>
            </a>
            @guest
                <div class="pt-4">
                    <a href="{{ route('auth.google.redirect') }}" class="cut-button w-full">
                        <span>Masuk dengan Google</span>
                        <span aria-hidden="true">&#8599;</span>
                    </a>
                </div>
            @endguest
        </nav>
    </div>
</header>
