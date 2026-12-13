<x-app-layout title="Edit Profil" robots="noindex, nofollow">
    @php
        $socials = $user->social_links_json ?? [];
    @endphp

    <div class="mx-auto max-w-3xl space-y-8">
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Edit Profil'],
        ]" />

        <section class="rounded-2xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-white">Pengaturan Profil Komunitas</h1>
            <p class="mt-1 text-sm text-[var(--color-ink-muted)]">Perbarui nama tampilan, username publik, avatar WebP, dan ID platform gaming Anda.</p>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-5">
                @csrf
                @method('PATCH')

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Nama Tampilan</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-white">
                        @error('name') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="username" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Username (/u/username)</label>
                        <input id="username" type="text" name="username" value="{{ old('username', $user->username) }}" required class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-white">
                        @error('username') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="bio" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Bio Singkat (maks 280 karakter)</label>
                    <textarea id="bio" name="bio" rows="3" maxlength="280" class="mt-1.5 block w-full rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] p-3.5 text-sm text-white">{{ old('bio', $user->bio) }}</textarea>
                    @error('bio') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="avatar" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Foto Avatar (JPG/PNG/WebP, maks 2 MB)</label>
                    <input id="avatar" type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="mt-1.5 block w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] p-2.5 text-sm text-[var(--color-ink-secondary)]">
                    @error('avatar') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="border-t border-[var(--color-border-subtle)] pt-5">
                    <h2 class="text-sm font-bold text-white">Tautan Media Sosial &amp; Gamertag</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="social_x" class="block text-xs font-medium text-[var(--color-ink-muted)]">X / Twitter (https://x.com/...)</label>
                            <input id="social_x" type="url" name="social_x" value="{{ old('social_x', $socials['x'] ?? '') }}" class="mt-1 block min-h-10 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
                            @error('social_x') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="social_instagram" class="block text-xs font-medium text-[var(--color-ink-muted)]">Instagram (https://instagram.com/...)</label>
                            <input id="social_instagram" type="url" name="social_instagram" value="{{ old('social_instagram', $socials['instagram'] ?? '') }}" class="mt-1 block min-h-10 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
                            @error('social_instagram') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="social_youtube" class="block text-xs font-medium text-[var(--color-ink-muted)]">YouTube (https://youtube.com/...)</label>
                            <input id="social_youtube" type="url" name="social_youtube" value="{{ old('social_youtube', $socials['youtube'] ?? '') }}" class="mt-1 block min-h-10 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
                            @error('social_youtube') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="social_discord" class="block text-xs font-medium text-[var(--color-ink-muted)]">Username Discord</label>
                            <input id="social_discord" type="text" name="social_discord" value="{{ old('social_discord', $socials['discord'] ?? '') }}" class="mt-1 block min-h-10 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
                            @error('social_discord') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="gamertag_platform" class="block text-xs font-medium text-[var(--color-ink-muted)]">Platform Gaming</label>
                            <select id="gamertag_platform" name="gamertag_platform" class="mt-1 block min-h-10 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
                                <option value="">-- Tidak Ditampilkan --</option>
                                @foreach (['psn' => 'PlayStation (PSN)', 'xbox' => 'Xbox Live', 'steam' => 'Steam', 'rockstar' => 'Rockstar Games'] as $key => $lbl)
                                    <option value="{{ $key }}" @selected(old('gamertag_platform', $socials['gamertag']['platform'] ?? '') === $key)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="gamertag_id" class="block text-xs font-medium text-[var(--color-ink-muted)]">Gamertag / ID Platform</label>
                            <input id="gamertag_id" type="text" name="gamertag_id" value="{{ old('gamertag_id', $socials['gamertag']['id'] ?? '') }}" class="mt-1 block min-h-10 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="inline-flex min-h-11 items-center rounded-lg bg-[var(--color-vice)] px-6 text-sm font-semibold text-white hover:bg-[var(--color-vice-light)]">
                        Simpan Profil
                    </button>
                </div>
            </form>
        </section>

        {{-- Password Management (Supports Google OAuth users setting password for the first time) --}}
        <section class="rounded-2xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-6 sm:p-8">
            <h2 class="text-xl font-bold text-white">{{ $user->password === null ? 'Atur Kata Sandi Login Email' : 'Ubah Kata Sandi' }}</h2>
            <p class="mt-1 text-sm text-[var(--color-ink-muted)]">
                {{ $user->password === null ? 'Akun Anda terhubung dengan Google. Anda dapat menyetel kata sandi opsional agar bisa login memakai email.' : 'Gunakan kata sandi kuat dan unik untuk menjaga keamanan akun.' }}
            </p>

            <form method="POST" action="{{ route('profile.password') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                @if ($user->password !== null)
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Kata Sandi Saat Ini</label>
                        <input id="current_password" type="password" name="current_password" required class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-white">
                        @error('current_password') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                    </div>
                @endif

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="new_password" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Kata Sandi Baru</label>
                        <input id="new_password" type="password" name="password" required class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-white">
                        @error('password') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-[var(--color-ink-secondary)]">Konfirmasi Kata Sandi</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required class="mt-1.5 block min-h-11 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3.5 text-sm text-white">
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="inline-flex min-h-11 items-center rounded-lg border border-[var(--color-cyan)]/50 bg-cyan-950/50 px-5 text-sm font-semibold text-cyan-200 hover:bg-cyan-950">
                        Simpan Kata Sandi
                    </button>
                </div>
            </form>
        </section>
    </div>
</x-app-layout>
