<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Legal Audit Trail') }}
            </h2>
            <a href="{{ route('dashboard.legal.index') }}" class="inline-flex items-center rounded-md bg-ecpg-navy px-4 py-2 text-sm font-semibold text-white hover:bg-ecpg-navy-light">
                Back to policies
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wider text-gray-500">
                            <th class="px-6 py-3">When</th>
                            <th class="px-6 py-3">User</th>
                            <th class="px-6 py-3">Action</th>
                            <th class="px-6 py-3">Subject</th>
                            <th class="px-6 py-3">Details</th>
                            <th class="px-6 py-3">IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm">
                        @forelse ($logs as $log)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-600 dark:text-gray-300">{{ $log->created_at->format('d M Y H:i') }}</td>
                                <td class="px-6 py-4 text-gray-900 dark:text-gray-100">{{ $log->user?->name ?? 'System' }}</td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full bg-ecpg-navy/10 px-2.5 py-1 text-xs font-medium text-ecpg-navy">{{ $log->action }}</span>
                                </td>
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                    {{ class_basename($log->subject_type ?? '—') }} {{ $log->subject_id ? '#'.$log->subject_id : '' }}
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-500 dark:text-gray-400">
                                    @if ($log->meta)
                                        {{ json_encode($log->meta) }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-400">{{ $log->ip ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-10 text-center text-gray-500">No audit entries yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $logs->links() }}</div>
        </div>
    </div>
</x-app-layout>
