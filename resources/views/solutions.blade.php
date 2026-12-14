@php
$solutions = [
    ['icon' => 'warehouse', 'slug' => 'airport-gateway-infrastructure', 'title' => 'Airport Gateway Infrastructure', 'text' => 'Purpose-designed gateway facilities at strategic airport locations, engineered for efficient cargo and parcel flows with room to scale.'],
    ['icon' => 'shopping-bag', 'slug' => 'cross-border-ecommerce', 'title' => 'Cross-Border E-Commerce', 'text' => 'Dedicated pathways for international e-commerce parcels — from marketplace order to customs clearance to consumer delivery.'],
    ['icon' => 'zap', 'slug' => 'courier-express', 'title' => 'Courier and Express Processing', 'text' => 'Streamlined express handling designed for time-definite international courier operations and priority flows.'],
    ['icon' => 'mail', 'slug' => 'postal-ems-integration', 'title' => 'Postal and EMS Integration', 'text' => 'Structured integration with national postal and EMS networks, extending reliable trade access to every address.'],
    ['icon' => 'boxes', 'slug' => 'collection-consolidation', 'title' => 'International Collection and Consolidation', 'text' => 'Consolidation points that aggregate shipments into efficient cross-border movements, reducing per-parcel cost.'],
    ['icon' => 'cpu', 'slug' => 'digital-gateway-technology', 'title' => 'Digital Gateway Technology', 'text' => 'A digital layer connecting documentation, clearance and partner systems into one transparent flow.'],
    ['icon' => 'layers', 'slug' => 'cargo-processing', 'title' => 'Cargo Sorting and Automation', 'text' => 'Planned automated sorting capability for high-volume parcel and cargo processing at gateway facilities.'],
    ['icon' => 'arrow-down-up', 'slug' => 'import-export-processing', 'title' => 'Import and Export Processing', 'text' => 'Coordinated inbound and outbound processing designed to reduce friction and duplication at the border.'],
    ['icon' => 'locate', 'slug' => 'shipment-visibility', 'title' => 'Shipment Visibility and Tracking', 'text' => 'End-to-end visibility designed into every flow — from international origin to final destination.'],
    ['icon' => 'truck', 'slug' => 'last-mile-connectivity', 'title' => 'Distribution and Last-Mile Connectivity', 'text' => 'Onward distribution links connecting the gateway to regional distribution and last-mile delivery networks.'],
];
@endphp

<x-site-layout title="Our Solutions | ECPG GLOBAL" description="Airport gateway infrastructure, cross-border e-commerce pathways, courier and express processing, postal and EMS integration and digital gateway technology.">
    <x-site.navbar />

    <main>
        <x-site.page-hero
            title="Our Solutions"
            subtitle="An integrated gateway ecosystem — physical infrastructure, logistics operations and digital connectivity, developed together."
        />

        <section class="bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($solutions as $i => $s)
                        <div id="{{ $s['slug'] }}" class="reveal group scroll-mt-28 rounded-lg border border-gray-200 bg-white p-8 transition-all hover:border-ecpg-orange hover:shadow-lg">
                            <div class="flex items-start justify-between">
                                <x-site.icon :name="$s['icon']" class="w-8 h-8 text-ecpg-navy transition-colors group-hover:text-ecpg-orange" />
                                <span class="font-mono text-xs text-gray-300">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <h3 class="mt-6 text-lg font-semibold leading-snug text-ecpg-navy">{{ $s['title'] }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-gray-600">{{ $s['text'] }}</p>
                        </div>
                    @endforeach
                </div>

                <p class="mt-10 text-center text-xs text-gray-400">
                    Capabilities shown are part of the developing ECPG GLOBAL gateway ecosystem.
                </p>
            </div>
        </section>

        <x-site.cta />
    </main>

    <x-site.footer />
</x-site-layout>
