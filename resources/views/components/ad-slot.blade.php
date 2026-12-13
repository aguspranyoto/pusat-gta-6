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
        class="koval-sheet--dashed flex {{ $minHeight }} w-full flex-col items-center justify-center px-4 py-4 text-center"
    >
        <span class="koval-label">AD-SLOT // GOOGLE ADSENSE</span>
        <p class="koval-mono mt-1 text-[11px] text-[var(--quiet)]">
            Ruang iklan CLS-safe PusatGTA6.id
        </p>
    </aside>
@endunless
