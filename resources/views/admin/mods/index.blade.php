<x-admin-layout title="Moderasi Direktori Mod">
    <div class="flex gap-2">
        @foreach (\App\Enums\ModerationStatus::cases() as $st)
            <a href="{{ route('admin.mods.index', ['status' => $st->value]) }}" class="rounded-lg border px-3.5 py-2 text-xs font-semibold {{ $activeStatus === $st ? 'border-[var(--color-cyan)] bg-cyan-950/60 text-cyan-200' : 'border-[var(--color-border-subtle)] text-[var(--color-ink-muted)]' }}">
                {{ $st->label() }}
            </a>
        @endforeach
    </div>

    <div class="mt-6 space-y-4">
        @forelse ($mods as $mod)
            <div class="rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-5">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                    <div class="flex gap-4">
                        @if ($mod->coverUrl())
                            <img src="{{ $mod->coverUrl() }}" alt="{{ $mod->title }}" class="h-24 w-40 shrink-0 rounded-lg border border-[var(--color-border-subtle)] object-cover">
                        @endif
                        <div>
                            <h2 class="text-base font-bold text-white">{{ $mod->title }}</h2>
                            <p class="mt-1 text-xs text-[var(--color-ink-muted)]">
                                Kreator: <strong class="text-white">{{ $mod->creator_name }}</strong> &bull;
                                Pengaju: {{ $mod->submitter->name }} &bull;
                                {{ $mod->category->label() }} &bull; {{ $mod->game_version }}
                            </p>
                            <p class="mt-2 text-sm text-[var(--color-ink-secondary)]">{{ $mod->summary }}</p>
                            <p class="mt-2 text-xs">
                                Tautan Unduh ({{ $mod->external_host }}):
                                <a href="{{ $mod->external_download_url }}" target="_blank" rel="nofollow noopener noreferrer" class="break-all text-[var(--color-cyan)] hover:underline">{{ $mod->external_download_url }}</a>
                            </p>
                            @if ($mod->rejection_reason)
                                <p class="mt-2 text-xs text-rose-300">Alasan penolakan: {{ $mod->rejection_reason }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex shrink-0 flex-col gap-2 sm:min-w-[260px]">
                        @if ($mod->status !== \App\Enums\ModerationStatus::Approved)
                            <form method="POST" action="{{ route('admin.mods.approve', $mod->id) }}">
                                @csrf
                                <button type="submit" class="min-h-10 w-full rounded-lg bg-emerald-500 px-4 text-xs font-bold text-slate-950 hover:bg-emerald-400">
                                    Setujui &amp; Tayangkan (+25 pts)
                                </button>
                            </form>
                        @endif

                        @if ($mod->status !== \App\Enums\ModerationStatus::Rejected)
                            <form method="POST" action="{{ route('admin.mods.reject', $mod->id) }}" class="flex gap-2">
                                @csrf
                                <input type="text" name="rejection_reason" required minlength="6" placeholder="Alasan penolakan..." class="min-h-10 flex-1 rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-2.5 text-xs text-white">
                                <button type="submit" class="min-h-10 rounded-lg bg-rose-950 px-3 text-xs font-semibold text-rose-200 hover:bg-rose-900">Tolak</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-6 text-sm text-[var(--color-ink-muted)]">Tidak ada mod pada status {{ $activeStatus->label() }}.</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $mods->links() }}</div>
</x-admin-layout>
