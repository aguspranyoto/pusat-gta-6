<x-app-layout
    :title="$mod->title.' — Mod GTA 6'"
    :description="$mod->summary"
    :og-image="$coverUrl"
    :canonical="route('mods.show', $mod)"
    :json-ld="$jsonLd"
>
    <div x-data="{ lightboxUrl: null, lightboxAlt: '' }">
        <x-breadcrumb :items="[
            ['label' => 'Direktori Mod', 'url' => route('mods.index')],
            ['label' => $mod->title],
        ]" />

        @if ($mod->status !== \App\Enums\ModerationStatus::Approved)
            <div class="koval-sheet--dashed mb-6 p-4 font-mono text-xs text-[var(--ink)]">
                STATUS MOD: <strong>{{ strtoupper($mod->status->label()) }}</strong> — Halaman ini hanya dapat dilihat oleh pengaju dan moderator hingga disetujui.
            </div>
        @endif

        <div class="grid gap-8 lg:grid-cols-12">
            {{-- MAIN CONTENT --}}
            <div class="min-w-0 lg:col-span-8">
                <p class="koval-label">/mods/{{ $mod->slug }}</p>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-[var(--ink)] sm:text-4xl">{{ $mod->title }}</h1>
                <p class="mt-3 text-base text-[var(--body)]">{{ $mod->summary }}</p>

                {{-- Screenshot Gallery + Lightbox --}}
                @if ($screenshots !== [])
                    <div class="mt-6 space-y-3">
                        <button
                            type="button"
                            @click="lightboxUrl = @js($screenshots[0]['url']); lightboxAlt = @js($screenshots[0]['alt'])"
                            class="block w-full overflow-hidden border border-[var(--border)] bg-[var(--light)]"
                        >
                            <img src="{{ $screenshots[0]['url'] }}" alt="{{ $screenshots[0]['alt'] }}" width="{{ $screenshots[0]['width'] }}" height="{{ $screenshots[0]['height'] }}" class="aspect-video w-full object-cover">
                        </button>

                        @if (count($screenshots) > 1)
                            <div class="grid grid-cols-3 gap-3">
                                @foreach (array_slice($screenshots, 1) as $shot)
                                    <button
                                        type="button"
                                        @click="lightboxUrl = @js($shot['url']); lightboxAlt = @js($shot['alt'])"
                                        class="overflow-hidden border border-[var(--border)] bg-[var(--light)] transition-colors hover:border-[var(--ink)]"
                                    >
                                        <img src="{{ $shot['url'] }}" alt="{{ $shot['alt'] }}" loading="lazy" class="aspect-video w-full object-cover">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Safe YouTube Embed (youtube-nocookie.com) --}}
                @if ($youtubeVideoId)
                    <section class="mt-8">
                        <p class="koval-label">Showcase Video</p>
                        <h2 class="mt-1 text-xl font-bold text-[var(--ink)]">Video Showcase</h2>
                        <div class="mt-3 overflow-hidden border border-[var(--border)] bg-[#111110]">
                            <iframe
                                src="https://www.youtube-nocookie.com/embed/{{ $youtubeVideoId }}"
                                title="Showcase {{ $mod->title }}"
                                loading="lazy"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                                class="aspect-video w-full"
                            ></iframe>
                        </div>
                    </section>
                @endif

                {{-- Installation Guide (Safe Markdown) --}}
                <section class="koval-sheet mt-8 p-6">
                    <p class="koval-label">Dokumentasi Pemasangan</p>
                    <h2 class="mt-1 text-xl font-bold text-[var(--ink)]">Panduan Instalasi</h2>
                    <div class="prose-leonida mt-4 max-w-full overflow-x-auto break-words">
                        {!! $installGuideHtml !!}
                    </div>
                </section>

                <div class="mt-8">
                    <x-ad-slot format="horizontal" label="Iklan Detail Mod" />
                </div>
            </div>

            {{-- SPEC SHEET & SAFE EXTERNAL DOWNLOAD SIDEBAR --}}
            <aside class="min-w-0 space-y-6 lg:col-span-4">
                <div class="koval-sheet--dashed p-6">
                    <div class="flex items-center justify-between gap-2 border-b border-[var(--hairline)] pb-3">
                        <span class="koval-tag koval-tag--solid">
                            {{ $mod->external_host }}
                        </span>
                        <span class="font-mono text-xs text-[var(--quiet)] tabular-nums">{{ number_format($mod->downloads_count) }} unduh</span>
                    </div>

                    <dl class="mt-4 divide-y divide-[var(--hairline)] text-sm">
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="shrink-0 font-mono text-xs text-[var(--quiet)]">Kreator Asli</dt>
                            <dd class="min-w-0 break-words text-right font-semibold text-[var(--ink)]">{{ $mod->creator_name }}</dd>
                        </div>
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="shrink-0 font-mono text-xs text-[var(--quiet)]">Kategori</dt>
                            <dd class="min-w-0 break-words text-right font-semibold text-[var(--ink)]">{{ $mod->category->label() }}</dd>
                        </div>
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="shrink-0 font-mono text-xs text-[var(--quiet)]">Versi Gim</dt>
                            <dd class="min-w-0 break-words text-right font-mono text-xs text-[var(--ink)]">{{ $mod->game_version }}</dd>
                        </div>
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="shrink-0 font-mono text-xs text-[var(--quiet)]">Diajukan Oleh</dt>
                            <dd class="min-w-0 break-words text-right"><a href="{{ route('profile.show', $mod->submitter->username) }}" class="koval-link font-medium text-[var(--ink)]">{{ $mod->submitter->name }}</a></dd>
                        </div>
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="shrink-0 font-mono text-xs text-[var(--quiet)]">Tanggal Kurasi</dt>
                            <dd class="min-w-0 break-words text-right font-mono text-xs text-[var(--ink)]">{{ ($mod->approved_at ?? $mod->created_at)?->translatedFormat('d M Y') }}</dd>
                        </div>
                    </dl>

                    @if ($mod->status === \App\Enums\ModerationStatus::Approved)
                        <a
                            href="{{ route('mods.download', $mod) }}"
                            target="_blank"
                            rel="nofollow noopener noreferrer"
                            class="cut-button mt-6 w-full"
                        >
                            <span>Unduh via {{ $mod->external_host }}</span>
                            <span aria-hidden="true">&#8599;</span>
                        </a>
                    @endif

                    <p class="mt-4 border-t border-[var(--hairline)] pt-3 font-mono text-[11px] leading-relaxed text-[var(--quiet)]">
                        <strong>Peringatan Keamanan Eksternal:</strong> PusatGTA6.id tidak menyimpan file arsip mod di server kami. Anda akan diarahkan ke {{ $mod->external_host }}. Selalu cadangkan folder gim sebelum memasang mod.
                    </p>
                </div>

                @if ($relatedMods->isNotEmpty())
                    <section class="koval-sheet p-5">
                        <h2 class="koval-label border-b border-[var(--hairline)] pb-2.5">Mod Serupa</h2>
                        <ul class="mt-1 divide-y divide-[var(--hairline)]">
                            @foreach ($relatedMods as $rel)
                                <li class="py-3 first:pt-2 last:pb-0">
                                    <a href="{{ route('mods.show', $rel) }}" class="group flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <span class="koval-link text-sm font-semibold text-[var(--ink)]">{{ $rel->title }}</span>
                                            <p class="mt-0.5 font-mono text-[11px] text-[var(--quiet)]">{{ $rel->external_host }} &bull; {{ number_format($rel->downloads_count) }} unduh</p>
                                        </div>
                                        <span class="shrink-0 font-mono text-sm text-[var(--ink)]" aria-hidden="true">&#8599;</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </aside>
        </div>

        {{-- LIGHTBOX MODAL --}}
        <div
            x-show="lightboxUrl"
            x-cloak
            @keydown.escape.window="lightboxUrl = null"
            @click="lightboxUrl = null"
            class="fixed inset-0 z-50 flex items-center justify-center bg-[#111110]/90 p-4"
        >
            <img :src="lightboxUrl" :alt="lightboxAlt" class="max-h-[90vh] max-w-full border border-[#ffffff] object-contain">
        </div>
    </div>
</x-app-layout>
