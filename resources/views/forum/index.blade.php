<x-app-layout
    title="Forum Komunitas GTA 6 Indonesia"
    description="Forum diskusi terbuka GTA 6 berbahasa Indonesia: teori cerita, tanya jawab panduan misi, cari mabar kru online, spesifikasi PC, dan obrolan Leonida."
    :robots="$robots"
    :json-ld="$jsonLd"
>
    <x-breadcrumb :items="[['label' => 'Forum Diskusi']]" />

    <div class="flex flex-col gap-4 border-b border-[var(--border)] pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="koval-label">/forum</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-[var(--ink)]">Forum Diskusi Komunitas</h1>
            <p class="mt-2 max-w-2xl text-sm text-[var(--body)]">Diskusi terindeks rapi, sistem Best Answer untuk pertanyaan misi &amp; teknis, serta poin reputasi pangkat Leonida.</p>
        </div>
        <a href="{{ route('forum.threads.create') }}" class="cut-button shrink-0">
            <span>Buat thread baru</span>
            <span aria-hidden="true">&#8599;</span>
        </a>
    </div>

    {{-- 5 Forum Categories Grid --}}
    <section aria-label="Kategori Forum" class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
        @foreach ($categories as $cat)
            <a href="{{ route('forum.category', $cat) }}" class="koval-sheet group flex flex-col justify-between p-4 transition-colors hover:bg-[var(--light)]">
                <div>
                    <div class="flex items-center justify-between gap-2 font-mono text-[11px] text-[var(--quiet)]">
                        <span class="tabular-nums">{{ $cat->threads_count }} topik</span>
                        <span aria-hidden="true">&#8599;</span>
                    </div>
                    <h2 class="mt-2 text-sm font-bold text-[var(--ink)]">
                        <span class="koval-link">{{ $cat->name }}</span>
                    </h2>
                    <p class="mt-1.5 line-clamp-2 text-xs text-[var(--body)]">{{ $cat->description }}</p>
                </div>
                @if ($cat->allow_best_answer)
                    <div class="mt-3 pt-2 border-t border-[var(--hairline)]">
                        <span class="koval-tag koval-tag--solid">Q&amp;A / BEST ANSWER</span>
                    </div>
                @endif
            </a>
        @endforeach
    </section>

    <div class="mt-8 grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-8">
            {{-- Filter & Search Bar --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex gap-2">
                    <a
                        href="{{ route('forum.index', ['urut' => 'terbaru', 'q' => $search]) }}"
                        class="inline-flex min-h-10 items-center border px-3.5 font-mono text-xs font-medium transition-colors {{ $sort === 'terbaru' ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--border)] bg-[var(--ground)] text-[var(--ink)] hover:bg-[var(--light)]' }}"
                    >
                        Aktivitas Terbaru
                    </a>
                    <a
                        href="{{ route('forum.index', ['urut' => 'populer', 'q' => $search]) }}"
                        class="inline-flex min-h-10 items-center border px-3.5 font-mono text-xs font-medium transition-colors {{ $sort === 'populer' ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--border)] bg-[var(--ground)] text-[var(--ink)] hover:bg-[var(--light)]' }}"
                    >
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
                        class="koval-input !min-h-10 sm:w-56"
                    >
                    <button type="submit" class="cut-button cut-button--ghost !min-h-10 !px-3.5 !text-xs">
                        Cari
                    </button>
                </form>
            </div>

            {{-- Thread List --}}
            <div class="koval-sheet mt-4 divide-y divide-[var(--hairline)]">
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
                                @if ($thread->is_locked)
                                    <span class="koval-tag">TERKUNCI</span>
                                @endif
                                @if ($thread->best_answer_reply_id)
                                    <span class="koval-tag koval-tag--solid">BEST ANSWER</span>
                                @endif
                                <a href="{{ route('forum.category', $thread->category) }}" class="koval-link text-[var(--ink)]">
                                    /{{ $thread->category->slug }}
                                </a>
                            </div>
                            <h3 class="mt-1.5 text-base font-bold leading-snug text-[var(--ink)]">
                                <a href="{{ $thread->canonicalUrl() }}" class="koval-link">{{ $thread->title }}</a>
                            </h3>
                            <div class="mt-2 flex flex-wrap items-center gap-2 font-mono text-xs text-[var(--quiet)]">
                                <a href="{{ route('profile.show', $thread->user->username) }}" class="koval-link text-[var(--ink)]">{{ $thread->user->name }}</a>
                                <x-badge-rank :points="$thread->user->reputation_points" />
                                <span>&bull; {{ $thread->last_activity_at?->diffForHumans() }}</span>
                                <span class="tabular-nums">&bull; {{ number_format($thread->views_count) }} tayang</span>
                            </div>
                        </div>
                        <a href="{{ $thread->canonicalUrl() }}" class="shrink-0 border border-[var(--hairline)] bg-[var(--light)] px-3 py-2 text-center font-mono">
                            <p class="text-sm font-bold text-[var(--ink)] tabular-nums">{{ $thread->replies_count }} &#8599;</p>
                            <p class="text-[10px] tracking-wider text-[var(--quiet)] uppercase">balasan</p>
                        </a>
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
            <div class="koval-sheet--dashed p-5">
                <h2 class="koval-label border-b border-[var(--hairline)] pb-2.5">Sistem Reputasi Leonida</h2>
                <ul class="mt-3 divide-y divide-[var(--hairline)] font-mono text-xs text-[var(--body)]">
                    <li class="flex justify-between py-2 first:pt-0"><span>Buat Thread Baru</span><strong class="text-[var(--ink)]">+5 PTS</strong></li>
                    <li class="flex justify-between py-2"><span>Balas Diskusi</span><strong class="text-[var(--ink)]">+2 PTS</strong></li>
                    <li class="flex justify-between py-2"><span>Balasan Dapat Upvote</span><strong class="text-[var(--ink)]">+3 PTS</strong></li>
                    <li class="flex justify-between py-2"><span>Terpilih Best Answer</span><strong class="text-[var(--ink)]">+15 PTS</strong></li>
                    <li class="flex justify-between py-2 last:pb-0"><span>Pengajuan Mod Disetujui</span><strong class="text-[var(--ink)]">+25 PTS</strong></li>
                </ul>
            </div>

            <x-affiliate-card :slot-item="$sidebarSlot" />
            <x-ad-slot format="sidebar" label="Iklan Sidebar Forum" />
        </aside>
    </div>
</x-app-layout>
