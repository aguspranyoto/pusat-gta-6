@php
    $flashType = null;
    $flashMessage = null;

    if (session('success')) {
        $flashType = 'success';
        $flashMessage = session('success');
    } elseif (session('error')) {
        $flashType = 'error';
        $flashMessage = session('error');
    } elseif (session('status')) {
        $flashType = 'info';
        $flashMessage = session('status');
    }
@endphp

@if ($flashMessage)
    @php
        $palette = match ($flashType) {
            'success' => 'border-emerald-500/40 bg-emerald-950/90 text-emerald-100',
            'error' => 'border-rose-500/40 bg-rose-950/90 text-rose-100',
            default => 'border-cyan-500/40 bg-slate-900/95 text-cyan-100',
        };
    @endphp
    <div
        x-data="{ show: true }"
        x-show="show"
        x-init="setTimeout(() => show = false, 6000)"
        x-transition.opacity.duration.200ms
        role="status"
        aria-live="polite"
        class="fixed bottom-5 right-5 z-50 flex max-w-md items-start gap-3 rounded-xl border px-4 py-3.5 shadow-2xl backdrop-blur {{ $palette }}"
    >
        <div class="text-sm font-medium leading-snug">{{ $flashMessage }}</div>
        <button
            type="button"
            @click="show = false"
            aria-label="Tutup notifikasi"
            class="ml-auto inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md opacity-75 transition hover:opacity-100"
        >
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
            </svg>
        </button>
    </div>
@endif
