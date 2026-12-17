@php
$pillars = [
    ['icon' => 'warehouse', 'slug' => 'infrastructure-development', 'title' => 'Infrastructure Development', 'text' => 'New specialized gateways and upgrades to airport, collection and processing infrastructure.'],
    ['icon' => 'layers', 'slug' => 'gateway-operations-management', 'title' => 'Gateway Operations & Management', 'text' => 'Coordinated receiving, documented handovers, screening, sorting, processing and onward dispatch.'],
    ['icon' => 'boxes', 'slug' => 'international-collection-consolidation', 'title' => 'International Collection & Consolidation', 'text' => 'Collection hubs at both ends of a trade corridor — receive, register, consolidate and hand over.'],
    ['icon' => 'cpu', 'slug' => 'digital-trade-infrastructure', 'title' => 'Digital Trade Infrastructure', 'text' => 'Secure partner discovery, documentation, shipment visibility and operational workflows.'],
];
@endphp

<section id="business" class="scroll-mt-24 bg-gray-50 py-24 lg:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Our Business</p>
            <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                Four business pillars.
            </h2>
            <p class="mt-4 text-base leading-relaxed text-gray-600">
                From infrastructure development to operational management, origin connectivity and digital coordination.
            </p>
        </div>

        <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($pillars as $i => $pillar)
                <a href="/business#{{ $pillar['slug'] }}" class="group rounded-lg border border-gray-200 bg-white p-8 transition-all hover:border-ecpg-orange hover:shadow-md">
                    <span class="font-mono text-xs font-semibold tracking-[0.18em] text-gray-400">0{{ $i + 1 }}</span>
                    <x-site.icon :name="$pillar['icon']" class="mt-4 w-7 h-7 text-ecpg-orange" />
                    <h3 class="mt-4 text-base font-semibold leading-snug text-ecpg-navy transition-colors group-hover:text-ecpg-orange">
                        {{ $pillar['title'] }}
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                        {{ $pillar['text'] }}
                    </p>
                </a>
            @endforeach
        </div>

        <div class="mt-10">
            <a href="/business" class="inline-flex items-center gap-2 text-sm font-semibold text-ecpg-orange hover:text-ecpg-orange-dark transition-colors">
                Explore Our Business
                <x-site.icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>
    </div>
</section>
