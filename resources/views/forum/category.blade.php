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

    <div class="flex flex-col gap-4 border-b border-[var(--color-border-subtle)] pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <div class="flex items-center gap-2">
                <h1 class="text-3xl font-bold text-white">{{ $category->name }}</h1>
                @if ($category->allow_best_answer)
                    <span class="rounded-md border border-emerald-500/40 bg-emerald-950/70 px-2.5 py-0.5 font-[family-name:var(--font-hud)] text-xs font-semibold text-emerald-300">Mode Q&amp;A</span>
                @endif
            </div>
            <p class="mt-2 max-w-2xl text-sm text-[var(--color-ink-muted)]">{{ $category->description }}</p>
        </div>

        <a href="{{ route('forum.threads.create', ['kategori' => $category->slug]) }}" class="inline-flex min-h-11 shrink-0 items-center justify-center rounded-lg bg-[var(--color-vice)] px-5 text-sm font-semibold text-white hover:bg-[var(--color-vice-light)]">
            + Buat Thread di Kategori Ini
        </a>
    </div>

    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('forum.category', ['category' => $category, 'urut' => 'terbaru', 'filter' => $filter]) }}" class="inline-flex min-h-10 items-center rounded-lg border px-3.5 text-xs font-semibold {{ $sort === 'terbaru' ? 'border-[var(--color-cyan)] bg-cyan-950/60 text-cyan-200' : 'border-[var(--color-border-subtle)] bg-[var(--color-surface)] text-[var(--color-ink-secondary)]' }}">
                Terbaru
            </a>
            <a href="{{ route('forum.category', ['category' => $category, 'urut' => 'populer', 'filter' => $filter]) }}" class="inline-flex min-h-10 items-center rounded-lg border px-3.5 text-xs font-semibold {{ $sort === 'populer' ? 'border-[var(--color-cyan)] bg-cyan-950/60 text-cyan-200' : 'border-[var(--color-border-subtle)] bg-[var(--color-surface)] text-[var(--color-ink-secondary)]' }}">
                Terpopuler
            </a>
            @if ($category->allow_best_answer)
                <a href="{{ route('forum.category', ['category' => $category, 'urut' => $sort, 'filter' => $filter === 'belum-terjawab' ? 'semua' : 'belum-terjawab']) }}" class="inline-flex min-h-10 items-center rounded-lg border px-3.5 text-xs font-semibold {{ $filter === 'belum-terjawab' ? 'border-amber-400 bg-amber-950/60 text-amber-200' : 'border-[var(--color-border-subtle)] bg-[var(--color-surface)] text-[var(--color-ink-secondary)]' }}">
                    Belum Terjawab
                </a>
            @endif
        </div>

        <nav aria-label="Pindah Kategori" class="flex flex-wrap gap-1.5">
            @foreach ($categories as $cat)
                <a href="{{ route('forum.category', $cat) }}" class="rounded-md px-2.5 py-1.5 text-xs {{ $cat->id === $category->id ? 'bg-[var(--color-surface-elevated)] font-semibold text-[var(--color-cyan)]' : 'text-[var(--color-ink-muted)] hover:text-white' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </nav>
    </div>

    <div class="mt-5 divide-y divide-[var(--color-border-subtle)] overflow-hidden rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)]">
        @forelse ($threads as $thread)
            <article class="flex items-start justify-between gap-4 p-4 transition hover:bg-[var(--color-surface-elevated)]/50">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        @if ($thread->is_pinned)
                            <span class="rounded bg-violet-950 px-2 py-0.5 font-semibold text-violet-300">Disematkan</span>
                        @endif
                        @if ($thread->is_sponsored)
                            <span class="rounded bg-amber-950 px-2 py-0.5 font-semibold text-amber-300">Sponsor</span>
                        @endif
                        @if ($thread->best_answer_reply_id)
                            <span class="rounded bg-emerald-950 px-2 py-0.5 font-semibold text-emerald-300">Best Answer</span>
                        @endif
                    </div>
                    <h2 class="mt-1.5 text-base font-bold text-white">
                        <a href="{{ $thread->canonicalUrl() }}" class="hover:text-[var(--color-cyan)]">{{ $thread->title }}</a>
                    </h2>
                    <div class="mt-2 flex flex-wrap items-center gap-2 text-xs text-[var(--color-ink-muted)]">
                        <a href="{{ route('profile.show', $thread->user->username) }}" class="font-medium text-[var(--color-ink-secondary)] hover:text-white">{{ $thread->user->name }}</a>
                        <x-badge-rank :points="$thread->user->reputation_points" />
                        <span>&bull; {{ $thread->last_activity_at?->diffForHumans() }}</span>
                    </div>
                </div>
                <div class="shrink-0 text-right font-[family-name:var(--font-hud)]">
                    <p class="text-lg font-bold text-white tabular-nums">{{ $thread->replies_count }}</p>
                    <p class="text-[11px] text-[var(--color-ink-muted)]">balasan</p>
                </div>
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
