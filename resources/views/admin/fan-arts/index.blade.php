<x-admin-layout title="Moderasi Galeri Fan Art">
    <div class="flex flex-wrap gap-2">
        @foreach (\App\Enums\ModerationStatus::cases() as $st)
            <a href="{{ route('admin.fan-arts.index', ['status' => $st->value]) }}" class="border px-3.5 py-2 font-mono text-xs font-medium {{ $activeStatus === $st ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--border)] bg-[var(--ground)] text-[var(--ink)] hover:bg-[var(--light)]' }}">
                {{ $st->label() }}
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($fanArts as $art)
            <div class="koval-sheet overflow-hidden">
                <img src="{{ $art->imageUrl() }}" alt="{{ $art->title }}" class="aspect-video w-full border-b border-[var(--hairline)] object-cover grayscale">
                <div class="p-4">
                    <span class="koval-tag">{{ $art->style_category->label() }}</span>
                    <h2 class="mt-2 font-bold text-[var(--ink)]">{{ $art->title }}</h2>
                    <p class="font-mono text-xs text-[var(--quiet)]">oleh {{ $art->user->name }} ({{ '@' . $art->user->username }})</p>
                    @if ($art->caption)
                        <p class="mt-2 text-xs text-[var(--body)]">{{ $art->caption }}</p>
                    @endif
                    @if ($art->rejection_reason)
                        <p class="koval-sheet--dashed mt-2 p-2 font-mono text-xs text-[var(--ink)]">Alasan: {{ $art->rejection_reason }}</p>
                    @endif

                    <div class="mt-4 space-y-2 border-t border-[var(--hairline)] pt-3">
                        @if ($art->status !== \App\Enums\ModerationStatus::Approved)
                            <form method="POST" action="{{ route('admin.fan-arts.approve', $art->id) }}">
                                @csrf
                                <button type="submit" class="cut-button !min-h-10 w-full !text-xs">Setujui (+15 pts) &#8599;</button>
                            </form>
                        @endif
                        @if ($art->status !== \App\Enums\ModerationStatus::Rejected)
                            <form method="POST" action="{{ route('admin.fan-arts.reject', $art->id) }}" class="flex gap-2">
                                @csrf
                                <input type="text" name="rejection_reason" required minlength="6" placeholder="Alasan penolakan..." class="koval-input !min-h-10 flex-1 !text-xs">
                                <button type="submit" class="cut-button cut-button--ghost !min-h-10 !px-3 !text-xs">Tolak</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <p class="koval-sheet--dashed col-span-full p-6 text-sm text-[var(--quiet)]">Tidak ada karya pada status {{ $activeStatus->label() }}.</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $fanArts->links() }}</div>
</x-admin-layout>
