<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-gray-800 dark:text-gray-200 leading-tight">Search results</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <form method="GET" action="{{ route('dashboard.search') }}" class="flex gap-2">
                <input name="q" value="{{ $q }}" placeholder="Search enquiries, insights, policies…"
                    class="flex-1 rounded-md border-gray-300 text-sm focus:border-ecpg-orange focus:ring-ecpg-orange" autofocus>
                <button class="rounded-md bg-ecpg-navy px-5 py-2 text-xs font-semibold text-white">Search</button>
            </form>

            @if ($q)
                @php $total = $results['enquiries']->count() + $results['posts']->count() + $results['policies']->count(); @endphp
                <p class="text-xs text-gray-400">{{ $total }} result(s) for “{{ $q }}”</p>

                @foreach ([
                    'Enquiries' => [$results['enquiries'], fn ($e) => [route('dashboard.enquiries.show', $e), $e->full_name.' — '.$e->company_name, $e->statusLabel()]],
                    'Insights' => [$results['posts'], fn ($p) => [route('dashboard.insights.edit', $p), $p->title, $p->published_at ? 'Published' : 'Draft']],
                    'Legal policies' => [$results['policies'], fn ($p) => [route('dashboard.legal.edit', $p), $p->title, ucfirst($p->status)]],
                ] as $section => [$items, $map])
                    @if ($items->isNotEmpty())
                        <div class="rounded-lg border border-gray-200 bg-white">
                            <p class="border-b border-gray-100 px-5 py-3 text-xs font-semibold uppercase tracking-wider text-gray-400">{{ $section }}</p>
                            <ul class="divide-y divide-gray-50">
                                @foreach ($items as $item)
                                    @php [$href, $label, $meta] = $map($item); @endphp
                                    <li>
                                        <a href="{{ $href }}" class="flex items-center justify-between px-5 py-3 hover:bg-gray-50">
                                            <span class="text-xs font-medium text-ecpg-navy">{{ $label }}</span>
                                            <span class="text-[10px] text-gray-400">{{ $meta }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endforeach

                @if ($total === 0)
                    <p class="py-10 text-center text-xs text-gray-400">Nothing matched.</p>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
