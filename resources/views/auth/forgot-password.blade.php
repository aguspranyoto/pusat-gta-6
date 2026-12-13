<x-guest-layout title="Lupa Kata Sandi">
    <p class="koval-label">/forgot-password</p>
    <h1 class="mt-1 text-xl font-bold tracking-tight text-[var(--ink)]">Atur Ulang Kata Sandi</h1>
    <p class="mt-1 text-sm text-[var(--body)]">
        Masukkan alamat email terdaftar Anda. Kami akan mengirimkan tautan pemulihan kata sandi.
    </p>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-5 space-y-4">
        @csrf
        <div>
            <label for="email" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Alamat Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                class="koval-input mt-1.5"
            >
            @error('email')
                <p class="mt-1.5 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="cut-button w-full">
            <span>Kirim Tautan Reset Sandi</span>
            <span aria-hidden="true">&#8599;</span>
        </button>
    </form>
</x-guest-layout>
