@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi Halaman" class="font-mono text-xs">
        <div class="flex items-center justify-between gap-2 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex min-h-10 cursor-not-allowed items-center border border-[var(--hairline)] bg-[var(--light)] px-4 text-[var(--quiet)]">
                    &larr; Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex min-h-10 items-center border border-[var(--border)] bg-[var(--ground)] px-4 text-[var(--ink)] transition-colors hover:bg-[var(--ink)] hover:text-[var(--ground)]">
                    &larr; Sebelumnya
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex min-h-10 items-center border border-[var(--border)] bg-[var(--ground)] px-4 text-[var(--ink)] transition-colors hover:bg-[var(--ink)] hover:text-[var(--ground)]">
                    Berikutnya &rarr;
                </a>
            @else
                <span class="inline-flex min-h-10 cursor-not-allowed items-center border border-[var(--hairline)] bg-[var(--light)] px-4 text-[var(--quiet)]">
                    Berikutnya &rarr;
                </span>
            @endif
        </div>

        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between sm:gap-4">
            <p class="text-[var(--quiet)] tabular-nums">
                Menampilkan
                @if ($paginator->firstItem())
                    <span class="font-semibold text-[var(--ink)]">{{ $paginator->firstItem() }}</span>–<span class="font-semibold text-[var(--ink)]">{{ $paginator->lastItem() }}</span>
                @else
                    {{ $paginator->count() }}
                @endif
                dari
                <span class="font-semibold text-[var(--ink)]">{{ $paginator->total() }}</span>
                hasil
            </p>

            <div class="inline-flex">
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" aria-label="Sebelumnya" class="inline-flex min-h-9 cursor-not-allowed items-center border border-[var(--hairline)] bg-[var(--light)] px-3 text-[var(--quiet)]">
                        &larr;
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Sebelumnya" class="inline-flex min-h-9 items-center border border-[var(--border)] bg-[var(--ground)] px-3 text-[var(--ink)] transition-colors hover:bg-[var(--ink)] hover:text-[var(--ground)]">
                        &larr;
                    </a>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-disabled="true" class="-ml-px inline-flex min-h-9 items-center border border-[var(--hairline)] bg-[var(--ground)] px-3 text-[var(--quiet)]">
                            {{ $element }}
                        </span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="-ml-px inline-flex min-h-9 items-center border border-[var(--ink)] bg-[var(--ink)] px-3 font-semibold text-[var(--ground)] tabular-nums">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" aria-label="Halaman {{ $page }}" class="-ml-px inline-flex min-h-9 items-center border border-[var(--border)] bg-[var(--ground)] px-3 text-[var(--ink)] tabular-nums transition-colors hover:bg-[var(--light)]">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Berikutnya" class="-ml-px inline-flex min-h-9 items-center border border-[var(--border)] bg-[var(--ground)] px-3 text-[var(--ink)] transition-colors hover:bg-[var(--ink)] hover:text-[var(--ground)]">
                        &rarr;
                    </a>
                @else
                    <span aria-disabled="true" aria-label="Berikutnya" class="-ml-px inline-flex min-h-9 cursor-not-allowed items-center border border-[var(--hairline)] bg-[var(--light)] px-3 text-[var(--quiet)]">
                        &rarr;
                    </span>
                @endif
            </div>
        </div>
    </nav>
@endif
