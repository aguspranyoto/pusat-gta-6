<?php

use App\Http\Controllers\Admin\ArticleAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FanArtModerationController;
use App\Http\Controllers\Admin\ForumModerationController;
use App\Http\Controllers\Admin\MapMarkerAdminController;
use App\Http\Controllers\Admin\ModModerationController;
use App\Http\Controllers\Admin\SponsoredSlotController;
use App\Http\Controllers\Admin\UserAdminController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'not-banned', 'role:admin,moderator'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Artikel & Lore CMS
        Route::resource('articles', ArticleAdminController::class)->except(['show']);

        // Moderasi Mod
        Route::get('mods', [ModModerationController::class, 'index'])->name('mods.index');
        Route::post('mods/{mod:id}/approve', [ModModerationController::class, 'approve'])->name('mods.approve');
        Route::post('mods/{mod:id}/reject', [ModModerationController::class, 'reject'])->name('mods.reject');

        // Moderasi Fan Art
        Route::get('fan-arts', [FanArtModerationController::class, 'index'])->name('fan-arts.index');
        Route::post('fan-arts/{fanArt:id}/approve', [FanArtModerationController::class, 'approve'])->name('fan-arts.approve');
        Route::post('fan-arts/{fanArt:id}/reject', [FanArtModerationController::class, 'reject'])->name('fan-arts.reject');

        // Moderasi Forum & Laporan Konten
        Route::get('forum', [ForumModerationController::class, 'index'])->name('forum.index');
        Route::post('forum/threads/{thread}/pin', [ForumModerationController::class, 'togglePin'])->name('forum.threads.pin');
        Route::post('forum/threads/{thread}/lock', [ForumModerationController::class, 'toggleLock'])->name('forum.threads.lock');
        Route::delete('forum/threads/{thread}', [ForumModerationController::class, 'destroyThread'])->name('forum.threads.destroy');
        Route::post('forum/reports/{report}/resolve', [ForumModerationController::class, 'resolveReport'])->name('forum.reports.resolve');

        // Manajemen Peta Leonida
        Route::resource('map-markers', MapMarkerAdminController::class)->except(['show']);

        // Manajemen Pengguna (ban/unban oleh moderator/admin)
        Route::get('users', [UserAdminController::class, 'index'])->name('users.index');
        Route::post('users/{user}/toggle-ban', [UserAdminController::class, 'toggleBan'])->name('users.toggle-ban');

        // Khusus Admin Utama
        Route::middleware('role:admin')->group(function (): void {
            Route::post('sitemap-generate', [DashboardController::class, 'generateSitemap'])->name('sitemap.generate');
            Route::post('cache-clear', [DashboardController::class, 'clearCache'])->name('cache.clear');
            Route::post('forum/threads/{thread}/sponsor', [ForumModerationController::class, 'toggleSponsored'])->name('forum.threads.sponsor');
            Route::post('users/{user}/role', [UserAdminController::class, 'updateRole'])->name('users.role');
            Route::resource('sponsored-slots', SponsoredSlotController::class)->except(['show']);
        });
    });
