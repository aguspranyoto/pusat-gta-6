<x-admin-layout :title="$marker ? 'Edit Pin Peta Leonida' : 'Tambah Pin Peta Leonida'">
    @push('head')
        @vite(['resources/js/leonida-map.js'])
    @endpush

    @php
        $meta = $marker?->metadata_json ?? [];
    @endphp

    <form
        method="POST"
        action="{{ $marker ? route('admin.map-markers.update', $marker) : route('admin.map-markers.store') }}"
        enctype="multipart/form-data"
        x-data="{
            lat: {{ (float) old('lat_coord', $marker?->lat_coord ?? 700) }},
            lng: {{ (float) old('lng_coord', $marker?->lng_coord ?? 1000) }},
            init() {
                const waitL = () => {
                    if (!window.L) { setTimeout(waitL, 50); return; }
                    const bounds = [[0, 0], [1400, 2000]];
                    const map = window.L.map(this.$refs.pickerMap, { crs: window.L.CRS.Simple, minZoom: -2, maxZoom: 1, attributionControl: false });
                    window.L.imageOverlay(@js(asset('images/leonida-map.webp')), bounds).addTo(map);
                    map.fitBounds(bounds);
                    const pin = window.L.marker([this.lat, this.lng]).addTo(map);
                    map.on('click', (e) => {
                        this.lat = Math.max(0, Math.min(1400, Number(e.latlng.lat.toFixed(2))));
                        this.lng = Math.max(0, Math.min(2000, Number(e.latlng.lng.toFixed(2))));
                        pin.setLatLng([this.lat, this.lng]);
                    });
                };
                waitL();
            }
        }"
        class="mx-auto max-w-4xl space-y-5 rounded-2xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-6"
    >
        @csrf
        @if ($marker) @method('PUT') @endif

        <div>
            <p class="mb-2 text-xs font-semibold text-[var(--color-cyan)]">Klik pada peta Leonida untuk memilih koordinat Y (Lat) &amp; X (Lng) secara visual:</p>
            <div x-ref="pickerMap" class="h-72 w-full overflow-hidden rounded-xl border border-[var(--color-border-subtle)] bg-[#071120]"></div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label for="category" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Kategori Pin</label>
                <select id="category" name="category" required class="mt-1 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->value }}" @selected(old('category', $marker?->category?->value) === $cat->value)>{{ $cat->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="lat_coord" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Koordinat Y (0–1400)</label>
                <input id="lat_coord" type="number" step="0.01" name="lat_coord" x-model="lat" required class="mt-1 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
            </div>
            <div>
                <label for="lng_coord" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Koordinat X (0–2000)</label>
                <input id="lng_coord" type="number" step="0.01" name="lng_coord" x-model="lng" required class="mt-1 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
            </div>
        </div>

        <div>
            <label for="title" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Nama Lokasi</label>
            <input id="title" type="text" name="title" value="{{ old('title', $marker?->title) }}" required class="mt-1 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
            @error('title') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Deskripsi Popup</label>
            <textarea id="description" name="description" rows="3" required class="mt-1 block w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] p-3 text-sm text-white">{{ old('description', $marker?->description) }}</textarea>
            @error('description') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label for="region" class="block text-xs text-[var(--color-ink-muted)]">Wilayah (mis. Vice Beach)</label>
                <input id="region" type="text" name="region" value="{{ old('region', $meta['region'] ?? '') }}" class="mt-1 block min-h-10 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
            </div>
            <div>
                <label for="reward" class="block text-xs text-[var(--color-ink-muted)]">Hadiah / Item (opsional)</label>
                <input id="reward" type="text" name="reward" value="{{ old('reward', $meta['reward'] ?? '') }}" class="mt-1 block min-h-10 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
            </div>
            <div>
                <label for="unlock_requirement" class="block text-xs text-[var(--color-ink-muted)]">Syarat Buka (opsional)</label>
                <input id="unlock_requirement" type="text" name="unlock_requirement" value="{{ old('unlock_requirement', $meta['unlock_requirement'] ?? '') }}" class="mt-1 block min-h-10 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="related_article_section" class="block text-xs text-[var(--color-ink-muted)]">Seksi Artikel Panduan Terkait (opsional)</label>
                <select id="related_article_section" name="related_article_section" class="mt-1 block min-h-10 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
                    <option value="">-- Tidak Ada --</option>
                    @foreach (['berita', 'lore', 'guides', 'cheats'] as $sec)
                        <option value="{{ $sec }}" @selected(old('related_article_section', $meta['related_article_section'] ?? '') === $sec)>{{ $sec }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="related_article_slug" class="block text-xs text-[var(--color-ink-muted)]">Slug Artikel Terkait (opsional)</label>
                <input id="related_article_slug" type="text" name="related_article_slug" value="{{ old('related_article_slug', $meta['related_article_slug'] ?? '') }}" class="mt-1 block min-h-10 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
                @error('related_article_slug') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
            </div>
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-white">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $marker?->is_active ?? true)) class="h-4 w-4 rounded">
            <span>Tampilkan pin pada peta publik</span>
        </label>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.map-markers.index') }}" class="inline-flex min-h-10 items-center rounded-lg border border-[var(--color-border-subtle)] px-4 text-sm text-[var(--color-ink-muted)]">Batal</a>
            <button type="submit" class="inline-flex min-h-10 items-center rounded-lg bg-[var(--color-vice)] px-6 text-sm font-semibold text-white">Simpan Pin</button>
        </div>
    </form>
</x-admin-layout>
