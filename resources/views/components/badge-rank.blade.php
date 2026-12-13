@props(['points' => 0, 'rank' => null, 'showPoints' => false])

@php
    $resolvedRank = $rank instanceof \App\Enums\UserRank
        ? $rank
        : \App\Enums\UserRank::fromPoints((int) $points);

    $styles = match ($resolvedRank) {
        \App\Enums\UserRank::Kingpin => 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]',
        \App\Enums\UserRank::KaptenKartel => 'border-[var(--ink)] bg-[var(--ground)] text-[var(--ink)] font-semibold',
        \App\Enums\UserRank::InformanViceCity => 'border-[var(--border)] bg-[var(--light)] text-[var(--ink)]',
        \App\Enums\UserRank::PengintaiViceBeach => 'border-dashed border-[var(--border)] bg-[var(--ground)] text-[var(--body)]',
        \App\Enums\UserRank::WargaBaruLeonida => 'border-[var(--hairline)] bg-[var(--light)] text-[var(--quiet)]',
    };
@endphp

<span {{ $attributes->merge(['class' => "koval-mono inline-flex items-center gap-1.5 border px-2 py-0.5 text-[11px] leading-none {$styles}"]) }}>
    <span>{{ $resolvedRank->label() }}</span>
    @if ($showPoints)
        <span class="opacity-75">[{{ number_format((int) $points, 0, ',', '.') }}pts]</span>
    @endif
</span>
