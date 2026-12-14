@php
$solutions = [
    ['icon' => 'warehouse', 'title' => 'Airport Gateway Infrastructure', 'text' => 'Purpose-designed gateway facilities at strategic airport locations for efficient cargo and parcel flows.'],
    ['icon' => 'shopping-bag', 'title' => 'Cross-Border E-Commerce', 'text' => 'Dedicated pathways for international e-commerce parcels, from marketplace to consumer delivery.'],
    ['icon' => 'zap', 'title' => 'Courier and Express Processing', 'text' => 'Streamlined express handling designed for time-definite international courier operations.'],
    ['icon' => 'mail', 'title' => 'Postal and EMS Integration', 'text' => 'Structured integration with national postal and EMS networks for universal trade access.'],
    ['icon' => 'boxes', 'title' => 'International Collection and Consolidation', 'text' => 'Consolidation points that aggregate shipments for efficient cross-border movement.'],
    ['icon' => 'cpu', 'title' => 'Digital Gateway Technology', 'text' => 'A digital layer connecting documentation, clearance and partner systems into one flow.'],
    ['icon' => 'layers', 'title' => 'Cargo Sorting and Automation', 'text' => 'Planned automated sorting capability for high-volume parcel and cargo processing.'],
    ['icon' => 'arrow-down-up', 'title' => 'Import and Export Processing', 'text' => 'Coordinated inbound and outbound processing to reduce friction at the border.'],
    ['icon' => 'locate', 'title' => 'Shipment Visibility and Tracking', 'text' => 'End-to-end visibility designed into every flow across the gateway ecosystem.'],
    ['icon' => 'truck', 'title' => 'Distribution and Last-Mile Connectivity', 'text' => 'Onward distribution links connecting the gateway to regional and last-mile networks.'],
];
@endphp

<section id="solutions" class="scroll-mt-24 bg-white py-24 lg:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Our Solutions</p>
            <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                An Integrated Gateway Ecosystem.
            </h2>
            <p class="mt-4 text-base leading-relaxed text-gray-600">
                Bringing physical infrastructure, logistics operations and digital
                connectivity together — planned capabilities under development.
            </p>
        </div>

        <div class="mt-14 grid gap-8 sm:grid-cols-2 lg:grid-cols-5 lg:gap-6">
            @foreach ($solutions as $s)
                <div class="group border-t-2 border-gray-100 pt-6 transition-colors hover:border-ecpg-orange">
                    <x-site.icon :name="$s['icon']" class="w-6 h-6 text-ecpg-navy transition-colors group-hover:text-ecpg-orange" />
                    <h3 class="mt-4 text-sm font-semibold leading-snug text-ecpg-navy">
                        {{ $s['title'] }}
                    </h3>
                    <p class="mt-2 text-xs leading-relaxed text-gray-500">
                        {{ $s['text'] }}
                    </p>
                    <a href="/solutions" class="mt-3 inline-flex items-center gap-1 text-xs font-medium text-ecpg-orange opacity-0 transition-opacity group-hover:opacity-100">
                        Learn more <x-site.icon name="arrow-right" class="w-3 h-3" />
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
