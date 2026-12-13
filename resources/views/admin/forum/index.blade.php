<x-admin-layout title="Moderasi Forum & Laporan Konten">
    <div class="space-y-8">
        {{-- Content Reports Queue --}}
        <section>
            <h2 class="koval-label">Antrean Laporan Komunitas</h2>
            <div class="koval-sheet mt-3 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--border)] bg-[var(--light)] font-mono text-xs text-[var(--quiet)] uppercase">
                        <tr>
                            <th class="px-4 py-3">Target</th>
                            <th class="px-4 py-3">Alasan &amp; Catatan</th>
                            <th class="px-4 py-3">Pelapor</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--hairline)]">
                        @forelse ($reports as $report)
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs text-[var(--ink)]">{{ $report->reportable_type }} #{{ $report->reportable_id }}</td>
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-[var(--ink)]">{{ $report->reason }}</p>
                                    @if ($report->notes)
                                        <p class="text-xs text-[var(--body)]">{{ $report->notes }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-mono text-xs text-[var(--body)]">{{ $report->reporter->name }}</td>
                                <td class="px-4 py-3"><span class="koval-tag">{{ strtoupper($report->status) }}</span></td>
                                <td class="px-4 py-3 text-right">
                                    @if ($report->status === 'open')
                                        <div class="inline-flex gap-2">
                                            <form method="POST" action="{{ route('admin.forum.reports.resolve', $report) }}">
                                                @csrf
                                                <input type="hidden" name="status" value="resolved">
                                                <button type="submit" class="border border-[var(--ink)] bg-[var(--ink)] px-2.5 py-1 font-mono text-xs font-semibold text-[var(--ground)]">Selesaikan</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.forum.reports.resolve', $report) }}">
                                                @csrf
                                                <input type="hidden" name="status" value="dismissed">
                                                <button type="submit" class="border border-[var(--border)] bg-[var(--ground)] px-2.5 py-1 font-mono text-xs text-[var(--ink)]">Abaikan</button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="font-mono text-xs text-[var(--quiet)]">oleh {{ $report->resolver?->name ?? '-' }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-sm text-[var(--quiet)]">Belum ada laporan konten.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Forum Threads Moderation --}}
        <section>
            <h2 class="koval-label">Manajemen Thread Forum</h2>
            <div class="koval-sheet mt-3 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--border)] bg-[var(--light)] font-mono text-xs text-[var(--quiet)] uppercase">
                        <tr>
                            <th class="px-4 py-3">Thread</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Moderasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--hairline)]">
                        @foreach ($threads as $thread)
                            <tr>
                                <td class="px-4 py-3">
                                    <a href="{{ $thread->canonicalUrl() }}" target="_blank" class="koval-link font-semibold text-[var(--ink)]">{{ $thread->title }} &#8599;</a>
                                    <p class="mt-0.5 font-mono text-xs text-[var(--quiet)]">{{ $thread->category->name }} &bull; oleh {{ $thread->user->name }} &bull; {{ $thread->replies_count }} balasan</p>
                                </td>
                                <td class="px-4 py-3 font-mono text-xs text-[var(--ink)]">
                                    {{ $thread->is_pinned ? '[PIN] ' : '' }}{{ $thread->is_locked ? '[LOCK] ' : '' }}{{ $thread->is_sponsored ? '[SPONSOR]' : '' }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex flex-wrap justify-end gap-1.5 font-mono text-xs">
                                        <form method="POST" action="{{ route('admin.forum.threads.pin', $thread) }}">
                                            @csrf
                                            <button type="submit" class="border border-[var(--border)] px-2.5 py-1 text-[var(--ink)] hover:bg-[var(--light)]">{{ $thread->is_pinned ? 'Unpin' : 'Pin' }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.forum.threads.lock', $thread) }}">
                                            @csrf
                                            <button type="submit" class="border border-[var(--border)] px-2.5 py-1 text-[var(--ink)] hover:bg-[var(--light)]">{{ $thread->is_locked ? 'Unlock' : 'Lock' }}</button>
                                        </form>
                                        @if (auth()->user()->isAdmin())
                                            <form method="POST" action="{{ route('admin.forum.threads.sponsor', $thread) }}">
                                                @csrf
                                                <button type="submit" class="border border-[var(--border)] px-2.5 py-1 text-[var(--ink)] hover:bg-[var(--light)]">{{ $thread->is_sponsored ? 'Un-Sponsor' : 'Sponsor' }}</button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('admin.forum.threads.destroy', $thread) }}" onsubmit="return confirm('Hapus thread ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="border border-[var(--ink)] bg-[var(--ink)] px-2.5 py-1 text-[var(--ground)]">Hapus</button>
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
