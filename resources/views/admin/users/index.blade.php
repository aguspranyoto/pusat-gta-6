<x-admin-layout title="Manajemen Pengguna & Peran">
    <form method="GET" action="{{ route('admin.users.index') }}" class="flex max-w-md gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama, username, atau email..." class="min-h-10 flex-1 rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-surface)] px-3 text-sm text-white">
        <button type="submit" class="min-h-10 rounded-lg bg-[var(--color-surface-elevated)] px-4 text-xs font-semibold text-white">Cari</button>
    </form>

    <div class="mt-6 overflow-x-auto rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)]">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[var(--color-border-subtle)] bg-[var(--color-surface-elevated)] text-xs text-[var(--color-ink-muted)] uppercase">
                <tr>
                    <th class="px-4 py-3">Pengguna</th>
                    <th class="px-4 py-3">Peran &amp; Reputasi</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--color-border-subtle)]/60">
                @foreach ($users as $member)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-white">{{ $member->name }} <span class="text-xs text-[var(--color-ink-muted)]">({{ '@' . $member->username }})</span></p>
                            <p class="text-xs text-[var(--color-ink-muted)]">{{ $member->email }}</p>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <span class="font-semibold text-[var(--color-cyan)]">{{ $member->role->label() }}</span> &bull; {{ number_format($member->reputation_points) }} pts
                        </td>
                        <td class="px-4 py-3 text-xs">
                            <span class="rounded px-2 py-0.5 font-semibold {{ $member->is_banned ? 'bg-rose-950 text-rose-300' : 'bg-emerald-950 text-emerald-300' }}">
                                {{ $member->is_banned ? 'Diblokir' : 'Aktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            @if (! $member->isAdmin() && $member->id !== auth()->id())
                                <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                    @if (auth()->user()->isAdmin())
                                        <form method="POST" action="{{ route('admin.users.role', $member) }}" class="inline-flex gap-1">
                                            @csrf
                                            <select name="role" class="rounded border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-2 py-1 text-xs text-white">
                                                <option value="user" @selected($member->role === \App\Enums\UserRole::User)>Anggota</option>
                                                <option value="moderator" @selected($member->role === \App\Enums\UserRole::Moderator)>Moderator</option>
                                            </select>
                                            <button type="submit" class="rounded bg-[var(--color-surface-elevated)] px-2 py-1 text-xs text-[var(--color-cyan)]">Set</button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('admin.users.toggle-ban', $member) }}">
                                        @csrf
                                        <button type="submit" class="rounded px-2.5 py-1 text-xs font-semibold {{ $member->is_banned ? 'bg-emerald-950 text-emerald-300' : 'bg-rose-950 text-rose-300' }}">
                                            {{ $member->is_banned ? 'Buka Blokir' : 'Blokir' }}
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $users->links() }}</div>
</x-admin-layout>
