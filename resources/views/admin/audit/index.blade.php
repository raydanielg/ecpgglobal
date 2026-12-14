<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-gray-800 dark:text-gray-200 leading-tight">Audit Logs</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            <form method="GET" class="flex flex-wrap items-center gap-2">
                <input name="action" value="{{ request('action') }}" placeholder="Filter by action (e.g. policy, user, backup)"
                    class="w-64 rounded-md border-gray-300 text-sm focus:border-ecpg-orange focus:ring-ecpg-orange">
                <select name="user_id" class="rounded-md border-gray-300 text-sm focus:border-ecpg-orange focus:ring-ecpg-orange">
                    <option value="">All users</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}" @selected((string) request('user_id') === (string) $u->id)>{{ $u->name }}</option>
                    @endforeach
                </select>
                <button class="rounded-md bg-ecpg-navy px-4 py-2 text-xs font-semibold text-white">Filter</button>
            </form>

            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">
                <table class="min-w-full divide-y divide-gray-100 text-sm">
                    <thead>
                        <tr class="bg-gray-50 text-left text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                            <th class="px-4 py-3">Actor</th>
                            <th class="px-4 py-3">Action</th>
                            <th class="px-4 py-3">Resource</th>
                            <th class="px-4 py-3">IP</th>
                            <th class="px-4 py-3">When</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse ($logs as $log)
                            <tr>
                                <td class="px-4 py-2.5 text-xs font-medium text-ecpg-navy">{{ $log->user?->name ?? 'System' }}</td>
                                <td class="px-4 py-2.5">
                                    <span class="rounded-full bg-gray-100 px-2.5 py-0.5 font-mono text-[10px] font-semibold text-gray-600">{{ $log->action }}</span>
                                </td>
                                <td class="px-4 py-2.5 text-xs text-gray-500">
                                    {{ $log->subject_type ? class_basename($log->subject_type).' #'.$log->subject_id : '—' }}
                                </td>
                                <td class="px-4 py-2.5 text-xs text-gray-400">{{ $log->ip ?? '—' }}</td>
                                <td class="px-4 py-2.5 text-xs text-gray-500" title="{{ $log->created_at }}">{{ $log->created_at->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-10 text-center text-xs text-gray-400">No audit records found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $logs->links() }}
        </div>
    </div>
</x-app-layout>
