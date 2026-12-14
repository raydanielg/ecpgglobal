<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Revision History — '.$policy->title) }}
            </h2>
            <a href="{{ route('dashboard.legal.edit', $policy) }}" class="inline-flex items-center rounded-md bg-ecpg-navy px-4 py-2 text-sm font-semibold text-white hover:bg-ecpg-navy-light">
                Back to editor
            </a>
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
                            <th class="px-6 py-3">Saved</th>
                            <th class="px-6 py-3">Title at save</th>
                            <th class="px-6 py-3">Saved by</th>
                            <th class="px-6 py-3">Content</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm">
                        @forelse ($revisions as $revision)
                            <tr>
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                    {{ $revision->created_at->format('d M Y H:i') }}
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-gray-100">{{ $revision->title }}</td>
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $revision->author?->name ?? 'System' }}</td>
                                <td class="px-6 py-4 text-gray-500 dark:text-gray-400">
                                    {{ \Illuminate\Support\Str::of($revision->content)->substrCount("\n## ") + (\Illuminate\Support\Str::startsWith(trim($revision->content), '##') ? 1 : 0) }} sections
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    @can('publish-legal')
                                        <form method="POST" action="{{ route('dashboard.legal.revisions.restore', [$policy, $revision]) }}" class="inline"
                                            onsubmit="return confirm('Restore this revision? The current version is kept as a new revision.')">
                                            @csrf
                                            <button type="submit" class="text-ecpg-orange hover:underline text-sm font-medium">Restore</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400">Restore requires admin role</span>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-10 text-center text-gray-500">No revisions recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $revisions->links() }}</div>
        </div>
    </div>
</x-app-layout>
