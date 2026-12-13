<x-guest-layout title="Lupa Kata Sandi">
    <h1 class="text-xl font-bold text-[var(--color-ink)]">Atur Ulang Kata Sandi</h1>
    <p class="mt-1 text-sm text-[var(--color-ink-muted)]">
        Masukkan alamat email terdaftar Anda. Kami akan mengirimkan tautan pemulihan kata sandi.
    </p>

    <x-auth-session-status class="mt-4 text-sm text-emerald-300" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-5 space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Alamat Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-[var(--color-ink)] focus:border-[var(--color-cyan)] focus:outline-none"
            >
            @error('email')
                <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="flex min-h-11 w-full items-center justify-center rounded-lg bg-[var(--color-vice)] px-4 text-sm font-semibold text-white hover:bg-[var(--color-vice-light)]">
            Kirim Tautan Reset Sandi
        </button>
    </form>
</x-guest-layout>
