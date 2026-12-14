<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-gray-800 dark:text-gray-200 leading-tight">Security Centre</h2>
    </x-slot>

    @php
        $statCards = [
            ['label' => 'Failed logins (24h)', 'value' => $stats['failed_24h'], 'alert' => $stats['failed_24h'] > 0],
            ['label' => 'Successful logins (24h)', 'value' => $stats['logins_24h'], 'alert' => false],
            ['label' => 'MFA enabled accounts', 'value' => $stats['mfa_enabled'], 'alert' => false],
            ['label' => 'Accounts with sessions', 'value' => $stats['active_sessions'], 'alert' => false],
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="rounded-md bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
            @endif

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                @foreach ($statCards as $card)
                    <div class="rounded-lg border border-gray-200 bg-white p-4">
                        <p class="text-2xl font-bold tabular-nums {{ $card['alert'] ? 'text-ecpg-orange' : 'text-ecpg-navy' }}">{{ $card['value'] }}</p>
                        <p class="mt-0.5 text-xs font-medium text-gray-600">{{ $card['label'] }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Active sessions --}}
            <div class="rounded-lg border border-gray-200 bg-white">
                <div class="border-b border-gray-100 px-5 py-3.5">
                    <h3 class="text-sm font-semibold text-ecpg-navy">Active sessions</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100 text-sm">
                        <thead>
                            <tr class="bg-gray-50 text-left text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                                <th class="px-5 py-2.5">Account</th>
                                <th class="px-5 py-2.5">Sessions</th>
                                <th class="px-5 py-2.5">MFA</th>
                                <th class="px-5 py-2.5">Last activity</th>
                                <th class="px-5 py-2.5 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach ($users as $user)
                                @php $s = $sessions->get($user->id); @endphp
                                <tr>
                                    <td class="px-5 py-3">
                                        <span class="block text-xs font-medium text-ecpg-navy">{{ $user->name }}</span>
                                        <span class="block text-[11px] text-gray-400">{{ $user->email }} · {{ $user->roleLabel() }}</span>
                                    </td>
                                    <td class="px-5 py-3 text-xs">{{ $s?->sessions ?? 0 }}</td>
                                    <td class="px-5 py-3 text-xs">{{ $user->two_factor_secret ? 'Enabled' : 'Off' }}</td>
                                    <td class="px-5 py-3 text-xs text-gray-500">
                                        {{ $s ? \Illuminate\Support\Carbon::createFromTimestamp($s->last_seen)->diffForHumans() : '—' }}
                                    </td>
                                    <td class="px-5 py-3 text-right">
                                        @if ($s && $user->id !== auth()->id())
                                            <form method="POST" action="{{ route('dashboard.security.revoke-sessions', $user) }}">
                                                @csrf
                                                <button class="rounded-md border border-red-200 px-2.5 py-1 text-[11px] font-medium text-red-600 hover:bg-red-50">Revoke sessions</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Event feed --}}
            <div class="rounded-lg border border-gray-200 bg-white">
                <div class="flex items-center justify-between border-b border-gray-100 px-5 py-3.5">
                    <h3 class="text-sm font-semibold text-ecpg-navy">Security event log</h3>
                    <form method="GET" class="flex items-center gap-2">
                        <select name="type" class="rounded-md border-gray-300 py-1.5 text-xs focus:border-ecpg-orange focus:ring-ecpg-orange">
                            <option value="">All events</option>
                            @foreach ($types as $key => $label)
                                <option value="{{ $key }}" @selected(request('type') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button class="rounded-md bg-ecpg-navy px-3 py-1.5 text-[11px] font-semibold text-white">Filter</button>
                    </form>
                </div>
                <ul class="divide-y divide-gray-50">
                    @forelse ($events as $event)
                        <li class="flex items-start gap-3 px-5 py-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $event->result === 'failed' ? 'bg-red-50 text-red-500' : 'bg-green-50 text-green-600' }}">
                                <x-site.icon name="{{ $event->result === 'failed' ? 'x' : 'check' }}" class="h-3 w-3" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-medium text-ecpg-navy">{{ $event->typeLabel() }}</p>
                                <p class="text-[11px] text-gray-500">
                                    {{ $event->email ?? 'unknown' }}@if ($event->ip) · {{ $event->ip }}@endif
                                    @if ($event->user_agent) · <span class="text-gray-400">{{ \Illuminate\Support\Str::limit($event->user_agent, 60) }}</span>@endif
                                </p>
                            </div>
                            <span class="shrink-0 text-[10px] text-gray-400">{{ $event->created_at->diffForHumans() }}</span>
                        </li>
                    @empty
                        <li class="px-5 py-10 text-center text-xs text-gray-400">No security events recorded.</li>
                    @endforelse
                </ul>
            </div>

            {{ $events->links() }}
        </div>
    </div>
</x-app-layout>
