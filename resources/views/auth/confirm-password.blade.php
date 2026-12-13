<x-guest-layout title="Konfirmasi Kata Sandi">
    <p class="koval-label">/confirm-password</p>
    <h1 class="mt-1 text-xl font-bold tracking-tight text-[var(--ink)]">Konfirmasi Keamanan</h1>
    <p class="mt-1 text-sm text-[var(--body)]">Masukkan kata sandi Anda untuk melanjutkan aksi sensitif ini.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-5 space-y-4">
        @csrf
        <div>
            <label for="password" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Kata Sandi</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" class="koval-input mt-1.5">
            @error('password') <p class="mt-1.5 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="cut-button w-full">
            <span>Konfirmasi</span>
            <span aria-hidden="true">&#8599;</span>
        </button>
    </form>
</x-guest-layout>
