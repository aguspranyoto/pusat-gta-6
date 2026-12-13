@props(['items' => []])

@if (! empty($items))
    <nav aria-label="Breadcrumb" class="koval-mono mb-6 flex flex-wrap items-center gap-2 text-xs text-[var(--quiet)]">
        <a href="{{ route('home') }}" class="koval-link text-[var(--ink)]">/beranda</a>
        @foreach ($items as $item)
            <span aria-hidden="true">/</span>
            @if (! empty($item['url']) && ! $loop->last)
                <a href="{{ $item['url'] }}" class="koval-link text-[var(--ink)]">{{ $item['label'] }}</a>
            @else
                <span class="text-[var(--body)]" aria-current="page">{{ $item['label'] }}</span>
            @endif
        @endforeach
    </nav>
@endif
