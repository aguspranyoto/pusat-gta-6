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
        class="mx-auto max-w-4xl space-y-5 rounded-2xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-6"
    >
        @csrf
        @if ($article) @method('PUT') @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="title" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Judul Artikel</label>
                <input id="title" type="text" name="title" value="{{ old('title', $article?->title) }}" required class="mt-1 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
                @error('title') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="slug" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Slug URL {{ $article ? '' : '(opsional, otomatis dari judul)' }}</label>
                <input id="slug" type="text" name="slug" value="{{ old('slug', $article?->slug) }}" {{ $article ? 'required' : '' }} class="mt-1 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
                @error('slug') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label for="category" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Kategori</label>
                <select id="category" name="category" required class="mt-1 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->value }}" @selected(old('category', $article?->category?->value) === $cat->value)>{{ $cat->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Status</label>
                <select id="status" name="status" required class="mt-1 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
                    <option value="draft" @selected(old('status', $article?->status ?? 'published') === 'draft')>Draft</option>
                    <option value="published" @selected(old('status', $article?->status ?? 'published') === 'published')>Published</option>
                </select>
            </div>
            <div class="flex items-end pb-2">
                <label class="inline-flex items-center gap-2 text-sm text-white">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $article?->is_featured)) class="h-4 w-4 rounded border-[var(--color-border-subtle)] bg-[var(--color-canvas)]">
                    <span>Tampilkan di Hero Beranda (Featured)</span>
                </label>
            </div>
        </div>

        <div>
            <label for="excerpt" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Ringkasan (Excerpt &amp; Fallback Meta Description)</label>
            <textarea id="excerpt" name="excerpt" rows="2" required class="mt-1 block w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] p-3 text-sm text-white">{{ old('excerpt', $article?->excerpt) }}</textarea>
            @error('excerpt') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="content_html" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Konten Artikel HTML (disanitasi allowlist ketat — gunakan H2/H3 untuk TOC otomatis)</label>
            <textarea id="content_html" name="content_html" rows="12" required class="mt-1 block w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] p-3 font-mono text-xs text-white">{{ old('content_html', $article?->content_html) }}</textarea>
            @error('content_html') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="thumbnail" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Gambar Sampul (konversi otomatis WebP &le; 500 KB)</label>
            <input id="thumbnail" type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] p-2 text-sm text-[var(--color-ink-secondary)]">
            @error('thumbnail') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-4 border-t border-[var(--color-border-subtle)] pt-5 sm:grid-cols-2">
            <div>
                <label for="seo_title" class="block text-xs font-medium text-[var(--color-ink-muted)]">SEO Title Override (opsional)</label>
                <input id="seo_title" type="text" name="seo_title" value="{{ old('seo_title', $meta['seo_title'] ?? '') }}" class="mt-1 block min-h-10 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
            </div>
            <div>
                <label for="entity_type" class="block text-xs font-medium text-[var(--color-ink-muted)]">Tipe Entitas Dossier (opsional)</label>
                <select id="entity_type" name="entity_type" class="mt-1 block min-h-10 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
                    <option value="">-- Umum --</option>
                    @foreach (['character', 'faction', 'location', 'vehicle', 'weapon', 'mission', 'cheat'] as $etype)
                        <option value="{{ $etype }}" @selected(old('entity_type', $meta['entity_type'] ?? '') === $etype)>{{ ucfirst($etype) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="seo_description" class="block text-xs font-medium text-[var(--color-ink-muted)]">SEO Meta Description Override (opsional)</label>
            <input id="seo_description" type="text" name="seo_description" value="{{ old('seo_description', $meta['seo_description'] ?? '') }}" class="mt-1 block min-h-10 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
        </div>

        <div>
            <label for="infobox_text" class="block text-xs font-medium text-[var(--color-ink-muted)]">Infobox Lore / Panduan (format 1 baris <code>Label: Nilai</code>, maks 12 baris)</label>
            <textarea id="infobox_text" name="infobox_text" rows="5" placeholder="Nama Lengkap: Lucia&#10;Wilayah: Vice City, Leonida" class="mt-1 block w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] p-3 font-mono text-xs text-white">{{ old('infobox_text', trim($infoboxLines)) }}</textarea>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.articles.index') }}" class="inline-flex min-h-10 items-center rounded-lg border border-[var(--color-border-subtle)] px-4 text-sm text-[var(--color-ink-muted)]">Batal</a>
            <button type="submit" class="inline-flex min-h-10 items-center rounded-lg bg-[var(--color-vice)] px-6 text-sm font-semibold text-white">Simpan Artikel</button>
        </div>
    </form>
</x-admin-layout>
