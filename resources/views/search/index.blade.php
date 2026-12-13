<x-app-layout
    :title="$query !== '' ? 'Pencarian: '.$query : 'Cari Konten'"
    description="Cari berita, ensiklopedia lore, panduan misi, kode cheat, diskusi forum, mod PC, dan galeri fan art GTA 6 di PusatGTA6.id."
    robots="noindex, follow"
>
    <div class="mx-auto max-w-4xl">
        <x-breadcrumb :items="[['label' => 'Pencarian']]" />

        <h1 class="text-3xl font-bold text-white">Pencarian Portal PusatGTA6.id</h1>
        <p class="mt-1 text-sm text-[var(--color-ink-muted)]">Temukan artikel lore, panduan misi, thread forum, mod terkurasi, dan galeri karya dalam satu tempat.</p>

        <form method="GET" action="{{ route('search.index') }}" class="mt-6 flex flex-col gap-3 sm:flex-row">
            <input type="hidden" name="tipe" value="{{ $type }}">
            <label for="q" class="sr-only">Kata kunci pencarian</label>
            <input
                id="q"
                type="search"
                name="q"
                value="{{ $query }}"
                placeholder="Cari Lucia, kode cheat PS5, mod livery, spesifikasi PC..."
                class="min-h-12 flex-1 rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] px-4 text-sm text-white placeholder-[var(--color-ink-muted)] focus:border-[var(--color-cyan)] focus:outline-none"
            >
            <button type="submit" class="inline-flex min-h-12 items-center justify-center rounded-xl bg-[var(--color-vice)] px-6 text-sm font-semibold text-white hover:bg-[var(--color-vice-light)]">
                Cari
            </button>
        </form>

        {{-- Filter Tabs --}}
        <div class="mt-5 flex flex-wrap gap-2">
            @foreach (['semua' => 'Semua', 'artikel' => 'Artikel & Lore', 'forum' => 'Forum', 'mod' => 'Mod PC', 'galeri' => 'Galeri'] as $tabKey => $tabLabel)
                <a
                    href="{{ route('search.index', ['q' => $query, 'tipe' => $tabKey]) }}"
                    class="inline-flex min-h-10 items-center rounded-lg border px-3.5 text-xs font-semibold transition {{ $type === $tabKey ? 'border-[var(--color-cyan)] bg-cyan-950/60 text-cyan-200' : 'border-[var(--color-border-subtle)] bg-[var(--color-surface)] text-[var(--color-ink-secondary)] hover:text-white' }}"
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
                <p class="text-sm text-[var(--color-ink-muted)]">Menampilkan <strong class="text-white">{{ $totalCount }}</strong> hasil untuk <strong class="text-[var(--color-cyan)]">&quot;{{ $query }}&quot;</strong>.</p>

                @if ($articles->isNotEmpty())
                    <section>
                        <h2 class="text-lg font-bold text-white">Artikel, Lore, Panduan &amp; Cheat</h2>
                        <div class="mt-3 divide-y divide-[var(--color-border-subtle)] rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)]">
                            @foreach ($articles as $article)
                                <a href="{{ $article->publicUrl() }}" class="block p-4 transition hover:bg-[var(--color-surface-elevated)]/60">
                                    <span class="font-[family-name:var(--font-hud)] text-xs font-semibold text-[var(--color-cyan)]">{{ $article->category->label() }}</span>
                                    <h3 class="mt-1 font-semibold text-white">{{ $article->title }}</h3>
                                    <p class="mt-1 line-clamp-2 text-xs text-[var(--color-ink-muted)]">{{ $article->excerpt }}</p>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                @if ($threads->isNotEmpty())
                    <section>
                        <h2 class="text-lg font-bold text-white">Diskusi Forum</h2>
                        <div class="mt-3 divide-y divide-[var(--color-border-subtle)] rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)]">
                            @foreach ($threads as $thread)
                                <a href="{{ $thread->canonicalUrl() }}" class="block p-4 transition hover:bg-[var(--color-surface-elevated)]/60">
                                    <span class="text-xs text-[var(--color-cyan)]">{{ $thread->category->name }}</span>
                                    <h3 class="mt-1 font-semibold text-white">{{ $thread->title }}</h3>
                                    <p class="mt-1 text-xs text-[var(--color-ink-muted)]">oleh {{ $thread->user->name }} &bull; {{ $thread->replies_count }} balasan</p>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                @if ($mods->isNotEmpty())
                    <section>
                        <h2 class="text-lg font-bold text-white">Direktori Mod PC</h2>
                        <div class="mt-3 divide-y divide-[var(--color-border-subtle)] rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)]">
                            @foreach ($mods as $mod)
                                <a href="{{ route('mods.show', $mod) }}" class="block p-4 transition hover:bg-[var(--color-surface-elevated)]/60">
                                    <span class="text-xs text-emerald-300">{{ $mod->category->label() }} • {{ $mod->external_host }}</span>
                                    <h3 class="mt-1 font-semibold text-white">{{ $mod->title }}</h3>
                                    <p class="mt-1 line-clamp-2 text-xs text-[var(--color-ink-muted)]">{{ $mod->summary }}</p>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                @if ($fanArts->isNotEmpty())
                    <section>
                        <h2 class="text-lg font-bold text-white">Galeri Fan Art</h2>
                        <div class="mt-3 grid gap-4 sm:grid-cols-3">
                            @foreach ($fanArts as $art)
                                <a href="{{ route('gallery.show', $art) }}" class="overflow-hidden rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)]">
                                    <img src="{{ $art->imageUrl() }}" alt="{{ $art->title }}" loading="lazy" class="aspect-video w-full object-cover">
                                    <div class="p-3">
                                        <h3 class="truncate text-sm font-semibold text-white">{{ $art->title }}</h3>
                                        <p class="text-xs text-[var(--color-ink-muted)]">{{ $art->user->name }}</p>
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
