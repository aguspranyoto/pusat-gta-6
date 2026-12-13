<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        if ($request->filled('website_hp')) {
            throw ValidationException::withMessages([
                'email' => 'Permintaan tidak valid.',
            ]);
        }

        $request->authenticate();

        $user = $request->user();

        if ($user !== null && $user->isCurrentlyBanned()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Akun Anda sedang diblokir oleh moderator dan tidak dapat masuk.',
            ]);
        }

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

        return redirect()->intended(route('dashboard', absolute: false));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        Cookie::queue(Cookie::forget('pusatgta6_auth'));

        return redirect('/');
    }
}
