<x-app-layout title="Edit Thread" robots="noindex, nofollow">
    <div class="mx-auto max-w-3xl">
        <x-breadcrumb :items="[
            ['label' => 'Forum', 'url' => route('forum.index')],
            ['label' => 'Edit Thread'],
        ]" />

        <div class="koval-sheet p-6 sm:p-8">
            <p class="koval-label">/forum/edit</p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-[var(--ink)]">Edit Thread Diskusi</h1>

            <form method="POST" action="{{ route('forum.threads.update', $thread) }}" class="mt-6 space-y-5">
                @csrf
                @method('PATCH')

                <div>
                    <label for="category_id" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Kategori Forum</label>
                    <select id="category_id" name="category_id" required class="koval-input mt-1.5">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected((int) old('category_id', $thread->category_id) === $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="mt-1.5 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="title" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Judul Thread</label>
                    <input id="title" type="text" name="title" value="{{ old('title', $thread->title) }}" required class="koval-input mt-1.5">
                    @error('title') <p class="mt-1.5 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="body" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Isi Diskusi (Markdown)</label>
                    <textarea id="body" name="body" rows="8" required class="koval-input mt-1.5">{{ old('body', $thread->body) }}</textarea>
                    @error('body') <p class="mt-1.5 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ $thread->canonicalUrl() }}" class="cut-button cut-button--ghost">Batal</a>
                    <button type="submit" class="cut-button">
                        <span>Simpan perubahan</span>
                        <span aria-hidden="true">&#8599;</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
