<x-admin-layout title="Manajemen Sponsor & Afiliasi">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-[var(--body)]">Kelola banner sponsor komunitas dan kartu afiliasi gaming dengan label transparan dan <code>rel=&quot;sponsored&quot;</code>.</p>
        <a href="{{ route('admin.sponsored-slots.create') }}" class="cut-button !min-h-10 shrink-0 !text-xs">
            <span>Tambah slot</span>
            <span aria-hidden="true">&#8599;</span>
        </a>
    </div>

    <div class="koval-sheet mt-6 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[var(--border)] bg-[var(--light)] font-mono text-xs text-[var(--quiet)] uppercase">
                <tr>
                    <th class="px-4 py-3">Judul &amp; URL</th>
                    <th class="px-4 py-3">Penempatan</th>
                    <th class="px-4 py-3">Tipe</th>
                    <th class="px-4 py-3">Klik</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--hairline)]">
                @foreach ($slots as $slot)
                    <tr class="hover:bg-[var(--light)]/60">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-[var(--ink)]">{{ $slot->title }}</p>
                            <p class="font-mono text-xs text-[var(--quiet)]">{{ $slot->target_url }}</p>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-[var(--ink)]">{{ $slot->placement }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-[var(--body)]">{{ $slot->slot_type }} ({{ $slot->badge_label }})</td>
                        <td class="px-4 py-3 font-mono text-xs tabular-nums text-[var(--ink)]">{{ number_format($slot->clicks_count) }}</td>
                        <td class="px-4 py-3">
                            <span class="koval-tag {{ $slot->is_active ? 'koval-tag--solid' : 'koval-tag--dashed' }}">{{ $slot->is_active ? 'AKTIF' : 'NONAKTIF' }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex gap-3 font-mono text-xs">
                                <a href="{{ route('admin.sponsored-slots.edit', $slot) }}" class="koval-link text-[var(--ink)]">Edit</a>
                                <form method="POST" action="{{ route('admin.sponsored-slots.destroy', $slot) }}" onsubmit="return confirm('Hapus slot ini?')">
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
    <div class="mt-5">{{ $slots->links() }}</div>
</x-admin-layout>
