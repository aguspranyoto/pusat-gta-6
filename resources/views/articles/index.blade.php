<x-app-layout
    :title="$category->label().' GTA 6'"
    :description="$category->description()"
    :canonical="route('articles.index', $section)"
    :json-ld="$jsonLd"
>
    <x-breadcrumb :items="[['label' => $category->label()]]" />

    <div class="flex flex-col gap-4 border-b border-[var(--color-border-subtle)] pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">{{ $category->label() }}</h1>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-[var(--color-ink-muted)]">{{ $category->description() }}</p>
        </div>

        <nav aria-label="Kategori Artikel" class="flex flex-wrap gap-2">
            @foreach (\App\Enums\ArticleCategory::cases() as $cat)
                <a
                    href="{{ route('articles.index', $cat->urlSection()) }}"
                    class="inline-flex min-h-10 items-center rounded-lg border px-3.5 text-xs font-semibold transition {{ $cat === $category ? 'border-[var(--color-cyan)] bg-cyan-950/60 text-cyan-200' : 'border-[var(--color-border-subtle)] bg-[var(--color-surface)] text-[var(--color-ink-secondary)] hover:border-[var(--color-border-strong)]' }}"
                >
                    {{ $cat->shortLabel() }}
                </a>
            @endforeach
        </nav>
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-8">
            @if ($articles->isEmpty())
                <x-empty-state
                    title="Belum ada artikel di kategori ini"
                    description="Tim redaksi sedang menyusun arsip terbaru untuk kategori ini. Jelajahi forum komunitas sementara waktu."
                    :action-url="route('forum.index')"
                    action-label="Buka Forum Komunitas"
                />
            @else
                <div class="grid gap-6 sm:grid-cols-2">
                    @foreach ($articles as $article)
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
                            </a>
                            <div class="flex flex-1 flex-col p-5">
                                <div class="flex items-center gap-2 text-xs text-[var(--color-ink-muted)]">
                                    <span class="font-[family-name:var(--font-hud)] font-semibold text-[var(--color-cyan)]">{{ $article->category->shortLabel() }}</span>
                                    <span>&bull;</span>
                                    <time datetime="{{ ($article->published_at ?? $article->created_at)?->toDateString() }}">
                                        {{ ($article->published_at ?? $article->created_at)?->translatedFormat('d M Y') }}
                                    </time>
                                </div>
                                <h2 class="mt-2 text-lg font-bold leading-snug text-white group-hover:text-[var(--color-cyan)]">
                                    <a href="{{ $article->publicUrl() }}">{{ $article->title }}</a>
                                </h2>
                                <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-[var(--color-ink-muted)]">{{ $article->excerpt }}</p>
                                <div class="mt-auto flex items-center justify-between pt-4 text-xs text-[var(--color-ink-muted)]">
                                    <span>{{ $article->author->name }}</span>
                                    <span class="tabular-nums">{{ number_format($article->views_count) }} tayang</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $articles->links() }}
                </div>
            @endif
        </div>

        <aside class="space-y-6 lg:col-span-4">
            <x-affiliate-card :slot-item="$sidebarSlot" />
            <x-ad-slot format="sidebar" label="Iklan Sidebar Artikel" />
            <div class="rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-5">
                <h2 class="text-base font-bold text-white">Punya Pertanyaan Misi atau Teori?</h2>
                <p class="mt-1.5 text-sm text-[var(--color-ink-muted)]">Diskusikan langsung dengan sesama pemain GTA 6 Indonesia di forum komunitas.</p>
                <a href="{{ route('forum.index') }}" class="mt-4 inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-[var(--color-vice)] px-4 text-sm font-semibold text-white hover:bg-[var(--color-vice-light)]">
                    Buka Forum Diskusi
                </a>
            </div>
        </aside>
    </div>
</x-app-layout>
