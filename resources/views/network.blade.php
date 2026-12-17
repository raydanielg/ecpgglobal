@php
use App\Models\NetworkLocation;

$grouped = NetworkLocation::active()->ordered()->get()->groupBy('category');

$sections = [
    NetworkLocation::CATEGORY_FLAGSHIP => [
        'title' => 'Flagship — Tanzania',
        'intro' => 'Dar es Salaam is the starting point for our specialized gateway network.',
    ],
    NetworkLocation::CATEGORY_FUTURE_AFRICAN => [
        'title' => 'Future African network',
        'intro' => 'Expansion across East, Southern, West and Central Africa will be evaluated based on market demand, infrastructure feasibility, partner readiness and regulatory requirements.',
    ],
    NetworkLocation::CATEGORY_INTERNATIONAL_HUB => [
        'title' => 'International origin hubs',
        'intro' => 'The UAE (including Dubai), China and other international markets are strategic directions for collection and consolidation networks, subject to verified hub and partner arrangements.',
    ],
];

$statusStyle = fn (string $status) => in_array($status, ['ready', 'live'])
    ? 'border-green-300 bg-green-50 text-green-700'
    : 'border-amber-300 bg-amber-50 text-amber-700';
@endphp

<x-site-layout title="Our Global Network | ECPG GLOBAL" description="ECPG GLOBAL network — the Dar es Salaam flagship, future African gateways and potential international collection and consolidation hubs.">
    <x-site.navbar />

    <main>
        <x-site.page-hero
            title="Our Global Network"
            subtitle="Dar es Salaam is the starting point. Future gateway locations and international origin hubs will be evaluated against trade demand, approved partnerships and operational readiness."
        />

        {{-- CMS-managed locations --}}
        <section class="bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                @foreach ($sections as $category => $section)
                    @php $items = $grouped->get($category, collect()); @endphp
                    <div class="{{ ! $loop->first ? 'mt-16' : '' }}">
                        <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">{{ $section['title'] }}</p>
                        <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-600">{{ $section['intro'] }}</p>

                        @if ($items->isEmpty())
                            <p class="mt-6 rounded-md border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                                Locations in this category will be published as they are verified.
                            </p>
                        @else
                            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                                @foreach ($items as $loc)
                                    <article class="reveal flex flex-col rounded-lg border border-gray-200 bg-white p-6">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="inline-flex rounded-full border px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-[0.1em] {{ $statusStyle($loc->status) }}">
                                                {{ $loc->statusLabel() }}
                                            </span>
                                            @if ($loc->operator_relationship === 'partner')
                                                <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-[10px] font-medium text-gray-500">Partner-operated</span>
                                            @endif
                                        </div>
                                        <h3 class="mt-4 text-base font-semibold text-ecpg-navy">{{ $loc->name }}</h3>
                                        <p class="mt-1 text-xs font-medium uppercase tracking-[0.1em] text-gray-400">
                                            {{ collect([$loc->city, $loc->country])->filter()->implode(', ') }}
                                        </p>
                                        @if ($loc->description)
                                            <p class="mt-3 flex-1 text-sm leading-relaxed text-gray-600">{{ $loc->description }}</p>
                                        @endif
                                        @if ($loc->services)
                                            <p class="mt-3 text-[11px] leading-relaxed text-gray-500">
                                                <span class="font-semibold text-gray-400">Services:</span> {{ $loc->services }}
                                            </p>
                                        @endif
                                        @if ($loc->cta_label && $loc->cta_url)
                                            <a href="{{ $loc->cta_url }}" class="mt-4 inline-flex items-center gap-2 text-xs font-semibold text-ecpg-orange hover:text-ecpg-orange-dark">
                                                {{ $loc->cta_label }}
                                                <x-site.icon name="arrow-right" class="h-3.5 w-3.5" />
                                            </a>
                                        @endif
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach

                <p class="mt-10 rounded-md border border-dashed border-gray-300 bg-gray-50 p-4 text-xs leading-relaxed text-gray-500">
                    Status labels reflect verified readiness only: <strong>Live</strong> and <strong>Ready</strong>
                    are shown after management confirmation; <strong>Planned</strong> and <strong>Potential</strong>
                    describe evaluated directions, not operating facilities.
                </p>
            </div>
        </section>

        {{-- Two-way connectivity --}}
        <section class="bg-gray-50 py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Two-way connectivity</p>
                <h2 class="mt-4 max-w-3xl text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                    Connecting Origins and Destinations.
                </h2>
                <p class="mt-5 max-w-3xl text-base leading-relaxed text-gray-600">
                    Each hub can collect and consolidate outbound shipments, and process received
                    shipments for onward handover. The same corridor works in both directions.
                </p>

                <div class="reveal mt-12 rounded-lg bg-ecpg-navy p-8 text-white lg:p-10" role="img" aria-label="Illustrative Dubai to Dar es Salaam corridor: both hubs collect, consolidate, receive, process, hand over and dispatch shipments in both directions, connecting UAE and African customers and trade partners through the digital platform.">
                    <div class="grid items-center gap-6 md:grid-cols-[1fr_auto_1fr]">
                        <div class="rounded-md border border-white/15 bg-white/5 p-5 text-center">
                            <p class="text-sm font-bold">DUBAI / UAE HUB</p>
                            <p class="mt-2 text-xs leading-relaxed text-white/60">Collect • Consolidate<br>Receive • Process<br>Handover • Dispatch</p>
                        </div>
                        <div class="flex flex-col items-center gap-2 text-center">
                            <span class="text-[11px] font-semibold uppercase tracking-[0.14em] text-ecpg-orange">Dubai → Dar es Salaam</span>
                            <x-site.icon name="arrow-down-up" class="h-6 w-6 rotate-90 text-white/40" />
                            <span class="text-[11px] font-semibold uppercase tracking-[0.14em] text-ecpg-orange">Dar es Salaam → Dubai</span>
                        </div>
                        <div class="rounded-md border border-white/15 bg-white/5 p-5 text-center">
                            <p class="text-sm font-bold">DAR ES SALAAM HUB</p>
                            <p class="mt-2 text-xs leading-relaxed text-white/60">Collect • Consolidate<br>Receive • Process<br>Handover • Dispatch</p>
                        </div>
                    </div>
                    <div class="mt-6 grid gap-4 text-center sm:grid-cols-3">
                        <div class="rounded-md border border-white/10 bg-white/5 p-3 text-[11px] font-semibold uppercase tracking-[0.1em] text-white/60">UAE customers &amp; trade partners</div>
                        <div class="rounded-md border border-white/10 bg-white/5 p-3 text-[11px] font-semibold uppercase tracking-[0.1em] text-white/60">Digital platform — suppliers • marketplaces • logistics • clearing partners</div>
                        <div class="rounded-md border border-white/10 bg-white/5 p-3 text-[11px] font-semibold uppercase tracking-[0.1em] text-white/60">African customers &amp; trade partners</div>
                    </div>
                    <p class="mt-5 text-center text-[11px] text-white/40">
                        Illustrative corridor — not a claim of live service or hub ownership.
                    </p>
                </div>

                <p class="mt-10 max-w-3xl text-sm leading-relaxed text-gray-600">
                    Connect international marketplace, courier and postal shipments to African markets
                    — and enable onward export flows for African businesses.
                </p>
            </div>
        </section>

        {{-- Digital partner connectivity --}}
        <section class="bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="reveal max-w-3xl">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Digital partner connectivity</p>
                    <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                        One Platform. Connected Trade Participants.
                    </h2>
                    <p class="mt-5 text-base leading-relaxed text-gray-600">
                        Through the approved service portal, businesses and consumers can discover
                        marketplaces, suppliers, logistics companies and authorized clearing and
                        forwarding partners. Product orders and commercial terms remain with the
                        relevant provider.
                    </p>
                    <a href="/opportunities" class="mt-8 inline-flex items-center gap-2 rounded-md bg-ecpg-navy px-7 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-ecpg-navy-light">
                        Explore Partnership Opportunities
                        <x-site.icon name="arrow-right" class="h-4 w-4 text-ecpg-orange" />
                    </a>
                </div>
            </div>
        </section>
    </main>

    <x-site.footer />
</x-site-layout>
