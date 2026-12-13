<x-app-layout
    :title="$category->name.' — Forum'"
    :description="$category->description"
    :canonical="route('forum.category', $category)"
    :robots="$robots"
    :json-ld="$jsonLd"
>
    <x-breadcrumb :items="[
        ['label' => 'Forum', 'url' => route('forum.index')],
        ['label' => $category->name],
    ]" />

    <div class="flex flex-col gap-4 border-b border-[var(--border)] pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <p class="koval-label">/forum/{{ $category->slug }}</p>
                @if ($category->allow_best_answer)
                    <span class="koval-tag koval-tag--solid">MODE Q&amp;A</span>
                @endif
            </div>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-[var(--ink)]">{{ $category->name }}</h1>
            <p class="mt-2 max-w-2xl text-sm text-[var(--body)]">{{ $category->description }}</p>
        </div>

        <a href="{{ route('forum.threads.create', ['kategori' => $category->slug]) }}" class="cut-button shrink-0">
            <span>Buat thread di kategori ini</span>
            <span aria-hidden="true">&#8599;</span>
        </a>
    </div>

    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            <a
                href="{{ route('forum.category', ['category' => $category, 'urut' => 'terbaru', 'filter' => $filter]) }}"
                class="inline-flex min-h-10 items-center border px-3.5 font-mono text-xs font-medium transition-colors {{ $sort === 'terbaru' ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--border)] bg-[var(--ground)] text-[var(--ink)] hover:bg-[var(--light)]' }}"
            >
                Terbaru
            </a>
            <a
                href="{{ route('forum.category', ['category' => $category, 'urut' => 'populer', 'filter' => $filter]) }}"
                class="inline-flex min-h-10 items-center border px-3.5 font-mono text-xs font-medium transition-colors {{ $sort === 'populer' ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--border)] bg-[var(--ground)] text-[var(--ink)] hover:bg-[var(--light)]' }}"
            >
                Terpopuler
            </a>
            @if ($category->allow_best_answer)
                <a
                    href="{{ route('forum.category', ['category' => $category, 'urut' => $sort, 'filter' => $filter === 'belum-terjawab' ? 'semua' : 'belum-terjawab']) }}"
                    class="inline-flex min-h-10 items-center border px-3.5 font-mono text-xs font-medium transition-colors {{ $filter === 'belum-terjawab' ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--border)] bg-[var(--ground)] text-[var(--ink)] hover:bg-[var(--light)]' }}"
                >
                    Belum Terjawab
                </a>
            @endif
        </div>

        <nav aria-label="Pindah Kategori" class="flex flex-wrap gap-3 font-mono text-xs">
            @foreach ($categories as $cat)
                <a
                    href="{{ route('forum.category', $cat) }}"
                    class="{{ $cat->id === $category->id ? 'font-semibold text-[var(--ink)] underline underline-offset-4' : 'text-[var(--quiet)] hover:text-[var(--ink)]' }}"
                >
                    /{{ $cat->slug }}
                </a>
            @endforeach
        </nav>
    </div>

    <div class="koval-sheet mt-5 divide-y divide-[var(--hairline)]">
        @forelse ($threads as $thread)
            <article class="group flex items-start justify-between gap-4 p-4 transition-colors hover:bg-[var(--light)]">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2 font-mono text-[11px]">
                        @if ($thread->is_pinned)
                            <span class="koval-tag koval-tag--solid">DISEMATKAN</span>
                        @endif
                        @if ($thread->is_sponsored)
                            <span class="koval-tag koval-tag--dashed">SPONSOR</span>
                        @endif
                        @if ($thread->best_answer_reply_id)
                            <span class="koval-tag koval-tag--solid">BEST ANSWER</span>
                        @endif
                    </div>
                    <h2 class="mt-1.5 text-base font-bold text-[var(--ink)]">
                        <a href="{{ $thread->canonicalUrl() }}" class="koval-link">{{ $thread->title }}</a>
                    </h2>
                    <div class="mt-2 flex flex-wrap items-center gap-2 font-mono text-xs text-[var(--quiet)]">
                        <a href="{{ route('profile.show', $thread->user->username) }}" class="koval-link text-[var(--ink)]">{{ $thread->user->name }}</a>
                        <x-badge-rank :points="$thread->user->reputation_points" />
                        <span>&bull; {{ $thread->last_activity_at?->diffForHumans() }}</span>
                    </div>
                </div>
                <a href="{{ $thread->canonicalUrl() }}" class="shrink-0 text-right font-mono">
                    <p class="text-base font-bold text-[var(--ink)] tabular-nums">{{ $thread->replies_count }} &#8599;</p>
                    <p class="text-[10px] tracking-wider text-[var(--quiet)] uppercase">balasan</p>
                </a>
            </article>
        @empty
            <div class="p-6">
                <x-empty-state
                    title="Belum ada thread di kategori ini"
                    description="Jadilah yang pertama membuka diskusi di {{ $category->name }}."
                    :action-url="route('forum.threads.create', ['kategori' => $category->slug])"
                    action-label="Buat Thread"
                />
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $threads->links() }}</div>
</x-app-layout>
