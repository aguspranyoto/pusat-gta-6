<x-admin-layout title="Ringkasan Portal & Moderasi">
    {{-- KPI Metric Cards --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <a href="{{ route('admin.mods.index', ['status' => 'pending']) }}" class="koval-sheet--dashed group p-5 transition-colors hover:bg-[var(--light)]">
            <div class="flex items-center justify-between font-mono text-[11px] text-[var(--quiet)] uppercase">
                <span>Antrean Mod Pending</span>
                <span class="text-[var(--ink)]" aria-hidden="true">&#8599;</span>
            </div>
            <p class="koval-mono mt-2 text-3xl font-bold text-[var(--ink)]">{{ $metrics['pending_mods'] }}</p>
        </a>
        <a href="{{ route('admin.fan-arts.index', ['status' => 'pending']) }}" class="koval-sheet--dashed group p-5 transition-colors hover:bg-[var(--light)]">
            <div class="flex items-center justify-between font-mono text-[11px] text-[var(--quiet)] uppercase">
                <span>Antrean Fan Art Pending</span>
                <span class="text-[var(--ink)]" aria-hidden="true">&#8599;</span>
            </div>
            <p class="koval-mono mt-2 text-3xl font-bold text-[var(--ink)]">{{ $metrics['pending_fan_arts'] }}</p>
        </a>
        <a href="{{ route('admin.forum.index') }}" class="koval-sheet--dashed group p-5 transition-colors hover:bg-[var(--light)]">
            <div class="flex items-center justify-between font-mono text-[11px] text-[var(--quiet)] uppercase">
                <span>Laporan Konten Terbuka</span>
                <span class="text-[var(--ink)]" aria-hidden="true">&#8599;</span>
            </div>
            <p class="koval-mono mt-2 text-3xl font-bold text-[var(--ink)]">{{ $metrics['open_reports'] }}</p>
        </a>
        <div class="koval-sheet p-5">
            <p class="font-mono text-[11px] text-[var(--quiet)] uppercase">Anggota / Artikel / Thread</p>
            <p class="koval-mono mt-2 text-xl font-bold text-[var(--ink)]">
                {{ $metrics['users'] }} / {{ $metrics['published_articles'] }} / {{ $metrics['threads'] }}
            </p>
            <p class="mt-1 font-mono text-[11px] text-[var(--quiet)]">{{ $metrics['map_markers'] }} pin Peta Leonida aktif</p>
        </div>
    </div>

    {{-- Admin-Only Maintenance Actions --}}
    @if (auth()->user()->isAdmin())
        <section class="koval-sheet mt-6 flex flex-wrap items-center justify-between gap-4 p-5">
            <div>
                <p class="koval-label">Utilitas Produksi</p>
                <h2 class="mt-1 text-base font-bold text-[var(--ink)]">Utilitas SEO &amp; Cache Hostinger</h2>
                <p class="text-xs text-[var(--body)]">Picu pembuatan ulang <code>sitemap.xml</code> atau bersihkan cache aplikasi &amp; tag LiteSpeed secara instan.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <form method="POST" action="{{ route('admin.sitemap.generate') }}">
                    @csrf
                    <button type="submit" class="cut-button !min-h-10 !text-xs">
                        <span>Regenerasi sitemap.xml</span>
                        <span aria-hidden="true">&#8599;</span>
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.cache.clear') }}">
                    @csrf
                    <button type="submit" class="cut-button cut-button--ghost !min-h-10 !text-xs">
                        Bersihkan Cache Portal
                    </button>
                </form>
            </div>
        </section>
    @endif

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="koval-sheet p-5">
            <div class="flex items-center justify-between border-b border-[var(--hairline)] pb-3">
                <h2 class="koval-label">Mod Menunggu Moderasi</h2>
                <a href="{{ route('admin.mods.index') }}" class="koval-link font-mono text-xs text-[var(--ink)]">Kelola semua &rarr;</a>
            </div>
            <div class="mt-2 divide-y divide-[var(--hairline)]">
                @forelse ($recentPendingMods as $mod)
                    <a href="{{ route('admin.mods.index', ['status' => 'pending']) }}" class="group flex items-center justify-between gap-3 py-3 text-sm">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-[var(--ink)]"><span class="koval-link">{{ $mod->title }}</span></p>
                            <p class="font-mono text-xs text-[var(--quiet)]">{{ $mod->external_host }} &bull; oleh {{ $mod->submitter->name }}</p>
                        </div>
                        <span class="shrink-0 font-mono text-xs text-[var(--ink)]">Tinjau &#8599;</span>
                    </a>
                @empty
                    <p class="py-3 text-sm text-[var(--quiet)]">Antrean mod bersih.</p>
                @endforelse
            </div>
        </section>

        <section class="koval-sheet p-5">
            <div class="flex items-center justify-between border-b border-[var(--hairline)] pb-3">
                <h2 class="koval-label">Fan Art Menunggu Moderasi</h2>
                <a href="{{ route('admin.fan-arts.index') }}" class="koval-link font-mono text-xs text-[var(--ink)]">Kelola semua &rarr;</a>
            </div>
            <div class="mt-2 divide-y divide-[var(--hairline)]">
                @forelse ($recentPendingFanArts as $art)
                    <a href="{{ route('admin.fan-arts.index', ['status' => 'pending']) }}" class="group flex items-center justify-between gap-3 py-3 text-sm">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-[var(--ink)]"><span class="koval-link">{{ $art->title }}</span></p>
                            <p class="font-mono text-xs text-[var(--quiet)]">{{ $art->style_category->label() }} &bull; oleh {{ $art->user->name }}</p>
                        </div>
                        <span class="shrink-0 font-mono text-xs text-[var(--ink)]">Tinjau &#8599;</span>
                    </a>
                @empty
                    <p class="py-3 text-sm text-[var(--quiet)]">Antrean fan art bersih.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-admin-layout>
