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
        <div class="mb-6 rounded-xl border border-amber-500/40 bg-amber-950/50 p-4 text-sm text-amber-200">
            Status Karya: <strong>{{ $fanArt->status->label() }}</strong>. Hanya pengunggah dan moderator yang dapat melihat halaman ini sebelum disetujui.
        </div>
    @endif

    <div class="grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <figure class="overflow-hidden rounded-2xl border border-[var(--color-border-subtle)] bg-[#04050a]">
                <img src="{{ $fanArt->imageUrl() }}" alt="{{ $fanArt->title }}" class="mx-auto max-h-[75vh] w-full object-contain">
            </figure>
        </div>

        <aside class="space-y-6 lg:col-span-4">
            <div class="rounded-2xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-6">
                <span class="rounded-md border border-cyan-500/30 bg-cyan-950/60 px-2.5 py-1 font-[family-name:var(--font-hud)] text-xs font-semibold text-cyan-200">
                    {{ $fanArt->style_category->label() }}
                </span>
                <h1 class="mt-3 text-2xl font-bold text-white">{{ $fanArt->title }}</h1>

                @if ($fanArt->caption)
                    <p class="mt-3 text-sm leading-relaxed text-[var(--color-ink-secondary)]">{{ $fanArt->caption }}</p>
                @endif

                <div class="mt-5 flex items-center gap-3 border-t border-[var(--color-border-subtle)] pt-4">
                    <a href="{{ route('profile.show', $fanArt->user->username) }}" class="flex h-10 w-10 items-center justify-center rounded-full bg-[var(--color-brand)]/30 font-[family-name:var(--font-hud)] text-xs font-bold text-[var(--color-brand-light)]">
                        {{ $fanArt->user->initials() }}
                    </a>
                    <div>
                        <a href="{{ route('profile.show', $fanArt->user->username) }}" class="text-sm font-semibold text-white hover:text-[var(--color-cyan)]">{{ $fanArt->user->name }}</a>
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
                                :class="liked ? 'bg-[var(--color-vice)] text-white' : 'border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] text-white hover:border-[var(--color-vice)]'"
                                class="flex min-h-11 w-full items-center justify-center gap-2 rounded-xl px-4 text-sm font-semibold transition"
                            >
                                <span x-text="liked ? 'Disukai' : 'Apresiasi Karya'">Apresiasi Karya</span>
                                <span class="font-[family-name:var(--font-hud)] tabular-nums" x-text="count">{{ $fanArt->likes_count }}</span>
                            </button>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="flex min-h-11 flex-1 items-center justify-center gap-2 rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-4 text-sm font-semibold text-white hover:border-[var(--color-vice)]">
                            <span>Apresiasi Karya</span>
                            <span class="font-[family-name:var(--font-hud)] tabular-nums">{{ $fanArt->likes_count }}</span>
                        </a>
                    @endauth
                </div>

                @if ($fanArt->social_link)
                    <a
                        href="{{ $fanArt->social_link }}"
                        target="_blank"
                        rel="ugc nofollow noopener noreferrer"
                        class="mt-3 flex min-h-11 w-full items-center justify-center rounded-xl border border-cyan-500/40 bg-cyan-950/30 px-4 text-sm font-semibold text-cyan-200 hover:bg-cyan-950/60"
                    >
                        Kunjungi Portofolio Kreator &nearr;
                    </a>
                @endif
            </div>
        </aside>
    </div>

    @if ($related->isNotEmpty())
        <section class="mt-12">
            <h2 class="text-xl font-bold text-white">Karya Pilihan Lainnya</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($related as $item)
                    <a href="{{ route('gallery.show', $item) }}" class="overflow-hidden rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)]">
                        <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" loading="lazy" class="aspect-[4/3] w-full object-cover">
                        <div class="p-3.5">
                            <h3 class="truncate text-sm font-semibold text-white">{{ $item->title }}</h3>
                            <p class="mt-0.5 text-xs text-[var(--color-ink-muted)]">{{ $item->user->name }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</x-app-layout>
