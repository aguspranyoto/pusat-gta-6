<x-admin-layout title="Manajemen Pin Peta Leonida">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-[var(--body)]">Kelola titik lokasi pada peta interaktif <code>/peta</code>. Setiap perubahan langsung membersihkan cache JSON peta.</p>
        <a href="{{ route('admin.map-markers.create') }}" class="cut-button !min-h-10 shrink-0 !text-xs">
            <span>Tambah pin lokasi</span>
            <span aria-hidden="true">&#8599;</span>
        </a>
    </div>

    <div class="koval-sheet mt-6 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[var(--border)] bg-[var(--light)] font-mono text-xs text-[var(--quiet)] uppercase">
                <tr>
                    <th class="px-4 py-3">Lokasi</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Koordinat (Y, X)</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--hairline)]">
                @foreach ($markers as $marker)
                    <tr class="hover:bg-[var(--light)]/60">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-[var(--ink)]">{{ $marker->title }}</p>
                            <p class="font-mono text-xs text-[var(--quiet)]">{{ $marker->metadata_json['region'] ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-[var(--ink)]">{{ $marker->category->label() }}</td>
                        <td class="px-4 py-3 font-mono text-xs tabular-nums text-[var(--body)]">{{ $marker->lat_coord }}, {{ $marker->lng_coord }}</td>
                        <td class="px-4 py-3">
                            <span class="koval-tag {{ $marker->is_active ? 'koval-tag--solid' : 'koval-tag--dashed' }}">{{ $marker->is_active ? 'AKTIF' : 'NONAKTIF' }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex gap-3 font-mono text-xs">
                                <a href="{{ route('admin.map-markers.edit', $marker) }}" class="koval-link text-[var(--ink)]">Edit</a>
                                <form method="POST" action="{{ route('admin.map-markers.destroy', $marker) }}" onsubmit="return confirm('Hapus pin ini?')">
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
    <div class="mt-5">{{ $markers->links() }}</div>
</x-admin-layout>
