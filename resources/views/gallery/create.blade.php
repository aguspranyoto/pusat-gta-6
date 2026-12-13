<x-app-layout title="Unggah Karya Fan Art" robots="noindex, nofollow">
    <div class="mx-auto max-w-2xl">
        <x-breadcrumb :items="[
            ['label' => 'Galeri Fan Art', 'url' => route('gallery.index')],
            ['label' => 'Unggah Karya'],
        ]" />

        <div class="rounded-2xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-white">Unggah Karya Fan Art / Virtual Photography</h1>
            <p class="mt-1 text-sm text-[var(--color-ink-muted)]">Gambar akan dikonversi otomatis ke format WebP (&le; 500 KB) dan masuk antrean kurasi moderator (+15 poin reputasi saat disetujui).</p>

            <form method="POST" action="{{ route('gallery.store') }}" enctype="multipart/form-data" class="mt-6 space-y-5">
                @csrf
                <div class="hidden" aria-hidden="true">
                    <input type="text" name="website_hp" tabindex="-1" autocomplete="off">
                </div>

                <div>
                    <label for="title" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Judul Karya</label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" required class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-white">
                    @error('title') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="style_category" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Gaya Karya</label>
                    <select id="style_category" name="style_category" required class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-white">
                        @foreach ($styles as $style)
                            <option value="{{ $style->value }}" @selected(old('style_category') === $style->value)>{{ $style->label() }}</option>
                        @endforeach
                    </select>
                    @error('style_category') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="image" class="block text-sm font-medium text-[var(--color-ink-secondary)]">File Gambar (JPG/PNG/WebP, maks 5 MB, min 300x200 px)</label>
                    <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" required class="mt-1.5 block w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] p-2.5 text-sm text-[var(--color-ink-secondary)]">
                    @error('image') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="caption" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Caption / Tools yang Digunakan (opsional)</label>
                    <textarea id="caption" name="caption" rows="3" class="mt-1.5 block w-full rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] p-3.5 text-sm text-white">{{ old('caption') }}</textarea>
                    @error('caption') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="social_link" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Tautan Media Sosial / Portofolio Kreator (HTTPS, opsional)</label>
                    <input id="social_link" type="url" name="social_link" value="{{ old('social_link') }}" placeholder="https://instagram.com/username" class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-white">
                    @error('social_link') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('gallery.index') }}" class="inline-flex min-h-11 items-center rounded-lg border border-[var(--color-border-subtle)] px-4 text-sm text-[var(--color-ink-muted)]">Batal</a>
                    <button type="submit" class="inline-flex min-h-11 items-center rounded-lg bg-[var(--color-vice)] px-6 text-sm font-semibold text-white hover:bg-[var(--color-vice-light)]">Unggah untuk Moderasi</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
