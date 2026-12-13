<x-app-layout title="Buat Thread Forum Baru" robots="noindex, nofollow">
    <div class="mx-auto max-w-3xl">
        <x-breadcrumb :items="[
            ['label' => 'Forum', 'url' => route('forum.index')],
            ['label' => 'Buat Thread Baru'],
        ]" />

        <div class="rounded-2xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-white">Buat Thread Diskusi Baru</h1>
            <p class="mt-1 text-sm text-[var(--color-ink-muted)]">Mulai topik baru di komunitas GTA 6 Indonesia dan dapatkan +5 poin reputasi.</p>

            @if (auth()->user()->created_at?->gt(now()->subDays(3)) && ! auth()->user()->isStaff())
                <div class="mt-4 rounded-xl border border-amber-500/30 bg-amber-950/40 p-3.5 text-xs text-amber-200">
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
                    <label for="category_id" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Kategori Forum</label>
                    <select id="category_id" name="category_id" required class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-white">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected((int) old('category_id', $selectedCategoryId) === $cat->id)>
                                {{ $cat->name }}{{ $cat->allow_best_answer ? ' (Q&A / Best Answer)' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="title" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Judul Thread</label>
                    <input
                        id="title"
                        type="text"
                        name="title"
                        value="{{ old('title') }}"
                        required
                        minlength="8"
                        maxlength="180"
                        placeholder="Contoh: Cara tercepat mendapatkan modal awal di Port Gellhorn?"
                        class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-white"
                    >
                    @error('title') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <label for="body" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Isi Diskusi (Markdown)</label>
                        <div class="flex gap-1 text-xs">
                            <button type="button" @click="tab = 'tulis'" :class="tab === 'tulis' ? 'bg-[var(--color-surface-elevated)] text-[var(--color-cyan)]' : 'text-[var(--color-ink-muted)]'" class="rounded-md px-2.5 py-1 font-semibold">Tulis</button>
                            <button type="button" @click="tab = 'panduan'" :class="tab === 'panduan' ? 'bg-[var(--color-surface-elevated)] text-[var(--color-cyan)]' : 'text-[var(--color-ink-muted)]'" class="rounded-md px-2.5 py-1 font-semibold">Panduan Markdown</button>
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
                        class="mt-1.5 block w-full rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] p-3.5 text-sm text-white"
                    ></textarea>

                    <div x-show="tab === 'panduan'" x-cloak class="mt-1.5 rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] p-4 text-xs leading-relaxed text-[var(--color-ink-secondary)]">
                        <p class="font-semibold text-white">Sintaks Markdown Aman yang Didukung:</p>
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            <li><code>**teks tebal**</code> dan <code>*teks miring*</code></li>
                            <li><code>## Sub-judul</code> untuk memecah pembahasan panjang</li>
                            <li><code>- item daftar</code> atau <code>1. langkah pertama</code></li>
                            <li><code>&gt; kutipan</code> untuk menyitir teori atau catatan patch</li>
                        </ul>
                        <p class="mt-3 text-[var(--color-ink-muted)]">Jumlah karakter saat ini: <strong class="text-white" x-text="body.length"></strong></p>
                    </div>

                    @error('body') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('forum.index') }}" class="inline-flex min-h-11 items-center rounded-lg border border-[var(--color-border-subtle)] px-4 text-sm text-[var(--color-ink-muted)]">Batal</a>
                    <button type="submit" class="inline-flex min-h-11 items-center rounded-lg bg-[var(--color-vice)] px-6 text-sm font-semibold text-white hover:bg-[var(--color-vice-light)]">
                        Publikasikan Thread
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
