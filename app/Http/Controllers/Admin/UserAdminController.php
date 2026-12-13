<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserAdminController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $users = User::query()
            ->when($search !== '', function ($q) use ($search): void {
                $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $search).'%';
                $q->where(function ($sub) use ($like): void {
                    $sub->where('name', 'like', $like)
                        ->orWhere('username', 'like', $like)
                        ->orWhere('email', 'like', $like);
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'search' => $search,
        ]);
    }

    public function toggleBan(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id || $user->isAdmin()) {
            return back()->with('error', 'Tidak dapat memblokir akun Admin atau akun sendiri.');
        }

        // Moderator hanya dapat memblokir user biasa
        if ($request->user()->isModerator() && $user->role !== UserRole::User) {
            abort(403, 'Moderator hanya dapat memblokir pengguna biasa.');
        }

        $newState = ! $user->is_banned;
        $user->forceFill([
            'is_banned' => $newState,
            'banned_until' => null,
        ])->save();

        return back()->with('success', $newState ? "Akun {$user->username} telah diblokir." : "Blokir akun {$user->username} dicabut.");
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Tidak dapat mengubah peran akun Anda sendiri.');
        }

        $validated = $request->validate([
            'role' => ['required', Rule::in(['user', 'moderator'])],
        ]);

        if ($user->isAdmin()) {
            return back()->with('error', 'Peran akun Admin utama tidak dapat diubah dari panel ini.');
        }

        $user->forceFill(['role' => UserRole::from($validated['role'])])->save();

        return back()->with('success', "Peran {$user->username} diperbarui menjadi {$user->role->label()}.");
    }
}
