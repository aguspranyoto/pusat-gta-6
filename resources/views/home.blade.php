<x-app-layout :json-ld="$jsonLd">
    {{-- 01 / HERO EDITORIAL + QUICK INDEX SIDEBAR (AGUSP ASYMMETRIC GRID) --}}
    <section class="grid gap-6 lg:grid-cols-12">
        @if ($leadArticle)
            <article class="koval-sheet group flex flex-col lg:col-span-8">
                <div class="flex flex-1 flex-col justify-between gap-5 p-6 sm:p-8">
                    <div>
                        <span class="koval-tag koval-tag--solid">
                            01 / {{ strtoupper($leadArticle->category->shortLabel()) }}
                        </span>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-3 font-mono text-xs text-[var(--quiet)]">
                            <span>{{ ($leadArticle->published_at ?? $leadArticle->created_at)?->translatedFormat('d M Y') }}</span>
                            <span>/</span>
                            <span>{{ $leadArticle->readingTimeMinutes() }} mnt baca</span>
                            <span>/</span>
                            <span>{{ $leadArticle->author->name }}</span>
                        </div>

                        <h1 class="mt-3 text-2xl font-bold leading-[1.12] tracking-tight text-[var(--ink)] sm:text-3xl lg:text-4xl">
                            <a href="{{ $leadArticle->publicUrl() }}" class="koval-link">
                                {{ $leadArticle->title }}
                            </a>
                        </h1>

                        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-[var(--body)] sm:text-base">
                            {{ $leadArticle->excerpt }}
                        </p>
                    </div>

                    <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-[var(--hairline)] pt-5">
                        <a href="{{ $leadArticle->publicUrl() }}" class="cut-button">
                            <span>Baca laporan lengkap</span>
                            <span aria-hidden="true">&#8599;</span>
                        </a>
                        <a href="{{ route('articles.index', 'berita') }}" class="koval-link font-mono text-xs text-[var(--ink)]">
                            Semua artikel &rarr;
                        </a>
                    </div>
                </div>
            </article>
        @else
            <div class="koval-sheet p-8 lg:col-span-8">
                <p class="koval-label">01 / PORTAL KOMUNITAS</p>
                <h1 class="mt-3 text-3xl font-bold text-[var(--ink)]">PusatGTA6.id — Portal Komunitas GTA 6 Indonesia</h1>
                <p class="mt-3 text-[var(--body)]">Berita, ensiklopedia lore Leonida, panduan misi, kode cheat, forum diskusi, mod terkurasi, dan peta interaktif.</p>
            </div>
        @endif

        {{-- QUICK INDEX — DASHED CARD (SIGNATURE AGUSP RIGHT RAIL) --}}
        <aside class="koval-sheet--dashed flex flex-col justify-between p-6 lg:col-span-4">
            <div>
                <div class="flex items-center justify-between border-b border-[var(--hairline)] pb-3">
                    <h2 class="koval-label">Sorotan Redaksi</h2>
                    <a href="{{ route('articles.index', 'lore') }}" class="koval-link font-mono text-xs text-[var(--ink)]">
                        arsip lore &rarr;
                    </a>
                </div>

                <div class="mt-1 divide-y divide-[var(--hairline)]">
                    @foreach ($secondaryFeatured as $feat)
                        <a href="{{ $feat->publicUrl() }}" class="group flex items-center justify-between gap-4 py-4">
                            <div class="min-w-0">
                                <p class="font-mono text-[11px] tracking-wider text-[var(--quiet)] uppercase">
                                    IDX-0{{ $loop->iteration }} &bull; {{ $feat->category->shortLabel() }}
                                </p>
                                <h3 class="mt-1 text-base font-semibold leading-snug text-[var(--ink)]">
                                    <span class="koval-link">{{ $feat->title }}</span>
                                </h3>
                            </div>
                            <span class="shrink-0 font-mono text-base text-[var(--ink)] transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5" aria-hidden="true">&#8599;</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="mt-6 space-y-4">
                <div class="grid grid-cols-2 gap-px border border-[var(--hairline)] bg-[var(--hairline)]">
                    <div class="bg-[var(--light)] p-3">
                        <p class="koval-mono text-lg font-bold text-[var(--ink)]">{{ number_format($stats['articles']) }}</p>
                        <p class="font-mono text-[10px] tracking-wider text-[var(--quiet)] uppercase">Artikel &amp; Lore</p>
                    </div>
                    <div class="bg-[var(--light)] p-3">
                        <p class="koval-mono text-lg font-bold text-[var(--ink)]">{{ number_format($stats['threads']) }}</p>
                        <p class="font-mono text-[10px] tracking-wider text-[var(--quiet)] uppercase">Topik Forum</p>
                    </div>
                    <div class="bg-[var(--light)] p-3">
                        <p class="koval-mono text-lg font-bold text-[var(--ink)]">{{ number_format($stats['mods']) }}</p>
                        <p class="font-mono text-[10px] tracking-wider text-[var(--quiet)] uppercase">Mod Terkurasi</p>
                    </div>
                    <div class="bg-[var(--light)] p-3">
                        <p class="koval-mono text-lg font-bold text-[var(--ink)]">{{ number_format($stats['members']) }}</p>
                        <p class="font-mono text-[10px] tracking-wider text-[var(--quiet)] uppercase">Warga Leonida</p>
                    </div>
                </div>

                <a href="{{ route('articles.index', 'lore') }}" class="cut-button w-full">
                    <span>Jelajahi arsip ensiklopedia</span>
                    <span aria-hidden="true">&#8599;</span>
                </a>
            </div>
        </aside>
    </section>

    {{-- SPONSORED BANNER --}}
    @if ($homeBanner)
        <div class="mt-8">
            <x-sponsored-banner :slot-item="$homeBanner" />
        </div>
    @endif

    {{-- 02 / ARTIKEL, LORE, PANDUAN & CHEAT TERBARU --}}
    <section class="mt-14 border-t border-[var(--border)] pt-10">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="koval-label">02 / Editorial &amp; Ensiklopedia</p>
                <h2 class="mt-2 text-2xl font-bold tracking-tight text-[var(--ink)] sm:text-3xl">
                    Artikel, Lore &amp; Panduan Terbaru
                </h2>
                <p class="mt-1 text-sm text-[var(--quiet)]">Referensi terverifikasi untuk pemain konsol PS5, Xbox Series X|S, dan PC.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                @foreach (['berita' => '/berita', 'lore' => '/lore', 'guides' => '/guides', 'cheats' => '/cheats'] as $sec => $lbl)
                    <a href="{{ route('articles.index', $sec) }}" class="cut-button cut-button--ghost !min-h-9 !px-3 !py-1.5 !text-xs">
                        {{ $lbl }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($latestArticles as $article)
                <article class="koval-sheet group flex flex-col">
                    <a href="{{ $article->publicUrl() }}" class="relative block aspect-video overflow-hidden border-b border-[var(--hairline)] bg-[var(--light)]">
                        <img
                            src="{{ $article->thumbnailUrl() ?: asset('images/og-default.jpg') }}"
                            alt="{{ $article->title }}"
                            loading="lazy"
                            width="640"
                            height="360"
                            class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                        >
                        <span class="koval-tag koval-tag--solid absolute left-3 top-3">
                            {{ strtoupper($article->category->shortLabel()) }}
                        </span>
                    </a>
                    <div class="flex flex-1 flex-col p-4">
                        <h3 class="text-base font-semibold leading-snug text-[var(--ink)]">
                            <a href="{{ $article->publicUrl() }}" class="koval-link">{{ $article->title }}</a>
                        </h3>
                        <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-[var(--body)]">{{ $article->excerpt }}</p>
                        <div class="mt-auto flex items-center justify-between border-t border-[var(--hairline)] pt-3 mt-4 font-mono text-[11px] text-[var(--quiet)]">
                            <span>{{ $article->author->name }}</span>
                            <span>{{ $article->readingTimeMinutes() }} mnt &nearr;</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- 03 / FORUM AKTIF + PETA LEONIDA --}}
    <section class="mt-14 border-t border-[var(--border)] pt-10">
        <div class="grid gap-8 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="koval-label">03 / Forum Komunitas</p>
                        <h2 class="mt-2 text-2xl font-bold tracking-tight text-[var(--ink)] sm:text-3xl">Diskusi Forum Aktif</h2>
                        <p class="mt-1 text-sm text-[var(--quiet)]">Tanya jawab misi, teori cerita, rekrutmen kru, dan optimasi PC.</p>
                    </div>
                    <a href="{{ route('forum.threads.create') }}" class="cut-button">
                        <span>Buat thread</span>
                        <span aria-hidden="true">&#8599;</span>
                    </a>
                </div>

                <div class="koval-sheet mt-6 divide-y divide-[var(--hairline)]">
                    @forelse ($activeThreads as $thread)
                        <div class="group flex items-start justify-between gap-4 p-4 transition-colors hover:bg-[var(--light)]">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2 font-mono text-[11px]">
                                    <span class="text-[var(--quiet)]">TRD-{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    @if ($thread->is_pinned)
                                        <span class="koval-tag koval-tag--solid">PINNED</span>
                                    @endif
                                    @if ($thread->is_sponsored)
                                        <span class="koval-tag koval-tag--dashed">SPONSOR</span>
                                    @endif
                                    @if ($thread->best_answer_reply_id)
                                        <span class="koval-tag koval-tag--solid">TERJAWAB</span>
                                    @endif
                                    <a href="{{ route('forum.category', $thread->category) }}" class="koval-link text-[var(--ink)]">
                                        /{{ $thread->category->slug }}
                                    </a>
                                </div>
                                <h3 class="mt-1.5 text-base font-semibold text-[var(--ink)]">
                                    <a href="{{ $thread->canonicalUrl() }}" class="koval-link">{{ $thread->title }}</a>
                                </h3>
                                <div class="mt-2 flex flex-wrap items-center gap-2 font-mono text-xs text-[var(--quiet)]">
                                    <a href="{{ route('profile.show', $thread->user->username) }}" class="koval-link text-[var(--ink)]">{{ $thread->user->name }}</a>
                                    <x-badge-rank :points="$thread->user->reputation_points" />
                                    <span>&bull; {{ $thread->last_activity_at?->diffForHumans() }}</span>
                                </div>
                            </div>
                            <a href="{{ $thread->canonicalUrl() }}" class="shrink-0 text-right font-mono">
                                <p class="text-base font-bold text-[var(--ink)] tabular-nums">{{ $thread->replies_count }} <span aria-hidden="true">&#8599;</span></p>
                                <p class="text-[10px] tracking-wider text-[var(--quiet)] uppercase">balasan</p>
                            </a>
                        </div>
                    @empty
                        <div class="p-6 text-sm text-[var(--quiet)]">Belum ada diskusi aktif.</div>
                    @endforelse
                </div>

                <div class="mt-4 text-right">
                    <a href="{{ route('forum.index') }}" class="koval-link font-mono text-xs text-[var(--ink)]">
                        Lihat semua kategori forum &rarr;
                    </a>
                </div>
            </div>

            {{-- PETA LEONIDA — DASHED SHOWCASE CARD --}}
            <aside class="koval-sheet--dashed flex flex-col justify-between p-5 lg:col-span-4">
                <div>
                    <div class="flex items-center justify-between border-b border-[var(--hairline)] pb-3">
                        <span class="koval-label">Peta Interaktif</span>
                        <span class="font-mono text-[11px] text-[var(--ink)] tabular-nums">
                            {{ number_format($stats['map_markers'] ?? 0) }} PIN &bull; 7 WILAYAH
                        </span>
                    </div>

                    <a href="{{ route('map.index') }}" class="group relative mt-4 block aspect-[4/3] overflow-hidden border border-[var(--ink)] bg-[var(--light)]">
                        <img
                            src="{{ asset('images/leonida-map.webp') }}"
                            alt="Pratinjau Peta Interaktif Negara Bagian Leonida dengan pin lokasi dan batas wilayah"
                            loading="lazy"
                            width="800"
                            height="600"
                            class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                        >
                        <span class="koval-tag koval-tag--solid absolute left-2.5 top-2.5">
                            LEONIDA // X:2000 Y:1400
                        </span>
                        <div class="absolute inset-x-2.5 bottom-2.5 flex flex-wrap gap-1 font-mono text-[10px]">
                            <span class="border border-[var(--ink)] bg-[var(--ground)]/95 px-1.5 py-0.5 text-[var(--ink)]">LP Vice City</span>
                            <span class="border border-[var(--ink)] bg-[var(--ground)]/95 px-1.5 py-0.5 text-[var(--ink)]">EE Grassrivers</span>
                            <span class="border border-[var(--ink)] bg-[var(--ground)]/95 px-1.5 py-0.5 text-[var(--ink)]">CL Keys</span>
                        </div>
                    </a>

                    <h2 class="mt-4 text-xl font-bold text-[var(--ink)]">
                        <a href="{{ route('map.index') }}" class="koval-link">Peta Interaktif Negara Bagian Leonida</a>
                    </h2>
                    <p class="mt-2 text-sm leading-relaxed text-[var(--body)]">
                        Jelajahi 7 kawasan Leonida dengan <strong>pencarian instan</strong>, <strong>filter multi-kategori</strong>, <strong>layer peta &amp; batas wilayah</strong>, <strong>tautan deep-link koordinat</strong>, serta <strong>checklist progres lokal</strong> langsung di browser.
                    </p>

                    <div class="mt-4 flex flex-wrap gap-1.5">
                        <a href="{{ route('map.index', ['categories' => 'misi_rahasia']) }}" class="koval-tag hover:border-[var(--ink)] hover:bg-[var(--ink)] hover:text-[var(--ground)]">
                            Misi Rahasia &#8599;
                        </a>
                        <a href="{{ route('map.index', ['categories' => 'senjata,kendaraan_langka']) }}" class="koval-tag hover:border-[var(--ink)] hover:bg-[var(--ink)] hover:text-[var(--ground)]">
                            Senjata &amp; Kendaraan &#8599;
                        </a>
                        <a href="{{ route('map.index', ['categories' => 'collectible,easter_egg']) }}" class="koval-tag hover:border-[var(--ink)] hover:bg-[var(--ink)] hover:text-[var(--ground)]">
                            Collectible &#8599;
                        </a>
                        <a href="{{ route('map.index', ['region' => 'vice-city']) }}" class="koval-tag hover:border-[var(--ink)] hover:bg-[var(--ink)] hover:text-[var(--ground)]">
                            Vice City &#8599;
                        </a>
                    </div>
                </div>

                <a href="{{ route('map.index') }}" class="cut-button mt-6 w-full">
                    <span>Buka peta Leonida</span>
                    <span aria-hidden="true">&#8599;</span>
                </a>
            </aside>
        </div>
    </section>

    {{-- 04 / DIREKTORI KURASI MOD PC --}}
    <section class="mt-14 border-t border-[var(--border)] pt-10">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="koval-label">04 / Kurasi Mod Eksternal</p>
                <h2 class="mt-2 text-2xl font-bold tracking-tight text-[var(--ink)] sm:text-3xl">Direktori Kurasi Mod PC</h2>
                <p class="mt-1 text-sm text-[var(--quiet)]">Tautan eksternal terverifikasi (GitHub, Nexus Mods, Google Drive) — aman tanpa direct archive hosting.</p>
            </div>
            <a href="{{ route('mods.index') }}" class="koval-link font-mono text-xs text-[var(--ink)]">
                Jelajahi katalog mod &rarr;
            </a>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($popularMods as $mod)
                <article class="koval-sheet group flex flex-col">
                    <a href="{{ route('mods.show', $mod) }}" class="relative block aspect-video overflow-hidden border-b border-[var(--hairline)] bg-[var(--light)]">
                        <img
                            src="{{ $mod->coverUrl() ?: asset('images/og-default.jpg') }}"
                            alt="{{ $mod->title }}"
                            loading="lazy"
                            width="640"
                            height="360"
                            class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                        >
                        <span class="koval-tag koval-tag--solid absolute right-3 top-3">
                            {{ $mod->external_host }}
                        </span>
                    </a>
                    <div class="flex flex-1 flex-col p-4">
                        <div class="flex items-center justify-between gap-2 font-mono text-[11px] text-[var(--quiet)]">
                            <span>{{ strtoupper($mod->category->label()) }}</span>
                            <span aria-hidden="true">&#8599;</span>
                        </div>
                        <h3 class="mt-1.5 text-base font-semibold leading-snug text-[var(--ink)]">
                            <a href="{{ route('mods.show', $mod) }}" class="koval-link">{{ $mod->title }}</a>
                        </h3>
                        <p class="mt-1.5 font-mono text-xs text-[var(--quiet)]">Kreator: {{ $mod->creator_name }}</p>
                        <div class="mt-auto flex items-center justify-between border-t border-[var(--hairline)] pt-3 mt-4 font-mono text-[11px] text-[var(--quiet)]">
                            <span>{{ $mod->game_version }}</span>
                            <span class="font-semibold text-[var(--ink)] tabular-nums">{{ number_format($mod->downloads_count) }} unduh</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- 05 / GALERI FAN ART --}}
    <section class="mt-14 border-t border-[var(--border)] pt-10">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="koval-label">05 / Galeri Visual Komunitas</p>
                <h2 class="mt-2 text-2xl font-bold tracking-tight text-[var(--ink)] sm:text-3xl">Galeri Fan Art &amp; Virtual Photography</h2>
                <p class="mt-1 text-sm text-[var(--quiet)]">Karya pilihan kreator GTA Indonesia yang telah lolos kurasi moderator.</p>
            </div>
            <a href="{{ route('gallery.index') }}" class="koval-link font-mono text-xs text-[var(--ink)]">
                Lihat semua karya &rarr;
            </a>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($popularFanArts as $art)
                <article class="koval-sheet group flex flex-col">
                    <a href="{{ route('gallery.show', $art) }}" class="relative block aspect-[4/3] overflow-hidden border-b border-[var(--hairline)] bg-[var(--light)]">
                        <img
                            src="{{ $art->imageUrl() }}"
                            alt="{{ $art->title }}"
                            loading="lazy"
                            width="640"
                            height="480"
                            class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                        >
                        <span class="koval-tag absolute left-3 top-3">
                            {{ $art->style_category->label() }}
                        </span>
                    </a>
                    <div class="flex items-start justify-between gap-3 p-4">
                        <div class="min-w-0">
                            <h3 class="text-sm font-semibold leading-snug text-[var(--ink)]">
                                <a href="{{ route('gallery.show', $art) }}" class="koval-link">{{ $art->title }}</a>
                            </h3>
                            <p class="mt-1 font-mono text-[11px] text-[var(--quiet)]">
                                oleh {{ $art->user->name }} &bull; {{ $art->likes_count }} suka
                            </p>
                        </div>
                        <a href="{{ route('gallery.show', $art) }}" class="shrink-0 font-mono text-sm text-[var(--ink)]" aria-label="Lihat {{ $art->title }}">&#8599;</a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <div class="mt-12">
        <x-ad-slot format="horizontal" label="Iklan Beranda Bawah" />
    </div>
</x-app-layout>
