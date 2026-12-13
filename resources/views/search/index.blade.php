<x-app-layout
    :title="$query !== '' ? 'Pencarian: '.$query : 'Cari Konten'"
    description="Cari berita, ensiklopedia lore, panduan misi, kode cheat, diskusi forum, mod PC, dan galeri fan art GTA 6 di PusatGTA6.id."
    robots="noindex, follow"
>
    <div class="mx-auto max-w-4xl">
        <x-breadcrumb :items="[['label' => 'Pencarian']]" />

        <p class="koval-label">/cari</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-[var(--ink)]">Pencarian Portal PusatGTA6.id</h1>
        <p class="mt-1 text-sm text-[var(--body)]">Temukan artikel lore, panduan misi, thread forum, mod terkurasi, dan galeri karya dalam satu tempat.</p>

        <form method="GET" action="{{ route('search.index') }}" class="mt-6 flex flex-col gap-3 sm:flex-row">
            <input type="hidden" name="tipe" value="{{ $type }}">
            <label for="q" class="sr-only">Kata kunci pencarian</label>
            <input
                id="q"
                type="search"
                name="q"
                value="{{ $query }}"
                placeholder="Cari Lucia, kode cheat PS5, mod livery, spesifikasi PC..."
                class="koval-input min-h-12 flex-1"
            >
            <button type="submit" class="cut-button min-h-12 shrink-0">
                <span>Cari arsip</span>
                <span aria-hidden="true">&#8599;</span>
            </button>
        </form>

        {{-- Filter Tabs --}}
        <div class="mt-5 flex flex-wrap gap-2">
            @foreach (['semua' => 'Semua', 'artikel' => 'Artikel & Lore', 'forum' => 'Forum', 'mod' => 'Mod PC', 'galeri' => 'Galeri'] as $tabKey => $tabLabel)
                <a
                    href="{{ route('search.index', ['q' => $query, 'tipe' => $tabKey]) }}"
                    class="inline-flex min-h-10 items-center border px-3.5 font-mono text-xs font-medium transition-colors {{ $type === $tabKey ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--border)] bg-[var(--ground)] text-[var(--ink)] hover:bg-[var(--light)]' }}"
                >
                    {{ $tabLabel }}
                </a>
            @endforeach
        </div>

        <div class="mt-8 space-y-8">
            @if (mb_strlen($query) < 2)
                <x-empty-state
                    title="Masukkan minimal 2 karakter"
                    description="Ketik nama karakter, lokasi Leonida, kode cheat, atau topik forum yang ingin Anda temukan."
                />
            @elseif ($totalCount === 0)
                <x-empty-state
                    title="Tidak ada hasil untuk &quot;{{ $query }}&quot;"
                    description="Coba kata kunci yang lebih umum atau ajukan pertanyaan langsung di Forum Komunitas."
                    :action-url="route('forum.threads.create')"
                    action-label="Tanya di Forum"
                />
            @else
                <p class="font-mono text-xs text-[var(--quiet)]">
                    Menampilkan <strong class="text-[var(--ink)]">{{ $totalCount }}</strong> hasil untuk <strong class="text-[var(--ink)]">&quot;{{ $query }}&quot;</strong>.
                </p>

                @if ($articles->isNotEmpty())
                    <section>
                        <h2 class="koval-label">Artikel, Lore, Panduan &amp; Cheat</h2>
                        <div class="koval-sheet mt-3 divide-y divide-[var(--hairline)]">
                            @foreach ($articles as $article)
                                <a href="{{ $article->publicUrl() }}" class="group flex items-start justify-between gap-4 p-4 transition-colors hover:bg-[var(--light)]">
                                    <div class="min-w-0">
                                        <span class="font-mono text-[11px] text-[var(--quiet)] uppercase">{{ $article->category->label() }}</span>
                                        <h3 class="mt-1 font-semibold text-[var(--ink)]"><span class="koval-link">{{ $article->title }}</span></h3>
                                        <p class="mt-1 line-clamp-2 text-xs text-[var(--body)]">{{ $article->excerpt }}</p>
                                    </div>
                                    <span class="shrink-0 font-mono text-sm text-[var(--ink)]" aria-hidden="true">&#8599;</span>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                @if ($threads->isNotEmpty())
                    <section>
                        <h2 class="koval-label">Diskusi Forum</h2>
                        <div class="koval-sheet mt-3 divide-y divide-[var(--hairline)]">
                            @foreach ($threads as $thread)
                                <a href="{{ $thread->canonicalUrl() }}" class="group flex items-start justify-between gap-4 p-4 transition-colors hover:bg-[var(--light)]">
                                    <div class="min-w-0">
                                        <span class="font-mono text-[11px] text-[var(--quiet)] uppercase">{{ $thread->category->name }}</span>
                                        <h3 class="mt-1 font-semibold text-[var(--ink)]"><span class="koval-link">{{ $thread->title }}</span></h3>
                                        <p class="mt-1 font-mono text-xs text-[var(--quiet)]">oleh {{ $thread->user->name }} &bull; {{ $thread->replies_count }} balasan</p>
                                    </div>
                                    <span class="shrink-0 font-mono text-sm text-[var(--ink)]" aria-hidden="true">&#8599;</span>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                @if ($mods->isNotEmpty())
                    <section>
                        <h2 class="koval-label">Direktori Mod PC</h2>
                        <div class="koval-sheet mt-3 divide-y divide-[var(--hairline)]">
                            @foreach ($mods as $mod)
                                <a href="{{ route('mods.show', $mod) }}" class="group flex items-start justify-between gap-4 p-4 transition-colors hover:bg-[var(--light)]">
                                    <div class="min-w-0">
                                        <span class="font-mono text-[11px] text-[var(--quiet)] uppercase">{{ $mod->category->label() }} &bull; {{ $mod->external_host }}</span>
                                        <h3 class="mt-1 font-semibold text-[var(--ink)]"><span class="koval-link">{{ $mod->title }}</span></h3>
                                        <p class="mt-1 line-clamp-2 text-xs text-[var(--body)]">{{ $mod->summary }}</p>
                                    </div>
                                    <span class="shrink-0 font-mono text-sm text-[var(--ink)]" aria-hidden="true">&#8599;</span>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                @if ($fanArts->isNotEmpty())
                    <section>
                        <h2 class="koval-label">Galeri Fan Art</h2>
                        <div class="mt-3 grid gap-4 sm:grid-cols-3">
                            @foreach ($fanArts as $art)
                                <a href="{{ route('gallery.show', $art) }}" class="koval-sheet group block overflow-hidden">
                                    <img src="{{ $art->imageUrl() }}" alt="{{ $art->title }}" loading="lazy" class="aspect-video w-full border-b border-[var(--hairline)] object-cover grayscale">
                                    <div class="flex items-start justify-between gap-2 p-3">
                                        <div class="min-w-0">
                                            <h3 class="truncate text-sm font-semibold text-[var(--ink)]"><span class="koval-link">{{ $art->title }}</span></h3>
                                            <p class="font-mono text-[11px] text-[var(--quiet)]">{{ $art->user->name }}</p>
                                        </div>
                                        <span class="font-mono text-xs text-[var(--ink)]" aria-hidden="true">&#8599;</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
