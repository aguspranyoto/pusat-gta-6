<x-admin-layout title="Moderasi Forum & Laporan Konten">
    <div class="space-y-8">
        {{-- Content Reports Queue --}}
        <section>
            <h2 class="text-lg font-bold text-white">Antrean Laporan Komunitas</h2>
            <div class="mt-3 overflow-x-auto rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)]">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--color-border-subtle)] bg-[var(--color-surface-elevated)] text-xs text-[var(--color-ink-muted)] uppercase">
                        <tr>
                            <th class="px-4 py-3">Target</th>
                            <th class="px-4 py-3">Alasan &amp; Catatan</th>
                            <th class="px-4 py-3">Pelapor</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--color-border-subtle)]/60">
                        @forelse ($reports as $report)
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs text-[var(--color-cyan)]">{{ $report->reportable_type }} #{{ $report->reportable_id }}</td>
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-white">{{ $report->reason }}</p>
                                    @if ($report->notes)
                                        <p class="text-xs text-[var(--color-ink-muted)]">{{ $report->notes }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs">{{ $report->reporter->name }}</td>
                                <td class="px-4 py-3 text-xs">{{ $report->status }}</td>
                                <td class="px-4 py-3 text-right">
                                    @if ($report->status === 'open')
                                        <div class="inline-flex gap-2">
                                            <form method="POST" action="{{ route('admin.forum.reports.resolve', $report) }}">
                                                @csrf
                                                <input type="hidden" name="status" value="resolved">
                                                <button type="submit" class="rounded bg-emerald-950 px-2.5 py-1 text-xs font-semibold text-emerald-300">Selesaikan</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.forum.reports.resolve', $report) }}">
                                                @csrf
                                                <input type="hidden" name="status" value="dismissed">
                                                <button type="submit" class="rounded bg-slate-800 px-2.5 py-1 text-xs text-slate-300">Abaikan</button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-xs text-[var(--color-ink-muted)]">oleh {{ $report->resolver?->name ?? '-' }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-sm text-[var(--color-ink-muted)]">Belum ada laporan konten.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Forum Threads Moderation --}}
        <section>
            <h2 class="text-lg font-bold text-white">Manajemen Thread Forum</h2>
            <div class="mt-3 overflow-x-auto rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)]">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--color-border-subtle)] bg-[var(--color-surface-elevated)] text-xs text-[var(--color-ink-muted)] uppercase">
                        <tr>
                            <th class="px-4 py-3">Thread</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Moderasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--color-border-subtle)]/60">
                        @foreach ($threads as $thread)
                            <tr>
                                <td class="px-4 py-3">
                                    <a href="{{ $thread->canonicalUrl() }}" target="_blank" class="font-semibold text-white hover:text-[var(--color-cyan)]">{{ $thread->title }}</a>
                                    <p class="text-xs text-[var(--color-ink-muted)]">{{ $thread->category->name }} &bull; oleh {{ $thread->user->name }} &bull; {{ $thread->replies_count }} balasan</p>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    {{ $thread->is_pinned ? '[Pin] ' : '' }}{{ $thread->is_locked ? '[Lock] ' : '' }}{{ $thread->is_sponsored ? '[Sponsor]' : '' }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex flex-wrap justify-end gap-1.5 text-xs">
                                        <form method="POST" action="{{ route('admin.forum.threads.pin', $thread) }}">
                                            @csrf
                                            <button type="submit" class="rounded border border-[var(--color-border-subtle)] px-2.5 py-1 text-violet-300">{{ $thread->is_pinned ? 'Unpin' : 'Pin' }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.forum.threads.lock', $thread) }}">
                                            @csrf
                                            <button type="submit" class="rounded border border-[var(--color-border-subtle)] px-2.5 py-1 text-amber-300">{{ $thread->is_locked ? 'Unlock' : 'Lock' }}</button>
                                        </form>
                                        @if (auth()->user()->isAdmin())
                                            <form method="POST" action="{{ route('admin.forum.threads.sponsor', $thread) }}">
                                                @csrf
                                                <button type="submit" class="rounded border border-[var(--color-border-subtle)] px-2.5 py-1 text-cyan-300">{{ $thread->is_sponsored ? 'Un-Sponsor' : 'Sponsor' }}</button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('admin.forum.threads.destroy', $thread) }}" onsubmit="return confirm('Hapus thread ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded bg-rose-950 px-2.5 py-1 text-rose-300">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $threads->links() }}</div>
        </section>
    </div>
</x-admin-layout>
