@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'border border-[var(--ink)] bg-[var(--light)] px-3.5 py-2.5 font-mono text-xs font-medium text-[var(--ink)]']) }}>
        {{ $status }}
    </div>
@endif
