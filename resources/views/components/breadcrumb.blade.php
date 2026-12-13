@props(['items' => []])

@if (! empty($items))
    <nav aria-label="Breadcrumb" class="mb-5 flex flex-wrap items-center gap-1.5 text-sm text-[var(--color-ink-muted)]">
        <a href="{{ route('home') }}" class="transition-colors hover:text-[var(--color-cyan)]">Beranda</a>
        @foreach ($items as $item)
            <svg class="h-4 w-4 shrink-0 text-[var(--color-border-subtle)]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
            </svg>
            @if (! empty($item['url']) && ! $loop->last)
                <a href="{{ $item['url'] }}" class="transition-colors hover:text-[var(--color-cyan)]">{{ $item['label'] }}</a>
            @else
                <span class="font-medium text-[var(--color-ink)]" aria-current="page">{{ $item['label'] }}</span>
            @endif
        @endforeach
    </nav>
@endif
