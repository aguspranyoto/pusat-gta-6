<x-admin-layout title="Moderasi Galeri Fan Art">
    <div class="flex gap-2">
        @foreach (\App\Enums\ModerationStatus::cases() as $st)
            <a href="{{ route('admin.fan-arts.index', ['status' => $st->value]) }}" class="rounded-lg border px-3.5 py-2 text-xs font-semibold {{ $activeStatus === $st ? 'border-[var(--color-cyan)] bg-cyan-950/60 text-cyan-200' : 'border-[var(--color-border-subtle)] text-[var(--color-ink-muted)]' }}">
                {{ $st->label() }}
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($fanArts as $art)
            <div class="overflow-hidden rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)]">
                <img src="{{ $art->imageUrl() }}" alt="{{ $art->title }}" class="aspect-video w-full object-cover">
                <div class="p-4">
                    <span class="text-xs text-[var(--color-cyan)]">{{ $art->style_category->label() }}</span>
                    <h2 class="mt-1 font-bold text-white">{{ $art->title }}</h2>
                    <p class="text-xs text-[var(--color-ink-muted)]">oleh {{ $art->user->name }} ({{ '@' . $art->user->username }})</p>
                    @if ($art->caption)
                        <p class="mt-2 text-xs text-[var(--color-ink-secondary)]">{{ $art->caption }}</p>
                    @endif
                    @if ($art->rejection_reason)
                        <p class="mt-2 text-xs text-rose-300">Alasan: {{ $art->rejection_reason }}</p>
                    @endif

                    <div class="mt-4 space-y-2 border-t border-[var(--color-border-subtle)] pt-3">
                        @if ($art->status !== \App\Enums\ModerationStatus::Approved)
                            <form method="POST" action="{{ route('admin.fan-arts.approve', $art->id) }}">
                                @csrf
                                <button type="submit" class="min-h-10 w-full rounded-lg bg-emerald-500 px-3 text-xs font-bold text-slate-950">Setujui (+15 pts)</button>
                            </form>
                        @endif
                        @if ($art->status !== \App\Enums\ModerationStatus::Rejected)
                            <form method="POST" action="{{ route('admin.fan-arts.reject', $art->id) }}" class="flex gap-2">
                                @csrf
                                <input type="text" name="rejection_reason" required minlength="6" placeholder="Alasan penolakan..." class="min-h-10 flex-1 rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-2.5 text-xs text-white">
                                <button type="submit" class="min-h-10 rounded-lg bg-rose-950 px-3 text-xs font-semibold text-rose-200">Tolak</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="col-span-full rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-6 text-sm text-[var(--color-ink-muted)]">Tidak ada karya pada status {{ $activeStatus->label() }}.</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $fanArts->links() }}</div>
</x-admin-layout>
