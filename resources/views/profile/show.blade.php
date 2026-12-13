<x-app-layout
    :title="$profileUser->name.' (@'.$profileUser->username.')'"
    :description="$profileUser->bio ?: 'Profil komunitas '.$profileUser->name.' di PusatGTA6.id — pangkat '.$profileUser->rank->label()"
    :robots="$robots"
>
    <div class="rounded-2xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-6 sm:p-8">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                @if ($profileUser->avatarUrl())
                    <img src="{{ $profileUser->avatarUrl() }}" alt="{{ $profileUser->name }}" class="h-20 w-20 rounded-2xl border border-[var(--color-border-subtle)] object-cover" width="80" height="80">
                @else
                    <span class="flex h-20 w-20 items-center justify-center rounded-2xl bg-gradient-to-br from-[var(--color-brand)] to-[var(--color-vice)] font-[family-name:var(--font-display)] text-2xl font-bold text-white">
                        {{ $profileUser->initials() }}
                    </span>
                @endif
                <div>
                    <h1 class="text-2xl font-bold text-white">{{ $profileUser->name }}</h1>
                    <p class="text-sm text-[var(--color-ink-muted)]">{{ '@' . $profileUser->username }} &bull; Bergabung {{ $profileUser->created_at?->translatedFormat('M Y') }}</p>
                    <div class="mt-2">
                        <x-badge-rank :points="$profileUser->reputation_points" :show-points="true" />
                    </div>
                </div>
            </div>

            @php
                $socials = $profileUser->social_links_json ?? [];
            @endphp
            @if (! empty($socials))
                <div class="flex flex-wrap gap-2 text-xs">
                    @if (! empty($socials['x']))
                        <a href="{{ $socials['x'] }}" target="_blank" rel="ugc nofollow noopener noreferrer" class="rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 py-2 text-[var(--color-ink-secondary)] hover:text-white">X / Twitter</a>
                    @endif
                    @if (! empty($socials['instagram']))
                        <a href="{{ $socials['instagram'] }}" target="_blank" rel="ugc nofollow noopener noreferrer" class="rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 py-2 text-[var(--color-ink-secondary)] hover:text-white">Instagram</a>
                    @endif
                    @if (! empty($socials['youtube']))
                        <a href="{{ $socials['youtube'] }}" target="_blank" rel="ugc nofollow noopener noreferrer" class="rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 py-2 text-[var(--color-ink-secondary)] hover:text-white">YouTube</a>
                    @endif
                    @if (! empty($socials['discord']))
                        <span class="rounded-lg border border-indigo-500/30 bg-indigo-950/50 px-3 py-2 text-indigo-200">Discord: {{ $socials['discord'] }}</span>
                    @endif
                    @if (! empty($socials['gamertag']['id']))
                        <span class="rounded-lg border border-cyan-500/30 bg-cyan-950/50 px-3 py-2 font-mono text-cyan-200 uppercase">
                            {{ $socials['gamertag']['platform'] ?? 'ID' }}: {{ $socials['gamertag']['id'] }}
                        </span>
                    @endif
                </div>
            @endif
        </div>

        @if ($profileUser->bio)
            <p class="mt-5 max-w-2xl text-sm leading-relaxed text-[var(--color-ink-secondary)]">{{ $profileUser->bio }}</p>
        @endif
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-12">
        <section class="lg:col-span-7">
            <h2 class="text-xl font-bold text-white">Diskusi Forum Terbaru</h2>
            <div class="mt-4 divide-y divide-[var(--color-border-subtle)] rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)]">
                @forelse ($threads as $thread)
                    <a href="{{ $thread->canonicalUrl() }}" class="block p-4 transition hover:bg-[var(--color-surface-elevated)]/50">
                        <span class="text-xs text-[var(--color-cyan)]">{{ $thread->category->name }}</span>
                        <h3 class="mt-1 font-semibold text-white">{{ $thread->title }}</h3>
                        <p class="mt-1 text-xs text-[var(--color-ink-muted)]">{{ $thread->replies_count }} balasan &bull; {{ $thread->created_at?->diffForHumans() }}</p>
                    </a>
                @empty
                    <p class="p-5 text-sm text-[var(--color-ink-muted)]">Belum ada thread diskusi publik.</p>
                @endforelse
            </div>
        </section>

        <section class="space-y-6 lg:col-span-5">
            <div>
                <h2 class="text-xl font-bold text-white">Karya Galeri Disetujui</h2>
                @if ($fanArts->isEmpty())
                    <p class="mt-3 text-sm text-[var(--color-ink-muted)]">Belum ada karya fan art.</p>
                @else
                    <div class="mt-4 grid grid-cols-2 gap-3">
                        @foreach ($fanArts as $art)
                            <a href="{{ route('gallery.show', $art) }}" class="overflow-hidden rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)]">
                                <img src="{{ $art->imageUrl() }}" alt="{{ $art->title }}" loading="lazy" class="aspect-[4/3] w-full object-cover">
                                <p class="truncate p-2.5 text-xs font-semibold text-white">{{ $art->title }}</p>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            @if ($mods->isNotEmpty())
                <div>
                    <h2 class="text-xl font-bold text-white">Mod Terkurasi</h2>
                    <div class="mt-3 space-y-2">
                        @foreach ($mods as $mod)
                            <a href="{{ route('mods.show', $mod) }}" class="block rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-3.5 hover:border-[var(--color-cyan)]/60">
                                <p class="text-sm font-semibold text-white">{{ $mod->title }}</p>
                                <p class="text-xs text-[var(--color-ink-muted)]">{{ $mod->external_host }} &bull; {{ number_format($mod->downloads_count) }} unduh</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
