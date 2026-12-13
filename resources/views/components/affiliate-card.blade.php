@props(['slotItem' => null])

@if ($slotItem)
    <aside class="koval-sheet--dashed p-5">
        <div class="flex items-center justify-between border-b border-[var(--hairline)] pb-2.5">
            <span class="koval-tag koval-tag--solid">{{ $slotItem->badge_label ?: 'AFILIASI' }}</span>
            <span class="koval-label">REKOMENDASI</span>
        </div>
        <h3 class="mt-3 text-base font-semibold leading-snug text-[var(--ink)]">{{ $slotItem->title }}</h3>
        @if ($slotItem->description)
            <p class="mt-1.5 text-sm leading-relaxed text-[var(--body)]">{{ $slotItem->description }}</p>
        @endif
        <a
            href="{{ route('sponsored.click', $slotItem) }}"
            target="_blank"
            rel="sponsored nofollow noopener noreferrer"
            class="cut-button mt-5 w-full"
        >
            <span>Lihat penawaran</span>
            <span aria-hidden="true">&#8599;</span>
        </a>
    </aside>
@endif
