<x-app-layout
    :title="$thread->title"
    :description="$description"
    :canonical="$canonicalUrl"
    :json-ld="$jsonLd"
>
    <div x-data="{ reportOpen: false, reportType: 'thread', reportId: {{ $thread->id }}, replyToId: null, replyToName: '' }">
        <x-breadcrumb :items="[
            ['label' => 'Forum', 'url' => route('forum.index')],
            ['label' => $category->name, 'url' => route('forum.category', $category)],
            ['label' => \Illuminate\Support\Str::limit($thread->title, 50)],
        ]" />

        {{-- THREAD POST CARD --}}
        <article class="rounded-2xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-5 sm:p-8">
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <a href="{{ route('forum.category', $category) }}" class="rounded-md border border-cyan-500/30 bg-cyan-950/60 px-2.5 py-1 font-semibold text-cyan-200">
                    {{ $category->name }}
                </a>
                @if ($thread->is_pinned)
                    <span class="rounded bg-violet-950 px-2 py-1 font-semibold text-violet-300">Disematkan</span>
                @endif
                @if ($thread->is_sponsored)
                    <span class="rounded bg-amber-950 px-2 py-1 font-semibold text-amber-300">Sponsor</span>
                @endif
                @if ($thread->is_locked)
                    <span class="rounded bg-slate-800 px-2 py-1 font-semibold text-slate-300">Terkunci</span>
                @endif
                @if ($thread->best_answer_reply_id)
                    <span class="rounded bg-emerald-950 px-2 py-1 font-semibold text-emerald-300">Memiliki Best Answer</span>
                @endif
            </div>

            <h1 class="mt-4 text-2xl font-bold leading-tight text-white sm:text-3xl">{{ $thread->title }}</h1>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-4 border-b border-[var(--color-border-subtle)] pb-5">
                <div class="flex items-center gap-3">
                    <a href="{{ route('profile.show', $thread->user->username) }}" class="flex h-10 w-10 items-center justify-center rounded-full bg-[var(--color-brand)]/30 font-[family-name:var(--font-hud)] text-xs font-bold text-[var(--color-brand-light)]">
                        {{ $thread->user->initials() }}
                    </a>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('profile.show', $thread->user->username) }}" class="text-sm font-semibold text-white hover:text-[var(--color-cyan)]">{{ $thread->user->name }}</a>
                            <x-badge-rank :points="$thread->user->reputation_points" />
                        </div>
                        <p class="mt-0.5 text-xs text-[var(--color-ink-muted)]">
                            Diposting {{ $thread->created_at?->translatedFormat('d M Y, H:i') }} WIB &bull; {{ number_format($thread->views_count) }} tayang
                        </p>
                    </div>
                </div>

                @auth
                    <div class="flex flex-wrap items-center gap-2">
                        @can('update', $thread)
                            <a href="{{ route('forum.threads.edit', $thread) }}" class="inline-flex min-h-10 items-center rounded-lg border border-[var(--color-border-subtle)] px-3 text-xs font-semibold text-[var(--color-ink-secondary)] hover:text-white">
                                Edit
                            </a>
                        @endcan
                        @can('delete', $thread)
                            <form method="POST" action="{{ route('forum.threads.destroy', $thread) }}" onsubmit="return confirm('Hapus thread ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex min-h-10 items-center rounded-lg border border-rose-500/30 bg-rose-950/50 px-3 text-xs font-semibold text-rose-300 hover:bg-rose-950">
                                    Hapus
                                </button>
                            </form>
                        @endcan
                        <button
                            type="button"
                            @click="reportType = 'thread'; reportId = {{ $thread->id }}; reportOpen = true"
                            class="inline-flex min-h-10 items-center rounded-lg border border-[var(--color-border-subtle)] px-3 text-xs text-[var(--color-ink-muted)] hover:text-rose-300"
                        >
                            Laporkan
                        </button>
                    </div>
                @endauth
            </div>

            {{-- Sanitized Markdown Body --}}
            <div class="prose-leonida mt-6">
                {!! $threadHtml !!}
            </div>
        </article>

        <div class="mt-6">
            <x-ad-slot format="horizontal" label="Iklan Tengah Thread" />
        </div>

        {{-- REPLIES SECTION --}}
        <section class="mt-8">
            <h2 class="text-xl font-bold text-white tabular-nums">{{ $thread->replies_count }} Balasan Komunitas</h2>

            <div class="mt-4 space-y-4">
                @forelse ($replies as $reply)
                    @php
                        $isLiked = in_array($reply->id, $likedReplyIds, true);
                    @endphp
                    <div
                        id="balasan-{{ $reply->id }}"
                        class="rounded-2xl border p-5 sm:p-6 {{ $reply->is_best_answer ? 'border-emerald-500/60 bg-emerald-950/20' : 'border-[var(--color-border-subtle)] bg-[var(--color-surface)]' }}"
                    >
                        @if ($reply->is_best_answer)
                            <div class="mb-4 inline-flex items-center gap-2 rounded-lg border border-emerald-500/40 bg-emerald-950/80 px-3 py-1 font-[family-name:var(--font-hud)] text-xs font-bold text-emerald-300">
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                                </svg>
                                <span>BEST ANSWER — JAWABAN TERPILIH</span>
                            </div>
                        @endif

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <a href="{{ route('profile.show', $reply->user->username) }}" class="text-sm font-semibold text-white hover:text-[var(--color-cyan)]">{{ $reply->user->name }}</a>
                                <x-badge-rank :points="$reply->user->reputation_points" />
                                <span class="text-xs text-[var(--color-ink-muted)]">&bull; {{ $reply->created_at?->diffForHumans() }}</span>
                            </div>
                        </div>

                        <div class="prose-leonida mt-3">
                            {!! $sanitizer->toHtml($reply->body) !!}
                        </div>

                        {{-- Reply Actions Bar --}}
                        <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-[var(--color-border-subtle)]/60 pt-3 text-xs">
                            @auth
                                <div
                                    x-data="{
                                        liked: @js($isLiked),
                                        count: {{ (int) $reply->likes_count }},
                                        busy: false,
                                        async toggle() {
                                            if (this.busy) return;
                                            this.busy = true;
                                            try {
                                                const res = await fetch('{{ route('interactions.like') }}', {
                                                    method: 'POST',
                                                    headers: {
                                                        'Content-Type': 'application/json',
                                                        'Accept': 'application/json',
                                                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || ''
                                                    },
                                                    body: JSON.stringify({ type: 'thread_reply', id: {{ $reply->id }} })
                                                });
                                                const data = await res.json();
                                                if (res.ok) {
                                                    this.liked = data.liked;
                                                    this.count = data.likes_count;
                                                } else if (data.message) {
                                                    alert(data.message);
                                                }
                                            } finally {
                                                this.busy = false;
                                            }
                                        }
                                    }"
                                >
                                    <button
                                        type="button"
                                        @click="toggle"
                                        :disabled="busy"
                                        :class="liked ? 'border-rose-500/50 bg-rose-950/60 text-rose-200' : 'border-[var(--color-border-subtle)] text-[var(--color-ink-secondary)] hover:border-rose-400'"
                                        class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border px-3 font-semibold transition"
                                    >
                                        <span>Upvote</span>
                                        <span class="font-[family-name:var(--font-hud)] tabular-nums" x-text="count">{{ $reply->likes_count }}</span>
                                    </button>
                                </div>

                                @if (! $thread->is_locked || auth()->user()->isStaff())
                                    <button
                                        type="button"
                                        @click="replyToId = {{ $reply->id }}; replyToName = @js($reply->user->name); $nextTick(() => document.getElementById('reply-body')?.focus())"
                                        class="inline-flex min-h-9 items-center rounded-lg border border-[var(--color-border-subtle)] px-3 font-medium text-[var(--color-ink-secondary)] hover:text-white"
                                    >
                                        Balas Komentar
                                    </button>
                                @endif

                                @can('markBestAnswer', [$thread, $reply])
                                    @unless ($reply->is_best_answer)
                                        <form method="POST" action="{{ route('forum.replies.best-answer', $reply) }}">
                                            @csrf
                                            <button type="submit" class="inline-flex min-h-9 items-center rounded-lg border border-emerald-500/40 bg-emerald-950/60 px-3 font-semibold text-emerald-300 hover:bg-emerald-900/60">
                                                Tandai Best Answer
                                            </button>
                                        </form>
                                    @endunless
                                @endcan

                                @can('delete', $reply)
                                    <form method="POST" action="{{ route('forum.replies.destroy', $reply) }}" onsubmit="return confirm('Hapus balasan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex min-h-9 items-center rounded-lg px-2.5 text-rose-400 hover:bg-rose-950/50">
                                            Hapus
                                        </button>
                                    </form>
                                @endcan

                                <button
                                    type="button"
                                    @click="reportType = 'thread_reply'; reportId = {{ $reply->id }}; reportOpen = true"
                                    class="ml-auto inline-flex min-h-9 items-center px-2 text-[var(--color-ink-muted)] hover:text-rose-300"
                                >
                                    Lapor
                                </button>
                            @else
                                <a href="{{ route('login') }}" class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border border-[var(--color-border-subtle)] px-3 font-semibold text-[var(--color-ink-secondary)] hover:text-white">
                                    <span>Upvote</span>
                                    <span class="font-[family-name:var(--font-hud)] tabular-nums">{{ $reply->likes_count }}</span>
                                </a>
                            @endauth
                        </div>

                        {{-- 1-Level Nested Replies --}}
                        @if ($reply->children->isNotEmpty())
                            <div class="mt-4 space-y-3 border-l-2 border-[var(--color-border-subtle)] pl-4 sm:pl-6">
                                @foreach ($reply->children as $child)
                                    <div id="balasan-{{ $child->id }}" class="rounded-xl bg-[var(--color-canvas)]/70 p-4">
                                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <a href="{{ route('profile.show', $child->user->username) }}" class="font-semibold text-white hover:text-[var(--color-cyan)]">{{ $child->user->name }}</a>
                                                <x-badge-rank :points="$child->user->reputation_points" />
                                                <span class="text-[var(--color-ink-muted)]">&bull; {{ $child->created_at?->diffForHumans() }}</span>
                                            </div>
                                            @auth
                                                @can('delete', $child)
                                                    <form method="POST" action="{{ route('forum.replies.destroy', $child) }}" onsubmit="return confirm('Hapus balasan ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-rose-400 hover:underline">Hapus</button>
                                                    </form>
                                                @endcan
                                            @endauth
                                        </div>
                                        <div class="prose-leonida mt-2 text-sm">
                                            {!! $sanitizer->toHtml($child->body) !!}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @empty
                    <x-empty-state
                        title="Belum ada balasan"
                        description="Jadilah anggota pertama yang membantu atau menanggapi topik ini."
                    />
                @endforelse
            </div>

            <div class="mt-6">{{ $replies->links() }}</div>
        </section>

        {{-- REPLY COMPOSER (ONLY FOR AUTHENTICATED USERS TO KEEP GUEST LSCACHE CSRF-FREE) --}}
        <section class="mt-8 rounded-2xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-5 sm:p-6">
            @auth
                @if ($thread->is_locked && ! auth()->user()->isStaff())
                    <p class="text-sm font-medium text-amber-300">Thread ini dikunci oleh moderator sehingga balasan baru dinonaktifkan.</p>
                @else
                    <h2 class="text-lg font-bold text-white">Tulis Balasan Anda</h2>

                    <div x-show="replyToId" x-cloak class="mt-3 flex items-center justify-between rounded-lg border border-cyan-500/30 bg-cyan-950/40 px-3.5 py-2 text-xs text-cyan-200">
                        <span>Membalas komentar dari <strong x-text="replyToName"></strong></span>
                        <button type="button" @click="replyToId = null; replyToName = ''" class="font-semibold text-rose-300 hover:underline">Batalkan</button>
                    </div>

                    <form method="POST" action="{{ route('forum.replies.store', $thread) }}" class="mt-4 space-y-4">
                        @csrf
                        <input type="hidden" name="parent_id" :value="replyToId ?? ''">
                        <div class="hidden" aria-hidden="true">
                            <input type="text" name="website_hp" tabindex="-1" autocomplete="off">
                        </div>

                        <div>
                            <label for="reply-body" class="sr-only">Isi Balasan</label>
                            <textarea
                                id="reply-body"
                                name="body"
                                rows="4"
                                required
                                placeholder="Tulis jawaban atau tanggapan Anda (mendukung format Markdown: **tebal**, *miring*, daftar bernomor)..."
                                class="block w-full rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] p-3.5 text-sm text-white placeholder-[var(--color-ink-muted)] focus:border-[var(--color-cyan)] focus:outline-none"
                            >{{ old('body') }}</textarea>
                            @error('body')
                                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                            @enderror
                            @error('parent_id')
                                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <p class="text-xs text-[var(--color-ink-muted)]">Format Markdown aman didukung. Tag HTML mentah akan dibersihkan otomatis.</p>
                            <button type="submit" class="inline-flex min-h-11 items-center rounded-lg bg-[var(--color-vice)] px-5 text-sm font-semibold text-white hover:bg-[var(--color-vice-light)]">
                                Kirim Balasan (+2 pts)
                            </button>
                        </div>
                    </form>
                @endif
            @else
                <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-lg font-bold text-white">Ingin Ikut Berdiskusi?</h2>
                        <p class="mt-1 text-sm text-[var(--color-ink-muted)]">Masuk dalam 1 klik dengan Google untuk membalas thread, memberi upvote, dan mengumpulkan pangkat Leonida.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('auth.google.redirect') }}" class="inline-flex min-h-11 items-center rounded-lg bg-[var(--color-vice)] px-5 text-sm font-semibold text-white hover:bg-[var(--color-vice-light)]">
                            Masuk dengan Google
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center rounded-lg border border-[var(--color-border-subtle)] px-4 text-sm font-medium text-[var(--color-ink-secondary)]">
                            Masuk Email
                        </a>
                    </div>
                </div>
            @endauth
        </section>

        {{-- REPORT MODAL (AUTH ONLY) --}}
        @auth
            <div x-show="reportOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm">
                <div @click.outside="reportOpen = false" class="w-full max-w-md rounded-2xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-6 shadow-2xl">
                    <h3 class="text-lg font-bold text-white">Laporkan Konten ke Moderator</h3>
                    <form method="POST" action="{{ route('interactions.report') }}" class="mt-4 space-y-4">
                        @csrf
                        <input type="hidden" name="reportable_type" :value="reportType">
                        <input type="hidden" name="reportable_id" :value="reportId">

                        <div>
                            <label for="report-reason" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Alasan Pelaporan</label>
                            <select id="report-reason" name="reason" required class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
                                <option value="spam">Spam / Promosi Ilegal</option>
                                <option value="tautan_berbahaya">Tautan Berbahaya / Phishing</option>
                                <option value="konten_tidak_pantas">Konten Tidak Pantas / Melanggar Aturan</option>
                                <option value="duplikat">Topik Duplikat</option>
                                <option value="hak_cipta">Pelanggaran Hak Cipta</option>
                            </select>
                        </div>

                        <div>
                            <label for="report-notes" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Catatan Tambahan (opsional)</label>
                            <textarea id="report-notes" name="notes" rows="3" maxlength="300" class="mt-1.5 block w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] p-3 text-sm text-white"></textarea>
                        </div>

                        <div class="flex justify-end gap-2">
                            <button type="button" @click="reportOpen = false" class="min-h-10 rounded-lg border border-[var(--color-border-subtle)] px-4 text-sm text-[var(--color-ink-muted)]">Batal</button>
                            <button type="submit" class="min-h-10 rounded-lg bg-[var(--color-vice)] px-4 text-sm font-semibold text-white">Kirim Laporan</button>
                        </div>
                    </form>
                </div>
            </div>
        @endauth
    </div>
</x-app-layout>
