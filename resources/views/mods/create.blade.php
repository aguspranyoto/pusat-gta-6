<x-app-layout title="Ajukan Mod GTA 6" robots="noindex, nofollow">
    <div class="mx-auto max-w-3xl">
        <x-breadcrumb :items="[
            ['label' => 'Direktori Mod', 'url' => route('mods.index')],
            ['label' => 'Ajukan Mod'],
        ]" />

        <div class="koval-sheet p-6 sm:p-8">
            <p class="koval-label">/mods/ajukan</p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-[var(--ink)]">Ajukan Kurasi Mod GTA 6 PC</h1>
            <p class="mt-1.5 text-sm text-[var(--body)]">Bagikan mod berkualitas untuk komunitas Indonesia. Kiriman akan ditinjau moderator (+25 poin reputasi saat disetujui).</p>

            <div class="koval-sheet--dashed mt-4 p-4 font-mono text-xs leading-relaxed text-[var(--body)]">
                <strong class="text-[var(--ink)]">Kebijakan Zero Direct Mod Hosting:</strong> Jangan mengunggah file <code>.zip</code>, <code>.rar</code>, atau <code>.exe</code>. Sertakan tautan HTTPS langsung dari host tepercaya: <strong class="text-[var(--ink)]">{{ implode(', ', $trustedHosts) }}</strong>. Screenshot akan dikonversi otomatis menjadi WebP (&le; 500 KB).
            </div>

            <form method="POST" action="{{ route('mods.store') }}" enctype="multipart/form-data" class="mt-6 space-y-5">
                @csrf
                <div class="hidden" aria-hidden="true">
                    <input type="text" name="website_hp" tabindex="-1" autocomplete="off">
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="title" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Judul Mod</label>
                        <input id="title" type="text" name="title" value="{{ old('title') }}" required class="koval-input mt-1.5">
                        @error('title') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="creator_name" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Nama Kreator Asli</label>
                        <input id="creator_name" type="text" name="creator_name" value="{{ old('creator_name') }}" required class="koval-input mt-1.5">
                        @error('creator_name') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="category" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Kategori Mod</label>
                        <select id="category" name="category" required class="koval-input mt-1.5">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->value }}" @selected(old('category') === $cat->value)>{{ $cat->label() }}</option>
                            @endforeach
                        </select>
                        @error('category') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="game_version" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Versi Gim yang Didukung</label>
                        <input id="game_version" type="text" name="game_version" value="{{ old('game_version', 'v1.0.x PC') }}" required class="koval-input mt-1.5">
                        @error('game_version') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="external_download_url" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">URL Unduhan Eksternal (HTTPS)</label>
                    <input id="external_download_url" type="url" name="external_download_url" value="{{ old('external_download_url') }}" required placeholder="https://github.com/user/repo/releases atau https://www.nexusmods.com/..." class="koval-input mt-1.5">
                    @error('external_download_url') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="youtube_url" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">URL Video Showcase YouTube (opsional)</label>
                    <input id="youtube_url" type="url" name="youtube_url" value="{{ old('youtube_url') }}" placeholder="https://www.youtube.com/watch?v=..." class="koval-input mt-1.5">
                    @error('youtube_url') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="summary" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Ringkasan Fitur Mod</label>
                    <textarea id="summary" name="summary" rows="3" required class="koval-input mt-1.5">{{ old('summary') }}</textarea>
                    @error('summary') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="install_guide" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Panduan Instalasi Langkah demi Langkah (Markdown)</label>
                    <textarea id="install_guide" name="install_guide" rows="6" required class="koval-input mt-1.5">{{ old('install_guide') }}</textarea>
                    @error('install_guide') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="screenshots" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Unggah 1–4 Screenshot (JPG/PNG/WebP, maks 5 MB/gambar)</label>
                    <input id="screenshots" type="file" name="screenshots[]" accept="image/jpeg,image/png,image/webp" multiple required class="koval-input mt-1.5">
                    @error('screenshots') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                    @error('screenshots.*') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('mods.index') }}" class="cut-button cut-button--ghost">Batal</a>
                    <button type="submit" class="cut-button">
                        <span>Kirim untuk moderasi</span>
                        <span aria-hidden="true">&#8599;</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
