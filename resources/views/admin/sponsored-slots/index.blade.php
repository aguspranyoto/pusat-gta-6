<x-admin-layout title="Manajemen Sponsor & Afiliasi">
    <div class="flex items-center justify-between gap-4">
        <p class="text-sm text-[var(--color-ink-muted)]">Kelola banner sponsor komunitas dan kartu afiliasi gaming dengan label transparan dan <code>rel="sponsored"</code>.</p>
        <a href="{{ route('admin.sponsored-slots.create') }}" class="inline-flex min-h-10 shrink-0 items-center rounded-lg bg-[var(--color-vice)] px-4 text-xs font-semibold text-white">+ Tambah Slot</a>
    </div>

    <div class="mt-6 overflow-x-auto rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)]">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[var(--color-border-subtle)] bg-[var(--color-surface-elevated)] text-xs text-[var(--color-ink-muted)] uppercase">
                <tr>
                    <th class="px-4 py-3">Judul &amp; URL</th>
                    <th class="px-4 py-3">Penempatan</th>
                    <th class="px-4 py-3">Tipe</th>
                    <th class="px-4 py-3">Klik</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--color-border-subtle)]/60">
                @foreach ($slots as $slot)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-white">{{ $slot->title }}</p>
                            <p class="text-xs text-[var(--color-cyan)]">{{ $slot->target_url }}</p>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs">{{ $slot->placement }}</td>
                        <td class="px-4 py-3 text-xs">{{ $slot->slot_type }} ({{ $slot->badge_label }})</td>
                        <td class="px-4 py-3 font-mono text-xs tabular-nums">{{ number_format($slot->clicks_count) }}</td>
                        <td class="px-4 py-3 text-xs">{{ $slot->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex gap-2 text-xs">
                                <a href="{{ route('admin.sponsored-slots.edit', $slot) }}" class="text-amber-300 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.sponsored-slots.destroy', $slot) }}" onsubmit="return confirm('Hapus slot ini?')">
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
    <div class="mt-5">{{ $slots->links() }}</div>
</x-admin-layout>
