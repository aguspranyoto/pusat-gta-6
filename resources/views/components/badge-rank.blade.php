@props(['points' => 0, 'rank' => null, 'showPoints' => false])

@php
    $resolvedRank = $rank instanceof \App\Enums\UserRank
        ? $rank
        : \App\Enums\UserRank::fromPoints((int) $points);

    $styles = match ($resolvedRank) {
        \App\Enums\UserRank::Kingpin => 'bg-amber-950/80 text-amber-300 border-amber-500/40',
        \App\Enums\UserRank::KaptenKartel => 'bg-rose-950/80 text-rose-300 border-rose-500/40',
        \App\Enums\UserRank::InformanViceCity => 'bg-violet-950/80 text-violet-300 border-violet-500/40',
        \App\Enums\UserRank::PengintaiViceBeach => 'bg-cyan-950/80 text-cyan-300 border-cyan-500/40',
        \App\Enums\UserRank::WargaBaruLeonida => 'bg-slate-800/80 text-slate-300 border-slate-600/40',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-md border px-2 py-0.5 font-[family-name:var(--font-hud)] text-xs font-semibold tracking-wide {$styles}"]) }}>
    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
        <path fill-rule="evenodd" d="M10 1.5l2.47 5.01 5.53.8-4 3.9.94 5.51L10 14.12l-4.94 2.6.94-5.51-4-3.9 5.53-.8L10 1.5z" clip-rule="evenodd" />
    </svg>
    <span>{{ $resolvedRank->label() }}</span>
    @if ($showPoints)
        <span class="opacity-80 tabular-nums">({{ number_format((int) $points, 0, ',', '.') }} pts)</span>
    @endif
</span>
