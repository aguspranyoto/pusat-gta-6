@php
    $flashType = null;
    $flashMessage = null;

    if (session('success')) {
        $flashType = 'OK';
        $flashMessage = session('success');
    } elseif (session('error')) {
        $flashType = 'ERR';
        $flashMessage = session('error');
    } elseif (session('status')) {
        $flashType = 'INFO';
        $flashMessage = session('status');
    }
@endphp

@if ($flashMessage)
    <div
        x-data="{ show: true }"
        x-show="show"
        x-init="setTimeout(() => show = false, 6000)"
        x-transition.opacity.duration.150ms
        role="status"
        aria-live="polite"
        class="fixed bottom-5 right-5 z-50 flex max-w-md items-start gap-3 border border-[var(--ink)] bg-[var(--ink)] px-4 py-3.5 text-[var(--ground)] shadow-[4px_4px_0_rgba(17,17,16,0.25)]"
    >
        <span class="koval-mono border border-white/40 px-1.5 py-0.5 text-[10px] font-semibold">{{ $flashType }}</span>
        <div class="text-sm leading-snug">{{ $flashMessage }}</div>
        <button
            type="button"
            @click="show = false"
            aria-label="Tutup notifikasi"
            class="koval-mono ml-auto shrink-0 text-xs opacity-75 hover:opacity-100"
        >
            [x]
        </button>
    </div>
@endif
