<x-app-layout
    :title="$seoTitle"
    :description="$seoDescription"
    :og-image="$ogImage"
    og-type="article"
    :canonical="$article->publicUrl()"
    :json-ld="$jsonLd"
>
    <x-breadcrumb :items="[
        ['label' => $category->label(), 'url' => route('articles.index', $section)],
        ['label' => $article->title],
    ]" />

    <div class="grid gap-10 lg:grid-cols-12">
        {{-- MAIN EDITORIAL COLUMN --}}
        <article class="lg:col-span-8">
            <header class="border-b border-[var(--color-border-subtle)] pb-6">
                <div class="flex flex-wrap items-center gap-2.5 text-xs">
                    <a href="{{ route('articles.index', $section) }}" class="rounded-md bg-[var(--color-vice)]/20 border border-[var(--color-vice)]/40 px-2.5 py-1 font-[family-name:var(--font-hud)] font-semibold text-[var(--color-vice-light)]">
                        {{ $category->label() }}
                    </a>
                    <time datetime="{{ ($article->published_at ?? $article->created_at)?->toIso8601String() }}" class="text-[var(--color-ink-muted)]">
                        Terbit {{ ($article->published_at ?? $article->created_at)?->translatedFormat('d F Y') }}
                    </time>
                    <span class="text-[var(--color-ink-muted)]">&bull; {{ $article->readingTimeMinutes() }} menit baca</span>
                    <span class="text-[var(--color-ink-muted)] tabular-nums">&bull; {{ number_format($article->views_count) }} tayang</span>
                </div>

                <h1 class="mt-4 text-2xl font-bold leading-tight text-white sm:text-4xl">{{ $article->title }}</h1>
                <p class="mt-3 text-base leading-relaxed text-[var(--color-ink-secondary)]">{{ $article->excerpt }}</p>

                <div class="mt-5 flex flex-wrap items-center justify-between gap-4">
                    <a href="{{ route('profile.show', $article->author->username) }}" class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[var(--color-brand)]/30 font-[family-name:var(--font-hud)] text-xs font-bold text-[var(--color-brand-light)]">
                            {{ $article->author->initials() }}
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-white">{{ $article->author->name }}</p>
                            <x-badge-rank :points="$article->author->reputation_points" />
                        </div>
                    </a>

                    {{-- Quick Share Buttons --}}
                    <div x-data="{ copied: false }" class="flex items-center gap-2">
                        <a
                            href="https://wa.me/?text={{ urlencode($article->title.' — '.$article->publicUrl()) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex min-h-10 items-center rounded-lg border border-emerald-500/30 bg-emerald-950/50 px-3 text-xs font-semibold text-emerald-300 hover:bg-emerald-950"
                        >
                            WhatsApp
                        </a>
                        <a
                            href="https://x.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode($article->publicUrl()) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex min-h-10 items-center rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-surface)] px-3 text-xs font-semibold text-[var(--color-ink-secondary)] hover:text-white"
                        >
                            Bagikan X
                        </a>
                        <button
                            type="button"
                            @click="navigator.clipboard.writeText('{{ $article->publicUrl() }}'); copied = true; setTimeout(() => copied = false, 2000)"
                            class="inline-flex min-h-10 items-center rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-surface)] px-3 text-xs font-semibold text-[var(--color-cyan)] hover:border-[var(--color-cyan)]"
                        >
                            <span x-show="!copied">Salin Tautan</span>
                            <span x-show="copied" x-cloak>Tersalin!</span>
                        </button>
                    </div>
                </div>
            </header>

            @if ($article->thumbnailUrl())
                <figure class="mt-6 overflow-hidden rounded-2xl border border-[var(--color-border-subtle)] bg-[#070811]">
                    <img
                        src="{{ $article->thumbnailUrl() }}"
                        alt="{{ $article->title }}"
                        width="1280"
                        height="720"
                        class="aspect-video w-full object-cover"
                    >
                </figure>
            @endif

            {{-- Mobile Infobox & TOC --}}
            @if (! empty($infobox))
                <section aria-label="Ringkasan Data Arsip" class="mt-6 rounded-xl border border-cyan-500/30 bg-[#0d1424] p-5 lg:hidden">
                    <h2 class="font-[family-name:var(--font-hud)] text-xs font-bold tracking-wider text-[var(--color-cyan)] uppercase">Arsip Data Leonida</h2>
                    <dl class="mt-3 divide-y divide-[var(--color-border-subtle)]/60 text-sm">
                        @foreach ($infobox as $label => $value)
                            <div class="flex justify-between gap-4 py-2">
                                <dt class="text-[var(--color-ink-muted)]">{{ ucwords(str_replace('_', ' ', (string) $label)) }}</dt>
                                <dd class="text-right font-medium text-white">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>
            @endif

            {{-- Sanitized Editorial Body --}}
            <div class="prose-leonida mt-8">
                {!! $contentHtml !!}
            </div>

            {{-- Verified Sources --}}
            @if (! empty($sources))
                <section class="mt-8 rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-5">
                    <h2 class="font-[family-name:var(--font-hud)] text-xs font-bold tracking-wider text-[var(--color-ink-muted)] uppercase">Sumber Referensi</h2>
                    <ul class="mt-3 space-y-1.5 text-sm">
                        @foreach ($sources as $src)
                            @if (! empty($src['url']) && ! empty($src['label']))
                                <li>
                                    <a href="{{ $src['url'] }}" target="_blank" rel="noopener noreferrer" class="text-[var(--color-cyan)] hover:underline">
                                        {{ $src['label'] }} &nearr;
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </section>
            @endif

            {{-- AdSense Bottom Article --}}
            <div class="mt-8">
                <x-ad-slot format="horizontal" label="Iklan Bawah Artikel" />
            </div>

            {{-- Forum CTA --}}
            <div class="mt-8 rounded-2xl border border-[var(--color-border-strong)]/40 bg-[var(--color-surface)] p-6">
                <h2 class="text-lg font-bold text-white">Bahas Topik Ini di Forum PusatGTA6.id</h2>
                <p class="mt-1 text-sm text-[var(--color-ink-muted)]">Punya teori tambahan, koreksi lore, atau kendala saat mencoba panduan ini? Mulai diskusi bersama komunitas!</p>
                <a href="{{ route('forum.threads.create') }}" class="mt-4 inline-flex min-h-11 items-center rounded-lg bg-[var(--color-vice)] px-5 text-sm font-semibold text-white hover:bg-[var(--color-vice-light)]">
                    Buat Thread Diskusi
                </a>
            </div>
        </article>

        {{-- DOSSIER SIDEBAR (INFOBOX + STICKY TOC + AFFILIATE + RELATED) --}}
        <aside class="space-y-6 lg:col-span-4">
            @if (! empty($infobox))
                <section aria-label="Dossier Infobox" class="hidden rounded-2xl border border-cyan-500/30 bg-[#0d1424] p-5 lg:block">
                    <div class="flex items-center justify-between border-b border-cyan-500/20 pb-3">
                        <h2 class="font-[family-name:var(--font-hud)] text-xs font-bold tracking-wider text-[var(--color-cyan)] uppercase">
                            Dossier Ensiklopedia
                        </h2>
                        <span class="font-mono text-[11px] text-[var(--color-ink-muted)]">{{ strtoupper((string) ($article->meta_json['entity_type'] ?? 'ARSIP')) }}</span>
                    </div>
                    <dl class="mt-3 divide-y divide-[var(--color-border-subtle)]/60 text-sm">
                        @foreach ($infobox as $label => $value)
                            <div class="py-2.5">
                                <dt class="text-xs font-medium text-[var(--color-ink-muted)]">{{ ucwords(str_replace('_', ' ', (string) $label)) }}</dt>
                                <dd class="mt-0.5 font-semibold text-white">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>
            @endif

            @if (! empty($toc))
                <nav aria-label="Daftar Isi Artikel" class="rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-5 lg:sticky lg:top-20">
                    <h2 class="font-[family-name:var(--font-hud)] text-xs font-bold tracking-wider text-[var(--color-ink)] uppercase">Daftar Isi</h2>
                    <ul class="mt-3 space-y-2 text-sm">
                        @foreach ($toc as $item)
                            <li class="{{ $item['level'] === 3 ? 'pl-3.5 text-xs' : '' }}">
                                <a href="#{{ $item['id'] }}" class="block text-[var(--color-ink-muted)] transition hover:text-[var(--color-cyan)]">
                                    {{ $item['text'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>
            @endif

            <x-affiliate-card :slot-item="$sidebarSlot" />
            <x-ad-slot format="sidebar" label="Iklan Sidebar Detail Artikel" />

            @if ($relatedArticles->isNotEmpty())
                <section class="rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-5">
                    <h2 class="font-[family-name:var(--font-hud)] text-xs font-bold tracking-wider text-[var(--color-ink)] uppercase">Artikel Terkait</h2>
                    <ul class="mt-3 divide-y divide-[var(--color-border-subtle)]/60">
                        @foreach ($relatedArticles as $rel)
                            <li class="py-3 first:pt-0 last:pb-0">
                                <a href="{{ $rel->publicUrl() }}" class="block text-sm font-semibold leading-snug text-[var(--color-ink-secondary)] hover:text-[var(--color-cyan)]">
                                    {{ $rel->title }}
                                </a>
                                <p class="mt-1 text-xs text-[var(--color-ink-muted)]">{{ ($rel->published_at ?? $rel->created_at)?->translatedFormat('d M Y') }}</p>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </aside>
    </div>
</x-app-layout>
