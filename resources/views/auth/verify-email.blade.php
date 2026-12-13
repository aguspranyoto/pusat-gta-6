<x-guest-layout title="Verifikasi Email">
    <p class="koval-label">/verify-email</p>
    <h1 class="mt-1 text-xl font-bold tracking-tight text-[var(--ink)]">Verifikasi Alamat Email</h1>
    <p class="mt-2 text-sm leading-relaxed text-[var(--body)]">
        Terima kasih telah bergabung! Silakan klik tautan verifikasi yang kami kirim ke email Anda sebelum melanjutkan.
    </p>

    @if (session('status') === 'verification-link-sent')
        <div class="koval-sheet--dashed mt-4 p-3 font-mono text-xs text-[var(--ink)]">
            Tautan verifikasi baru telah dikirim ke alamat email akun Anda.
        </div>
    @endif

    <div class="mt-6 flex items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="cut-button !min-h-10 !text-xs">
                <span>Kirim ulang email</span>
                <span aria-hidden="true">&#8599;</span>
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="koval-link font-mono text-xs text-[var(--ink)]">
                Keluar
            </button>
        </form>
    </div>
</x-guest-layout>
