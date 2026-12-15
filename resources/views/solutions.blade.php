@php
$sectors = [
    ['icon' => 'shopping-bag', 'slug' => 'cross-border-ecommerce', 'img' => 'solutions.03', 'title' => 'Cross-Border E-Commerce', 'text' => 'Marketplace and seller flows from international origin through collection, gateway processing and authorized delivery networks.'],
    ['icon' => 'zap', 'slug' => 'courier-express', 'img' => 'solutions.04', 'title' => 'Courier & Express', 'text' => 'Time-sensitive parcel and document flows supported by documented handovers, sorting, visibility and coordinated dispatch.'],
    ['icon' => 'mail', 'slug' => 'postal-ems-integration', 'img' => 'solutions.05', 'title' => 'Postal Mail & EMS', 'text' => 'Postal and EMS integration with shared processing infrastructure and authorized onward delivery networks.'],
];

$pillars = [
    ['icon' => 'warehouse', 'title' => 'Infrastructure Development', 'text' => 'Developing and upgrading specialized airport gateway facilities for receiving, sorting, screening and onward dispatch of e-commerce parcels, courier shipments and postal mail.'],
    ['icon' => 'layers', 'title' => 'Gateway Operations & Management', 'text' => 'Coordinating physical handling, processing, handovers and authorized distribution through transparent, standardized gateway operations.'],
    ['icon' => 'boxes', 'title' => 'International Collection & Consolidation', 'text' => 'Building strategic origin hubs designed to receive, register and consolidate shipments from international markets.'],
    ['icon' => 'cpu', 'title' => 'Digital Trade Infrastructure', 'text' => 'Connecting marketplaces, carriers, gateway operators, authorized authorities and delivery providers through shipment data, tracking and interoperable workflows.'],
];

$workflow = [
    'Import and export processing',
    'Documented handovers',
    'Screening and sorting',
    'Shipment visibility',
    'Authorized onward delivery',
    'Partner system interoperability',
];
@endphp

<x-site-layout title="Solutions | ECPG GLOBAL" description="ECPG GLOBAL solutions for cross-border e-commerce, courier and express, postal mail and EMS using shared gateway infrastructure and digital trade systems.">
    <x-site.navbar />

    <main>
        <x-site.page-hero
            title="Solutions"
            subtitle="Three core trade sectors using one shared physical and digital gateway infrastructure."
        />

        <section id="sectors" class="scroll-mt-24 bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Three core sectors</p>
                <h2 class="mt-4 max-w-3xl text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                    E-commerce, courier and postal flows through one coordinated gateway.
                </h2>

                <div class="mt-12 grid gap-6 lg:grid-cols-3">
                    @foreach ($sectors as $i => $sector)
                        @php $img = \App\Support\Media::get($sector['img']); @endphp
                        <article id="{{ $sector['slug'] }}" class="reveal overflow-hidden rounded-lg border border-gray-200 bg-white transition-all hover:border-ecpg-orange hover:shadow-lg">
                            <div class="relative">
                                <img src="{{ $img['src'] }}" alt="{{ $img['alt'] }}" width="{{ $img['width'] }}" height="{{ $img['height'] }}" class="aspect-video w-full object-cover" loading="{{ $i === 0 ? 'eager' : 'lazy' }}">
                                <span class="absolute left-4 top-4 rounded-full bg-ecpg-navy/90 px-3 py-1 font-mono text-[10px] tracking-[0.14em] text-white">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="p-6">
                                <x-site.icon :name="$sector['icon']" class="h-7 w-7 text-ecpg-orange" />
                                <h3 class="mt-4 text-lg font-semibold leading-snug text-ecpg-navy">{{ $sector['title'] }}</h3>
                                <p class="mt-3 text-sm leading-relaxed text-gray-600">{{ $sector['text'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="pillars" class="scroll-mt-24 bg-gray-50 py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Four business pillars</p>
                <h2 class="mt-4 max-w-3xl text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                    Shared capabilities for every sector.
                </h2>

                <div class="mt-12 grid gap-6 md:grid-cols-2">
                    @foreach ($pillars as $pillar)
                        <article class="reveal rounded-lg border border-gray-200 bg-white p-8">
                            <x-site.icon :name="$pillar['icon']" class="h-8 w-8 text-ecpg-orange" />
                            <h3 class="mt-5 text-xl font-semibold text-ecpg-navy">{{ $pillar['title'] }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-gray-600">{{ $pillar['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="workflow" class="scroll-mt-24 bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
                    <div class="reveal">
                        <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Shared workflow</p>
                        <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                            From origin handover to authorized onward delivery.
                        </h2>
                        <p class="mt-5 text-base leading-relaxed text-gray-600">
                            ECPG GLOBAL does not replace carriers, logistics companies or delivery providers. It provides the shared gateway environment around them: documented intake, consolidation, carrier transport, gateway processing, regulatory coordination and distribution through authorized partners.
                        </p>
                    </div>
                    <div class="reveal grid gap-3 sm:grid-cols-2">
                        @foreach ($workflow as $item)
                            <div class="rounded-md border border-gray-200 bg-gray-50 p-5 text-sm font-semibold text-ecpg-navy">
                                {{ $item }}
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <x-site.cta />
    </main>

    <x-site.footer />
</x-site-layout>
