<x-app-layout
    title="Galeri Fan Art & Virtual Photography GTA 6"
    description="Pameran ilustrasi digital, poster, 3D render, komik, dan virtual photography GTA 6 karya kreator komunitas Indonesia."
    :robots="$robots"
    :json-ld="$jsonLd"
>
    <x-breadcrumb :items="[['label' => 'Galeri Fan Art']]" />

    <div class="flex flex-col gap-4 border-b border-[var(--color-border-subtle)] pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Galeri Fan Art &amp; Virtual Photography</h1>
            <p class="mt-2 max-w-2xl text-sm text-[var(--color-ink-muted)]">Pameran darkroom karya visual kreator komunitas Leonida Indonesia. Semua unggahan otomatis dioptimalkan ke WebP.</p>
        </div>
        <a href="{{ route('gallery.create') }}" class="inline-flex min-h-11 shrink-0 items-center justify-center rounded-lg bg-[var(--color-vice)] px-5 text-sm font-semibold text-white hover:bg-[var(--color-vice-light)]">
            + Unggah Karya (+15 pts)
        </a>
    </div>

    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('gallery.index', ['urut' => $sort]) }}" class="inline-flex min-h-10 items-center rounded-lg border px-3.5 text-xs font-semibold {{ $activeStyle === null ? 'border-[var(--color-cyan)] bg-cyan-950/60 text-cyan-200' : 'border-[var(--color-border-subtle)] bg-[var(--color-surface)] text-[var(--color-ink-secondary)]' }}">
                Semua Gaya
            </a>
            @foreach ($styles as $style)
                <a href="{{ route('gallery.index', ['gaya' => $style->value, 'urut' => $sort]) }}" class="inline-flex min-h-10 items-center rounded-lg border px-3.5 text-xs font-semibold {{ $activeStyle === $style ? 'border-[var(--color-cyan)] bg-cyan-950/60 text-cyan-200' : 'border-[var(--color-border-subtle)] bg-[var(--color-surface)] text-[var(--color-ink-secondary)]' }}">
                    {{ $style->label() }}
                </a>
            @endforeach
        </div>

        <div class="flex gap-2">
            <a href="{{ route('gallery.index', ['gaya' => $activeStyle?->value, 'urut' => 'terbaru']) }}" class="rounded-lg px-3 py-2 text-xs font-semibold {{ $sort === 'terbaru' ? 'bg-[var(--color-surface-elevated)] text-[var(--color-cyan)]' : 'text-[var(--color-ink-muted)]' }}">Terbaru</a>
            <a href="{{ route('gallery.index', ['gaya' => $activeStyle?->value, 'urut' => 'populer']) }}" class="rounded-lg px-3 py-2 text-xs font-semibold {{ $sort === 'populer' ? 'bg-[var(--color-surface-elevated)] text-[var(--color-cyan)]' : 'text-[var(--color-ink-muted)]' }}">Terpopuler</a>
        </div>
    </div>

    <div class="mt-8">
        @if ($fanArts->isEmpty())
            <x-empty-state
                title="Belum ada karya untuk kategori gaya ini"
                description="Jadilah kreator pertama yang memamerkan ilustrasi atau virtual photography Anda!"
                :action-url="route('gallery.create')"
                action-label="Unggah Karya"
            />
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($fanArts as $art)
                    <article class="group relative overflow-hidden rounded-xl border border-[var(--color-border-subtle)] bg-[#05060c]">
                        <a href="{{ route('gallery.show', $art) }}" class="block aspect-[4/3] overflow-hidden">
                            <img
                                src="{{ $art->imageUrl() }}"
                                alt="{{ $art->title }}"
                                loading="lazy"
                                width="640"
                                height="480"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                            >
                        </a>
                        <div class="p-4">
                            <span class="font-[family-name:var(--font-hud)] text-[11px] font-semibold text-[var(--color-cyan)]">{{ $art->style_category->label() }}</span>
                            <h2 class="mt-1 truncate text-base font-bold text-white">
                                <a href="{{ route('gallery.show', $art) }}" class="hover:text-[var(--color-cyan)]">{{ $art->title }}</a>
                            </h2>
                            <div class="mt-2 flex items-center justify-between text-xs text-[var(--color-ink-muted)]">
                                <a href="{{ route('profile.show', $art->user->username) }}" class="hover:text-white">{{ $art->user->name }}</a>
                                <span class="font-[family-name:var(--font-hud)] font-semibold text-rose-300 tabular-nums">{{ $art->likes_count }} suka</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">{{ $fanArts->links() }}</div>
        @endif
    </div>
</x-app-layout>
