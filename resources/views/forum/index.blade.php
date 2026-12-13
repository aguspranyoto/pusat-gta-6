<x-app-layout
    title="Forum Komunitas GTA 6 Indonesia"
    description="Forum diskusi terbuka GTA 6 berbahasa Indonesia: teori cerita, tanya jawab panduan misi, cari mabar kru online, spesifikasi PC, dan obrolan Leonida."
    :robots="$robots"
    :json-ld="$jsonLd"
>
    <x-breadcrumb :items="[['label' => 'Forum Diskusi']]" />

    <div class="flex flex-col gap-4 border-b border-[var(--color-border-subtle)] pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Forum Diskusi Komunitas</h1>
            <p class="mt-2 max-w-2xl text-sm text-[var(--color-ink-muted)]">Diskusi terindeks rapi, sistem Best Answer untuk pertanyaan misi &amp; teknis, serta poin reputasi pangkat Leonida.</p>
        </div>
        <a href="{{ route('forum.threads.create') }}" class="inline-flex min-h-11 shrink-0 items-center justify-center rounded-lg bg-[var(--color-vice)] px-5 text-sm font-semibold text-white transition hover:bg-[var(--color-vice-light)]">
            + Buat Thread Baru
        </a>
    </div>

    {{-- 5 Forum Categories Grid --}}
    <section aria-label="Kategori Forum" class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
        @foreach ($categories as $cat)
            <a href="{{ route('forum.category', $cat) }}" class="group flex flex-col justify-between rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-4 transition hover:border-[var(--color-cyan)]/60">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-[family-name:var(--font-hud)] text-xs font-semibold text-[var(--color-cyan)] tabular-nums">{{ $cat->threads_count }} topik</span>
                        @if ($cat->allow_best_answer)
                            <span class="rounded bg-emerald-950/90 px-1.5 py-0.5 font-[family-name:var(--font-hud)] text-[10px] font-semibold text-emerald-300">Q&amp;A</span>
                        @endif
                    </div>
                    <h2 class="mt-2 text-sm font-bold text-white group-hover:text-[var(--color-cyan)]">{{ $cat->name }}</h2>
                    <p class="mt-1 line-clamp-2 text-xs text-[var(--color-ink-muted)]">{{ $cat->description }}</p>
                </div>
            </a>
        @endforeach
    </section>

    <div class="mt-8 grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-8">
            {{-- Filter & Search Bar --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex gap-2">
                    <a href="{{ route('forum.index', ['urut' => 'terbaru', 'q' => $search]) }}" class="inline-flex min-h-10 items-center rounded-lg border px-3.5 text-xs font-semibold {{ $sort === 'terbaru' ? 'border-[var(--color-cyan)] bg-cyan-950/60 text-cyan-200' : 'border-[var(--color-border-subtle)] bg-[var(--color-surface)] text-[var(--color-ink-secondary)]' }}">
                        Aktivitas Terbaru
                    </a>
                    <a href="{{ route('forum.index', ['urut' => 'populer', 'q' => $search]) }}" class="inline-flex min-h-10 items-center rounded-lg border px-3.5 text-xs font-semibold {{ $sort === 'populer' ? 'border-[var(--color-cyan)] bg-cyan-950/60 text-cyan-200' : 'border-[var(--color-border-subtle)] bg-[var(--color-surface)] text-[var(--color-ink-secondary)]' }}">
                        Terpopuler
                    </a>
                </div>

                <form method="GET" action="{{ route('forum.index') }}" class="flex gap-2">
                    <input type="hidden" name="urut" value="{{ $sort }}">
                    <label for="forum-q" class="sr-only">Cari thread forum</label>
                    <input
                        id="forum-q"
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari judul diskusi..."
                        class="min-h-10 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-surface)] px-3 text-sm text-white placeholder-[var(--color-ink-muted)] sm:w-56"
                    >
                    <button type="submit" class="inline-flex min-h-10 items-center rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-surface-elevated)] px-3.5 text-xs font-semibold text-white hover:border-[var(--color-cyan)]">
                        Cari
                    </button>
                </form>
            </div>

            {{-- Thread List --}}
            <div class="mt-4 divide-y divide-[var(--color-border-subtle)] overflow-hidden rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)]">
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
                                @if ($thread->is_locked)
                                    <span class="rounded bg-slate-800 px-2 py-0.5 font-semibold text-slate-300">Terkunci</span>
                                @endif
                                @if ($thread->best_answer_reply_id)
                                    <span class="rounded bg-emerald-950 px-2 py-0.5 font-semibold text-emerald-300">Best Answer</span>
                                @endif
                                <a href="{{ route('forum.category', $thread->category) }}" class="font-medium text-[var(--color-cyan)] hover:underline">
                                    {{ $thread->category->name }}
                                </a>
                            </div>
                            <h3 class="mt-1.5 text-base font-bold leading-snug text-white">
                                <a href="{{ $thread->canonicalUrl() }}" class="hover:text-[var(--color-cyan)]">{{ $thread->title }}</a>
                            </h3>
                            <div class="mt-2 flex flex-wrap items-center gap-2 text-xs text-[var(--color-ink-muted)]">
                                <a href="{{ route('profile.show', $thread->user->username) }}" class="font-medium text-[var(--color-ink-secondary)] hover:text-white">{{ $thread->user->name }}</a>
                                <x-badge-rank :points="$thread->user->reputation_points" />
                                <span>&bull; {{ $thread->last_activity_at?->diffForHumans() }}</span>
                                <span class="tabular-nums">&bull; {{ number_format($thread->views_count) }} tayang</span>
                            </div>
                        </div>
                        <div class="shrink-0 rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)]/60 px-3 py-2 text-center font-[family-name:var(--font-hud)]">
                            <p class="text-base font-bold text-white tabular-nums">{{ $thread->replies_count }}</p>
                            <p class="text-[10px] text-[var(--color-ink-muted)]">BALASAN</p>
                        </div>
                    </article>
                @empty
                    <div class="p-6">
                        <x-empty-state
                            title="Belum ada diskusi ditemukan"
                            description="Mulai topik diskusi pertama Anda bersama komunitas PusatGTA6.id."
                            :action-url="route('forum.threads.create')"
                            action-label="Buat Thread Baru"
                        />
                    </div>
                @endforelse
            </div>

            <div class="mt-6">{{ $threads->links() }}</div>
        </div>

        <aside class="space-y-6 lg:col-span-4">
            <div class="rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-5">
                <h2 class="font-[family-name:var(--font-hud)] text-xs font-bold tracking-wider text-[var(--color-cyan)] uppercase">Sistem Reputasi Leonida</h2>
                <ul class="mt-3 space-y-2 text-xs text-[var(--color-ink-secondary)]">
                    <li class="flex justify-between"><span>Buat Thread Baru</span><strong class="text-emerald-300">+5 pts</strong></li>
                    <li class="flex justify-between"><span>Balas Diskusi</span><strong class="text-emerald-300">+2 pts</strong></li>
                    <li class="flex justify-between"><span>Balasan Dapat Upvote</span><strong class="text-emerald-300">+3 pts</strong></li>
                    <li class="flex justify-between"><span>Terpilih Best Answer</span><strong class="text-amber-300">+15 pts</strong></li>
                    <li class="flex justify-between"><span>Pengajuan Mod Disetujui</span><strong class="text-amber-300">+25 pts</strong></li>
                </ul>
            </div>

            <x-affiliate-card :slot-item="$sidebarSlot" />
            <x-ad-slot format="sidebar" label="Iklan Sidebar Forum" />
        </aside>
    </div>
</x-app-layout>
