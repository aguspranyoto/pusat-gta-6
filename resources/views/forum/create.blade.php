<x-app-layout title="Buat Thread Forum Baru" robots="noindex, nofollow">
    <div class="mx-auto max-w-3xl">
        <x-breadcrumb :items="[
            ['label' => 'Forum', 'url' => route('forum.index')],
            ['label' => 'Buat Thread Baru'],
        ]" />

        <div class="koval-sheet p-6 sm:p-8">
            <p class="koval-label">/forum/buat</p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-[var(--ink)]">Buat Thread Diskusi Baru</h1>
            <p class="mt-1 text-sm text-[var(--body)]">Mulai topik baru di komunitas GTA 6 Indonesia dan dapatkan +5 poin reputasi.</p>

            @if (auth()->user()->created_at?->gt(now()->subDays(3)) && ! auth()->user()->isStaff())
                <div class="koval-sheet--dashed mt-4 p-3.5 font-mono text-xs text-[var(--body)]">
                    Catatan anti-spam: Akun yang baru mendaftar (&lt; 3 hari) belum diizinkan menyertakan tautan eksternal pada judul maupun isi thread.
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('forum.threads.store') }}"
                x-data="{ body: @js(old('body', '')), tab: 'tulis' }"
                class="mt-6 space-y-5"
            >
                @csrf
                <div class="hidden" aria-hidden="true">
                    <input type="text" name="website_hp" tabindex="-1" autocomplete="off">
                </div>

                <div>
                    <label for="category_id" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Kategori Forum</label>
                    <select id="category_id" name="category_id" required class="koval-input mt-1.5">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected((int) old('category_id', $selectedCategoryId) === $cat->id)>
                                {{ $cat->name }}{{ $cat->allow_best_answer ? ' (Q&A / Best Answer)' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="mt-1.5 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="title" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Judul Thread</label>
                    <input
                        id="title"
                        type="text"
                        name="title"
                        value="{{ old('title') }}"
                        required
                        minlength="8"
                        maxlength="180"
                        placeholder="Contoh: Cara tercepat mendapatkan modal awal di Port Gellhorn?"
                        class="koval-input mt-1.5"
                    >
                    @error('title') <p class="mt-1.5 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <label for="body" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Isi Diskusi (Markdown)</label>
                        <div class="flex gap-1 font-mono text-xs">
                            <button type="button" @click="tab = 'tulis'" :class="tab === 'tulis' ? 'bg-[var(--ink)] text-[var(--ground)]' : 'border border-[var(--hairline)] text-[var(--quiet)]'" class="px-2.5 py-1 font-medium">Tulis</button>
                            <button type="button" @click="tab = 'panduan'" :class="tab === 'panduan' ? 'bg-[var(--ink)] text-[var(--ground)]' : 'border border-[var(--hairline)] text-[var(--quiet)]'" class="px-2.5 py-1 font-medium">Panduan Markdown</button>
                        </div>
                    </div>

                    <textarea
                        x-show="tab === 'tulis'"
                        id="body"
                        name="body"
                        x-model="body"
                        rows="8"
                        required
                        minlength="20"
                        placeholder="Jelaskan teori, pertanyaan, atau detail spesifikasi Anda secara jelas..."
                        class="koval-input mt-1.5"
                    ></textarea>

                    <div x-show="tab === 'panduan'" x-cloak class="koval-sheet--tinted mt-1.5 p-4 text-xs leading-relaxed text-[var(--body)]">
                        <p class="font-mono font-semibold text-[var(--ink)] uppercase">Sintaks Markdown Aman yang Didukung:</p>
                        <ul class="mt-2 list-square space-y-1 pl-5">
                            <li><code>**teks tebal**</code> dan <code>*teks miring*</code></li>
                            <li><code>## Sub-judul</code> untuk memecah pembahasan panjang</li>
                            <li><code>- item daftar</code> atau <code>1. langkah pertama</code></li>
                            <li><code>&gt; kutipan</code> untuk menyitir teori atau catatan patch</li>
                        </ul>
                        <p class="mt-3 font-mono text-[var(--quiet)]">Jumlah karakter saat ini: <strong class="text-[var(--ink)]" x-text="body.length"></strong></p>
                    </div>

                    @error('body') <p class="mt-1.5 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('forum.index') }}" class="cut-button cut-button--ghost">Batal</a>
                    <button type="submit" class="cut-button">
                        <span>Publikasikan thread</span>
                        <span aria-hidden="true">&#8599;</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
