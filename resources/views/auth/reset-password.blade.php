<x-guest-layout title="Buat Kata Sandi Baru">
    <p class="koval-label">/reset-password</p>
    <h1 class="mt-1 text-xl font-bold tracking-tight text-[var(--ink)]">Buat Kata Sandi Baru</h1>

    <form method="POST" action="{{ route('password.store') }}" class="mt-5 space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label for="email" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required class="koval-input mt-1.5">
            @error('email') <p class="mt-1.5 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Kata Sandi Baru</label>
            <input id="password" type="password" name="password" required class="koval-input mt-1.5">
            @error('password') <p class="mt-1.5 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Konfirmasi Kata Sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required class="koval-input mt-1.5">
        </div>

        <button type="submit" class="cut-button w-full">
            <span>Simpan Kata Sandi Baru</span>
            <span aria-hidden="true">&#8599;</span>
        </button>
    </form>
</x-guest-layout>
