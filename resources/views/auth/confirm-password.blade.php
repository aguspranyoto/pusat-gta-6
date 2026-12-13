<x-guest-layout title="Konfirmasi Kata Sandi">
    <h1 class="text-xl font-bold text-[var(--color-ink)]">Konfirmasi Keamanan</h1>
    <p class="mt-1 text-sm text-[var(--color-ink-muted)]">Masukkan kata sandi Anda untuk melanjutkan aksi sensitif ini.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-5 space-y-4">
        @csrf
        <div>
            <label for="password" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Kata Sandi</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-[var(--color-ink)]">
            @error('password') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="flex min-h-11 w-full items-center justify-center rounded-lg bg-[var(--color-vice)] px-4 text-sm font-semibold text-white hover:bg-[var(--color-vice-light)]">
            Konfirmasi
        </button>
    </form>
</x-guest-layout>
