<?php

namespace App\Providers;

use App\Models\FanArt;
use App\Models\Mod;
use App\Models\Thread;
use App\Models\ThreadReply;
use App\Models\User;
use App\Services\LiteSpeedPurgeService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(LiteSpeedPurgeService::class);
    }

    public function boot(): void
    {
        $customPublicPath = config('app.public_path');

        if (is_string($customPublicPath) && trim($customPublicPath) !== '') {
            $this->app->usePublicPath(rtrim($customPublicPath, '/'));
        }

        Carbon::setLocale(config('app.locale', 'id'));

        Model::preventLazyLoading(! $this->app->isProduction());
        Model::preventSilentlyDiscardingAttributes(! $this->app->isProduction());

        Relation::enforceMorphMap([
            'user' => User::class,
            'thread' => Thread::class,
            'thread_reply' => ThreadReply::class,
            'mod' => Mod::class,
            'fan_art' => FanArt::class,
        ]);

        $this->configureRateLimiters();
    }

    private function configureRateLimiters(): void
    {
        RateLimiter::for('auth', function (Request $request): Limit {
            $email = strtolower((string) $request->input('email', 'guest'));

            return Limit::perMinute(10)->by($request->ip().'|'.$email);
        });

        RateLimiter::for('create-thread', function (Request $request): array {
            $user = $request->user();
            $key = (string) ($user?->id ?? $request->ip());
            $limits = [
                Limit::perMinutes(10, 3)->by('thread-burst:'.$key),
            ];

            if ($user !== null && $user->created_at !== null && $user->created_at->gt(now()->subDays(7))) {
                $limits[] = Limit::perDay(10)->by('thread-new-daily:'.$key);
            }

            return $limits;
        });

        RateLimiter::for('create-reply', function (Request $request): Limit {
            return Limit::perMinutes(5, 10)->by((string) ($request->user()?->id ?? $request->ip()));
        });

        RateLimiter::for('submit-ugc', function (Request $request): Limit {
            return Limit::perHour(3)->by((string) ($request->user()?->id ?? $request->ip()));
        });

        RateLimiter::for('toggle-like', function (Request $request): Limit {
            return Limit::perMinute(30)->by((string) ($request->user()?->id ?? $request->ip()));
        });

        RateLimiter::for('report-content', function (Request $request): Limit {
            return Limit::perMinutes(10, 5)->by((string) ($request->user()?->id ?? $request->ip()));
        });

        RateLimiter::for('search', function (Request $request): Limit {
            return Limit::perMinute(30)->by((string) $request->ip());
        });

        RateLimiter::for('download-mod', function (Request $request): Limit {
            return Limit::perMinute(20)->by((string) $request->ip());
        });
    }
}
