<x-app-layout
    title="Direktori Kurasi Mod GTA 6 PC"
    description="Katalog mod GTA 6 PC terkurasi berbahasa Indonesia: kendaraan lokal, preset grafis, script gameplay, map add-on, dan QoL melalui tautan eksternal tepercaya."
    :robots="$robots"
    :json-ld="$jsonLd"
>
    <x-breadcrumb :items="[['label' => 'Direktori Mod']]" />

    <div class="flex flex-col gap-4 border-b border-[var(--border)] pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="koval-label">/mods &bull; Zero Direct Hosting</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-[var(--ink)]">Direktori Kurasi Mod PC</h1>
            <p class="mt-2 max-w-2xl text-sm text-[var(--body)]">Semua mod dikurasi moderator dan diarahkan langsung ke repositori resmi kreator (GitHub, Nexus Mods, Google Drive, MediaFire). Zero Direct Mod Hosting.</p>
        </div>
        <a href="{{ route('mods.create') }}" class="cut-button shrink-0">
            <span>Ajukan mod (+25 pts)</span>
            <span aria-hidden="true">&#8599;</span>
        </a>
    </div>

    {{-- Filter & Search --}}
    <div class="mt-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex flex-wrap gap-2">
            <a
                href="{{ route('mods.index', ['urut' => $sort, 'q' => $search]) }}"
                class="inline-flex min-h-10 items-center border px-3.5 font-mono text-xs font-medium transition-colors {{ $activeCategory === null ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--border)] bg-[var(--ground)] text-[var(--ink)] hover:bg-[var(--light)]' }}"
            >
                Semua Kategori
            </a>
            @foreach ($categories as $cat)
                <a
                    href="{{ route('mods.index', ['kategori' => $cat->value, 'urut' => $sort, 'q' => $search]) }}"
                    class="inline-flex min-h-10 items-center border px-3.5 font-mono text-xs font-medium transition-colors {{ $activeCategory === $cat ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--border)] bg-[var(--ground)] text-[var(--ink)] hover:bg-[var(--light)]' }}"
                >
                    {{ $cat->label() }}
                </a>
            @endforeach
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('mods.index', ['kategori' => $activeCategory?->value, 'urut' => 'terbaru', 'q' => $search]) }}" class="border px-3 py-2 font-mono text-xs {{ $sort === 'terbaru' ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--hairline)] text-[var(--quiet)] hover:text-[var(--ink)]' }}">Terbaru</a>
            <a href="{{ route('mods.index', ['kategori' => $activeCategory?->value, 'urut' => 'populer', 'q' => $search]) }}" class="border px-3 py-2 font-mono text-xs {{ $sort === 'populer' ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--hairline)] text-[var(--quiet)] hover:text-[var(--ink)]' }}">Terpopuler</a>
            <form method="GET" action="{{ route('mods.index') }}" class="flex gap-2">
                @if ($activeCategory)
                    <input type="hidden" name="kategori" value="{{ $activeCategory->value }}">
                @endif
                <input type="hidden" name="urut" value="{{ $sort }}">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari mod..." class="koval-input !min-h-10 w-44">
                <button type="submit" class="cut-button cut-button--ghost !min-h-10 !px-3.5 !text-xs">Cari</button>
            </form>
        </div>
    </div>

    <div class="mt-8">
        @if ($mods->isEmpty())
            <x-empty-state
                title="Belum ada mod di filter ini"
                description="Punya mod favorit bernuansa lokal Indonesia atau utilitas GTA 6 PC? Ajukan untuk dikurasi tim kami!"
                :action-url="route('mods.create')"
                action-label="Ajukan Mod Sekarang"
            />
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($mods as $mod)
                    <article class="koval-sheet group flex flex-col">
                        <a href="{{ route('mods.show', $mod) }}" class="relative block aspect-video overflow-hidden border-b border-[var(--hairline)] bg-[var(--light)]">
                            <img
                                src="{{ $mod->coverUrl() ?: asset('images/og-default.jpg') }}"
                                alt="{{ $mod->title }}"
                                loading="lazy"
                                width="640"
                                height="360"
                                class="h-full w-full object-cover grayscale transition duration-300 group-hover:scale-[1.03]"
                            >
                            <span class="koval-tag absolute left-3 top-3">
                                {{ strtoupper($mod->category->label()) }}
                            </span>
                            <span class="koval-tag koval-tag--solid absolute right-3 top-3">
                                {{ $mod->external_host }}
                            </span>
                        </a>
                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-start justify-between gap-3">
                                <h2 class="text-lg font-bold leading-snug text-[var(--ink)]">
                                    <a href="{{ route('mods.show', $mod) }}" class="koval-link">{{ $mod->title }}</a>
                                </h2>
                                <a href="{{ route('mods.show', $mod) }}" class="shrink-0 font-mono text-sm text-[var(--ink)]" aria-label="Buka {{ $mod->title }}">&#8599;</a>
                            </div>
                            <p class="mt-1 font-mono text-xs text-[var(--quiet)]">Kreator asli: <strong class="text-[var(--ink)]">{{ $mod->creator_name }}</strong></p>
                            <p class="mt-2.5 line-clamp-2 text-sm text-[var(--body)]">{{ $mod->summary }}</p>

                            <div class="mt-auto flex items-center justify-between border-t border-[var(--hairline)] pt-3.5 mt-4 font-mono text-xs text-[var(--quiet)]">
                                <span>{{ $mod->game_version }}</span>
                                <span class="font-semibold text-[var(--ink)] tabular-nums">{{ number_format($mod->downloads_count) }} klik unduh</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">{{ $mods->links() }}</div>
        @endif
    </div>

    <div class="mt-10">
        <x-ad-slot format="horizontal" label="Iklan Katalog Mod" />
    </div>
</x-app-layout>
