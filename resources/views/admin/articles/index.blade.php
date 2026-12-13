<x-admin-layout title="Manajemen Artikel, Lore, Panduan & Cheat">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.articles.index') }}" class="rounded-lg border px-3 py-1.5 text-xs font-semibold {{ $activeCategory === null ? 'border-[var(--color-cyan)] bg-cyan-950/60 text-cyan-200' : 'border-[var(--color-border-subtle)] text-[var(--color-ink-muted)]' }}">Semua</a>
            @foreach ($categories as $cat)
                <a href="{{ route('admin.articles.index', ['category' => $cat->value]) }}" class="rounded-lg border px-3 py-1.5 text-xs font-semibold {{ $activeCategory === $cat ? 'border-[var(--color-cyan)] bg-cyan-950/60 text-cyan-200' : 'border-[var(--color-border-subtle)] text-[var(--color-ink-muted)]' }}">{{ $cat->shortLabel() }}</a>
            @endforeach
        </div>
        <a href="{{ route('admin.articles.create') }}" class="inline-flex min-h-10 items-center rounded-lg bg-[var(--color-vice)] px-4 text-xs font-semibold text-white hover:bg-[var(--color-vice-light)]">+ Tulis Artikel Baru</a>
    </div>

    <div class="mt-6 overflow-x-auto rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)]">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[var(--color-border-subtle)] bg-[var(--color-surface-elevated)] text-xs text-[var(--color-ink-muted)] uppercase">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Tayang</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--color-border-subtle)]/60">
                @foreach ($articles as $article)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-white">{{ $article->title }}</p>
                            <p class="text-xs text-[var(--color-ink-muted)]">/{{ $article->category->urlSection() }}/{{ $article->slug }} {{ $article->is_featured ? '• Featured' : '' }}</p>
                        </td>
                        <td class="px-4 py-3 text-xs text-[var(--color-cyan)]">{{ $article->category->shortLabel() }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded px-2 py-0.5 text-xs font-semibold {{ $article->status === 'published' ? 'bg-emerald-950 text-emerald-300' : 'bg-slate-800 text-slate-300' }}">{{ $article->status }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs tabular-nums">{{ number_format($article->views_count) }}</td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-2 text-xs">
                                @if ($article->status === 'published')
                                    <a href="{{ $article->publicUrl() }}" target="_blank" class="text-[var(--color-cyan)] hover:underline">Lihat</a>
                                @endif
                                <a href="{{ route('admin.articles.edit', $article) }}" class="text-amber-300 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" onsubmit="return confirm('Hapus artikel ini permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-400 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $articles->links() }}</div>
</x-admin-layout>
