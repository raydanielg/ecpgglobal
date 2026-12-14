<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-lg text-gray-800 dark:text-gray-200 leading-tight">Users &amp; Roles</h2>
            <a href="{{ route('dashboard.users.create') }}" class="rounded-md bg-ecpg-orange px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-ecpg-orange-dark">
                New Administrator
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            @if (session('status'))
                <div class="rounded-md bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="rounded-md bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
            @endif

            <form method="GET" class="flex flex-wrap items-center gap-2">
                <input name="q" value="{{ request('q') }}" placeholder="Search name or email"
                    class="w-56 rounded-md border-gray-300 text-sm focus:border-ecpg-orange focus:ring-ecpg-orange">
                <select name="role" class="rounded-md border-gray-300 text-sm focus:border-ecpg-orange focus:ring-ecpg-orange">
                    <option value="">All roles</option>
                    @foreach ($roles as $key => $label)
                        <option value="{{ $key }}" @selected(request('role') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="rounded-md bg-ecpg-navy px-4 py-2 text-xs font-semibold text-white">Filter</button>
            </form>

            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">
                <table class="min-w-full divide-y divide-gray-100 text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-left text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                            <th class="px-4 py-3">Administrator</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3">MFA</th>
                            <th class="px-4 py-3">Last login</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse ($users as $user)
                            <tr class="{{ $user->isSuspended() ? 'bg-red-50/40' : '' }}">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-ecpg-navy text-[11px] font-bold text-white">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </span>
                                        <span>
                                            <span class="block font-medium text-ecpg-navy">{{ $user->name }}</span>
                                            <span class="block text-[11px] text-gray-400">{{ $user->email }}</span>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $user->isSuperAdmin() ? 'bg-ecpg-orange/10 text-ecpg-orange' : ($user->isAdmin() ? 'bg-ecpg-navy/5 text-ecpg-navy' : 'bg-gray-100 text-gray-500') }}">
                                        {{ $user->roleLabel() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    @if ($user->two_factor_secret)
                                        <span class="text-green-600 font-medium">Enabled</span>
                                    @else
                                        <span class="text-gray-400">Off</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-500">{{ $user->last_login_at?->diffForHumans() ?? 'Never' }}</td>
                                <td class="px-4 py-3 text-xs">
                                    @if ($user->isSuspended())
                                        <span class="font-medium text-red-600">Suspended</span>
                                    @else
                                        <span class="text-green-600 font-medium">Active</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('dashboard.users.edit', $user) }}" class="rounded-md border border-gray-200 px-2.5 py-1 text-[11px] font-medium text-gray-600 hover:border-ecpg-orange hover:text-ecpg-orange">Edit</a>
                                        @if ($user->id !== auth()->id())
                                            @if ($user->isSuspended())
                                                <form method="POST" action="{{ route('dashboard.users.reactivate', $user) }}">@csrf
                                                    <button class="rounded-md border border-green-200 px-2.5 py-1 text-[11px] font-medium text-green-700 hover:bg-green-50">Reactivate</button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('dashboard.users.suspend', $user) }}">@csrf
                                                    <button class="rounded-md border border-amber-200 px-2.5 py-1 text-[11px] font-medium text-amber-700 hover:bg-amber-50">Suspend</button>
                                                </form>
                                            @endif
                                            <form method="POST" action="{{ route('dashboard.users.destroy', $user) }}" onsubmit="return confirm('Remove {{ addslashes($user->email) }}? Sessions will be revoked.')">
                                                @csrf @method('DELETE')
                                                <button class="rounded-md border border-red-200 px-2.5 py-1 text-[11px] font-medium text-red-600 hover:bg-red-50">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-10 text-center text-xs text-gray-400">No administrators found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
