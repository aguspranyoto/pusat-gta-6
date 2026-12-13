<x-app-layout title="Edit Profil" robots="noindex, nofollow">
    @php
        $socials = $user->social_links_json ?? [];
    @endphp

    <div class="mx-auto max-w-3xl space-y-8">
        <x-breadcrumb :items="[
            ['label' => 'Dashboard', 'url' => route('dashboard')],
            ['label' => 'Edit Profil'],
        ]" />

        <section class="koval-sheet p-6 sm:p-8">
            <p class="koval-label">/profil/edit</p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-[var(--ink)]">Pengaturan Profil Komunitas</h1>
            <p class="mt-1 text-sm text-[var(--body)]">Perbarui nama tampilan, username publik, avatar WebP, dan ID platform gaming Anda.</p>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-5">
                @csrf
                @method('PATCH')

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Nama Tampilan</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="koval-input mt-1.5">
                        @error('name') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="username" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Username (/u/username)</label>
                        <input id="username" type="text" name="username" value="{{ old('username', $user->username) }}" required class="koval-input mt-1.5">
                        @error('username') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="bio" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Bio Singkat (maks 280 karakter)</label>
                    <textarea id="bio" name="bio" rows="3" maxlength="280" class="koval-input mt-1.5">{{ old('bio', $user->bio) }}</textarea>
                    @error('bio') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="avatar" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Foto Avatar (JPG/PNG/WebP, maks 2 MB)</label>
                    <input id="avatar" type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="koval-input mt-1.5">
                    @error('avatar') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                </div>

                <div class="border-t border-[var(--hairline)] pt-5">
                    <h2 class="koval-label">Tautan Media Sosial &amp; Gamertag</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="social_x" class="block font-mono text-[11px] text-[var(--quiet)] uppercase">X / Twitter (https://x.com/...)</label>
                            <input id="social_x" type="url" name="social_x" value="{{ old('social_x', $socials['x'] ?? '') }}" class="koval-input mt-1 !min-h-10">
                            @error('social_x') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="social_instagram" class="block font-mono text-[11px] text-[var(--quiet)] uppercase">Instagram (https://instagram.com/...)</label>
                            <input id="social_instagram" type="url" name="social_instagram" value="{{ old('social_instagram', $socials['instagram'] ?? '') }}" class="koval-input mt-1 !min-h-10">
                            @error('social_instagram') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="social_youtube" class="block font-mono text-[11px] text-[var(--quiet)] uppercase">YouTube (https://youtube.com/...)</label>
                            <input id="social_youtube" type="url" name="social_youtube" value="{{ old('social_youtube', $socials['youtube'] ?? '') }}" class="koval-input mt-1 !min-h-10">
                            @error('social_youtube') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="social_discord" class="block font-mono text-[11px] text-[var(--quiet)] uppercase">Username Discord</label>
                            <input id="social_discord" type="text" name="social_discord" value="{{ old('social_discord', $socials['discord'] ?? '') }}" class="koval-input mt-1 !min-h-10">
                            @error('social_discord') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="gamertag_platform" class="block font-mono text-[11px] text-[var(--quiet)] uppercase">Platform Gaming</label>
                            <select id="gamertag_platform" name="gamertag_platform" class="koval-input mt-1 !min-h-10">
                                <option value="">-- Tidak Ditampilkan --</option>
                                @foreach (['psn' => 'PlayStation (PSN)', 'xbox' => 'Xbox Live', 'steam' => 'Steam', 'rockstar' => 'Rockstar Games'] as $key => $lbl)
                                    <option value="{{ $key }}" @selected(old('gamertag_platform', $socials['gamertag']['platform'] ?? '') === $key)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="gamertag_id" class="block font-mono text-[11px] text-[var(--quiet)] uppercase">Gamertag / ID Platform</label>
                            <input id="gamertag_id" type="text" name="gamertag_id" value="{{ old('gamertag_id', $socials['gamertag']['id'] ?? '') }}" class="koval-input mt-1 !min-h-10">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="cut-button">
                        <span>Simpan profil</span>
                        <span aria-hidden="true">&#8599;</span>
                    </button>
                </div>
            </form>
        </section>

        {{-- Password Management (Supports Google OAuth users setting password for the first time) --}}
        <section class="koval-sheet--dashed p-6 sm:p-8">
            <p class="koval-label">Keamanan Akun</p>
            <h2 class="mt-1 text-xl font-bold text-[var(--ink)]">{{ $user->password === null ? 'Atur Kata Sandi Login Email' : 'Ubah Kata Sandi' }}</h2>
            <p class="mt-1 text-sm text-[var(--body)]">
                {{ $user->password === null ? 'Akun Anda terhubung dengan Google. Anda dapat menyetel kata sandi opsional agar bisa login memakai email.' : 'Gunakan kata sandi kuat dan unik untuk menjaga keamanan akun.' }}
            </p>

            <form method="POST" action="{{ route('profile.password') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                @if ($user->password !== null)
                    <div>
                        <label for="current_password" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Kata Sandi Saat Ini</label>
                        <input id="current_password" type="password" name="current_password" required class="koval-input mt-1.5">
                        @error('current_password') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                    </div>
                @endif

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="new_password" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Kata Sandi Baru</label>
                        <input id="new_password" type="password" name="password" required class="koval-input mt-1.5">
                        @error('password') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Konfirmasi Kata Sandi</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required class="koval-input mt-1.5">
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="cut-button">
                        <span>Simpan kata sandi</span>
                        <span aria-hidden="true">&#8599;</span>
                    </button>
                </div>
            </form>
        </section>
    </div>
</x-app-layout>
