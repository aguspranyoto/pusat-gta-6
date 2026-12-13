<?php

namespace App\Http\Controllers;

use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Models\User;
use App\Services\ImageOptimizationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();

        $myThreads = $user->threads()
            ->with('category:id,name,slug')
            ->latest()
            ->limit(10)
            ->get();

        $myMods = $user->mods()
            ->latest()
            ->limit(10)
            ->get();

        $myFanArts = $user->fanArts()
            ->latest()
            ->limit(10)
            ->get();

        return view('profile.dashboard', [
            'user' => $user,
            'myThreads' => $myThreads,
            'myMods' => $myMods,
            'myFanArts' => $myFanArts,
        ]);
    }

    public function show(string $username): View
    {
        $user = User::query()
            ->where('username', $username)
            ->firstOrFail();

        $threads = $user->threads()
            ->with('category:id,name,slug')
            ->latest()
            ->limit(10)
            ->get();

        $fanArts = $user->fanArts()
            ->approved()
            ->latest('approved_at')
            ->limit(8)
            ->get();

        $mods = $user->mods()
            ->approved()
            ->latest('approved_at')
            ->limit(6)
            ->get();

        $hasContribution = $threads->isNotEmpty() || $fanArts->isNotEmpty() || $mods->isNotEmpty();

        return view('profile.show', [
            'profileUser' => $user,
            'threads' => $threads,
            'fanArts' => $fanArts,
            'mods' => $mods,
            'robots' => $hasContribution ? 'index, follow' : 'noindex, follow',
        ]);
    }

    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(UpdateProfileRequest $request, ImageOptimizationService $images): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $socialLinks = array_filter([
            'x' => $validated['social_x'] ?? null,
            'instagram' => $validated['social_instagram'] ?? null,
            'youtube' => $validated['social_youtube'] ?? null,
            'discord' => $validated['social_discord'] ?? null,
        ], fn ($val): bool => $val !== null && trim((string) $val) !== '');

        if (! empty($validated['gamertag_platform']) && ! empty($validated['gamertag_id'])) {
            $socialLinks['gamertag'] = [
                'platform' => $validated['gamertag_platform'],
                'id' => trim((string) $validated['gamertag_id']),
            ];
        }

        $avatarPath = $user->avatar;
        if ($request->hasFile('avatar')) {
            $oldAvatar = $user->avatar;
            $stored = $images->storeAsWebp($request->file('avatar'), 'avatars', maxWidth: 400, maxBytes: 153600);
            $avatarPath = $stored['path'];
            $images->deleteIfExists($oldAvatar);
        }

        $user->update([
            'name' => trim($validated['name']),
            'username' => strtolower(trim($validated['username'])),
            'bio' => isset($validated['bio']) ? trim((string) $validated['bio']) : null,
            'avatar' => $avatarPath,
            'social_links_json' => $socialLinks !== [] ? $socialLinks : null,
        ]);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Profil komunitas Anda berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $request->user();

        $rules = [
            'password' => ['required', 'confirmed', Password::defaults()],
        ];

        // Jika akun sebelumnya murni Google OAuth (password === null), izinkan set password baru tanpa current_password
        if ($user->password !== null) {
            $rules['current_password'] = ['required', 'current_password'];
        }

        $validated = $request->validate($rules);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Kata sandi akun berhasil disimpan.');
    }
}
