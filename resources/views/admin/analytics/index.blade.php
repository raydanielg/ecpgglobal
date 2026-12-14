<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-lg text-gray-800 dark:text-gray-200 leading-tight">Analytics</h2>
            <div class="flex items-center gap-1">
                @foreach ([1 => 'Today', 7 => '7d', 30 => '30d', 90 => '90d'] as $d => $label)
                    <a href="{{ route('dashboard.analytics.index', ['days' => $d]) }}"
                        class="rounded-md px-3 py-1.5 text-xs font-semibold {{ $days === $d ? 'bg-ecpg-navy text-white' : 'text-gray-500 hover:bg-gray-100' }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>
    </x-slot>

    @php $max = max(1, (int) $trend->max()); @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Honest status banner --}}
            <div class="rounded-lg border border-dashed border-gray-300 bg-gray-50 p-4 text-xs text-gray-500">
                <strong class="text-ecpg-navy">Data source:</strong> No external analytics provider (Google Analytics / Search Console) is connected yet, so visitor counts, traffic sources and search metrics are not available. The charts below use <strong>real internal data</strong> — partnership enquiries recorded by this platform.
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                {{-- Enquiry trend --}}
                <div class="lg:col-span-2 rounded-lg border border-gray-200 bg-white p-5">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-ecpg-navy">Partnership enquiry volume</h3>
                        <span class="text-xs text-gray-400">{{ $total }} total in period</span>
                    </div>
                    @if ($trend->isEmpty())
                        <p class="py-10 text-center text-xs text-gray-400">No enquiries recorded in this period.</p>
                    @else
                        <div class="mt-4 flex h-44 items-end gap-1.5">
                            @foreach ($trend as $day => $n)
                                <div class="group relative flex-1">
                                    <div class="rounded-t-sm bg-ecpg-navy/85 transition group-hover:bg-ecpg-orange" style="height: {{ max(4, (int) round($n / $max * 170)) }}px"></div>
                                    <span class="pointer-events-none absolute -top-7 left-1/2 -translate-x-1/2 rounded bg-ecpg-navy px-1.5 py-0.5 text-[9px] font-medium text-white opacity-0 transition group-hover:opacity-100">
                                        {{ $n }} · {{ \Illuminate\Support\Carbon::parse($day)->format('d M') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Breakdowns --}}
                <div class="space-y-6">
                    <div class="rounded-lg border border-gray-200 bg-white p-5">
                        <h3 class="text-sm font-semibold text-ecpg-navy">Enquiries by country</h3>
                        <ul class="mt-3 space-y-2">
                            @forelse ($byCountry as $country => $n)
                                <li class="flex items-center justify-between text-xs">
                                    <span class="text-gray-600">{{ $country }}</span>
                                    <span class="font-semibold tabular-nums text-ecpg-navy">{{ $n }}</span>
                                </li>
                            @empty
                                <li class="py-4 text-center text-xs text-gray-400">No data.</li>
                            @endforelse
                        </ul>
                    </div>
                    <div class="rounded-lg border border-gray-200 bg-white p-5">
                        <h3 class="text-sm font-semibold text-ecpg-navy">Areas of interest</h3>
                        <ul class="mt-3 space-y-2">
                            @forelse ($byInterest as $interest => $n)
                                <li class="flex items-center justify-between text-xs">
                                    <span class="text-gray-600">{{ ucfirst(str_replace('_', ' ', $interest)) }}</span>
                                    <span class="font-semibold tabular-nums text-ecpg-navy">{{ $n }}</span>
                                </li>
                            @empty
                                <li class="py-4 text-center text-xs text-gray-400">No data.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Integration status --}}
            <div class="grid gap-4 sm:grid-cols-3">
                @foreach ([
                    'Website traffic' => 'Not connected — integrate Google Analytics or Plausible via server config',
                    'Search performance' => 'Configure Google Search Console in the Launch Centre',
                    'Traffic sources' => 'Unavailable without an external analytics provider',
                ] as $label => $detail)
                    <div class="rounded-lg border border-gray-200 bg-white p-4">
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                            <p class="text-xs font-semibold text-ecpg-navy">{{ $label }}</p>
                        </div>
                        <p class="mt-1.5 text-[11px] text-gray-400">{{ $detail }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
