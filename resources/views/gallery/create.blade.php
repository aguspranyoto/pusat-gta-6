<x-app-layout title="Unggah Karya Fan Art" robots="noindex, nofollow">
    <div class="mx-auto max-w-2xl">
        <x-breadcrumb :items="[
            ['label' => 'Galeri Fan Art', 'url' => route('gallery.index')],
            ['label' => 'Unggah Karya'],
        ]" />

        <div class="koval-sheet p-6 sm:p-8">
            <p class="koval-label">/galeri/unggah</p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-[var(--ink)]">Unggah Karya Fan Art / Virtual Photography</h1>
            <p class="mt-1 text-sm text-[var(--body)]">Gambar akan dikonversi otomatis ke format WebP (&le; 500 KB) dan masuk antrean kurasi moderator (+15 poin reputasi saat disetujui).</p>

            <form method="POST" action="{{ route('gallery.store') }}" enctype="multipart/form-data" class="mt-6 space-y-5">
                @csrf
                <div class="hidden" aria-hidden="true">
                    <input type="text" name="website_hp" tabindex="-1" autocomplete="off">
                </div>

                <div>
                    <label for="title" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Judul Karya</label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" required class="koval-input mt-1.5">
                    @error('title') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="style_category" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Gaya Karya</label>
                    <select id="style_category" name="style_category" required class="koval-input mt-1.5">
                        @foreach ($styles as $style)
                            <option value="{{ $style->value }}" @selected(old('style_category') === $style->value)>{{ $style->label() }}</option>
                        @endforeach
                    </select>
                    @error('style_category') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="image" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">File Gambar (JPG/PNG/WebP, maks 5 MB, min 300x200 px)</label>
                    <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" required class="koval-input mt-1.5">
                    @error('image') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="caption" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Caption / Tools yang Digunakan (opsional)</label>
                    <textarea id="caption" name="caption" rows="3" class="koval-input mt-1.5">{{ old('caption') }}</textarea>
                    @error('caption') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="social_link" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Tautan Media Sosial / Portofolio Kreator (HTTPS, opsional)</label>
                    <input id="social_link" type="url" name="social_link" value="{{ old('social_link') }}" placeholder="https://instagram.com/username" class="koval-input mt-1.5">
                    @error('social_link') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('gallery.index') }}" class="cut-button cut-button--ghost">Batal</a>
                    <button type="submit" class="cut-button">
                        <span>Unggah untuk moderasi</span>
                        <span aria-hidden="true">&#8599;</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
