<x-admin-layout :title="$slotItem ? 'Edit Slot Sponsor/Afiliasi' : 'Tambah Slot Sponsor/Afiliasi'">
    <form
        method="POST"
        action="{{ $slotItem ? route('admin.sponsored-slots.update', $slotItem) : route('admin.sponsored-slots.store') }}"
        class="koval-sheet mx-auto max-w-3xl space-y-5 p-6"
    >
        @csrf
        @if ($slotItem) @method('PUT') @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="placement" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Lokasi Penempatan</label>
                <select id="placement" name="placement" required class="koval-input mt-1">
                    @foreach (['home_banner' => 'Home Banner', 'sidebar_card' => 'Sidebar Card', 'article_bottom' => 'Bawah Artikel', 'forum_sidebar' => 'Sidebar Forum'] as $k => $lbl)
                        <option value="{{ $k }}" @selected(old('placement', $slotItem?->placement) === $k)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="slot_type" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Tipe Slot</label>
                <select id="slot_type" name="slot_type" required class="koval-input mt-1">
                    <option value="sponsored" @selected(old('slot_type', $slotItem?->slot_type) === 'sponsored')>Sponsored</option>
                    <option value="affiliate" @selected(old('slot_type', $slotItem?->slot_type) === 'affiliate')>Affiliate</option>
                </select>
            </div>
        </div>

        <div>
            <label for="title" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Judul Promosi</label>
            <input id="title" type="text" name="title" value="{{ old('title', $slotItem?->title) }}" required class="koval-input mt-1">
            @error('title') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Deskripsi Singkat</label>
            <textarea id="description" name="description" rows="2" class="koval-input mt-1">{{ old('description', $slotItem?->description) }}</textarea>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="target_url" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Target URL (Wajib HTTPS)</label>
                <input id="target_url" type="url" name="target_url" value="{{ old('target_url', $slotItem?->target_url) }}" required class="koval-input mt-1">
                @error('target_url') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="badge_label" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Label Transparansi</label>
                <input id="badge_label" type="text" name="badge_label" value="{{ old('badge_label', $slotItem?->badge_label ?? 'Sponsor') }}" required class="koval-input mt-1">
            </div>
        </div>

        <label class="inline-flex items-center gap-2 font-mono text-xs text-[var(--ink)]">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $slotItem?->is_active ?? true)) class="h-4 w-4 border border-[var(--ink)] accent-[#111110]">
            <span>Aktifkan slot ini</span>
        </label>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.sponsored-slots.index') }}" class="cut-button cut-button--ghost !min-h-10 !text-xs">Batal</a>
            <button type="submit" class="cut-button !min-h-10 !text-xs">Simpan Slot &#8599;</button>
        </div>
    </form>
</x-admin-layout>
