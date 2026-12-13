<footer class="mt-16 border-t border-[var(--color-border-subtle)] bg-[#06070f]">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-10 md:grid-cols-4">
            <div class="md:col-span-1">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-[var(--color-vice)] to-[var(--color-brand)] font-[family-name:var(--font-display)] text-xs font-bold text-white">VI</span>
                    <span class="font-[family-name:var(--font-display)] text-lg font-bold text-[var(--color-ink)]">
                        Pusat<span class="text-[var(--color-vice-light)]">GTA6</span><span class="text-xs text-[var(--color-cyan)]">.id</span>
                    </span>
                </a>
                <p class="mt-3 text-sm leading-relaxed text-[var(--color-ink-muted)]">
                    Portal komunitas GTA 6 berbahasa Indonesia untuk berita, ensiklopedia lore Leonida, panduan misi, kode cheat, forum diskusi, kurasi mod aman, dan peta interaktif.
                </p>
            </div>

            <div>
                <h2 class="font-[family-name:var(--font-hud)] text-xs font-semibold tracking-wider text-[var(--color-ink)] uppercase">Portal &amp; Arsip</h2>
                <ul class="mt-3 space-y-2 text-sm text-[var(--color-ink-muted)]">
                    <li><a href="{{ route('articles.index', 'berita') }}" class="hover:text-[var(--color-cyan)]">Berita GTA 6</a></li>
                    <li><a href="{{ route('articles.index', 'lore') }}" class="hover:text-[var(--color-cyan)]">Ensiklopedia Lore</a></li>
                    <li><a href="{{ route('articles.index', 'guides') }}" class="hover:text-[var(--color-cyan)]">Panduan &amp; Walkthrough</a></li>
                    <li><a href="{{ route('articles.index', 'cheats') }}" class="hover:text-[var(--color-cyan)]">Kode Cheat &amp; Rahasia</a></li>
                </ul>
            </div>

            <div>
                <h2 class="font-[family-name:var(--font-hud)] text-xs font-semibold tracking-wider text-[var(--color-ink)] uppercase">Komunitas Leonida</h2>
                <ul class="mt-3 space-y-2 text-sm text-[var(--color-ink-muted)]">
                    <li><a href="{{ route('forum.index') }}" class="hover:text-[var(--color-cyan)]">Forum Diskusi &amp; Q&amp;A</a></li>
                    <li><a href="{{ route('mods.index') }}" class="hover:text-[var(--color-cyan)]">Direktori Kurasi Mod</a></li>
                    <li><a href="{{ route('gallery.index') }}" class="hover:text-[var(--color-cyan)]">Galeri Fan Art</a></li>
                    <li><a href="{{ route('map.index') }}" class="hover:text-[var(--color-cyan)]">Peta Interaktif Leonida</a></li>
                </ul>
            </div>

            <div>
                <h2 class="font-[family-name:var(--font-hud)] text-xs font-semibold tracking-wider text-[var(--color-ink)] uppercase">Legal &amp; Kerja Sama</h2>
                <ul class="mt-3 space-y-2 text-sm text-[var(--color-ink-muted)]">
                    <li><a href="{{ route('pages.tentang') }}" class="hover:text-[var(--color-cyan)]">Tentang PusatGTA6.id</a></li>
                    <li><a href="{{ route('pages.disclaimer') }}" class="hover:text-[var(--color-cyan)]">Disclaimer Resmi</a></li>
                    <li><a href="{{ route('pages.privasi') }}" class="hover:text-[var(--color-cyan)]">Kebijakan Privasi</a></li>
                    <li><a href="{{ route('pages.ketentuan') }}" class="hover:text-[var(--color-cyan)]">Ketentuan Layanan</a></li>
                    <li><a href="{{ route('pages.iklan') }}" class="hover:text-[var(--color-cyan)]">Pasang Iklan &amp; Sponsor</a></li>
                    <li><a href="{{ route('pages.kontak') }}" class="hover:text-[var(--color-cyan)]">Kontak Redaksi</a></li>
                </ul>
            </div>
        </div>

        {{-- Mandatory Unofficial Fan Site Disclaimer --}}
        <div class="mt-10 rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)]/70 p-4 text-xs leading-relaxed text-[var(--color-ink-muted)]">
            <strong class="text-[var(--color-ink-secondary)]">Disclaimer:</strong>
            PusatGTA6.id adalah portal komunitas penggemar independen (<em>unofficial fan site</em>) berbahasa Indonesia dan tidak berafiliasi, disponsori, atau disahkan oleh Rockstar Games maupun Take-Two Interactive Software, Inc. Seluruh merek dagang, logo, dan aset <em>Grand Theft Auto VI</em> adalah milik pemilik hak cipta masing-masing.
        </div>

        <div class="mt-6 flex flex-col items-center justify-between gap-2 border-t border-[var(--color-border-subtle)]/60 pt-6 text-xs text-[var(--color-ink-muted)] sm:flex-row">
            <p>&copy; {{ now()->year }} PusatGTA6.id — Dibangun untuk komunitas penggemar GTA 6 Indonesia.</p>
            <p>Zero Direct Mod Hosting • Semua tautan mod mengarah ke repositori eksternal tepercaya.</p>
        </div>
    </div>
</footer>
