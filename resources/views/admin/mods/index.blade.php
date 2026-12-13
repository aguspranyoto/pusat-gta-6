<x-admin-layout title="Moderasi Direktori Mod">
    <div class="flex flex-wrap gap-2">
        @foreach (\App\Enums\ModerationStatus::cases() as $st)
            <a href="{{ route('admin.mods.index', ['status' => $st->value]) }}" class="border px-3.5 py-2 font-mono text-xs font-medium {{ $activeStatus === $st ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--border)] bg-[var(--ground)] text-[var(--ink)] hover:bg-[var(--light)]' }}">
                {{ $st->label() }}
            </a>
        @endforeach
    </div>

    <div class="mt-6 space-y-4">
        @forelse ($mods as $mod)
            <div class="koval-sheet p-5">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                    <div class="flex gap-4">
                        @if ($mod->coverUrl())
                            <img src="{{ $mod->coverUrl() }}" alt="{{ $mod->title }}" class="h-24 w-40 shrink-0 border border-[var(--border)] object-cover grayscale">
                        @endif
                        <div>
                            <h2 class="text-base font-bold text-[var(--ink)]">{{ $mod->title }}</h2>
                            <p class="mt-1 font-mono text-xs text-[var(--quiet)]">
                                Kreator: <strong class="text-[var(--ink)]">{{ $mod->creator_name }}</strong> &bull;
                                Pengaju: {{ $mod->submitter->name }} &bull;
                                {{ $mod->category->label() }} &bull; {{ $mod->game_version }}
                            </p>
                            <p class="mt-2 text-sm text-[var(--body)]">{{ $mod->summary }}</p>
                            <p class="mt-2 font-mono text-xs">
                                Tautan Unduh ({{ $mod->external_host }}):
                                <a href="{{ $mod->external_download_url }}" target="_blank" rel="nofollow noopener noreferrer" class="koval-link break-all text-[var(--ink)]">{{ $mod->external_download_url }} &#8599;</a>
                            </p>
                            @if ($mod->rejection_reason)
                                <p class="koval-sheet--dashed mt-2 p-2 font-mono text-xs text-[var(--ink)]">Alasan penolakan: {{ $mod->rejection_reason }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex shrink-0 flex-col gap-2 sm:min-w-[260px]">
                        @if ($mod->status !== \App\Enums\ModerationStatus::Approved)
                            <form method="POST" action="{{ route('admin.mods.approve', $mod->id) }}">
                                @csrf
                                <button type="submit" class="cut-button !min-h-10 w-full !text-xs">
                                    Setujui &amp; Tayangkan (+25 pts) &#8599;
                                </button>
                            </form>
                        @endif

                        @if ($mod->status !== \App\Enums\ModerationStatus::Rejected)
                            <form method="POST" action="{{ route('admin.mods.reject', $mod->id) }}" class="flex gap-2">
                                @csrf
                                <input type="text" name="rejection_reason" required minlength="6" placeholder="Alasan penolakan..." class="koval-input !min-h-10 flex-1 !text-xs">
                                <button type="submit" class="cut-button cut-button--ghost !min-h-10 !px-3 !text-xs">Tolak</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="koval-sheet--dashed p-6 text-sm text-[var(--quiet)]">Tidak ada mod pada status {{ $activeStatus->label() }}.</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $mods->links() }}</div>
</x-admin-layout>
