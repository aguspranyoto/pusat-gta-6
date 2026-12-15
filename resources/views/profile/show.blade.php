<x-app-layout
    :title="$profileUser->name.' (@'.$profileUser->username.')'"
    :description="$profileUser->bio ?: 'Profil komunitas '.$profileUser->name.' di PusatGTA6.id — pangkat '.$profileUser->rank->label()"
    :robots="$robots"
>
    <div class="koval-sheet p-6 sm:p-8">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                @if ($profileUser->avatarUrl())
                    <img src="{{ $profileUser->avatarUrl() }}" alt="{{ $profileUser->name }}" class="h-20 w-20 border border-[var(--ink)] object-cover grayscale" width="80" height="80">
                @else
                    <span class="flex h-20 w-20 items-center justify-center border border-[var(--ink)] bg-[var(--ink)] font-mono text-2xl font-bold text-[var(--ground)]">
                        {{ $profileUser->initials() }}
                    </span>
                @endif
                <div>
                    <p class="koval-label">/u/{{ $profileUser->username }}</p>
                    <h1 class="mt-1 text-2xl font-bold tracking-tight text-[var(--ink)]">{{ $profileUser->name }}</h1>
                    <p class="font-mono text-xs text-[var(--quiet)]">{{ '@' . $profileUser->username }} &bull; Bergabung {{ $profileUser->created_at?->translatedFormat('M Y') }}</p>
                    <div class="mt-2">
                        <x-badge-rank :points="$profileUser->reputation_points" :show-points="true" />
                    </div>
                </div>
            </div>

            @php
                $socials = $profileUser->social_links_json ?? [];
            @endphp
            @if (! empty($socials))
                <div class="flex flex-wrap gap-2 font-mono text-xs">
                    @if (! empty($socials['x']))
                        <a href="{{ $socials['x'] }}" target="_blank" rel="ugc nofollow noopener noreferrer" class="cut-button cut-button--ghost !min-h-9 !px-3 !py-1.5 !text-xs">X / Twitter &#8599;</a>
                    @endif
                    @if (! empty($socials['instagram']))
                        <a href="{{ $socials['instagram'] }}" target="_blank" rel="ugc nofollow noopener noreferrer" class="cut-button cut-button--ghost !min-h-9 !px-3 !py-1.5 !text-xs">Instagram &#8599;</a>
                    @endif
                    @if (! empty($socials['youtube']))
                        <a href="{{ $socials['youtube'] }}" target="_blank" rel="ugc nofollow noopener noreferrer" class="cut-button cut-button--ghost !min-h-9 !px-3 !py-1.5 !text-xs">YouTube &#8599;</a>
                    @endif
                    @if (! empty($socials['discord']))
                        <span class="koval-tag">Discord: {{ $socials['discord'] }}</span>
                    @endif
                    @if (! empty($socials['gamertag']['id']))
                        <span class="koval-tag koval-tag--solid uppercase">
                            {{ $socials['gamertag']['platform'] ?? 'ID' }}: {{ $socials['gamertag']['id'] }}
                        </span>
                    @endif
                </div>
            @endif
        </div>

        @if ($profileUser->bio)
            <p class="mt-5 max-w-2xl border-t border-[var(--hairline)] pt-4 text-sm leading-relaxed text-[var(--body)]">{{ $profileUser->bio }}</p>
        @endif
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-12">
        <section class="min-w-0 lg:col-span-7">
            <p class="koval-label">Aktivitas Forum</p>
            <h2 class="mt-1 text-xl font-bold text-[var(--ink)]">Diskusi Forum Terbaru</h2>
            <div class="koval-sheet mt-4 divide-y divide-[var(--hairline)]">
                @forelse ($threads as $thread)
                    <a href="{{ $thread->canonicalUrl() }}" class="group flex items-start justify-between gap-4 p-4 transition-colors hover:bg-[var(--light)]">
                        <div class="min-w-0">
                            <span class="font-mono text-[11px] text-[var(--quiet)] uppercase">{{ $thread->category->name }}</span>
                            <h3 class="mt-1 font-semibold text-[var(--ink)]"><span class="koval-link">{{ $thread->title }}</span></h3>
                            <p class="mt-1 font-mono text-xs text-[var(--quiet)]">{{ $thread->replies_count }} balasan &bull; {{ $thread->created_at?->diffForHumans() }}</p>
                        </div>
                        <span class="shrink-0 font-mono text-sm text-[var(--ink)]" aria-hidden="true">&#8599;</span>
                    </a>
                @empty
                    <p class="p-5 text-sm text-[var(--quiet)]">Belum ada thread diskusi publik.</p>
                @endforelse
            </div>
        </section>

        <section class="min-w-0 space-y-6 lg:col-span-5">
            <div>
                <p class="koval-label">Galeri Visual</p>
                <h2 class="mt-1 text-xl font-bold text-[var(--ink)]">Karya Galeri Disetujui</h2>
                @if ($fanArts->isEmpty())
                    <p class="mt-3 text-sm text-[var(--quiet)]">Belum ada karya fan art.</p>
                @else
                    <div class="mt-4 grid grid-cols-2 gap-3">
                        @foreach ($fanArts as $art)
                            <a href="{{ route('gallery.show', $art) }}" class="koval-sheet group block overflow-hidden">
                                <img src="{{ $art->imageUrl() }}" alt="{{ $art->title }}" loading="lazy" class="aspect-[4/3] w-full border-b border-[var(--hairline)] object-cover grayscale">
                                <p class="truncate p-2.5 text-xs font-semibold text-[var(--ink)]"><span class="koval-link">{{ $art->title }}</span></p>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            @if ($mods->isNotEmpty())
                <div>
                    <p class="koval-label">Kontribusi Mod</p>
                    <h2 class="mt-1 text-xl font-bold text-[var(--ink)]">Mod Terkurasi</h2>
                    <div class="koval-sheet--dashed mt-3 divide-y divide-[var(--hairline)]">
                        @foreach ($mods as $mod)
                            <a href="{{ route('mods.show', $mod) }}" class="group flex items-center justify-between gap-3 p-3.5 hover:bg-[var(--light)]">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-[var(--ink)]"><span class="koval-link">{{ $mod->title }}</span></p>
                                    <p class="font-mono text-xs text-[var(--quiet)]">{{ $mod->external_host }} &bull; {{ number_format($mod->downloads_count) }} unduh</p>
                                </div>
                                <span class="shrink-0 font-mono text-sm text-[var(--ink)]" aria-hidden="true">&#8599;</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
