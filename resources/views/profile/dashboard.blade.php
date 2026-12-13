<x-app-layout title="Dashboard Komunitas" robots="noindex, nofollow">
    @php
        $rank = $user->rank;
        $next = $rank->nextThreshold();
        $progress = $next !== null
            ? min(100, (int) round((($user->reputation_points - $rank->minPoints()) / max(1, $next - $rank->minPoints())) * 100))
            : 100;
    @endphp

    <div class="flex flex-col gap-4 border-b border-[var(--border)] pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="koval-label">/dashboard</p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-[var(--ink)] sm:text-3xl">Halo, {{ $user->name }}</h1>
            <div class="mt-2 flex flex-wrap items-center gap-3">
                <x-badge-rank :points="$user->reputation_points" :show-points="true" />
                <a href="{{ route('profile.show', $user->username) }}" class="koval-link font-mono text-xs text-[var(--ink)]">
                    Lihat profil publik ({{ '@' . $user->username }}) &#8599;
                </a>
            </div>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('forum.threads.create') }}" class="cut-button !min-h-10 !text-xs">
                <span>Buat thread</span>
                <span aria-hidden="true">&#8599;</span>
            </a>
            <a href="{{ route('mods.create') }}" class="cut-button cut-button--ghost !min-h-10 !text-xs">Ajukan Mod</a>
            <a href="{{ route('gallery.create') }}" class="cut-button cut-button--ghost !min-h-10 !text-xs">Unggah Fan Art</a>
            <a href="{{ route('profile.edit') }}" class="cut-button cut-button--ghost !min-h-10 !text-xs">Edit Profil</a>
        </div>
    </div>

    {{-- Rank Progress Card --}}
    <section class="koval-sheet--dashed mt-6 p-5">
        <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
            <span class="font-semibold text-[var(--ink)]">Progres Pangkat Leonida: {{ $rank->label() }}</span>
            <span class="font-mono text-xs text-[var(--quiet)] tabular-nums">
                @if ($next !== null)
                    {{ number_format($user->reputation_points) }} / {{ number_format($next) }} poin menuju pangkat berikutnya
                @else
                    Pangkat Tertinggi Tercapai (Kingpin)
                @endif
            </span>
        </div>
        <div class="mt-3 h-2.5 overflow-hidden border border-[var(--border)] bg-[var(--light)]">
            <div class="h-full bg-[var(--ink)]" style="width: {{ $progress }}%"></div>
        </div>
    </section>

    <div class="mt-8 grid gap-8 lg:grid-cols-2">
        {{-- My Threads --}}
        <section class="koval-sheet p-6">
            <h2 class="koval-label border-b border-[var(--hairline)] pb-2.5">Thread Forum Saya</h2>
            <div class="mt-2 divide-y divide-[var(--hairline)]">
                @forelse ($myThreads as $thread)
                    <a href="{{ $thread->canonicalUrl() }}" class="group flex items-start justify-between gap-3 py-3 first:pt-2 last:pb-0">
                        <div class="min-w-0">
                            <span class="koval-link font-semibold text-[var(--ink)]">{{ $thread->title }}</span>
                            <p class="mt-1 font-mono text-xs text-[var(--quiet)]">{{ $thread->category->name }} &bull; {{ $thread->replies_count }} balasan &bull; {{ $thread->created_at?->diffForHumans() }}</p>
                        </div>
                        <span class="shrink-0 font-mono text-sm text-[var(--ink)]" aria-hidden="true">&#8599;</span>
                    </a>
                @empty
                    <p class="py-4 text-sm text-[var(--quiet)]">Anda belum membuat thread diskusi.</p>
                @endforelse
            </div>
        </section>

        {{-- My Submissions (Mods + Fan Arts Moderation Status) --}}
        <section class="space-y-6">
            <div class="koval-sheet p-6">
                <h2 class="koval-label border-b border-[var(--hairline)] pb-2.5">Kiriman Mod Saya</h2>
                <div class="mt-2 divide-y divide-[var(--hairline)]">
                    @forelse ($myMods as $mod)
                        <div class="py-3 first:pt-2 last:pb-0">
                            <div class="flex items-center justify-between gap-2">
                                <a href="{{ route('mods.show', $mod) }}" class="koval-link font-semibold text-[var(--ink)]">{{ $mod->title }}</a>
                                <span class="koval-tag {{ $mod->status === \App\Enums\ModerationStatus::Approved ? 'koval-tag--solid' : ($mod->status === \App\Enums\ModerationStatus::Rejected ? 'koval-tag--dashed' : '') }}">
                                    {{ strtoupper($mod->status->label()) }}
                                </span>
                            </div>
                            @if ($mod->rejection_reason)
                                <p class="koval-sheet--dashed mt-2 p-2 font-mono text-xs text-[var(--body)]">Alasan penolakan: {{ $mod->rejection_reason }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="py-4 text-sm text-[var(--quiet)]">Belum ada pengajuan mod.</p>
                    @endforelse
                </div>
            </div>

            <div class="koval-sheet p-6">
                <h2 class="koval-label border-b border-[var(--hairline)] pb-2.5">Kiriman Fan Art Saya</h2>
                <div class="mt-2 divide-y divide-[var(--hairline)]">
                    @forelse ($myFanArts as $art)
                        <div class="py-3 first:pt-2 last:pb-0">
                            <div class="flex items-center justify-between gap-2">
                                <a href="{{ route('gallery.show', $art) }}" class="koval-link font-semibold text-[var(--ink)]">{{ $art->title }}</a>
                                <span class="koval-tag {{ $art->status === \App\Enums\ModerationStatus::Approved ? 'koval-tag--solid' : ($art->status === \App\Enums\ModerationStatus::Rejected ? 'koval-tag--dashed' : '') }}">
                                    {{ strtoupper($art->status->label()) }}
                                </span>
                            </div>
                            @if ($art->rejection_reason)
                                <p class="koval-sheet--dashed mt-2 p-2 font-mono text-xs text-[var(--body)]">Alasan penolakan: {{ $art->rejection_reason }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="py-4 text-sm text-[var(--quiet)]">Belum ada karya fan art yang diunggah.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
