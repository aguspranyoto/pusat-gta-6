<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Rules\NotReservedSlug;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'website_hp' => ['nullable', 'max:0'],
            'name' => ['required', 'string', 'max:120'],
            'username' => ['nullable', 'string', 'min:3', 'max:30', 'regex:/^[a-z0-9_-]+$/', 'unique:'.User::class, new NotReservedSlug],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'username.regex' => 'Username hanya boleh berisi huruf kecil, angka, garis bawah (_), dan tanda hubung (-).',
        ]);

        $username = ! empty($validated['username'])
            ? strtolower((string) $validated['username'])
            : User::generateUniqueUsername((string) $validated['name']);

        $user = new User([
            'name' => $validated['name'],
            'username' => $username,
            'email' => $validated['email'],
            'password' => Hash::make((string) $validated['password']),
        ]);
        $user->forceFill([
            'role' => UserRole::User,
            'reputation_points' => 0,
            'is_banned' => false,
        ])->save();

        event(new Registered($user));

        Auth::login($user);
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

        return redirect(route('dashboard', absolute: false));
    }
}
