<x-app-layout
    :json-ld="$jsonLd"
>
    {{-- HERO EDITORIAL ASYMMETRIC COVER --}}
    <section class="grid gap-6 lg:grid-cols-12">
        @if ($leadArticle)
            <article class="group relative overflow-hidden rounded-2xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] lg:col-span-8">
                <a href="{{ $leadArticle->publicUrl() }}" class="block h-full">
                    <div class="relative aspect-[16/10] w-full overflow-hidden sm:aspect-[16/9]">
                        <img
                            src="{{ $leadArticle->thumbnailUrl() ?: asset('images/og-default.jpg') }}"
                            alt="{{ $leadArticle->title }}"
                            width="1280"
                            height="720"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-[#090a14] via-[#090a14]/65 to-transparent"></div>
                    </div>

                    <div class="absolute inset-x-0 bottom-0 p-5 sm:p-8">
                        <div class="flex flex-wrap items-center gap-2.5 text-xs">
                            <span class="rounded-md bg-[var(--color-vice)] px-2.5 py-1 font-[family-name:var(--font-hud)] font-semibold text-white">
                                {{ $leadArticle->category->shortLabel() }}
                            </span>
                            <span class="text-[var(--color-ink-secondary)]">
                                {{ ($leadArticle->published_at ?? $leadArticle->created_at)?->translatedFormat('d M Y') }}
                            </span>
                            <span class="text-[var(--color-ink-muted)]">&bull; {{ $leadArticle->readingTimeMinutes() }} menit baca</span>
                        </div>

                        <h1 class="mt-3 text-2xl font-bold leading-tight text-white transition-colors group-hover:text-[var(--color-cyan)] sm:text-3xl lg:text-4xl">
                            {{ $leadArticle->title }}
                        </h1>
                        <p class="mt-2.5 line-clamp-2 max-w-2xl text-sm leading-relaxed text-[var(--color-ink-secondary)] sm:text-base">
                            {{ $leadArticle->excerpt }}
                        </p>
                    </div>
                </a>
            </article>
        @else
            <div class="rounded-2xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-8 lg:col-span-8">
                <h1 class="text-3xl font-bold text-white">PusatGTA6.id — Portal Komunitas GTA 6 Indonesia</h1>
                <p class="mt-3 text-[var(--color-ink-secondary)]">Berita, ensiklopedia lore Leonida, panduan misi, kode cheat, forum diskusi, mod terkurasi, dan peta interaktif.</p>
            </div>
        @endif

        {{-- LEONIDA DISPATCH SIDEBAR --}}
        <aside class="flex flex-col justify-between rounded-2xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-5 lg:col-span-4">
            <div>
                <div class="flex items-center justify-between border-b border-[var(--color-border-subtle)] pb-3">
                    <h2 class="font-[family-name:var(--font-hud)] text-sm font-bold tracking-wider text-[var(--color-cyan)] uppercase">
                        Sorotan Redaksi
                    </h2>
                    <a href="{{ route('articles.index', 'lore') }}" class="text-xs font-medium text-[var(--color-ink-muted)] hover:text-[var(--color-cyan)]">Arsip Lore</a>
                </div>

                <div class="mt-4 space-y-4">
                    @foreach ($secondaryFeatured as $feat)
                        <article class="group border-b border-[var(--color-border-subtle)]/60 pb-4 last:border-0 last:pb-0">
                            <a href="{{ $feat->publicUrl() }}" class="block">
                                <span class="font-[family-name:var(--font-hud)] text-[11px] font-semibold text-[var(--color-vice-light)] uppercase">
                                    {{ $feat->category->shortLabel() }}
                                </span>
                                <h3 class="mt-1 text-base font-semibold leading-snug text-[var(--color-ink)] transition group-hover:text-[var(--color-cyan)]">
                                    {{ $feat->title }}
                                </h3>
                                <p class="mt-1 line-clamp-2 text-xs text-[var(--color-ink-muted)]">{{ $feat->excerpt }}</p>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>

            {{-- Portal Stats Strip --}}
            <div class="mt-6 grid grid-cols-2 gap-2.5 border-t border-[var(--color-border-subtle)] pt-4">
                <div class="rounded-lg bg-[var(--color-canvas)]/70 p-3">
                    <p class="font-[family-name:var(--font-hud)] text-xl font-bold text-white tabular-nums">{{ number_format($stats['articles']) }}</p>
                    <p class="text-xs text-[var(--color-ink-muted)]">Artikel &amp; Lore</p>
                </div>
                <div class="rounded-lg bg-[var(--color-canvas)]/70 p-3">
                    <p class="font-[family-name:var(--font-hud)] text-xl font-bold text-[var(--color-cyan)] tabular-nums">{{ number_format($stats['threads']) }}</p>
                    <p class="text-xs text-[var(--color-ink-muted)]">Topik Forum</p>
                </div>
                <div class="rounded-lg bg-[var(--color-canvas)]/70 p-3">
                    <p class="font-[family-name:var(--font-hud)] text-xl font-bold text-[var(--color-vice-light)] tabular-nums">{{ number_format($stats['mods']) }}</p>
                    <p class="text-xs text-[var(--color-ink-muted)]">Mod Terkurasi</p>
                </div>
                <div class="rounded-lg bg-[var(--color-canvas)]/70 p-3">
                    <p class="font-[family-name:var(--font-hud)] text-xl font-bold text-[var(--color-amber)] tabular-nums">{{ number_format($stats['members']) }}</p>
                    <p class="text-xs text-[var(--color-ink-muted)]">Warga Leonida</p>
                </div>
            </div>
        </aside>
    </section>

    {{-- SPONSORED BANNER --}}
    @if ($homeBanner)
        <div class="mt-8">
            <x-sponsored-banner :slot-item="$homeBanner" />
        </div>
    @endif

    {{-- BERITA, LORE, PANDUAN & CHEAT TERBARU --}}
    <section class="mt-12">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-white">Artikel, Lore &amp; Panduan Terbaru</h2>
                <p class="mt-1 text-sm text-[var(--color-ink-muted)]">Referensi terverifikasi untuk pemain konsol PS5, Xbox Series X|S, dan PC.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                @foreach (['berita' => 'Berita', 'lore' => 'Lore', 'guides' => 'Panduan', 'cheats' => 'Cheat'] as $sec => $lbl)
                    <a href="{{ route('articles.index', $sec) }}" class="inline-flex min-h-10 items-center rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-surface)] px-3.5 text-xs font-semibold text-[var(--color-ink-secondary)] transition hover:border-[var(--color-cyan)]/60 hover:text-[var(--color-cyan)]">
                        {{ $lbl }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($latestArticles as $article)
                <article class="group flex flex-col overflow-hidden rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] transition hover:border-[var(--color-border-strong)]">
                    <a href="{{ $article->publicUrl() }}" class="relative block aspect-video overflow-hidden bg-[#070811]">
                        <img
                            src="{{ $article->thumbnailUrl() ?: asset('images/og-default.jpg') }}"
                            alt="{{ $article->title }}"
                            loading="lazy"
                            width="640"
                            height="360"
                            class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                        >
                        <span class="absolute left-3 top-3 rounded-md bg-[#090a14]/85 px-2 py-0.5 font-[family-name:var(--font-hud)] text-[11px] font-semibold text-[var(--color-cyan)] backdrop-blur">
                            {{ $article->category->shortLabel() }}
                        </span>
                    </a>
                    <div class="flex flex-1 flex-col p-4">
                        <h3 class="text-base font-semibold leading-snug text-[var(--color-ink)] transition group-hover:text-[var(--color-cyan)]">
                            <a href="{{ $article->publicUrl() }}">{{ $article->title }}</a>
                        </h3>
                        <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-[var(--color-ink-muted)]">{{ $article->excerpt }}</p>
                        <div class="mt-auto flex items-center justify-between pt-4 text-xs text-[var(--color-ink-muted)]">
                            <span>{{ $article->author->name }}</span>
                            <span>{{ $article->readingTimeMinutes() }} mnt</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- FORUM AKTIF + PETA LEONIDA PROMO --}}
    <section class="mt-14 grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-white">Diskusi Forum Aktif</h2>
                    <p class="mt-1 text-sm text-[var(--color-ink-muted)]">Tanya jawab misi, teori cerita, rekrutmen kru, dan optimasi PC.</p>
                </div>
                <a href="{{ route('forum.threads.create') }}" class="inline-flex min-h-11 items-center rounded-lg bg-[var(--color-vice)] px-4 text-sm font-semibold text-white transition hover:bg-[var(--color-vice-light)]">
                    Buat Thread
                </a>
            </div>

            <div class="mt-5 divide-y divide-[var(--color-border-subtle)] overflow-hidden rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)]">
                @forelse ($activeThreads as $thread)
                    <div class="flex items-start justify-between gap-4 p-4 transition hover:bg-[var(--color-surface-elevated)]/60">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                @if ($thread->is_pinned)
                                    <span class="rounded bg-violet-950 px-2 py-0.5 font-semibold text-violet-300">Disematkan</span>
                                @endif
                                @if ($thread->is_sponsored)
                                    <span class="rounded bg-amber-950 px-2 py-0.5 font-semibold text-amber-300">Sponsor</span>
                                @endif
                                @if ($thread->best_answer_reply_id)
                                    <span class="rounded bg-emerald-950 px-2 py-0.5 font-semibold text-emerald-300">Terjawab</span>
                                @endif
                                <a href="{{ route('forum.category', $thread->category) }}" class="font-medium text-[var(--color-cyan)] hover:underline">
                                    {{ $thread->category->name }}
                                </a>
                            </div>
                            <h3 class="mt-1.5 text-base font-semibold text-[var(--color-ink)]">
                                <a href="{{ $thread->canonicalUrl() }}" class="hover:text-[var(--color-cyan)]">{{ $thread->title }}</a>
                            </h3>
                            <div class="mt-1.5 flex flex-wrap items-center gap-2 text-xs text-[var(--color-ink-muted)]">
                                <a href="{{ route('profile.show', $thread->user->username) }}" class="font-medium text-[var(--color-ink-secondary)] hover:text-white">{{ $thread->user->name }}</a>
                                <x-badge-rank :points="$thread->user->reputation_points" />
                                <span>&bull; {{ $thread->last_activity_at?->diffForHumans() }}</span>
                            </div>
                        </div>
                        <div class="shrink-0 text-right font-[family-name:var(--font-hud)]">
                            <p class="text-lg font-bold text-white tabular-nums">{{ $thread->replies_count }}</p>
                            <p class="text-[11px] text-[var(--color-ink-muted)]">balasan</p>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-sm text-[var(--color-ink-muted)]">Belum ada diskusi aktif.</div>
                @endforelse
            </div>

            <div class="mt-4 text-right">
                <a href="{{ route('forum.index') }}" class="text-sm font-semibold text-[var(--color-cyan)] hover:underline">Lihat semua kategori forum &rarr;</a>
            </div>
        </div>

        {{-- Tactical Map Showcase Card --}}
        <aside class="flex flex-col justify-between overflow-hidden rounded-2xl border border-cyan-500/30 bg-[#0b1324] lg:col-span-4">
            <div class="relative aspect-[4/3] overflow-hidden">
                <img
                    src="{{ asset('images/leonida-map.webp') }}"
                    alt="Pratinjau Peta Interaktif Negara Bagian Leonida"
                    loading="lazy"
                    width="800"
                    height="600"
                    class="h-full w-full object-cover"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-[#0b1324] via-transparent to-transparent"></div>
                <span class="absolute left-4 top-4 rounded-md border border-cyan-400/40 bg-[#071120]/90 px-2.5 py-1 font-[family-name:var(--font-hud)] text-xs font-semibold text-cyan-300">
                    INTERACTIVE MAP • LEAFLET
                </span>
            </div>
            <div class="flex flex-1 flex-col p-6">
                <h2 class="text-xl font-bold text-white">Peta Interaktif Negara Bagian Leonida</h2>
                <p class="mt-2 text-sm leading-relaxed text-[var(--color-ink-secondary)]">
                    Lacak lokasi misi rahasia, senjata langka, kendaraan unik, easter egg Grassrivers, hingga collectibles Leonida Keys. Progres checklist tersimpan otomatis di perangkat Anda.
                </p>
                <a
                    href="{{ route('map.index') }}"
                    class="mt-6 inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-[var(--color-cyan)] px-4 text-sm font-bold text-slate-950 transition hover:bg-cyan-300"
                >
                    Buka Peta Leonida
                </a>
            </div>
        </aside>
    </section>

    {{-- KURASI MOD TERPOPULER --}}
    <section class="mt-14">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-white">Direktori Kurasi Mod PC</h2>
                <p class="mt-1 text-sm text-[var(--color-ink-muted)]">Tautan eksternal terverifikasi (GitHub, Nexus Mods, Google Drive) — aman tanpa direct archive hosting.</p>
            </div>
            <a href="{{ route('mods.index') }}" class="text-sm font-semibold text-[var(--color-cyan)] hover:underline">Jelajahi katalog mod &rarr;</a>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($popularMods as $mod)
                <article class="group flex flex-col overflow-hidden rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] transition hover:border-[var(--color-cyan)]/50">
                    <a href="{{ route('mods.show', $mod) }}" class="relative block aspect-video overflow-hidden bg-[#070811]">
                        <img
                            src="{{ $mod->coverUrl() ?: asset('images/og-default.jpg') }}"
                            alt="{{ $mod->title }}"
                            loading="lazy"
                            width="640"
                            height="360"
                            class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                        >
                        <span class="absolute right-3 top-3 rounded-md bg-slate-950/85 px-2 py-0.5 font-[family-name:var(--font-hud)] text-[11px] font-semibold text-emerald-300">
                            {{ $mod->external_host }}
                        </span>
                    </a>
                    <div class="flex flex-1 flex-col p-4">
                        <span class="text-xs font-medium text-[var(--color-vice-light)]">{{ $mod->category->label() }}</span>
                        <h3 class="mt-1 text-base font-semibold leading-snug text-white group-hover:text-[var(--color-cyan)]">
                            <a href="{{ route('mods.show', $mod) }}">{{ $mod->title }}</a>
                        </h3>
                        <p class="mt-1.5 text-xs text-[var(--color-ink-muted)]">Kreator: {{ $mod->creator_name }}</p>
                        <div class="mt-auto flex items-center justify-between border-t border-[var(--color-border-subtle)]/60 pt-3 mt-4 text-xs text-[var(--color-ink-muted)]">
                            <span>{{ $mod->game_version }}</span>
                            <span class="font-[family-name:var(--font-hud)] font-semibold text-[var(--color-ink)] tabular-nums">{{ number_format($mod->downloads_count) }} unduh</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- GALERI FAN ART DARKROOM STRIP --}}
    <section class="mt-14">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-white">Galeri Fan Art &amp; Virtual Photography</h2>
                <p class="mt-1 text-sm text-[var(--color-ink-muted)]">Karya pilihan kreator GTA Indonesia yang telah lolos kurasi moderator.</p>
            </div>
            <a href="{{ route('gallery.index') }}" class="text-sm font-semibold text-[var(--color-cyan)] hover:underline">Lihat semua karya &rarr;</a>
        </div>

        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($popularFanArts as $art)
                <a href="{{ route('gallery.show', $art) }}" class="group relative block aspect-[4/3] overflow-hidden rounded-xl border border-[var(--color-border-subtle)] bg-[#05060c]">
                    <img
                        src="{{ $art->imageUrl() }}"
                        alt="{{ $art->title }}"
                        loading="lazy"
                        width="640"
                        height="480"
                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-[#090a14] via-[#090a14]/25 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-4">
                        <span class="font-[family-name:var(--font-hud)] text-[11px] font-semibold text-[var(--color-cyan)]">{{ $art->style_category->label() }}</span>
                        <h3 class="mt-0.5 truncate text-sm font-bold text-white">{{ $art->title }}</h3>
                        <div class="mt-1 flex items-center justify-between text-xs text-[var(--color-ink-muted)]">
                            <span>oleh {{ $art->user->name }}</span>
                            <span class="font-[family-name:var(--font-hud)] font-semibold text-rose-300 tabular-nums">{{ $art->likes_count }} suka</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <div class="mt-12">
        <x-ad-slot format="horizontal" label="Iklan Beranda Bawah" />
    </div>
</x-app-layout>
