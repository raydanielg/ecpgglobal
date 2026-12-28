@php
use App\Models\NetworkLocation;

try {
    $grouped = NetworkLocation::active()->ordered()->get()->groupBy('category');
} catch (Throwable $e) {
    report($e);
    $grouped = collect();
}

$sections = [
    NetworkLocation::CATEGORY_FLAGSHIP => 'Flagship gateway',
    NetworkLocation::CATEGORY_FUTURE_AFRICAN => 'Regional gateways',
    NetworkLocation::CATEGORY_INTERNATIONAL_HUB => 'International connections',
];

$statusStyle = fn (string $status) => in_array($status, ['ready', 'live'])
    ? 'border-green-300 bg-green-50 text-green-700'
    : 'border-amber-300 bg-amber-50 text-amber-700';
@endphp

<x-site-layout title="Global Network | ECPG GLOBAL" description="Explore our Dar es Salaam gateway services, international shipment connections and approach to network expansion.">
    <x-site.navbar />

    <main id="main-content">
        <x-site.page-hero
            title="Connecting Trade Across Markets"
            subtitle="Our network strategy is built around linking local gateway operations with international collection, consolidation and authorized logistics connections."
        />

        {{-- Current operating market --}}
        <section class="bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Current Operating Market</p>

                <div class="reveal mt-8 rounded-lg border border-green-200 bg-green-50 p-8 lg:p-10">
                    <div class="flex flex-wrap items-start justify-between gap-6">
                        <div class="max-w-2xl">
                            <span class="inline-flex rounded-full border border-green-300 bg-white px-3 py-1 font-mono text-[10px] font-semibold uppercase tracking-[0.14em] text-green-700">Operational</span>
                            <h2 class="mt-4 text-2xl font-semibold text-ecpg-navy sm:text-3xl">Dar es Salaam, Tanzania</h2>
                            <p class="mt-3 text-sm leading-relaxed text-gray-600">
                                Gateway services are available now. Contact our team or access the
                                Service Portal to confirm the scope of service for your shipment.
                            </p>
                        </div>
                        <a href="{{ route('portal') }}" class="inline-flex shrink-0 items-center gap-2 rounded-md bg-ecpg-orange px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-ecpg-orange-dark">
                            Access Service Portal
                            <x-site.icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    </div>
                </div>

                {{-- Additional CMS-managed locations appear once verified --}}
                @foreach ($sections as $category => $title)
                    @php $items = $grouped->get($category, collect()); @endphp
                    @if ($items->isNotEmpty())
                        <div class="mt-14">
                            <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">{{ $title }}</p>
                            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                                @foreach ($items as $loc)
                                    <article class="reveal flex flex-col rounded-lg border border-gray-200 bg-white p-6">
                                        <span class="inline-flex w-fit rounded-full border px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-[0.1em] {{ $statusStyle($loc->status) }}">
                                            {{ $loc->statusLabel() }}
                                        </span>
                                        <h3 class="mt-4 text-base font-semibold text-ecpg-navy">{{ $loc->name }}</h3>
                                        <p class="mt-1 text-xs font-medium uppercase tracking-[0.1em] text-gray-400">
                                            {{ collect([$loc->city, $loc->country])->filter()->implode(', ') }}
                                        </p>
                                        @if ($loc->description)
                                            <p class="mt-3 flex-1 text-sm leading-relaxed text-gray-600">{{ $loc->description }}</p>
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
                        </div>
                    @endif
                @endforeach
            </div>
        </section>

        {{-- International connections --}}
        <section class="bg-gray-50 py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="reveal max-w-3xl">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">International Connections</p>
                    <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                        Connections, not just locations.
                    </h2>
                    <p class="mt-5 text-base leading-relaxed text-gray-600">
                        Our service model connects cross-border shipments through eligible
                        collection, consolidation, carrier and delivery arrangements.
                        Shipments do not need to originate from an ECPG-owned collection facility.
                    </p>
                </div>
            </div>
        </section>

        {{-- Network expansion --}}
        <section class="bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="reveal max-w-3xl">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Network Expansion</p>
                    <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                        Expanding to other regions.
                    </h2>
                    <p class="mt-5 text-base leading-relaxed text-gray-600">
                        We are expanding to other regions and exploring new international
                        connections. New locations and services will be announced once
                        operational arrangements and readiness are confirmed.
                    </p>
                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                        <a href="/contact?type={{ urlencode('Route Enquiry') }}#contact-message" class="inline-flex items-center justify-center gap-2 rounded-md bg-ecpg-orange px-7 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-ecpg-orange-dark">
                            Enquire About a Trade Route
                            <x-site.icon name="arrow-right" class="h-4 w-4" />
                        </a>
                        <a href="/partnerships" class="inline-flex items-center justify-center gap-2 rounded-md border border-gray-300 px-7 py-3.5 text-sm font-semibold text-ecpg-navy transition-colors hover:border-ecpg-orange hover:text-ecpg-orange">
                            Explore Partnership Opportunities
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <x-site.footer />
</x-site-layout>
