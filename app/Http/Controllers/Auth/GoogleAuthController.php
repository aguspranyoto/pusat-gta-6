<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        $intended = $request->query('intended');

        if (is_string($intended) && $this->isSafeInternalUrl($intended)) {
            $request->session()->put('url.intended', $intended);
        } elseif ($referer = $request->headers->get('referer')) {
            if ($this->isSafeInternalUrl($referer) && ! str_contains($referer, '/login') && ! str_contains($referer, '/register')) {
                $request->session()->put('url.intended', $referer);
            }
        }

        return Socialite::driver('google')
            ->scopes(['openid', 'profile', 'email'])
            ->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable) {
            return redirect()->route('login')
                ->with('error', 'Otorisasi Google dibatalkan atau gagal. Silakan coba lagi.');
        }

        $googleId = (string) $googleUser->getId();
        $email = strtolower(trim((string) $googleUser->getEmail()));

        if ($googleId === '' || $email === '') {
            return redirect()->route('login')
                ->with('error', 'Akun Google tidak memberikan alamat email yang valid.');
        }

        $user = User::query()->where('google_id', $googleId)->first();

        if ($user === null) {
            $user = User::query()->where('email', $email)->first();

            if ($user !== null) {
                $user->forceFill([
                    'google_id' => $googleId,
                    'email_verified_at' => $user->email_verified_at ?? now(),
                    'avatar' => $user->avatar ?? $this->validatedAvatarUrl($googleUser->getAvatar()),
                ])->save();
            } else {
                $name = trim((string) ($googleUser->getName() ?: 'Warga Leonida'));
                $user = new User([
                    'name' => mb_substr($name, 0, 120),
                    'username' => User::generateUniqueUsername($name),
                    'email' => $email,
                    'password' => null,
                    'avatar' => $this->validatedAvatarUrl($googleUser->getAvatar()),
                ]);
                $user->forceFill([
                    'google_id' => $googleId,
                    'email_verified_at' => now(),
                    'role' => UserRole::User,
                    'reputation_points' => 0,
                    'is_banned' => false,
                ])->save();
            }
        }

        if ($user->isCurrentlyBanned()) {
            return redirect()->route('login')
                ->with('error', 'Akun Anda sedang diblokir oleh moderator dan tidak dapat masuk.');
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        Cookie::queue(cookie(
            name: 'pusatgta6_auth',
            value: '1',
            minutes: 60 * 24 * 30,
            path: '/',
            domain: null,
            secure: (bool) config('session.secure', false),
            httpOnly: true,
            raw: false,
            sameSite: 'lax',
        ));

        return redirect()->intended(route('home', absolute: false));
    }

    private function isSafeInternalUrl(string $url): bool
    {
        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return true;
        }

        $appHost = strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST));
        $targetHost = strtolower((string) parse_url($url, PHP_URL_HOST));

        return $targetHost !== '' && $targetHost === $appHost;
    }

    private function validatedAvatarUrl(?string $avatar): ?string
    {
        if ($avatar === null || trim($avatar) === '') {
            return null;
        }

        $parts = parse_url(trim($avatar));

        if (! is_array($parts) || ($parts['scheme'] ?? '') !== 'https') {
            return null;
        }

        $host = strtolower((string) ($parts['host'] ?? ''));

        if (str_ends_with($host, 'googleusercontent.com')) {
            return substr(trim($avatar), 0, 500);
        }

        return null;
    }
}
