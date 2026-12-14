<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Newsletter Subscribers') }}
            </h2>
            <div class="flex gap-4">
                <a href="{{ route('dashboard.footer.edit') }}" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-600 px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                    Footer Settings
                </a>
                <a href="{{ route('dashboard.footer.nav.index') }}" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-600 px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                    Navigation
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-md bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
            @endif

            <p class="mb-6 text-sm text-gray-600 dark:text-gray-300">
                {{ $activeCount }} active {{ Str::plural('subscription', $activeCount) }}.
            </p>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wider text-gray-500">
                            <th class="px-6 py-3">Email</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Consented</th>
                            <th class="px-6 py-3">Subscribed</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm">
                        @forelse ($subscribers as $subscriber)
                            <tr>
                                <td class="px-6 py-4 font-medium text-gray-900 dark:text-gray-100">{{ $subscriber->email }}</td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $subscriber->isSubscribed() ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                        {{ $subscriber->isSubscribed() ? 'Subscribed' : 'Unsubscribed' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $subscriber->consented_at->format('d M Y H:i') }}</td>
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $subscriber->subscribed_at?->format('d M Y H:i') ?? '—' }}</td>
                                <td class="px-6 py-4 text-right">
                                    <form method="POST" action="{{ route('dashboard.footer.subscribers.destroy', $subscriber) }}" onsubmit="return confirm('Remove this subscriber?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:underline text-sm font-medium">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-10 text-center text-gray-500">No subscribers yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $subscribers->links() }}</div>
        </div>
    </div>
</x-app-layout>
