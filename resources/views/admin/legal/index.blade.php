<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Legal & Policies') }}
            </h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard.legal.audit') }}" class="inline-flex items-center rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:border-gray-600">
                    Audit Log
                </a>
                <a href="{{ route('legal.index') }}" target="_blank" class="inline-flex items-center rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-50 dark:text-gray-300 dark:border-gray-600">
                    View Legal Center
                </a>
                <a href="{{ route('dashboard.legal.create') }}" class="inline-flex items-center rounded-md bg-ecpg-orange px-4 py-2 text-sm font-semibold text-white hover:bg-ecpg-orange-dark">
                    New Policy
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-md bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wider text-gray-500">
                            <th class="px-6 py-3">Policy</th>
                            <th class="px-6 py-3">Group</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Last reviewed</th>
                            <th class="px-6 py-3">Revisions</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm">
                        @forelse ($policies as $policy)
                            <tr>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-gray-900 dark:text-gray-100">{{ $policy->title }}</p>
                                    <p class="text-xs text-gray-400">/{{ $policy->slug }}</p>
                                </td>
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                    {{ \App\Models\Policy::GROUPS[$policy->group] ?? $policy->group }}
                                </td>
                                <td class="px-6 py-4">
                                    @if ($policy->status === 'published')
                                        <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-medium text-green-700">Published</span>
                                    @elseif ($policy->status === 'scheduled')
                                        <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-medium text-amber-700">
                                            Scheduled {{ $policy->scheduled_for?->format('d M Y') }}
                                        </span>
                                    @else
                                        <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">Draft</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                    {{ $policy->last_reviewed_at?->format('d M Y') ?? '—' }}
                                </td>
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                    <a href="{{ route('dashboard.legal.revisions', $policy) }}" class="hover:underline">
                                        {{ $policy->revisions()->count() }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('dashboard.legal.preview', $policy) }}" target="_blank" class="text-gray-500 hover:underline text-sm font-medium">Preview</a>
                                    <a href="{{ route('dashboard.legal.pdf', $policy) }}" class="ml-3 text-gray-500 hover:underline text-sm font-medium">PDF</a>
                                    <a href="{{ route('dashboard.legal.edit', $policy) }}" class="ml-3 text-ecpg-orange hover:underline text-sm font-medium">Edit</a>

                                    @can('publish-legal')
                                        @if ($policy->status === 'published')
                                            <form method="POST" action="{{ route('dashboard.legal.unpublish', $policy) }}" class="inline" onsubmit="return confirm('Unpublish this policy?')">
                                                @csrf
                                                <button type="submit" class="ml-3 text-amber-600 hover:underline text-sm font-medium">Unpublish</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('dashboard.legal.publish', $policy) }}" class="inline" onsubmit="return confirm('Publish this policy? It will become publicly visible.')">
                                                @csrf
                                                <button type="submit" class="ml-3 text-green-600 hover:underline text-sm font-medium">Publish</button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('dashboard.legal.destroy', $policy) }}" class="inline" onsubmit="return confirm('Delete this policy permanently?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ml-3 text-red-500 hover:underline text-sm font-medium">Delete</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-10 text-center text-gray-500">No policies — run the seeder or create one.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <p class="mt-4 text-xs text-gray-400">
                Drafts and scheduled policies are not publicly visible until published.
                Publishing requires administrator permission.
            </p>
        </div>
    </div>
</x-app-layout>
