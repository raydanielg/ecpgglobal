<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-gray-800 leading-tight">Global Network CMS</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            @if (session('status'))
                <div class="rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
            @endif

            <div class="flex items-center justify-between gap-4">
                <p class="text-sm text-gray-500">
                    Gateways and collection hubs shown on <a href="{{ route('network') }}" target="_blank" class="font-medium text-ecpg-orange underline underline-offset-2">/network</a>.
                    Use verified statuses only — <strong>Live</strong> or <strong>Ready</strong> require management confirmation.
                </p>
                <a href="{{ route('dashboard.network.create') }}" class="inline-flex shrink-0 items-center gap-2 rounded-md bg-ecpg-orange px-4 py-2 text-sm font-semibold text-white hover:bg-ecpg-orange-dark">
                    <x-site.icon name="plus" class="h-4 w-4" />
                    Add location
                </a>
            </div>

            @foreach ($categories as $key => $label)
                @php $items = $locations->get($key, collect()); @endphp
                <section class="overflow-hidden rounded-lg border border-gray-200 bg-white">
                    <header class="border-b border-gray-100 bg-gray-50 px-4 py-3">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500">{{ $label }}</h3>
                    </header>
                    @if ($items->isEmpty())
                        <p class="px-4 py-6 text-sm text-gray-400">No locations in this category yet.</p>
                    @else
                        <table class="min-w-full divide-y divide-gray-100 text-sm">
                            <thead>
                                <tr class="text-left text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                                    <th class="px-4 py-3">Location</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">Operator</th>
                                    <th class="px-4 py-3">Visible</th>
                                    <th class="px-4 py-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach ($items as $loc)
                                    <tr>
                                        <td class="px-4 py-3">
                                            <p class="text-xs font-semibold text-ecpg-navy">{{ $loc->name }}</p>
                                            <p class="text-[11px] text-gray-400">{{ collect([$loc->city, $loc->country])->filter()->implode(', ') }}</p>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ in_array($loc->status, ['ready', 'live']) ? 'bg-green-50 text-green-700' : 'bg-amber-50 text-amber-700' }}">
                                                {{ $statuses[$loc->status] ?? ucfirst($loc->status) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-xs text-gray-500">{{ $operators[$loc->operator_relationship] ?? ucfirst($loc->operator_relationship) }}</td>
                                        <td class="px-4 py-3 text-xs {{ $loc->is_active ? 'text-green-600' : 'text-gray-400' }}">{{ $loc->is_active ? 'Yes' : 'Hidden' }}</td>
                                        <td class="px-4 py-3 text-right whitespace-nowrap">
                                            <a href="{{ route('dashboard.network.edit', $loc) }}" class="rounded-md border border-gray-200 px-2.5 py-1 text-[11px] font-medium text-gray-600 hover:border-ecpg-orange hover:text-ecpg-orange">Edit</a>
                                            <form method="POST" action="{{ route('dashboard.network.destroy', $loc) }}" class="inline" onsubmit="return confirm('Remove {{ $loc->name }}?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="rounded-md border border-gray-200 px-2.5 py-1 text-[11px] font-medium text-red-600 hover:border-red-300">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </section>
            @endforeach
        </div>
    </div>
</x-app-layout>
