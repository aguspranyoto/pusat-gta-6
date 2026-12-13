@props(['slotItem' => null])

@if ($slotItem)
    <aside class="relative overflow-hidden rounded-2xl border border-[var(--color-border-strong)]/50 bg-gradient-to-r from-[#1a1438] via-[#15182e] to-[#26122c] p-5 sm:p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-1.5">
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center rounded-md border border-rose-500/40 bg-rose-950/80 px-2.5 py-0.5 font-[family-name:var(--font-hud)] text-xs font-semibold text-rose-300">
                        {{ $slotItem->badge_label ?: 'Sponsor' }}
                    </span>
                    <span class="text-xs text-[var(--color-ink-muted)]">Mitra Komunitas GTA 6 Indonesia</span>
                </div>
                <h3 class="text-lg font-bold text-[var(--color-ink)]">{{ $slotItem->title }}</h3>
                @if ($slotItem->description)
                    <p class="max-w-2xl text-sm text-[var(--color-ink-secondary)]">{{ $slotItem->description }}</p>
                @endif
            </div>
            <a
                href="{{ route('sponsored.click', $slotItem) }}"
                target="_blank"
                rel="sponsored nofollow noopener noreferrer"
                class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-lg bg-[var(--color-vice)] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[var(--color-vice-light)]"
            >
                <span>Kunjungi Mitra</span>
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>
    </aside>
@endif
