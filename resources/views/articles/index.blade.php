<x-app-layout
    :title="$category->label().' GTA 6'"
    :description="$category->description()"
    :canonical="route('articles.index', $section)"
    :json-ld="$jsonLd"
>
    <x-breadcrumb :items="[['label' => $category->label()]]" />

    <div class="flex flex-col gap-4 border-b border-[var(--border)] pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="koval-label">/{{ $section }}</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-[var(--ink)]">{{ $category->label() }}</h1>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-[var(--body)]">{{ $category->description() }}</p>
        </div>

        <nav aria-label="Kategori Artikel" class="flex flex-wrap gap-2">
            @foreach (\App\Enums\ArticleCategory::cases() as $cat)
                <a
                    href="{{ route('articles.index', $cat->urlSection()) }}"
                    class="inline-flex min-h-10 items-center border px-3.5 font-mono text-xs font-medium transition-colors {{ $cat === $category ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--border)] bg-[var(--ground)] text-[var(--ink)] hover:bg-[var(--light)]' }}"
                >
                    /{{ $cat->urlSection() }}
                </a>
            @endforeach
        </nav>
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-12">
        <div class="min-w-0 lg:col-span-8">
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
                        <article class="koval-sheet group flex min-w-0 flex-col">
                            <a href="{{ $article->publicUrl() }}" class="relative block aspect-video overflow-hidden border-b border-[var(--hairline)] bg-[var(--light)]">
                                <img
                                    src="{{ $article->thumbnailUrl() ?: asset('images/og-default.jpg') }}"
                                    alt="{{ $article->title }}"
                                    loading="lazy"
                                    width="640"
                                    height="360"
                                    class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                                >
                            </a>
                            <div class="flex flex-1 flex-col p-5">
                                <div class="flex items-center justify-between gap-2 font-mono text-[11px] text-[var(--quiet)]">
                                    <span>{{ strtoupper($article->category->shortLabel()) }} &bull;
                                        <time datetime="{{ ($article->published_at ?? $article->created_at)?->toDateString() }}">
                                            {{ ($article->published_at ?? $article->created_at)?->translatedFormat('d M Y') }}
                                        </time>
                                    </span>
                                    <span aria-hidden="true">&#8599;</span>
                                </div>
                                <h2 class="mt-2 text-lg font-bold leading-snug text-[var(--ink)]">
                                    <a href="{{ $article->publicUrl() }}" class="koval-link">{{ $article->title }}</a>
                                </h2>
                                <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-[var(--body)]">{{ $article->excerpt }}</p>
                                <div class="mt-auto flex items-center justify-between border-t border-[var(--hairline)] pt-4 mt-4 font-mono text-xs text-[var(--quiet)]">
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

        <aside class="min-w-0 space-y-6 lg:col-span-4">
            <x-affiliate-card :slot-item="$sidebarSlot" />
            <x-ad-slot format="sidebar" label="Iklan Sidebar Artikel" />
            <div class="koval-sheet--dashed p-5">
                <p class="koval-label">Forum Komunitas</p>
                <h2 class="mt-2 text-base font-bold text-[var(--ink)]">Punya Pertanyaan Misi atau Teori?</h2>
                <p class="mt-1.5 text-sm text-[var(--body)]">Diskusikan langsung dengan sesama pemain GTA 6 Indonesia di forum komunitas.</p>
                <a href="{{ route('forum.index') }}" class="cut-button mt-4 w-full">
                    <span>Buka forum diskusi</span>
                    <span aria-hidden="true">&#8599;</span>
                </a>
            </div>
        </aside>
    </div>
</x-app-layout>
