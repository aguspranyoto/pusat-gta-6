<x-guest-layout title="Buat Kata Sandi Baru">
    <h1 class="text-xl font-bold text-[var(--color-ink)]">Buat Kata Sandi Baru</h1>

    <form method="POST" action="{{ route('password.store') }}" class="mt-5 space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label for="email" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-[var(--color-ink)]">
            @error('email') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Kata Sandi Baru</label>
            <input id="password" type="password" name="password" required class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-[var(--color-ink)]">
            @error('password') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Konfirmasi Kata Sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-[var(--color-ink)]">
        </div>

        <button type="submit" class="flex min-h-11 w-full items-center justify-center rounded-lg bg-[var(--color-vice)] px-4 text-sm font-semibold text-white hover:bg-[var(--color-vice-light)]">
            Simpan Kata Sandi Baru
        </button>
    </form>
</x-guest-layout>
