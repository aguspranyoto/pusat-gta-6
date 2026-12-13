@props(['slotItem' => null])

@if ($slotItem)
    <aside class="koval-inverse border border-[var(--ink)] p-6 sm:p-7">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <span class="koval-mono border border-white bg-white px-2 py-0.5 text-[11px] font-semibold uppercase text-[#111110]">
                        {{ $slotItem->badge_label ?: 'SPONSOR' }}
                    </span>
                    <span class="koval-label">MITRA KOMUNITAS</span>
                </div>
                <h3 class="text-lg font-semibold text-white">{{ $slotItem->title }}</h3>
                @if ($slotItem->description)
                    <p class="max-w-2xl text-sm text-[var(--body)]">{{ $slotItem->description }}</p>
                @endif
            </div>
            <a
                href="{{ route('sponsored.click', $slotItem) }}"
                target="_blank"
                rel="sponsored nofollow noopener noreferrer"
                class="cut-button cut-button--inverse shrink-0"
            >
                <span>Kunjungi mitra</span>
                <span aria-hidden="true">&#8599;</span>
            </a>
        </div>
    </aside>
@endif
