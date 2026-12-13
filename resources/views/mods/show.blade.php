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
            <div class="mb-6 rounded-xl border border-amber-500/40 bg-amber-950/50 p-4 text-sm text-amber-200">
                Status Mod: <strong>{{ $mod->status->label() }}</strong>. Halaman ini hanya dapat dilihat oleh pengaju dan moderator hingga disetujui.
            </div>
        @endif

        <div class="grid gap-8 lg:grid-cols-12">
            {{-- MAIN CONTENT --}}
            <div class="lg:col-span-8">
                <h1 class="text-2xl font-bold text-white sm:text-4xl">{{ $mod->title }}</h1>
                <p class="mt-3 text-base text-[var(--color-ink-secondary)]">{{ $mod->summary }}</p>

                {{-- Screenshot Gallery + Lightbox --}}
                @if ($screenshots !== [])
                    <div class="mt-6 space-y-3">
                        <button
                            type="button"
                            @click="lightboxUrl = @js($screenshots[0]['url']); lightboxAlt = @js($screenshots[0]['alt'])"
                            class="block w-full overflow-hidden rounded-2xl border border-[var(--color-border-subtle)] bg-[#070811]"
                        >
                            <img src="{{ $screenshots[0]['url'] }}" alt="{{ $screenshots[0]['alt'] }}" width="{{ $screenshots[0]['width'] }}" height="{{ $screenshots[0]['height'] }}" class="aspect-video w-full object-cover">
                        </button>

                        @if (count($screenshots) > 1)
                            <div class="grid grid-cols-3 gap-3">
                                @foreach (array_slice($screenshots, 1) as $shot)
                                    <button
                                        type="button"
                                        @click="lightboxUrl = @js($shot['url']); lightboxAlt = @js($shot['alt'])"
                                        class="overflow-hidden rounded-xl border border-[var(--color-border-subtle)] bg-[#070811] transition hover:border-[var(--color-cyan)]"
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
                        <h2 class="text-xl font-bold text-white">Video Showcase</h2>
                        <div class="mt-3 overflow-hidden rounded-2xl border border-[var(--color-border-subtle)] bg-black">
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
                <section class="mt-8 rounded-2xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-6">
                    <h2 class="text-xl font-bold text-white">Panduan Instalasi</h2>
                    <div class="prose-leonida mt-4">
                        {!! $installGuideHtml !!}
                    </div>
                </section>

                <div class="mt-8">
                    <x-ad-slot format="horizontal" label="Iklan Detail Mod" />
                </div>
            </div>

            {{-- SPEC SHEET & SAFE EXTERNAL DOWNLOAD SIDEBAR --}}
            <aside class="space-y-6 lg:col-span-4">
                <div class="rounded-2xl border border-emerald-500/35 bg-[var(--color-surface)] p-6">
                    <div class="flex items-center justify-between">
                        <span class="rounded-md bg-emerald-950/90 px-2.5 py-1 font-[family-name:var(--font-hud)] text-xs font-semibold text-emerald-300">
                            Host Terverifikasi: {{ $mod->external_host }}
                        </span>
                        <span class="font-[family-name:var(--font-hud)] text-xs text-[var(--color-ink-muted)] tabular-nums">{{ number_format($mod->downloads_count) }} unduh</span>
                    </div>

                    <dl class="mt-5 divide-y divide-[var(--color-border-subtle)]/70 text-sm">
                        <div class="flex justify-between py-2.5">
                            <dt class="text-[var(--color-ink-muted)]">Kreator Asli</dt>
                            <dd class="font-semibold text-white">{{ $mod->creator_name }}</dd>
                        </div>
                        <div class="flex justify-between py-2.5">
                            <dt class="text-[var(--color-ink-muted)]">Kategori</dt>
                            <dd class="font-semibold text-[var(--color-cyan)]">{{ $mod->category->label() }}</dd>
                        </div>
                        <div class="flex justify-between py-2.5">
                            <dt class="text-[var(--color-ink-muted)]">Versi Gim</dt>
                            <dd class="font-mono text-xs text-white">{{ $mod->game_version }}</dd>
                        </div>
                        <div class="flex justify-between py-2.5">
                            <dt class="text-[var(--color-ink-muted)]">Diajukan Oleh</dt>
                            <dd><a href="{{ route('profile.show', $mod->submitter->username) }}" class="text-[var(--color-cyan)] hover:underline">{{ $mod->submitter->name }}</a></dd>
                        </div>
                        <div class="flex justify-between py-2.5">
                            <dt class="text-[var(--color-ink-muted)]">Tanggal Kurasi</dt>
                            <dd class="text-white">{{ ($mod->approved_at ?? $mod->created_at)?->translatedFormat('d M Y') }}</dd>
                        </div>
                    </dl>

                    @if ($mod->status === \App\Enums\ModerationStatus::Approved)
                        <a
                            href="{{ route('mods.download', $mod) }}"
                            target="_blank"
                            rel="nofollow noopener noreferrer"
                            class="mt-6 flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-emerald-500 px-5 text-sm font-bold text-slate-950 transition hover:bg-emerald-400"
                        >
                            <span>Unduh via {{ $mod->external_host }} &nearr;</span>
                        </a>
                    @endif

                    <p class="mt-3 text-xs leading-relaxed text-[var(--color-ink-muted)]">
                        <strong>Peringatan Keamanan Eksternal:</strong> PusatGTA6.id tidak menyimpan file arsip mod di server kami. Anda akan diarahkan ke {{ $mod->external_host }}. Selalu cadangkan folder gim sebelum memasang mod.
                    </p>
                </div>

                @if ($relatedMods->isNotEmpty())
                    <section class="rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-5">
                        <h2 class="font-[family-name:var(--font-hud)] text-xs font-bold tracking-wider text-white uppercase">Mod Serupa</h2>
                        <ul class="mt-3 divide-y divide-[var(--color-border-subtle)]/60">
                            @foreach ($relatedMods as $rel)
                                <li class="py-3 first:pt-0 last:pb-0">
                                    <a href="{{ route('mods.show', $rel) }}" class="block text-sm font-semibold text-[var(--color-ink-secondary)] hover:text-[var(--color-cyan)]">{{ $rel->title }}</a>
                                    <p class="mt-0.5 text-xs text-[var(--color-ink-muted)]">{{ $rel->external_host }} &bull; {{ number_format($rel->downloads_count) }} unduh</p>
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
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 p-4"
        >
            <img :src="lightboxUrl" :alt="lightboxAlt" class="max-h-[90vh] max-w-full rounded-xl border border-[var(--color-border-subtle)] object-contain">
        </div>
    </div>
</x-app-layout>
