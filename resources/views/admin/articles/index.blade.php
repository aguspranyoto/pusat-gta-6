<x-admin-layout title="Manajemen Artikel, Lore, Panduan & Cheat">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.articles.index') }}" class="border px-3 py-1.5 font-mono text-xs font-medium {{ $activeCategory === null ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--border)] bg-[var(--ground)] text-[var(--ink)] hover:bg-[var(--light)]' }}">Semua</a>
            @foreach ($categories as $cat)
                <a href="{{ route('admin.articles.index', ['category' => $cat->value]) }}" class="border px-3 py-1.5 font-mono text-xs font-medium {{ $activeCategory === $cat ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--border)] bg-[var(--ground)] text-[var(--ink)] hover:bg-[var(--light)]' }}">{{ $cat->shortLabel() }}</a>
            @endforeach
        </div>
        <a href="{{ route('admin.articles.create') }}" class="cut-button !min-h-10 !text-xs">
            <span>Tulis artikel baru</span>
            <span aria-hidden="true">&#8599;</span>
        </a>
    </div>

    <div class="koval-sheet mt-6 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[var(--border)] bg-[var(--light)] font-mono text-xs text-[var(--quiet)] uppercase">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Tayang</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--hairline)]">
                @foreach ($articles as $article)
                    <tr class="hover:bg-[var(--light)]/60">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-[var(--ink)]">{{ $article->title }}</p>
                            <p class="font-mono text-xs text-[var(--quiet)]">/{{ $article->category->urlSection() }}/{{ $article->slug }} {{ $article->is_featured ? '• FEATURED' : '' }}</p>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-[var(--ink)]">{{ $article->category->shortLabel() }}</td>
                        <td class="px-4 py-3">
                            <span class="koval-tag {{ $article->status === 'published' ? 'koval-tag--solid' : 'koval-tag--dashed' }}">{{ strtoupper($article->status) }}</span>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs tabular-nums text-[var(--ink)]">{{ number_format($article->views_count) }}</td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-3 font-mono text-xs">
                                @if ($article->status === 'published')
                                    <a href="{{ $article->publicUrl() }}" target="_blank" class="koval-link text-[var(--ink)]">Lihat &#8599;</a>
                                @endif
                                <a href="{{ route('admin.articles.edit', $article) }}" class="koval-link text-[var(--ink)]">Edit</a>
                                <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" onsubmit="return confirm('Hapus artikel ini permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="koval-link text-[var(--quiet)] hover:text-[var(--ink)]">Hapus</button>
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
