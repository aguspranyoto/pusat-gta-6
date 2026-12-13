<x-admin-layout title="Manajemen Pin Peta Leonida">
    <div class="flex items-center justify-between gap-4">
        <p class="text-sm text-[var(--color-ink-muted)]">Kelola titik lokasi pada peta interaktif <code>/peta</code>. Setiap perubahan langsung membersihkan cache JSON peta.</p>
        <a href="{{ route('admin.map-markers.create') }}" class="inline-flex min-h-10 shrink-0 items-center rounded-lg bg-[var(--color-vice)] px-4 text-xs font-semibold text-white">+ Tambah Pin Lokasi</a>
    </div>

    <div class="mt-6 overflow-x-auto rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)]">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[var(--color-border-subtle)] bg-[var(--color-surface-elevated)] text-xs text-[var(--color-ink-muted)] uppercase">
                <tr>
                    <th class="px-4 py-3">Lokasi</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Koordinat (Y, X)</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--color-border-subtle)]/60">
                @foreach ($markers as $marker)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-white">{{ $marker->title }}</p>
                            <p class="text-xs text-[var(--color-ink-muted)]">{{ $marker->metadata_json['region'] ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3 text-xs">{{ $marker->category->label() }}</td>
                        <td class="px-4 py-3 font-mono text-xs">{{ $marker->lat_coord }}, {{ $marker->lng_coord }}</td>
                        <td class="px-4 py-3 text-xs">{{ $marker->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex gap-2 text-xs">
                                <a href="{{ route('admin.map-markers.edit', $marker) }}" class="text-amber-300 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.map-markers.destroy', $marker) }}" onsubmit="return confirm('Hapus pin ini?')">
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
    <div class="mt-5">{{ $markers->links() }}</div>
</x-admin-layout>
