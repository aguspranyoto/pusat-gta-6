<x-app-layout
    :title="$fanArt->title.' — Galeri Fan Art'"
    :description="$fanArt->caption ?: $fanArt->title.' karya '.$fanArt->user->name.' di Galeri Fan Art PusatGTA6.id'"
    :og-image="$fanArt->imageUrl()"
    :canonical="route('gallery.show', $fanArt)"
    :json-ld="$jsonLd"
>
    <x-breadcrumb :items="[
        ['label' => 'Galeri Fan Art', 'url' => route('gallery.index')],
        ['label' => $fanArt->title],
    ]" />

    @if ($fanArt->status !== \App\Enums\ModerationStatus::Approved)
        <div class="koval-sheet--dashed mb-6 p-4 font-mono text-xs text-[var(--ink)]">
            STATUS KARYA: <strong>{{ strtoupper($fanArt->status->label()) }}</strong> — Hanya pengunggah dan moderator yang dapat melihat halaman ini sebelum disetujui.
        </div>
    @endif

    <div class="grid gap-8 lg:grid-cols-12">
        <div class="min-w-0 lg:col-span-8">
            <figure class="koval-sheet bg-[var(--light)] p-2">
                <img src="{{ $fanArt->imageUrl() }}" alt="{{ $fanArt->title }}" class="mx-auto max-h-[75vh] w-full object-contain">
            </figure>
        </div>

        <aside class="min-w-0 space-y-6 lg:col-span-4">
            <div class="koval-sheet--dashed p-6">
                <span class="koval-tag koval-tag--solid">
                    {{ strtoupper($fanArt->style_category->label()) }}
                </span>
                <h1 class="mt-3 text-2xl font-bold tracking-tight text-[var(--ink)]">{{ $fanArt->title }}</h1>

                @if ($fanArt->caption)
                    <p class="mt-3 text-sm leading-relaxed text-[var(--body)]">{{ $fanArt->caption }}</p>
                @endif

                <div class="mt-5 flex items-center gap-3 border-t border-[var(--hairline)] pt-4">
                    <a href="{{ route('profile.show', $fanArt->user->username) }}" class="flex h-10 w-10 items-center justify-center border border-[var(--ink)] bg-[var(--ink)] font-mono text-xs font-bold text-[var(--ground)]">
                        {{ $fanArt->user->initials() }}
                    </a>
                    <div>
                        <a href="{{ route('profile.show', $fanArt->user->username) }}" class="koval-link text-sm font-semibold text-[var(--ink)]">{{ $fanArt->user->name }}</a>
                        <div class="mt-0.5"><x-badge-rank :points="$fanArt->user->reputation_points" /></div>
                    </div>
                </div>

                {{-- Interactive Upvote Button --}}
                <div class="mt-6 flex flex-wrap gap-3">
                    @auth
                        <div
                            x-data="{
                                liked: @js($isLiked),
                                count: {{ (int) $fanArt->likes_count }},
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
                                            body: JSON.stringify({ type: 'fan_art', id: {{ $fanArt->id }} })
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
                            class="flex-1"
                        >
                            <button
                                type="button"
                                @click="toggle"
                                :disabled="busy"
                                :class="liked ? 'cut-button w-full' : 'cut-button cut-button--ghost w-full'"
                            >
                                <span x-text="liked ? 'Disukai' : 'Apresiasi Karya'">Apresiasi Karya</span>
                                <span class="tabular-nums" x-text="'(' + count + ')'">({{ $fanArt->likes_count }})</span>
                            </button>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="cut-button cut-button--ghost w-full">
                            <span>Apresiasi Karya</span>
                            <span class="tabular-nums">({{ $fanArt->likes_count }})</span>
                        </a>
                    @endauth
                </div>

                @if ($fanArt->social_link)
                    <a
                        href="{{ $fanArt->social_link }}"
                        target="_blank"
                        rel="ugc nofollow noopener noreferrer"
                        class="cut-button mt-3 w-full"
                    >
                        <span>Kunjungi portofolio kreator</span>
                        <span aria-hidden="true">&#8599;</span>
                    </a>
                @endif
            </div>
        </aside>
    </div>

    @if ($related->isNotEmpty())
        <section class="mt-12 border-t border-[var(--border)] pt-8">
            <p class="koval-label">Galeri Terkait</p>
            <h2 class="mt-1 text-xl font-bold text-[var(--ink)]">Karya Pilihan Lainnya</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($related as $item)
                    <a href="{{ route('gallery.show', $item) }}" class="koval-sheet group block overflow-hidden">
                        <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" loading="lazy" class="aspect-[4/3] w-full border-b border-[var(--hairline)] object-cover">
                        <div class="flex items-start justify-between gap-2 p-3.5">
                            <div class="min-w-0">
                                <h3 class="truncate text-sm font-semibold text-[var(--ink)]"><span class="koval-link">{{ $item->title }}</span></h3>
                                <p class="mt-0.5 font-mono text-[11px] text-[var(--quiet)]">{{ $item->user->name }}</p>
                            </div>
                            <span class="shrink-0 font-mono text-xs text-[var(--ink)]" aria-hidden="true">&#8599;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</x-app-layout>
