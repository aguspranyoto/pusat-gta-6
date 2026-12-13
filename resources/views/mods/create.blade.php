<x-app-layout title="Ajukan Mod GTA 6" robots="noindex, nofollow">
    <div class="mx-auto max-w-3xl">
        <x-breadcrumb :items="[
            ['label' => 'Direktori Mod', 'url' => route('mods.index')],
            ['label' => 'Ajukan Mod'],
        ]" />

        <div class="rounded-2xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-white">Ajukan Kurasi Mod GTA 6 PC</h1>
            <p class="mt-1.5 text-sm text-[var(--color-ink-muted)]">Bagikan mod berkualitas untuk komunitas Indonesia. Kiriman akan ditinjau moderator (+25 poin reputasi saat disetujui).</p>

            <div class="mt-4 rounded-xl border border-cyan-500/30 bg-cyan-950/30 p-4 text-xs leading-relaxed text-cyan-100">
                <strong>Kebijakan Zero Direct Mod Hosting:</strong> Jangan mengunggah file <code>.zip</code>, <code>.rar</code>, atau <code>.exe</code>. Sertakan tautan HTTPS langsung dari host tepercaya: <strong>{{ implode(', ', $trustedHosts) }}</strong>. Screenshot akan dikonversi otomatis menjadi WebP (&le; 500 KB).
            </div>

            <form method="POST" action="{{ route('mods.store') }}" enctype="multipart/form-data" class="mt-6 space-y-5">
                @csrf
                <div class="hidden" aria-hidden="true">
                    <input type="text" name="website_hp" tabindex="-1" autocomplete="off">
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="title" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Judul Mod</label>
                        <input id="title" type="text" name="title" value="{{ old('title') }}" required class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-white">
                        @error('title') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="creator_name" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Nama Kreator Asli</label>
                        <input id="creator_name" type="text" name="creator_name" value="{{ old('creator_name') }}" required class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-white">
                        @error('creator_name') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="category" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Kategori Mod</label>
                        <select id="category" name="category" required class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-white">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->value }}" @selected(old('category') === $cat->value)>{{ $cat->label() }}</option>
                            @endforeach
                        </select>
                        @error('category') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="game_version" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Versi Gim yang Didukung</label>
                        <input id="game_version" type="text" name="game_version" value="{{ old('game_version', 'v1.0.x PC') }}" required class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-white">
                        @error('game_version') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="external_download_url" class="block text-sm font-medium text-[var(--color-ink-secondary)]">URL Unduhan Eksternal (HTTPS)</label>
                    <input id="external_download_url" type="url" name="external_download_url" value="{{ old('external_download_url') }}" required placeholder="https://github.com/user/repo/releases atau https://www.nexusmods.com/..." class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-white">
                    @error('external_download_url') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="youtube_url" class="block text-sm font-medium text-[var(--color-ink-secondary)]">URL Video Showcase YouTube (opsional)</label>
                    <input id="youtube_url" type="url" name="youtube_url" value="{{ old('youtube_url') }}" placeholder="https://www.youtube.com/watch?v=..." class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-white">
                    @error('youtube_url') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="summary" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Ringkasan Fitur Mod</label>
                    <textarea id="summary" name="summary" rows="3" required class="mt-1.5 block w-full rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] p-3.5 text-sm text-white">{{ old('summary') }}</textarea>
                    @error('summary') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="install_guide" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Panduan Instalasi Langkah demi Langkah (Markdown)</label>
                    <textarea id="install_guide" name="install_guide" rows="6" required class="mt-1.5 block w-full rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] p-3.5 text-sm text-white">{{ old('install_guide') }}</textarea>
                    @error('install_guide') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="screenshots" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Unggah 1–4 Screenshot (JPG/PNG/WebP, maks 5 MB/gambar)</label>
                    <input id="screenshots" type="file" name="screenshots[]" accept="image/jpeg,image/png,image/webp" multiple required class="mt-1.5 block w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] p-2.5 text-sm text-[var(--color-ink-secondary)]">
                    @error('screenshots') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                    @error('screenshots.*') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('mods.index') }}" class="inline-flex min-h-11 items-center rounded-lg border border-[var(--color-border-subtle)] px-4 text-sm text-[var(--color-ink-muted)]">Batal</a>
                    <button type="submit" class="inline-flex min-h-11 items-center rounded-lg bg-[var(--color-vice)] px-6 text-sm font-semibold text-white hover:bg-[var(--color-vice-light)]">Kirim untuk Moderasi</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
