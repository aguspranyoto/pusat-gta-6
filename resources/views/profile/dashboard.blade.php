<x-app-layout title="Dashboard Komunitas" robots="noindex, nofollow">
    @php
        $rank = $user->rank;
        $next = $rank->nextThreshold();
        $progress = $next !== null
            ? min(100, (int) round((($user->reputation_points - $rank->minPoints()) / max(1, $next - $rank->minPoints())) * 100))
            : 100;
    @endphp

    <div class="flex flex-col gap-4 border-b border-[var(--color-border-subtle)] pb-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white sm:text-3xl">Halo, {{ $user->name }}</h1>
            <div class="mt-2 flex flex-wrap items-center gap-2.5">
                <x-badge-rank :points="$user->reputation_points" :show-points="true" />
                <a href="{{ route('profile.show', $user->username) }}" class="text-xs font-medium text-[var(--color-cyan)] hover:underline">Lihat Profil Publik ({{ '@' . $user->username }})</a>
            </div>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('forum.threads.create') }}" class="inline-flex min-h-11 items-center rounded-lg bg-[var(--color-vice)] px-4 text-sm font-semibold text-white hover:bg-[var(--color-vice-light)]">+ Buat Thread</a>
            <a href="{{ route('mods.create') }}" class="inline-flex min-h-11 items-center rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-surface)] px-4 text-sm font-semibold text-white hover:border-[var(--color-cyan)]">Ajukan Mod</a>
            <a href="{{ route('gallery.create') }}" class="inline-flex min-h-11 items-center rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-surface)] px-4 text-sm font-semibold text-white hover:border-[var(--color-cyan)]">Unggah Fan Art</a>
            <a href="{{ route('profile.edit') }}" class="inline-flex min-h-11 items-center rounded-lg border border-[var(--color-border-subtle)] px-4 text-sm text-[var(--color-ink-secondary)] hover:text-white">Edit Profil</a>
        </div>
    </div>

    {{-- Rank Progress Card --}}
    <section class="mt-6 rounded-2xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-5">
        <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
            <span class="font-semibold text-white">Progres Pangkat Leonida: {{ $rank->label() }}</span>
            <span class="font-[family-name:var(--font-hud)] text-xs text-[var(--color-cyan)] tabular-nums">
                @if ($next !== null)
                    {{ number_format($user->reputation_points) }} / {{ number_format($next) }} poin menuju pangkat berikutnya
                @else
                    Pangkat Tertinggi Tercapai (Kingpin)!
                @endif
            </span>
        </div>
        <div class="mt-3 h-2.5 overflow-hidden rounded-full bg-[var(--color-canvas)]">
            <div class="h-full rounded-full bg-gradient-to-r from-[var(--color-vice)] via-[var(--color-brand)] to-[var(--color-cyan)]" style="width: {{ $progress }}%"></div>
        </div>
    </section>

    <div class="mt-8 grid gap-8 lg:grid-cols-2">
        {{-- My Threads --}}
        <section class="rounded-2xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-6">
            <h2 class="text-lg font-bold text-white">Thread Forum Saya</h2>
            <div class="mt-4 divide-y divide-[var(--color-border-subtle)]/70">
                @forelse ($myThreads as $thread)
                    <div class="py-3 first:pt-0 last:pb-0">
                        <a href="{{ $thread->canonicalUrl() }}" class="font-semibold text-[var(--color-ink)] hover:text-[var(--color-cyan)]">{{ $thread->title }}</a>
                        <p class="mt-1 text-xs text-[var(--color-ink-muted)]">{{ $thread->category->name }} &bull; {{ $thread->replies_count }} balasan &bull; {{ $thread->created_at?->diffForHumans() }}</p>
                    </div>
                @empty
                    <p class="text-sm text-[var(--color-ink-muted)]">Anda belum membuat thread diskusi.</p>
                @endforelse
            </div>
        </section>

        {{-- My Submissions (Mods + Fan Arts Moderation Status) --}}
        <section class="space-y-6">
            <div class="rounded-2xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-6">
                <h2 class="text-lg font-bold text-white">Kiriman Mod Saya</h2>
                <div class="mt-4 divide-y divide-[var(--color-border-subtle)]/70">
                    @forelse ($myMods as $mod)
                        <div class="py-3 first:pt-0 last:pb-0">
                            <div class="flex items-center justify-between gap-2">
                                <a href="{{ route('mods.show', $mod) }}" class="font-semibold text-white hover:text-[var(--color-cyan)]">{{ $mod->title }}</a>
                                <span class="rounded px-2 py-0.5 text-xs font-semibold {{ $mod->status === \App\Enums\ModerationStatus::Approved ? 'bg-emerald-950 text-emerald-300' : ($mod->status === \App\Enums\ModerationStatus::Rejected ? 'bg-rose-950 text-rose-300' : 'bg-amber-950 text-amber-300') }}">
                                    {{ $mod->status->label() }}
                                </span>
                            </div>
                            @if ($mod->rejection_reason)
                                <p class="mt-1.5 rounded-lg bg-rose-950/50 p-2 text-xs text-rose-200">Alasan penolakan: {{ $mod->rejection_reason }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-[var(--color-ink-muted)]">Belum ada pengajuan mod.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-6">
                <h2 class="text-lg font-bold text-white">Kiriman Fan Art Saya</h2>
                <div class="mt-4 divide-y divide-[var(--color-border-subtle)]/70">
                    @forelse ($myFanArts as $art)
                        <div class="py-3 first:pt-0 last:pb-0">
                            <div class="flex items-center justify-between gap-2">
                                <a href="{{ route('gallery.show', $art) }}" class="font-semibold text-white hover:text-[var(--color-cyan)]">{{ $art->title }}</a>
                                <span class="rounded px-2 py-0.5 text-xs font-semibold {{ $art->status === \App\Enums\ModerationStatus::Approved ? 'bg-emerald-950 text-emerald-300' : ($art->status === \App\Enums\ModerationStatus::Rejected ? 'bg-rose-950 text-rose-300' : 'bg-amber-950 text-amber-300') }}">
                                    {{ $art->status->label() }}
                                </span>
                            </div>
                            @if ($art->rejection_reason)
                                <p class="mt-1.5 rounded-lg bg-rose-950/50 p-2 text-xs text-rose-200">Alasan penolakan: {{ $art->rejection_reason }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-[var(--color-ink-muted)]">Belum ada karya fan art yang diunggah.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
