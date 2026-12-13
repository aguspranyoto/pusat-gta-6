@props([
    'title' => 'Belum ada data',
    'description' => 'Konten yang Anda cari belum tersedia saat ini.',
    'actionUrl' => null,
    'actionLabel' => null,
])

<div class="koval-sheet--dashed flex flex-col items-start justify-center p-8 sm:p-10">
    <p class="koval-label">EMPTY // 00</p>
    <h3 class="mt-2 text-lg font-semibold text-[var(--ink)]">{{ $title }}</h3>
    <p class="mt-1.5 max-w-md text-sm text-[var(--body)]">{{ $description }}</p>
    @if ($actionUrl && $actionLabel)
        <a href="{{ $actionUrl }}" class="cut-button mt-5">
            <span>{{ $actionLabel }}</span>
            <span aria-hidden="true">&#8599;</span>
        </a>
    @endif
</div>
