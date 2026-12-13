<x-guest-layout title="Masuk Akun">
    <p class="koval-label">/login</p>
    <h1 class="mt-1 text-xl font-bold tracking-tight text-[var(--ink)]">Masuk ke PusatGTA6.id</h1>
    <p class="mt-1 text-sm text-[var(--body)]">Lanjutkan diskusi forum, kumpulkan poin reputasi Leonida, dan kirim karya komunitas.</p>

    {{-- Dominant Monochrome Google OAuth CTA --}}
    <div class="mt-6">
        <a href="{{ route('auth.google.redirect') }}" class="cut-button w-full">
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                <path d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z"/>
                <path d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/>
                <path d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/>
            </svg>
            <span>Masuk dengan Google</span>
            <span aria-hidden="true">&#8599;</span>
        </a>
    </div>

    <div class="my-6 flex items-center gap-3">
        <div class="h-px flex-1 bg-[var(--hairline)]"></div>
        <span class="font-mono text-[11px] text-[var(--quiet)] uppercase">atau masuk dengan email</span>
        <div class="h-px flex-1 bg-[var(--hairline)]"></div>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div class="hidden" aria-hidden="true">
            <label for="website_hp">Website</label>
            <input id="website_hp" type="text" name="website_hp" tabindex="-1" autocomplete="off">
        </div>

        <div>
            <label for="email" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Alamat Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                class="koval-input mt-1.5"
                placeholder="nama@email.com"
            >
            @error('email')
                <p class="mt-1.5 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="flex items-center justify-between">
                <label for="password" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Kata Sandi</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="koval-link font-mono text-xs text-[var(--ink)]">Lupa kata sandi?</a>
                @endif
            </div>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                class="koval-input mt-1.5"
            >
            @error('password')
                <p class="mt-1.5 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p>
            @enderror
        </div>

        <label class="inline-flex items-center gap-2 font-mono text-xs text-[var(--body)]">
            <input type="checkbox" name="remember" class="h-4 w-4 border border-[var(--ink)] accent-[#111110]">
            <span>Ingat saya di perangkat ini</span>
        </label>

        <button type="submit" class="cut-button cut-button--ghost w-full">
            <span>Masuk dengan Email</span>
            <span aria-hidden="true">&#8599;</span>
        </button>
    </form>

    <p class="mt-6 border-t border-[var(--hairline)] pt-5 text-center font-mono text-xs text-[var(--quiet)]">
        Belum punya akun?
        <a href="{{ route('register') }}" class="koval-link font-semibold text-[var(--ink)]">Daftar sekarang &#8599;</a>
    </p>
</x-guest-layout>
