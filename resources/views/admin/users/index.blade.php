<x-admin-layout title="Manajemen Pengguna & Peran">
    <form method="GET" action="{{ route('admin.users.index') }}" class="flex max-w-md gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama, username, atau email..." class="koval-input !min-h-10 flex-1">
        <button type="submit" class="cut-button cut-button--ghost !min-h-10 !px-4 !text-xs">Cari</button>
    </form>

    <div class="koval-sheet mt-6 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-[var(--border)] bg-[var(--light)] font-mono text-xs text-[var(--quiet)] uppercase">
                <tr>
                    <th class="px-4 py-3">Pengguna</th>
                    <th class="px-4 py-3">Peran &amp; Reputasi</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[var(--hairline)]">
                @foreach ($users as $member)
                    <tr class="hover:bg-[var(--light)]/60">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-[var(--ink)]">{{ $member->name }} <span class="font-mono text-xs text-[var(--quiet)]">({{ '@' . $member->username }})</span></p>
                            <p class="font-mono text-xs text-[var(--quiet)]">{{ $member->email }}</p>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-[var(--ink)]">
                            <strong>{{ $member->role->label() }}</strong> &bull; {{ number_format($member->reputation_points) }} pts
                        </td>
                        <td class="px-4 py-3">
                            <span class="koval-tag {{ $member->is_banned ? 'koval-tag--dashed' : 'koval-tag--solid' }}">
                                {{ $member->is_banned ? 'DIBLOKIR' : 'AKTIF' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            @if (! $member->isAdmin() && $member->id !== auth()->id())
                                <div class="inline-flex flex-wrap items-center justify-end gap-2 font-mono text-xs">
                                    @if (auth()->user()->isAdmin())
                                        <form method="POST" action="{{ route('admin.users.role', $member) }}" class="inline-flex gap-1">
                                            @csrf
                                            <select name="role" class="border border-[var(--border)] bg-[var(--ground)] px-2 py-1 text-xs text-[var(--ink)]">
                                                <option value="user" @selected($member->role === \App\Enums\UserRole::User)>Anggota</option>
                                                <option value="moderator" @selected($member->role === \App\Enums\UserRole::Moderator)>Moderator</option>
                                            </select>
                                            <button type="submit" class="border border-[var(--ink)] bg-[var(--ground)] px-2 py-1 text-xs font-semibold text-[var(--ink)] hover:bg-[var(--light)]">Set</button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('admin.users.toggle-ban', $member) }}">
                                        @csrf
                                        <button type="submit" class="border px-2.5 py-1 text-xs font-semibold {{ $member->is_banned ? 'border-[var(--ink)] bg-[var(--ground)] text-[var(--ink)]' : 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' }}">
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
