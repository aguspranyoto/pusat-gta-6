<x-app-layout title="Edit Thread" robots="noindex, nofollow">
    <div class="mx-auto max-w-3xl">
        <x-breadcrumb :items="[
            ['label' => 'Forum', 'url' => route('forum.index')],
            ['label' => 'Edit Thread'],
        ]" />

        <div class="rounded-2xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-white">Edit Thread Diskusi</h1>

            <form method="POST" action="{{ route('forum.threads.update', $thread) }}" class="mt-6 space-y-5">
                @csrf
                @method('PATCH')

                <div>
                    <label for="category_id" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Kategori Forum</label>
                    <select id="category_id" name="category_id" required class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-white">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected((int) old('category_id', $thread->category_id) === $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="title" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Judul Thread</label>
                    <input id="title" type="text" name="title" value="{{ old('title', $thread->title) }}" required class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-white">
                    @error('title') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="body" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Isi Diskusi (Markdown)</label>
                    <textarea id="body" name="body" rows="8" required class="mt-1.5 block w-full rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] p-3.5 text-sm text-white">{{ old('body', $thread->body) }}</textarea>
                    @error('body') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ $thread->canonicalUrl() }}" class="inline-flex min-h-11 items-center rounded-lg border border-[var(--color-border-subtle)] px-4 text-sm text-[var(--color-ink-muted)]">Batal</a>
                    <button type="submit" class="inline-flex min-h-11 items-center rounded-lg bg-[var(--color-vice)] px-6 text-sm font-semibold text-white hover:bg-[var(--color-vice-light)]">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
