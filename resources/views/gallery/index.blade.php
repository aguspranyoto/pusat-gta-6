<x-app-layout
    title="Galeri Fan Art & Virtual Photography GTA 6"
    description="Pameran ilustrasi digital, poster, 3D render, komik, dan virtual photography GTA 6 karya kreator komunitas Indonesia."
    :robots="$robots"
    :json-ld="$jsonLd"
>
    <x-breadcrumb :items="[['label' => 'Galeri Fan Art']]" />

    <div class="flex flex-col gap-4 border-b border-[var(--border)] pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="koval-label">/galeri</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-[var(--ink)]">Galeri Fan Art &amp; Virtual Photography</h1>
            <p class="mt-2 max-w-2xl text-sm text-[var(--body)]">Pameran karya visual kreator komunitas Leonida Indonesia. Semua unggahan otomatis dioptimalkan ke WebP.</p>
        </div>
        <a href="{{ route('gallery.create') }}" class="cut-button shrink-0">
            <span>Unggah karya (+15 pts)</span>
            <span aria-hidden="true">&#8599;</span>
        </a>
    </div>

    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            <a
                href="{{ route('gallery.index', ['urut' => $sort]) }}"
                class="inline-flex min-h-10 items-center border px-3.5 font-mono text-xs font-medium transition-colors {{ $activeStyle === null ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--border)] bg-[var(--ground)] text-[var(--ink)] hover:bg-[var(--light)]' }}"
            >
                Semua Gaya
            </a>
            @foreach ($styles as $style)
                <a
                    href="{{ route('gallery.index', ['gaya' => $style->value, 'urut' => $sort]) }}"
                    class="inline-flex min-h-10 items-center border px-3.5 font-mono text-xs font-medium transition-colors {{ $activeStyle === $style ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--border)] bg-[var(--ground)] text-[var(--ink)] hover:bg-[var(--light)]' }}"
                >
                    {{ $style->label() }}
                </a>
            @endforeach
        </div>

        <div class="flex gap-2">
            <a href="{{ route('gallery.index', ['gaya' => $activeStyle?->value, 'urut' => 'terbaru']) }}" class="border px-3 py-2 font-mono text-xs {{ $sort === 'terbaru' ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--hairline)] text-[var(--quiet)] hover:text-[var(--ink)]' }}">Terbaru</a>
            <a href="{{ route('gallery.index', ['gaya' => $activeStyle?->value, 'urut' => 'populer']) }}" class="border px-3 py-2 font-mono text-xs {{ $sort === 'populer' ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--hairline)] text-[var(--quiet)] hover:text-[var(--ink)]' }}">Terpopuler</a>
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
                    <article class="koval-sheet group flex flex-col">
                        <a href="{{ route('gallery.show', $art) }}" class="relative block aspect-[4/3] overflow-hidden border-b border-[var(--hairline)] bg-[var(--light)]">
                            <img
                                src="{{ $art->imageUrl() }}"
                                alt="{{ $art->title }}"
                                loading="lazy"
                                width="640"
                                height="480"
                                class="h-full w-full object-cover grayscale transition duration-300 group-hover:scale-[1.03]"
                            >
                            <span class="koval-tag absolute left-3 top-3">
                                {{ $art->style_category->label() }}
                            </span>
                        </a>
                        <div class="flex flex-1 flex-col p-4">
                            <div class="flex items-start justify-between gap-2">
                                <h2 class="text-base font-bold leading-snug text-[var(--ink)]">
                                    <a href="{{ route('gallery.show', $art) }}" class="koval-link">{{ $art->title }}</a>
                                </h2>
                                <a href="{{ route('gallery.show', $art) }}" class="shrink-0 font-mono text-sm text-[var(--ink)]" aria-label="Buka {{ $art->title }}">&#8599;</a>
                            </div>
                            <div class="mt-auto flex items-center justify-between border-t border-[var(--hairline)] pt-3 mt-3 font-mono text-xs text-[var(--quiet)]">
                                <a href="{{ route('profile.show', $art->user->username) }}" class="koval-link text-[var(--ink)]">{{ $art->user->name }}</a>
                                <span class="font-semibold text-[var(--ink)] tabular-nums">{{ $art->likes_count }} suka</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">{{ $fanArts->links() }}</div>
        @endif
    </div>
</x-app-layout>
