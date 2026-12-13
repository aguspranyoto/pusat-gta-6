<x-admin-layout title="Ringkasan Portal & Moderasi">
    {{-- KPI Metric Cards --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <a href="{{ route('admin.mods.index', ['status' => 'pending']) }}" class="rounded-xl border border-amber-500/35 bg-[var(--color-surface)] p-5 transition hover:border-amber-400">
            <p class="text-xs font-medium text-[var(--color-ink-muted)]">Antrean Mod Pending</p>
            <p class="mt-2 font-[family-name:var(--font-hud)] text-3xl font-bold text-amber-300 tabular-nums">{{ $metrics['pending_mods'] }}</p>
        </a>
        <a href="{{ route('admin.fan-arts.index', ['status' => 'pending']) }}" class="rounded-xl border border-rose-500/35 bg-[var(--color-surface)] p-5 transition hover:border-rose-400">
            <p class="text-xs font-medium text-[var(--color-ink-muted)]">Antrean Fan Art Pending</p>
            <p class="mt-2 font-[family-name:var(--font-hud)] text-3xl font-bold text-rose-300 tabular-nums">{{ $metrics['pending_fan_arts'] }}</p>
        </a>
        <a href="{{ route('admin.forum.index') }}" class="rounded-xl border border-cyan-500/35 bg-[var(--color-surface)] p-5 transition hover:border-cyan-400">
            <p class="text-xs font-medium text-[var(--color-ink-muted)]">Laporan Konten Terbuka</p>
            <p class="mt-2 font-[family-name:var(--font-hud)] text-3xl font-bold text-cyan-300 tabular-nums">{{ $metrics['open_reports'] }}</p>
        </a>
        <div class="rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-5">
            <p class="text-xs font-medium text-[var(--color-ink-muted)]">Total Anggota / Artikel / Thread</p>
            <p class="mt-2 font-[family-name:var(--font-hud)] text-xl font-bold text-white tabular-nums">
                {{ $metrics['users'] }} / {{ $metrics['published_articles'] }} / {{ $metrics['threads'] }}
            </p>
            <p class="mt-1 text-xs text-[var(--color-ink-muted)]">{{ $metrics['map_markers'] }} pin Peta Leonida aktif</p>
        </div>
    </div>

    {{-- Admin-Only Maintenance Actions --}}
    @if (auth()->user()->isAdmin())
        <section class="mt-6 flex flex-wrap items-center justify-between gap-4 rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-5">
            <div>
                <h2 class="text-base font-bold text-white">Utilitas SEO &amp; Cache Hostinger</h2>
                <p class="text-xs text-[var(--color-ink-muted)]">Picu pembuatan ulang <code>sitemap.xml</code> atau bersihkan cache aplikasi &amp; tag LiteSpeed secara instan.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <form method="POST" action="{{ route('admin.sitemap.generate') }}">
                    @csrf
                    <button type="submit" class="inline-flex min-h-10 items-center rounded-lg bg-[var(--color-cyan)] px-4 text-xs font-bold text-slate-950 hover:bg-cyan-300">
                        Regenerasi sitemap.xml
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.cache.clear') }}">
                    @csrf
                    <button type="submit" class="inline-flex min-h-10 items-center rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-4 text-xs font-semibold text-white hover:border-[var(--color-vice)]">
                        Bersihkan Cache Portal
                    </button>
                </form>
            </div>
        </section>
    @endif

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-5">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-white">Mod Menunggu Moderasi</h2>
                <a href="{{ route('admin.mods.index') }}" class="text-xs text-[var(--color-cyan)] hover:underline">Kelola semua &rarr;</a>
            </div>
            <div class="mt-4 divide-y divide-[var(--color-border-subtle)]/60">
                @forelse ($recentPendingMods as $mod)
                    <div class="flex items-center justify-between py-3 text-sm">
                        <div>
                            <p class="font-semibold text-white">{{ $mod->title }}</p>
                            <p class="text-xs text-[var(--color-ink-muted)]">{{ $mod->external_host }} &bull; oleh {{ $mod->submitter->name }}</p>
                        </div>
                        <a href="{{ route('admin.mods.index', ['status' => 'pending']) }}" class="text-xs font-semibold text-amber-300 hover:underline">Tinjau</a>
                    </div>
                @empty
                    <p class="py-3 text-sm text-[var(--color-ink-muted)]">Antrean mod bersih.</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-5">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-white">Fan Art Menunggu Moderasi</h2>
                <a href="{{ route('admin.fan-arts.index') }}" class="text-xs text-[var(--color-cyan)] hover:underline">Kelola semua &rarr;</a>
            </div>
            <div class="mt-4 divide-y divide-[var(--color-border-subtle)]/60">
                @forelse ($recentPendingFanArts as $art)
                    <div class="flex items-center justify-between py-3 text-sm">
                        <div>
                            <p class="font-semibold text-white">{{ $art->title }}</p>
                            <p class="text-xs text-[var(--color-ink-muted)]">{{ $art->style_category->label() }} &bull; oleh {{ $art->user->name }}</p>
                        </div>
                        <a href="{{ route('admin.fan-arts.index', ['status' => 'pending']) }}" class="text-xs font-semibold text-rose-300 hover:underline">Tinjau</a>
                    </div>
                @empty
                    <p class="py-3 text-sm text-[var(--color-ink-muted)]">Antrean fan art bersih.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-admin-layout>
