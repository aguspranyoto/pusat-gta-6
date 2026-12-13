@props(['format' => 'horizontal', 'label' => 'Slot Iklan'])

@php
    $disallowed = request()->routeIs([
        'login', 'register', 'password.*', 'verification.*',
        'dashboard', 'profile.*', 'admin.*',
    ]);
    $minHeight = $format === 'sidebar' ? 'min-h-[250px]' : 'min-h-[100px]';
@endphp

@unless ($disallowed)
    <aside
        aria-label="{{ $label }}"
        class="flex {{ $minHeight }} w-full flex-col items-center justify-center rounded-xl border border-dashed border-[var(--color-border-subtle)] bg-[var(--color-surface)]/50 px-4 py-4 text-center"
    >
        <span class="font-[family-name:var(--font-hud)] text-[11px] font-semibold tracking-wider text-[var(--color-ink-muted)] uppercase">
            Ruang Iklan Responsif • Google AdSense
        </span>
        <p class="mt-1 text-xs text-[var(--color-ink-muted)]/80">
            Area CLS-safe untuk monetisasi konten editorial &amp; komunitas PusatGTA6.id
        </p>
    </aside>
@endunless
