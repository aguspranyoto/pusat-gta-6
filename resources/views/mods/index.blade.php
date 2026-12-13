<x-app-layout
    title="Direktori Kurasi Mod GTA 6 PC"
    description="Katalog mod GTA 6 PC terkurasi berbahasa Indonesia: kendaraan lokal, preset grafis, script gameplay, map add-on, dan QoL melalui tautan eksternal tepercaya."
    :robots="$robots"
    :json-ld="$jsonLd"
>
    <x-breadcrumb :items="[['label' => 'Direktori Mod']]" />

    <div class="flex flex-col gap-4 border-b border-[var(--color-border-subtle)] pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Direktori Kurasi Mod PC</h1>
            <p class="mt-2 max-w-2xl text-sm text-[var(--color-ink-muted)]">Semua mod dikurasi moderator dan diarahkan langsung ke repositori resmi kreator (GitHub, Nexus Mods, Google Drive, MediaFire). Zero Direct Mod Hosting.</p>
        </div>
        <a href="{{ route('mods.create') }}" class="inline-flex min-h-11 shrink-0 items-center justify-center rounded-lg bg-[var(--color-vice)] px-5 text-sm font-semibold text-white hover:bg-[var(--color-vice-light)]">
            + Ajukan Mod (+25 pts)
        </a>
    </div>

    {{-- Filter & Search --}}
    <div class="mt-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('mods.index', ['urut' => $sort, 'q' => $search]) }}" class="inline-flex min-h-10 items-center rounded-lg border px-3.5 text-xs font-semibold {{ $activeCategory === null ? 'border-[var(--color-cyan)] bg-cyan-950/60 text-cyan-200' : 'border-[var(--color-border-subtle)] bg-[var(--color-surface)] text-[var(--color-ink-secondary)]' }}">
                Semua Kategori
            </a>
            @foreach ($categories as $cat)
                <a href="{{ route('mods.index', ['kategori' => $cat->value, 'urut' => $sort, 'q' => $search]) }}" class="inline-flex min-h-10 items-center rounded-lg border px-3.5 text-xs font-semibold {{ $activeCategory === $cat ? 'border-[var(--color-cyan)] bg-cyan-950/60 text-cyan-200' : 'border-[var(--color-border-subtle)] bg-[var(--color-surface)] text-[var(--color-ink-secondary)]' }}">
                    {{ $cat->label() }}
                </a>
            @endforeach
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('mods.index', ['kategori' => $activeCategory?->value, 'urut' => 'terbaru', 'q' => $search]) }}" class="rounded-lg px-3 py-2 text-xs font-semibold {{ $sort === 'terbaru' ? 'bg-[var(--color-surface-elevated)] text-[var(--color-cyan)]' : 'text-[var(--color-ink-muted)]' }}">Terbaru</a>
            <a href="{{ route('mods.index', ['kategori' => $activeCategory?->value, 'urut' => 'populer', 'q' => $search]) }}" class="rounded-lg px-3 py-2 text-xs font-semibold {{ $sort === 'populer' ? 'bg-[var(--color-surface-elevated)] text-[var(--color-cyan)]' : 'text-[var(--color-ink-muted)]' }}">Terpopuler</a>
            <form method="GET" action="{{ route('mods.index') }}" class="flex gap-2">
                @if ($activeCategory)
                    <input type="hidden" name="kategori" value="{{ $activeCategory->value }}">
                @endif
                <input type="hidden" name="urut" value="{{ $sort }}">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari mod..." class="min-h-10 w-44 rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-surface)] px-3 text-xs text-white">
                <button type="submit" class="min-h-10 rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-surface-elevated)] px-3 text-xs font-semibold text-white">Cari</button>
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
                    <article class="group flex flex-col overflow-hidden rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] transition hover:border-[var(--color-cyan)]/60">
                        <a href="{{ route('mods.show', $mod) }}" class="relative block aspect-video overflow-hidden bg-[#070811]">
                            <img
                                src="{{ $mod->coverUrl() ?: asset('images/og-default.jpg') }}"
                                alt="{{ $mod->title }}"
                                loading="lazy"
                                width="640"
                                height="360"
                                class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                            >
                            <span class="absolute left-3 top-3 rounded-md bg-[#090a14]/85 px-2 py-0.5 font-[family-name:var(--font-hud)] text-[11px] font-semibold text-[var(--color-vice-light)]">
                                {{ $mod->category->label() }}
                            </span>
                            <span class="absolute right-3 top-3 rounded-md bg-emerald-950/90 px-2 py-0.5 font-[family-name:var(--font-hud)] text-[11px] font-semibold text-emerald-300">
                                {{ $mod->external_host }}
                            </span>
                        </a>
                        <div class="flex flex-1 flex-col p-5">
                            <h2 class="text-lg font-bold leading-snug text-white group-hover:text-[var(--color-cyan)]">
                                <a href="{{ route('mods.show', $mod) }}">{{ $mod->title }}</a>
                            </h2>
                            <p class="mt-1 text-xs text-[var(--color-ink-muted)]">Kreator asli: <strong class="text-[var(--color-ink-secondary)]">{{ $mod->creator_name }}</strong></p>
                            <p class="mt-2.5 line-clamp-2 text-sm text-[var(--color-ink-muted)]">{{ $mod->summary }}</p>

                            <div class="mt-auto flex items-center justify-between border-t border-[var(--color-border-subtle)]/60 pt-3.5 mt-4 text-xs text-[var(--color-ink-muted)]">
                                <span class="font-mono">{{ $mod->game_version }}</span>
                                <span class="font-[family-name:var(--font-hud)] font-semibold text-white tabular-nums">{{ number_format($mod->downloads_count) }} klik unduh</span>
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
