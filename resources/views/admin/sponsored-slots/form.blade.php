<x-admin-layout :title="$slotItem ? 'Edit Slot Sponsor/Afiliasi' : 'Tambah Slot Sponsor/Afiliasi'">
    <form
        method="POST"
        action="{{ $slotItem ? route('admin.sponsored-slots.update', $slotItem) : route('admin.sponsored-slots.store') }}"
        class="mx-auto max-w-3xl space-y-5 rounded-2xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-6"
    >
        @csrf
        @if ($slotItem) @method('PUT') @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="placement" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Lokasi Penempatan</label>
                <select id="placement" name="placement" required class="mt-1 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
                    @foreach (['home_banner' => 'Home Banner', 'sidebar_card' => 'Sidebar Card', 'article_bottom' => 'Bawah Artikel', 'forum_sidebar' => 'Sidebar Forum'] as $k => $lbl)
                        <option value="{{ $k }}" @selected(old('placement', $slotItem?->placement) === $k)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="slot_type" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Tipe Slot</label>
                <select id="slot_type" name="slot_type" required class="mt-1 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
                    <option value="sponsored" @selected(old('slot_type', $slotItem?->slot_type) === 'sponsored')>Sponsored</option>
                    <option value="affiliate" @selected(old('slot_type', $slotItem?->slot_type) === 'affiliate')>Affiliate</option>
                </select>
            </div>
        </div>

        <div>
            <label for="title" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Judul Promosi</label>
            <input id="title" type="text" name="title" value="{{ old('title', $slotItem?->title) }}" required class="mt-1 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
            @error('title') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Deskripsi Singkat</label>
            <textarea id="description" name="description" rows="2" class="mt-1 block w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] p-3 text-sm text-white">{{ old('description', $slotItem?->description) }}</textarea>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="target_url" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Target URL (Wajib HTTPS)</label>
                <input id="target_url" type="url" name="target_url" value="{{ old('target_url', $slotItem?->target_url) }}" required class="mt-1 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
                @error('target_url') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="badge_label" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Label Transparansi</label>
                <input id="badge_label" type="text" name="badge_label" value="{{ old('badge_label', $slotItem?->badge_label ?? 'Sponsor') }}" required class="mt-1 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
            </div>
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-white">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $slotItem?->is_active ?? true)) class="h-4 w-4 rounded">
            <span>Aktifkan slot ini</span>
        </label>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.sponsored-slots.index') }}" class="inline-flex min-h-10 items-center rounded-lg border border-[var(--color-border-subtle)] px-4 text-sm text-[var(--color-ink-muted)]">Batal</a>
            <button type="submit" class="inline-flex min-h-10 items-center rounded-lg bg-[var(--color-vice)] px-6 text-sm font-semibold text-white">Simpan Slot</button>
        </div>
    </form>
</x-admin-layout>
