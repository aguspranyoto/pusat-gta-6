<x-admin-layout :title="$article ? 'Edit Artikel' : 'Tulis Artikel Baru'">
    @php
        $meta = $article?->meta_json ?? [];
        $infoboxLines = '';
        if (is_array($meta['infobox'] ?? null)) {
            foreach ($meta['infobox'] as $k => $v) {
                $infoboxLines .= "{$k}: {$v}\n";
            }
        }
    @endphp

    <form
        method="POST"
        action="{{ $article ? route('admin.articles.update', $article) : route('admin.articles.store') }}"
        enctype="multipart/form-data"
        class="koval-sheet mx-auto max-w-4xl space-y-5 p-6"
    >
        @csrf
        @if ($article) @method('PUT') @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="title" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Judul Artikel</label>
                <input id="title" type="text" name="title" value="{{ old('title', $article?->title) }}" required class="koval-input mt-1">
                @error('title') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="slug" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Slug URL {{ $article ? '' : '(opsional, otomatis dari judul)' }}</label>
                <input id="slug" type="text" name="slug" value="{{ old('slug', $article?->slug) }}" {{ $article ? 'required' : '' }} class="koval-input mt-1">
                @error('slug') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label for="category" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Kategori</label>
                <select id="category" name="category" required class="koval-input mt-1">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->value }}" @selected(old('category', $article?->category?->value) === $cat->value)>{{ $cat->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Status</label>
                <select id="status" name="status" required class="koval-input mt-1">
                    <option value="draft" @selected(old('status', $article?->status ?? 'published') === 'draft')>Draft</option>
                    <option value="published" @selected(old('status', $article?->status ?? 'published') === 'published')>Published</option>
                </select>
            </div>
            <div class="flex items-end pb-2">
                <label class="inline-flex items-center gap-2 font-mono text-xs text-[var(--ink)]">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $article?->is_featured)) class="h-4 w-4 border border-[var(--ink)] accent-[#111110]">
                    <span>Hero Beranda (Featured)</span>
                </label>
            </div>
        </div>

        <div>
            <label for="excerpt" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Ringkasan (Excerpt &amp; Fallback Meta Description)</label>
            <textarea id="excerpt" name="excerpt" rows="2" required class="koval-input mt-1">{{ old('excerpt', $article?->excerpt) }}</textarea>
            @error('excerpt') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="content_html" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Konten Artikel HTML (disanitasi allowlist ketat — gunakan H2/H3 untuk TOC otomatis)</label>
            <textarea id="content_html" name="content_html" rows="12" required class="koval-input mt-1 font-mono text-xs">{{ old('content_html', $article?->content_html) }}</textarea>
            @error('content_html') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="thumbnail" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Gambar Sampul (konversi otomatis WebP &le; 500 KB)</label>
            <input id="thumbnail" type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp" class="koval-input mt-1">
            @error('thumbnail') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-4 border-t border-[var(--hairline)] pt-5 sm:grid-cols-2">
            <div>
                <label for="seo_title" class="block font-mono text-[11px] text-[var(--quiet)] uppercase">SEO Title Override (opsional)</label>
                <input id="seo_title" type="text" name="seo_title" value="{{ old('seo_title', $meta['seo_title'] ?? '') }}" class="koval-input mt-1 !min-h-10">
            </div>
            <div>
                <label for="entity_type" class="block font-mono text-[11px] text-[var(--quiet)] uppercase">Tipe Entitas Dossier (opsional)</label>
                <select id="entity_type" name="entity_type" class="koval-input mt-1 !min-h-10">
                    <option value="">-- Umum --</option>
                    @foreach (['character', 'faction', 'location', 'vehicle', 'weapon', 'mission', 'cheat'] as $etype)
                        <option value="{{ $etype }}" @selected(old('entity_type', $meta['entity_type'] ?? '') === $etype)>{{ ucfirst($etype) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="seo_description" class="block font-mono text-[11px] text-[var(--quiet)] uppercase">SEO Meta Description Override (opsional)</label>
            <input id="seo_description" type="text" name="seo_description" value="{{ old('seo_description', $meta['seo_description'] ?? '') }}" class="koval-input mt-1 !min-h-10">
        </div>

        <div>
            <label for="infobox_text" class="block font-mono text-[11px] text-[var(--quiet)] uppercase">Infobox Lore / Panduan (format 1 baris <code>Label: Nilai</code>, maks 12 baris)</label>
            <textarea id="infobox_text" name="infobox_text" rows="5" placeholder="Nama Lengkap: Lucia&#10;Wilayah: Vice City, Leonida" class="koval-input mt-1 font-mono text-xs">{{ old('infobox_text', trim($infoboxLines)) }}</textarea>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.articles.index') }}" class="cut-button cut-button--ghost !min-h-10 !text-xs">Batal</a>
            <button type="submit" class="cut-button !min-h-10 !text-xs">Simpan Artikel &#8599;</button>
        </div>
    </form>
</x-admin-layout>
