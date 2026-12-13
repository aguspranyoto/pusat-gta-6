<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\FanArtController;
use App\Http\Controllers\Forum\ForumController;
use App\Http\Controllers\Forum\ReportController;
use App\Http\Controllers\Forum\ThreadController;
use App\Http\Controllers\Forum\ThreadReplyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\ModController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

// 1. Beranda Utama
Route::get('/', [HomeController::class, 'index'])
    ->middleware('lscache:300,home')
    ->name('home');

// 2. Pencarian Global (noindex, rate-limited)
Route::get('/cari', [SearchController::class, 'index'])
    ->middleware('throttle:search')
    ->name('search.index');

// 3. Halaman Statis Legal & Monetisasi
Route::middleware('lscache:3600,pages')->group(function (): void {
    Route::get('/tentang', [PageController::class, 'show'])->defaults('page', 'tentang')->name('pages.tentang');
    Route::get('/disclaimer', [PageController::class, 'show'])->defaults('page', 'disclaimer')->name('pages.disclaimer');
    Route::get('/kebijakan-privasi', [PageController::class, 'show'])->defaults('page', 'kebijakan-privasi')->name('pages.privasi');
    Route::get('/ketentuan-layanan', [PageController::class, 'show'])->defaults('page', 'ketentuan-layanan')->name('pages.ketentuan');
    Route::get('/kontak', [PageController::class, 'show'])->defaults('page', 'kontak')->name('pages.kontak');
    Route::get('/iklan', [PageController::class, 'show'])->defaults('page', 'iklan')->name('pages.iklan');
});

Route::get('/sponsor/{sponsoredSlot}/klik', [PageController::class, 'sponsoredClick'])
    ->whereNumber('sponsoredSlot')
    ->middleware('throttle:download-mod')
    ->name('sponsored.click');

// 4. Autentikasi (Breeze + Google Socialite)
require __DIR__.'/auth.php';

// 5. Dashboard & Pengaturan Profil Member (no-cache)
Route::middleware(['auth', 'not-banned'])->group(function (): void {
    Route::get('/dashboard', [ProfileController::class, 'dashboard'])->name('dashboard');
    Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil/edit', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// 6. Profil Publik Member
Route::get('/u/{username}', [ProfileController::class, 'show'])
    ->where('username', '[a-z0-9_-]{3,40}')
    ->middleware('lscache:120,profiles')
    ->name('profile.show');

// 7. Peta Interaktif Leonida
Route::get('/peta', [MapController::class, 'index'])
    ->middleware('lscache:600,map')
    ->name('map.index');
Route::get('/peta/markers.json', [MapController::class, 'markers'])
    ->middleware('lscache:600,map')
    ->name('map.markers');

// 8-9. Artikel Editorial: Berita, Lore, Panduan, Cheat (strict section allowlist)
Route::get('/{section}', [ArticleController::class, 'index'])
    ->whereIn('section', ['berita', 'lore', 'guides', 'cheats'])
    ->middleware('lscache:300,articles')
    ->name('articles.index');

Route::get('/{section}/{slug}', [ArticleController::class, 'show'])
    ->whereIn('section', ['berita', 'lore', 'guides', 'cheats'])
    ->where('slug', '[a-z0-9-]+')
    ->middleware('lscache:600,articles')
    ->name('articles.show');

// 10-17. Forum Diskusi Komunitas (rute aksi WAJIB di atas /forum/{category})
Route::get('/forum', [ForumController::class, 'index'])
    ->middleware('lscache:120,forum')
    ->name('forum.index');

Route::middleware(['auth', 'not-banned'])->group(function (): void {
    Route::get('/forum/buat', [ThreadController::class, 'create'])->name('forum.threads.create');
    Route::post('/forum/buat', [ThreadController::class, 'store'])
        ->middleware('throttle:create-thread')
        ->name('forum.threads.store');

    Route::get('/forum/thread/{thread}/edit', [ThreadController::class, 'edit'])
        ->whereNumber('thread')
        ->name('forum.threads.edit');
    Route::patch('/forum/thread/{thread}', [ThreadController::class, 'update'])
        ->whereNumber('thread')
        ->name('forum.threads.update');
    Route::delete('/forum/thread/{thread}', [ThreadController::class, 'destroy'])
        ->whereNumber('thread')
        ->name('forum.threads.destroy');

    Route::post('/forum/thread/{thread}/balas', [ThreadReplyController::class, 'store'])
        ->whereNumber('thread')
        ->middleware('throttle:create-reply')
        ->name('forum.replies.store');

    Route::post('/forum/balasan/{reply}/best-answer', [ThreadReplyController::class, 'markBestAnswer'])
        ->whereNumber('reply')
        ->name('forum.replies.best-answer');
    Route::delete('/forum/balasan/{reply}', [ThreadReplyController::class, 'destroy'])
        ->whereNumber('reply')
        ->name('forum.replies.destroy');
});

Route::get('/forum/{category:slug}', [ForumController::class, 'category'])
    ->where('category', '[a-z0-9-]+')
    ->middleware('lscache:120,forum')
    ->name('forum.category');

Route::get('/forum/{category:slug}/{thread}-{slug?}', [ThreadController::class, 'show'])
    ->where(['category' => '[a-z0-9-]+', 'thread' => '[0-9]+', 'slug' => '[a-z0-9-]+'])
    ->middleware('lscache:120,forum')
    ->name('forum.threads.show');

// 18-21. Direktori & Kurasi Mod (rute /mods/ajukan WAJIB di atas /mods/{mod:slug})
Route::get('/mods', [ModController::class, 'index'])
    ->middleware('lscache:300,mods')
    ->name('mods.index');

Route::middleware(['auth', 'not-banned'])->group(function (): void {
    Route::get('/mods/ajukan', [ModController::class, 'create'])->name('mods.create');
    Route::post('/mods/ajukan', [ModController::class, 'store'])
        ->middleware('throttle:submit-ugc')
        ->name('mods.store');
});

Route::get('/mods/{mod:slug}/unduh', [ModController::class, 'download'])
    ->where('mod', '[a-z0-9-]+')
    ->middleware('throttle:download-mod')
    ->name('mods.download');

Route::get('/mods/{mod:slug}', [ModController::class, 'show'])
    ->where('mod', '[a-z0-9-]+')
    ->middleware('lscache:600,mods')
    ->name('mods.show');

// 22-24. Galeri Fan Art (rute /galeri/unggah WAJIB di atas /galeri/{fanArt:slug})
Route::get('/galeri', [FanArtController::class, 'index'])
    ->middleware('lscache:300,gallery')
    ->name('gallery.index');

Route::middleware(['auth', 'not-banned'])->group(function (): void {
    Route::get('/galeri/unggah', [FanArtController::class, 'create'])->name('gallery.create');
    Route::post('/galeri/unggah', [FanArtController::class, 'store'])
        ->middleware('throttle:submit-ugc')
        ->name('gallery.store');
});

Route::get('/galeri/{fanArt:slug}', [FanArtController::class, 'show'])
    ->where('fanArt', '[a-z0-9-]+')
    ->middleware('lscache:300,gallery')
    ->name('gallery.show');

// 25. Interaksi Komunitas (Like & Lapor)
Route::middleware(['auth', 'not-banned'])->group(function (): void {
    Route::post('/interaksi/like', [LikeController::class, 'toggle'])
        ->middleware('throttle:toggle-like')
        ->name('interactions.like');

    Route::post('/interaksi/lapor', [ReportController::class, 'store'])
        ->middleware('throttle:report-content')
        ->name('interactions.report');
});

// 26. Panel Admin & Moderasi
require __DIR__.'/admin.php';

// 27. Fallback 404 (paling bawah)
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
