<footer class="koval-inverse mt-20 border-t border-[var(--ink)]">
    <div class="site-container py-14">
        <div class="grid gap-10 md:grid-cols-12">
            <div class="md:col-span-4">
                <a href="{{ route('home') }}" class="koval-mono inline-flex items-center gap-1.5 border border-white bg-white px-2.5 py-1 text-xs font-medium text-[#111110]">
                    <span class="opacity-65">www</span>
                    <span>/</span>
                    <span>pusatgta6.id</span>
                </a>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-[var(--body)]">
                    Portal komunitas GTA 6 berbahasa Indonesia: berita, ensiklopedia lore Leonida, panduan misi, kode cheat, forum diskusi, kurasi mod aman, dan peta interaktif.
                </p>
            </div>

            <div class="md:col-span-2">
                <h2 class="koval-label">01 / Arsip</h2>
                <ul class="mt-3 space-y-2 koval-mono text-xs">
                    <li><a href="{{ route('articles.index', 'berita') }}" class="koval-link-inverse">/berita</a></li>
                    <li><a href="{{ route('articles.index', 'lore') }}" class="koval-link-inverse">/lore</a></li>
                    <li><a href="{{ route('articles.index', 'guides') }}" class="koval-link-inverse">/guides</a></li>
                    <li><a href="{{ route('articles.index', 'cheats') }}" class="koval-link-inverse">/cheats</a></li>
                </ul>
            </div>

            <div class="md:col-span-3">
                <h2 class="koval-label">02 / Komunitas</h2>
                <ul class="mt-3 space-y-2 koval-mono text-xs">
                    <li><a href="{{ route('forum.index') }}" class="koval-link-inverse">/forum</a></li>
                    <li><a href="{{ route('mods.index') }}" class="koval-link-inverse">/mods</a></li>
                    <li><a href="{{ route('gallery.index') }}" class="koval-link-inverse">/galeri</a></li>
                    <li><a href="{{ route('map.index') }}" class="koval-link-inverse">/peta</a></li>
                </ul>
            </div>

            <div class="md:col-span-3">
                <h2 class="koval-label">03 / Legal</h2>
                <ul class="mt-3 space-y-2 koval-mono text-xs">
                    <li><a href="{{ route('pages.tentang') }}" class="koval-link-inverse">/tentang</a></li>
                    <li><a href="{{ route('pages.disclaimer') }}" class="koval-link-inverse">/disclaimer</a></li>
                    <li><a href="{{ route('pages.privasi') }}" class="koval-link-inverse">/kebijakan-privasi</a></li>
                    <li><a href="{{ route('pages.ketentuan') }}" class="koval-link-inverse">/ketentuan-layanan</a></li>
                    <li><a href="{{ route('pages.iklan') }}" class="koval-link-inverse">/iklan</a></li>
                    <li><a href="{{ route('pages.kontak') }}" class="koval-link-inverse">/kontak</a></li>
                </ul>
            </div>
        </div>

        {{-- Mandatory Unofficial Fan Site Disclaimer --}}
        <div class="mt-10 border border-dashed border-[var(--border)] p-4 text-xs leading-relaxed text-[var(--body)]">
            <strong class="koval-mono uppercase text-white">Disclaimer:</strong>
            PusatGTA6.id adalah portal komunitas penggemar independen (<em>unofficial fan site</em>) berbahasa Indonesia dan tidak berafiliasi, disponsori, atau disahkan oleh Rockstar Games maupun Take-Two Interactive Software, Inc. Seluruh merek dagang, logo, dan aset <em>Grand Theft Auto VI</em> adalah milik pemilik hak cipta masing-masing.
        </div>

        <div class="mt-6 flex flex-col items-start justify-between gap-2 border-t border-[var(--hairline)] pt-6 koval-mono text-xs text-[var(--quiet)] sm:flex-row sm:items-center">
            <p>&copy; {{ now()->year }} PusatGTA6.id</p>
            <p>Zero Direct Mod Hosting &middot; Pure Monochrome Edition</p>
        </div>
    </div>
</footer>
