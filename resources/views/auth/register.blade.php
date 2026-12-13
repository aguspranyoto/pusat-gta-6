<x-guest-layout title="Daftar Akun">
    <h1 class="text-xl font-bold text-[var(--color-ink)]">Gabung Komunitas Leonida</h1>
    <p class="mt-1 text-sm text-[var(--color-ink-muted)]">Buat akun gratis dalam hitungan detik untuk berpartisipasi di PusatGTA6.id.</p>

    <div class="mt-6">
        <a
            href="{{ route('auth.google.redirect') }}"
            class="flex min-h-12 w-full items-center justify-center gap-3 rounded-xl bg-white px-4 py-3 text-sm font-semibold text-slate-900 shadow-lg transition hover:bg-slate-100"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z"/>
                <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/>
                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/>
            </svg>
            <span>Daftar Cepat dengan Google</span>
        </a>
    </div>

    <div class="my-6 flex items-center gap-3">
        <div class="h-px flex-1 bg-[var(--color-border-subtle)]"></div>
        <span class="text-xs font-medium text-[var(--color-ink-muted)]">atau daftar dengan email</span>
        <div class="h-px flex-1 bg-[var(--color-border-subtle)]"></div>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div class="hidden" aria-hidden="true">
            <label for="website_hp">Website</label>
            <input id="website_hp" type="text" name="website_hp" tabindex="-1" autocomplete="off">
        </div>

        <div>
            <label for="name" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Nama Tampilan</label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                autofocus
                class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-[var(--color-ink)] focus:border-[var(--color-cyan)] focus:outline-none"
                placeholder="Contoh: Dimas Vice"
            >
            @error('name')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="username" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Username Profil <span class="text-xs text-[var(--color-ink-muted)]">(opsional)</span></label>
            <input
                id="username"
                type="text"
                name="username"
                value="{{ old('username') }}"
                class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-[var(--color-ink)] focus:border-[var(--color-cyan)] focus:outline-none"
                placeholder="contoh: dimas_vice"
            >
            <p class="mt-1 text-xs text-[var(--color-ink-muted)]">Huruf kecil, angka, garis bawah (_), atau tanda hubung (-).</p>
            @error('username')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Alamat Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-[var(--color-ink)] focus:border-[var(--color-cyan)] focus:outline-none"
            >
            @error('email')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Kata Sandi</label>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-[var(--color-ink)] focus:border-[var(--color-cyan)] focus:outline-none"
            >
            @error('password')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Konfirmasi Kata Sandi</label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-[var(--color-ink)] focus:border-[var(--color-cyan)] focus:outline-none"
            >
        </div>

        <button
            type="submit"
            class="flex min-h-11 w-full items-center justify-center rounded-lg bg-[var(--color-vice)] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[var(--color-vice-light)]"
        >
            Buat Akun Komunitas
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-[var(--color-ink-muted)]">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-[var(--color-cyan)] hover:underline">Masuk di sini</a>
    </p>
</x-guest-layout>
