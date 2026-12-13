@props([
    'title' => 'Belum ada data',
    'description' => 'Konten yang Anda cari belum tersedia saat ini.',
    'actionUrl' => null,
    'actionLabel' => null,
])

<div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-[var(--color-border-subtle)] bg-[var(--color-surface)]/60 px-6 py-14 text-center">
    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface-elevated)] text-[var(--color-cyan)]">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18a7.5 7.5 0 006.15-3.35z" />
        </svg>
    </div>
    <h3 class="text-lg font-semibold text-[var(--color-ink)]">{{ $title }}</h3>
    <p class="mt-1.5 max-w-md text-sm text-[var(--color-ink-muted)]">{{ $description }}</p>
    @if ($actionUrl && $actionLabel)
        <a
            href="{{ $actionUrl }}"
            class="mt-5 inline-flex min-h-11 items-center justify-center rounded-lg bg-[var(--color-vice)] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[var(--color-vice-light)]"
        >
            {{ $actionLabel }}
        </a>
    @endif
</div>
