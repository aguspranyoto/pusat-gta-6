@props(['slotItem' => null])

@if ($slotItem)
    <aside class="rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-5">
        <div class="mb-2.5 flex items-center justify-between gap-2">
            <span class="inline-flex items-center rounded-md border border-amber-500/30 bg-amber-950/60 px-2 py-0.5 font-[family-name:var(--font-hud)] text-[11px] font-semibold text-amber-300">
                {{ $slotItem->badge_label ?: 'Tautan Afiliasi' }}
            </span>
            <span class="text-xs text-[var(--color-ink-muted)]">Rekomendasi</span>
        </div>
        <h3 class="text-base font-semibold leading-snug text-[var(--color-ink)]">{{ $slotItem->title }}</h3>
        @if ($slotItem->description)
            <p class="mt-1.5 text-sm leading-relaxed text-[var(--color-ink-muted)]">{{ $slotItem->description }}</p>
        @endif
        <a
            href="{{ route('sponsored.click', $slotItem) }}"
            target="_blank"
            rel="sponsored nofollow noopener noreferrer"
            class="mt-4 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg border border-amber-400/40 bg-amber-500/15 px-4 py-2 text-sm font-semibold text-amber-200 transition hover:bg-amber-500/25"
        >
            <span>Lihat Penawaran</span>
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
            </svg>
        </a>
    </aside>
@endif
