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
        <article class="koval-sheet p-5 sm:p-8">
            <div class="flex flex-wrap items-center gap-2 font-mono text-xs">
                <a href="{{ route('forum.category', $category) }}" class="koval-tag koval-tag--solid">
                    /{{ $category->slug }}
                </a>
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
                    <span class="koval-tag koval-tag--solid">MEMILIKI BEST ANSWER</span>
                @endif
            </div>

            <h1 class="mt-4 text-2xl font-bold leading-tight tracking-tight text-[var(--ink)] sm:text-3xl">{{ $thread->title }}</h1>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-4 border-b border-[var(--hairline)] pb-5">
                <div class="flex items-center gap-3">
                    <a href="{{ route('profile.show', $thread->user->username) }}" class="flex h-10 w-10 items-center justify-center border border-[var(--ink)] bg-[var(--ink)] font-mono text-xs font-bold text-[var(--ground)]">
                        {{ $thread->user->initials() }}
                    </a>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('profile.show', $thread->user->username) }}" class="koval-link text-sm font-semibold text-[var(--ink)]">{{ $thread->user->name }}</a>
                            <x-badge-rank :points="$thread->user->reputation_points" />
                        </div>
                        <p class="mt-0.5 font-mono text-xs text-[var(--quiet)]">
                            Diposting {{ $thread->created_at?->translatedFormat('d M Y, H:i') }} WIB &bull; {{ number_format($thread->views_count) }} tayang
                        </p>
                    </div>
                </div>

                @auth
                    <div class="flex flex-wrap items-center gap-2">
                        @can('update', $thread)
                            <a href="{{ route('forum.threads.edit', $thread) }}" class="cut-button cut-button--ghost !min-h-9 !px-3 !py-1.5 !text-xs">
                                Edit
                            </a>
                        @endcan
                        @can('delete', $thread)
                            <form method="POST" action="{{ route('forum.threads.destroy', $thread) }}" onsubmit="return confirm('Hapus thread ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cut-button cut-button--ghost !min-h-9 !px-3 !py-1.5 !text-xs">
                                    Hapus
                                </button>
                            </form>
                        @endcan
                        <button
                            type="button"
                            @click="reportType = 'thread'; reportId = {{ $thread->id }}; reportOpen = true"
                            class="cut-button cut-button--ghost !min-h-9 !px-3 !py-1.5 !text-xs"
                        >
                            Laporkan
                        </button>
                    </div>
                @endauth
            </div>

            {{-- Sanitized Markdown Body --}}
            <div class="prose-leonida mt-6 max-w-full overflow-x-auto break-words">
                {!! $threadHtml !!}
            </div>
        </article>

        <div class="mt-6">
            <x-ad-slot format="horizontal" label="Iklan Tengah Thread" />
        </div>

        {{-- REPLIES SECTION --}}
        <section class="mt-8">
            <h2 class="text-xl font-bold text-[var(--ink)] tabular-nums">{{ $thread->replies_count }} Balasan Komunitas</h2>

            <div class="mt-4 space-y-4">
                @forelse ($replies as $reply)
                    @php
                        $isLiked = in_array($reply->id, $likedReplyIds, true);
                    @endphp
                    <div
                        id="balasan-{{ $reply->id }}"
                        class="{{ $reply->is_best_answer ? 'border-2 border-[var(--ink)] bg-[var(--light)]' : 'koval-sheet' }} p-5 sm:p-6"
                    >
                        @if ($reply->is_best_answer)
                            <div class="koval-tag koval-tag--solid mb-4">
                                <span>&#10003;</span>
                                <span>BEST ANSWER — JAWABAN TERPILIH</span>
                            </div>
                        @endif

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <a href="{{ route('profile.show', $reply->user->username) }}" class="koval-link text-sm font-semibold text-[var(--ink)]">{{ $reply->user->name }}</a>
                                <x-badge-rank :points="$reply->user->reputation_points" />
                                <span class="font-mono text-xs text-[var(--quiet)]">&bull; {{ $reply->created_at?->diffForHumans() }}</span>
                            </div>
                        </div>

                        <div class="prose-leonida mt-3 max-w-full overflow-x-auto break-words">
                            {!! $sanitizer->toHtml($reply->body) !!}
                        </div>

                        {{-- Reply Actions Bar --}}
                        <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-[var(--hairline)] pt-3 text-xs">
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
                                        :class="liked ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--border)] bg-[var(--ground)] text-[var(--ink)] hover:bg-[var(--light)]'"
                                        class="inline-flex min-h-9 items-center gap-1.5 border px-3 font-mono font-semibold transition-colors"
                                    >
                                        <span>Upvote</span>
                                        <span class="tabular-nums" x-text="count">{{ $reply->likes_count }}</span>
                                    </button>
                                </div>

                                @if (! $thread->is_locked || auth()->user()->isStaff())
                                    <button
                                        type="button"
                                        @click="replyToId = {{ $reply->id }}; replyToName = @js($reply->user->name); $nextTick(() => document.getElementById('reply-body')?.focus())"
                                        class="inline-flex min-h-9 items-center border border-[var(--border)] bg-[var(--ground)] px-3 font-mono font-medium text-[var(--ink)] hover:bg-[var(--light)]"
                                    >
                                        Balas Komentar
                                    </button>
                                @endif

                                @can('markBestAnswer', [$thread, $reply])
                                    @unless ($reply->is_best_answer)
                                        <form method="POST" action="{{ route('forum.replies.best-answer', $reply) }}">
                                            @csrf
                                            <button type="submit" class="inline-flex min-h-9 items-center border border-[var(--ink)] bg-[var(--ink)] px-3 font-mono font-semibold text-[var(--ground)] hover:bg-[var(--body)]">
                                                Tandai Best Answer
                                            </button>
                                        </form>
                                    @endunless
                                @endcan

                                @can('delete', $reply)
                                    <form method="POST" action="{{ route('forum.replies.destroy', $reply) }}" onsubmit="return confirm('Hapus balasan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex min-h-9 items-center border border-[var(--hairline)] px-2.5 font-mono text-[var(--quiet)] hover:border-[var(--ink)] hover:text-[var(--ink)]">
                                            Hapus
                                        </button>
                                    </form>
                                @endcan

                                <button
                                    type="button"
                                    @click="reportType = 'thread_reply'; reportId = {{ $reply->id }}; reportOpen = true"
                                    class="ml-auto inline-flex min-h-9 items-center px-2 font-mono text-[var(--quiet)] hover:text-[var(--ink)]"
                                >
                                    Lapor
                                </button>
                            @else
                                <a href="{{ route('login') }}" class="inline-flex min-h-9 items-center gap-1.5 border border-[var(--border)] bg-[var(--ground)] px-3 font-mono font-semibold text-[var(--ink)] hover:bg-[var(--light)]">
                                    <span>Upvote</span>
                                    <span class="tabular-nums">{{ $reply->likes_count }}</span>
                                </a>
                            @endauth
                        </div>

                        {{-- 1-Level Nested Replies --}}
                        @if ($reply->children->isNotEmpty())
                            <div class="mt-4 space-y-3 border-l-2 border-[var(--ink)] pl-4 sm:pl-6">
                                @foreach ($reply->children as $child)
                                    <div id="balasan-{{ $child->id }}" class="koval-sheet--tinted p-4">
                                        <div class="flex flex-wrap items-center justify-between gap-2 font-mono text-xs">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <a href="{{ route('profile.show', $child->user->username) }}" class="koval-link font-semibold text-[var(--ink)]">{{ $child->user->name }}</a>
                                                <x-badge-rank :points="$child->user->reputation_points" />
                                                <span class="text-[var(--quiet)]">&bull; {{ $child->created_at?->diffForHumans() }}</span>
                                            </div>
                                            @auth
                                                @can('delete', $child)
                                                    <form method="POST" action="{{ route('forum.replies.destroy', $child) }}" onsubmit="return confirm('Hapus balasan ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="koval-link text-[var(--ink)]">Hapus</button>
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

        {{-- REPLY COMPOSER (AUTH ONLY TO KEEP GUEST LSCACHE CSRF-FREE) --}}
        <section class="koval-sheet--dashed mt-8 p-5 sm:p-6">
            @auth
                @if ($thread->is_locked && ! auth()->user()->isStaff())
                    <p class="font-mono text-sm font-medium text-[var(--ink)]">Thread ini dikunci oleh moderator sehingga balasan baru dinonaktifkan.</p>
                @else
                    <h2 class="text-lg font-bold text-[var(--ink)]">Tulis Balasan Anda</h2>

                    <div x-show="replyToId" x-cloak class="mt-3 flex items-center justify-between border border-[var(--ink)] bg-[var(--light)] px-3.5 py-2 font-mono text-xs text-[var(--ink)]">
                        <span>Membalas komentar dari <strong x-text="replyToName"></strong></span>
                        <button type="button" @click="replyToId = null; replyToName = ''" class="koval-link font-semibold">Batalkan</button>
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
                                class="koval-input"
                            >{{ old('body') }}</textarea>
                            @error('body')
                                <p class="mt-1.5 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p>
                            @enderror
                            @error('parent_id')
                                <p class="mt-1.5 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <p class="font-mono text-xs text-[var(--quiet)]">Format Markdown aman didukung. Tag HTML mentah dibersihkan otomatis.</p>
                            <button type="submit" class="cut-button">
                                <span>Kirim balasan (+2 pts)</span>
                                <span aria-hidden="true">&#8599;</span>
                            </button>
                        </div>
                    </form>
                @endif
            @else
                <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                    <div>
                        <p class="koval-label">Partisipasi Komunitas</p>
                        <h2 class="mt-1 text-lg font-bold text-[var(--ink)]">Ingin Ikut Berdiskusi?</h2>
                        <p class="mt-1 text-sm text-[var(--body)]">Masuk dalam 1 klik dengan Google untuk membalas thread, memberi upvote, dan mengumpulkan pangkat Leonida.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('auth.google.redirect') }}" class="cut-button">
                            <span>Masuk dengan Google</span>
                            <span aria-hidden="true">&#8599;</span>
                        </a>
                        <a href="{{ route('login') }}" class="cut-button cut-button--ghost">
                            Masuk Email
                        </a>
                    </div>
                </div>
            @endauth
        </section>

        {{-- REPORT MODAL (AUTH ONLY) --}}
        @auth
            <div x-show="reportOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-[#111110]/75 p-4">
                <div @click.outside="reportOpen = false" class="koval-sheet w-full max-w-md p-6">
                    <p class="koval-label">Moderasi Komunitas</p>
                    <h3 class="mt-1 text-lg font-bold text-[var(--ink)]">Laporkan Konten ke Moderator</h3>
                    <form method="POST" action="{{ route('interactions.report') }}" class="mt-4 space-y-4">
                        @csrf
                        <input type="hidden" name="reportable_type" :value="reportType">
                        <input type="hidden" name="reportable_id" :value="reportId">

                        <div>
                            <label for="report-reason" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Alasan Pelaporan</label>
                            <select id="report-reason" name="reason" required class="koval-input mt-1.5">
                                <option value="spam">Spam / Promosi Ilegal</option>
                                <option value="tautan_berbahaya">Tautan Berbahaya / Phishing</option>
                                <option value="konten_tidak_pantas">Konten Tidak Pantas / Melanggar Aturan</option>
                                <option value="duplikat">Topik Duplikat</option>
                                <option value="hak_cipta">Pelanggaran Hak Cipta</option>
                            </select>
                        </div>

                        <div>
                            <label for="report-notes" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Catatan Tambahan (opsional)</label>
                            <textarea id="report-notes" name="notes" rows="3" maxlength="300" class="koval-input mt-1.5"></textarea>
                        </div>

                        <div class="flex justify-end gap-2">
                            <button type="button" @click="reportOpen = false" class="cut-button cut-button--ghost !min-h-10 !text-xs">Batal</button>
                            <button type="submit" class="cut-button !min-h-10 !text-xs">Kirim laporan &#8599;</button>
                        </div>
                    </form>
                </div>
            </div>
        @endauth
    </div>
</x-app-layout>
