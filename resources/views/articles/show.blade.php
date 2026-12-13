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
            <header class="border-b border-[var(--border)] pb-6">
                <div class="flex flex-wrap items-center gap-3 font-mono text-xs text-[var(--quiet)]">
                    <a href="{{ route('articles.index', $section) }}" class="koval-tag koval-tag--solid">
                        {{ strtoupper($category->label()) }}
                    </a>
                    <time datetime="{{ ($article->published_at ?? $article->created_at)?->toIso8601String() }}">
                        Terbit {{ ($article->published_at ?? $article->created_at)?->translatedFormat('d F Y') }}
                    </time>
                    <span>&bull; {{ $article->readingTimeMinutes() }} menit baca</span>
                    <span class="tabular-nums">&bull; {{ number_format($article->views_count) }} tayang</span>
                </div>

                <h1 class="mt-4 text-2xl font-bold leading-tight tracking-tight text-[var(--ink)] sm:text-4xl">
                    {{ $article->title }}
                </h1>
                <p class="mt-3 text-base leading-relaxed text-[var(--body)]">{{ $article->excerpt }}</p>

                <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-[var(--hairline)] pt-5">
                    <a href="{{ route('profile.show', $article->author->username) }}" class="group flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center border border-[var(--ink)] bg-[var(--ink)] font-mono text-xs font-bold text-[var(--ground)]">
                            {{ $article->author->initials() }}
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-[var(--ink)]"><span class="koval-link">{{ $article->author->name }}</span></p>
                            <x-badge-rank :points="$article->author->reputation_points" />
                        </div>
                    </a>

                    {{-- Quick Share Buttons --}}
                    <div x-data="{ copied: false }" class="flex flex-wrap items-center gap-2">
                        <a
                            href="https://wa.me/?text={{ urlencode($article->title.' — '.$article->publicUrl()) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="cut-button cut-button--ghost !min-h-9 !px-3 !py-1.5 !text-xs"
                        >
                            WhatsApp &#8599;
                        </a>
                        <a
                            href="https://x.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode($article->publicUrl()) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="cut-button cut-button--ghost !min-h-9 !px-3 !py-1.5 !text-xs"
                        >
                            Bagikan X &#8599;
                        </a>
                        <button
                            type="button"
                            @click="navigator.clipboard.writeText('{{ $article->publicUrl() }}'); copied = true; setTimeout(() => copied = false, 2000)"
                            class="cut-button cut-button--ghost !min-h-9 !px-3 !py-1.5 !text-xs"
                        >
                            <span x-show="!copied">Salin tautan</span>
                            <span x-show="copied" x-cloak>Tersalin</span>
                        </button>
                    </div>
                </div>
            </header>

            @if ($article->thumbnailUrl())
                <figure class="mt-6 border border-[var(--border)] bg-[var(--light)]">
                    <img
                        src="{{ $article->thumbnailUrl() }}"
                        alt="{{ $article->title }}"
                        width="1280"
                        height="720"
                        class="aspect-video w-full object-cover grayscale"
                    >
                </figure>
            @endif

            {{-- Mobile Infobox --}}
            @if (! empty($infobox))
                <section aria-label="Ringkasan Data Arsip" class="koval-sheet--dashed mt-6 p-5 lg:hidden">
                    <h2 class="koval-label">Arsip Data Leonida</h2>
                    <dl class="mt-3 divide-y divide-[var(--hairline)] text-sm">
                        @foreach ($infobox as $label => $value)
                            <div class="flex justify-between gap-4 py-2">
                                <dt class="font-mono text-xs text-[var(--quiet)]">{{ ucwords(str_replace('_', ' ', (string) $label)) }}</dt>
                                <dd class="text-right font-semibold text-[var(--ink)]">{{ $value }}</dd>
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
                <section class="koval-sheet--dashed mt-8 p-5">
                    <h2 class="koval-label">Sumber Referensi</h2>
                    <ul class="mt-3 divide-y divide-[var(--hairline)] text-sm">
                        @foreach ($sources as $src)
                            @if (! empty($src['url']) && ! empty($src['label']))
                                <li class="py-2.5 first:pt-0 last:pb-0">
                                    <a href="{{ $src['url'] }}" target="_blank" rel="noopener noreferrer" class="group flex items-center justify-between gap-4">
                                        <span class="koval-link font-medium text-[var(--ink)]">{{ $src['label'] }}</span>
                                        <span class="font-mono text-xs text-[var(--ink)]" aria-hidden="true">&#8599;</span>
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
            <div class="koval-sheet mt-8 p-6">
                <p class="koval-label">Diskusi Lanjutan</p>
                <h2 class="mt-2 text-lg font-bold text-[var(--ink)]">Bahas Topik Ini di Forum PusatGTA6.id</h2>
                <p class="mt-1 text-sm text-[var(--body)]">Punya teori tambahan, koreksi lore, atau kendala saat mencoba panduan ini? Mulai diskusi bersama komunitas.</p>
                <a href="{{ route('forum.threads.create') }}" class="cut-button mt-5">
                    <span>Buat thread diskusi</span>
                    <span aria-hidden="true">&#8599;</span>
                </a>
            </div>
        </article>

        {{-- DOSSIER SIDEBAR (INFOBOX + STICKY TOC + AFFILIATE + RELATED) --}}
        <aside class="space-y-6 lg:col-span-4">
            @if (! empty($infobox))
                <section aria-label="Dossier Infobox" class="koval-sheet--dashed hidden p-5 lg:block">
                    <div class="flex items-center justify-between border-b border-[var(--hairline)] pb-3">
                        <h2 class="koval-label">Dossier Ensiklopedia</h2>
                        <span class="font-mono text-[11px] text-[var(--quiet)]">{{ strtoupper((string) ($article->meta_json['entity_type'] ?? 'ARSIP')) }}</span>
                    </div>
                    <dl class="mt-3 divide-y divide-[var(--hairline)] text-sm">
                        @foreach ($infobox as $label => $value)
                            <div class="py-2.5">
                                <dt class="font-mono text-[11px] text-[var(--quiet)] uppercase">{{ ucwords(str_replace('_', ' ', (string) $label)) }}</dt>
                                <dd class="mt-0.5 font-semibold text-[var(--ink)]">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>
            @endif

            @if (! empty($toc))
                <nav aria-label="Daftar Isi Artikel" class="koval-sheet p-5 lg:sticky lg:top-20 lg:flex lg:max-h-[calc(100vh-7rem)] lg:flex-col">
                    <h2 class="koval-label shrink-0 border-b border-[var(--hairline)] pb-2.5">Daftar Isi</h2>
                    <ul class="mt-3 space-y-2 text-sm lg:min-h-0 lg:overflow-y-auto lg:pr-1">
                        @foreach ($toc as $item)
                            <li class="{{ $item['level'] === 3 ? 'pl-3.5 text-xs' : '' }}">
                                <a href="#{{ $item['id'] }}" class="koval-link text-[var(--body)] hover:text-[var(--ink)]">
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
                <section class="koval-sheet--dashed p-5">
                    <h2 class="koval-label border-b border-[var(--hairline)] pb-2.5">Artikel Terkait</h2>
                    <ul class="mt-1 divide-y divide-[var(--hairline)]">
                        @foreach ($relatedArticles as $rel)
                            <li class="py-3 first:pt-2 last:pb-0">
                                <a href="{{ $rel->publicUrl() }}" class="group flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <span class="koval-link text-sm font-semibold leading-snug text-[var(--ink)]">
                                            {{ $rel->title }}
                                        </span>
                                        <p class="mt-1 font-mono text-[11px] text-[var(--quiet)]">{{ ($rel->published_at ?? $rel->created_at)?->translatedFormat('d M Y') }}</p>
                                    </div>
                                    <span class="shrink-0 font-mono text-sm text-[var(--ink)]" aria-hidden="true">&#8599;</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </aside>
    </div>
</x-app-layout>
