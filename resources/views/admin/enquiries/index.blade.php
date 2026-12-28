<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Enquiries') }}
            </h2>
            <a href="{{ route('dashboard.enquiries.export', request()->query()) }}" class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700 dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white">
                Export CSV
            </a>
        </div>
    </x-slot>

    @php
        $statusStyles = [
            'new' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300',
            'contacted' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
            'in_progress' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/40 dark:text-indigo-300',
            'closed' => 'bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300',
        ];
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-md bg-green-50 dark:bg-green-900/30 px-4 py-3 text-sm text-green-700 dark:text-green-300">{{ session('status') }}</div>
            @endif

            <div class="mb-4 flex flex-wrap gap-2">
                <a href="{{ route('dashboard.enquiries.index', request()->except(['type', 'page'])) }}" class="rounded-full px-4 py-1.5 text-xs font-semibold {{ ! request('type') ? 'bg-ecpg-navy text-white' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }}">
                    All queues ({{ $typeCounts->sum() }})
                </a>
                @foreach (['partnership' => 'Partnerships', 'service_request' => 'Service Requests', 'contact_message' => 'Messages', 'agent_registration' => 'Agent Registrations'] as $t => $label)
                    <a href="{{ route('dashboard.enquiries.index', array_merge(request()->except('page'), ['type' => $t])) }}" class="rounded-full px-4 py-1.5 text-xs font-semibold {{ request('type') === $t ? 'bg-ecpg-navy text-white' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }}">
                        {{ $label }} ({{ $typeCounts[$t] ?? 0 }})
                    </a>
                @endforeach
            </div>

            <div class="mb-6 flex flex-wrap gap-2">
                <a href="{{ route('dashboard.enquiries.index', request()->except(['status', 'page'])) }}" class="rounded-full px-4 py-1.5 text-xs font-semibold {{ ! request('status') ? 'bg-gray-800 text-white dark:bg-gray-200 dark:text-gray-800' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }}">
                    All statuses ({{ $counts->sum() }})
                </a>
                @foreach (['new', 'contacted', 'in_progress', 'closed'] as $s)
                    <a href="{{ route('dashboard.enquiries.index', array_merge(request()->except('page'), ['status' => $s])) }}" class="rounded-full px-4 py-1.5 text-xs font-semibold {{ request('status') === $s ? 'bg-gray-800 text-white dark:bg-gray-200 dark:text-gray-800' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }}">
                        {{ str_replace('_', ' ', ucfirst($s)) }} ({{ $counts[$s] ?? 0 }})
                    </a>
                @endforeach
            </div>

            <form method="GET" class="mb-6 flex flex-wrap items-center gap-3">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search name, company, email, country…" class="w-72 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 text-sm">
                <select name="interest" class="rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 text-sm">
                    <option value="">All interests</option>
                    @foreach ($interests as $i)
                        <option value="{{ $i }}" @selected(request('interest') === $i)>{{ $i }}</option>
                    @endforeach
                </select>
                @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
                <button class="rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700 dark:bg-gray-200 dark:text-gray-800">Filter</button>
                @if (request()->hasAny(['q', 'interest', 'status']))
                    <a href="{{ route('dashboard.enquiries.index') }}" class="text-sm text-gray-500 hover:underline">Clear</a>
                @endif
            </form>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wider text-gray-500">
                            <th class="px-6 py-3">Contact</th>
                            <th class="px-6 py-3">Organisation</th>
                            <th class="px-6 py-3">Queue</th>
                            <th class="px-6 py-3">Interest</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Received</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm">
                        @forelse ($enquiries as $e)
                            <tr class="{{ $e->status === 'new' ? 'bg-blue-50/40 dark:bg-blue-900/10' : '' }}">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900 dark:text-gray-100">{{ $e->full_name }}</div>
                                    <div class="text-xs text-gray-500">{{ $e->email }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-gray-700 dark:text-gray-300">{{ $e->company_name }}</div>
                                    <div class="text-xs text-gray-500">{{ $e->country }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full bg-ecpg-navy/5 px-2.5 py-0.5 text-xs font-semibold text-ecpg-navy">
                                        {{ ucwords(str_replace('_', ' ', $e->enquiry_type ?? 'partnership')) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $e->interest }}</td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $statusStyles[$e->status] ?? 'bg-gray-200 text-gray-700' }}">
                                        {{ str_replace('_', ' ', ucfirst($e->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-500">{{ $e->created_at->diffForHumans() }}</td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('dashboard.enquiries.show', $e) }}" class="text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:underline">Manage</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500">No enquiries match these filters.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $enquiries->links() }}</div>
        </div>
    </div>
</x-app-layout>
