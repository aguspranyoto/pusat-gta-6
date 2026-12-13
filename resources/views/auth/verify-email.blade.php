<x-guest-layout title="Verifikasi Email">
    <h1 class="text-xl font-bold text-[var(--color-ink)]">Verifikasi Alamat Email</h1>
    <p class="mt-2 text-sm leading-relaxed text-[var(--color-ink-muted)]">
        Terima kasih telah bergabung! Silakan klik tautan verifikasi yang kami kirim ke email Anda sebelum melanjutkan.
    </p>

    @if (session('status') === 'verification-link-sent')
        <div class="mt-4 rounded-lg border border-emerald-500/40 bg-emerald-950/60 p-3 text-sm text-emerald-200">
            Tautan verifikasi baru telah dikirim ke alamat email akun Anda.
        </div>
    @endif

    <div class="mt-6 flex items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="inline-flex min-h-11 items-center rounded-lg bg-[var(--color-vice)] px-4 text-sm font-semibold text-white hover:bg-[var(--color-vice-light)]">
                Kirim Ulang Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm font-medium text-[var(--color-ink-muted)] hover:text-white">
                Keluar
            </button>
        </form>
    </div>
</x-guest-layout>
