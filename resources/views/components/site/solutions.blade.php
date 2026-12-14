@php
$solutions = [
    ['icon' => 'shopping-bag', 'img' => 'solutions.03', 'slug' => 'cross-border-ecommerce', 'title' => 'Cross-Border E-Commerce', 'text' => 'Dedicated pathways for international e-commerce parcels, from marketplace to consumer delivery.'],
    ['icon' => 'zap', 'img' => 'solutions.04', 'slug' => 'courier-express', 'title' => 'Courier and Express Processing', 'text' => 'Streamlined express handling designed for time-definite international courier operations.'],
    ['icon' => 'mail', 'img' => 'solutions.05', 'slug' => 'postal-ems-integration', 'title' => 'Postal and EMS Integration', 'text' => 'Structured integration with national postal and EMS networks for universal trade access.'],
    ['icon' => 'warehouse', 'img' => 'solutions.06', 'slug' => 'airport-gateway-infrastructure', 'title' => 'Airport Gateway Infrastructure', 'text' => 'Purpose-designed gateway facilities at strategic airport locations for efficient cargo and parcel flows.'],
    ['icon' => 'boxes', 'img' => 'solutions.07', 'slug' => 'collection-consolidation', 'title' => 'International Collection and Consolidation', 'text' => 'Consolidation points that aggregate shipments for efficient cross-border movement.'],
    ['icon' => 'layers', 'img' => 'solutions.08', 'slug' => 'cargo-processing', 'title' => 'Cargo Sorting and Automation', 'text' => 'Planned automated sorting capability for high-volume parcel and cargo processing.'],
    ['icon' => 'arrow-down-up', 'img' => 'solutions.09', 'slug' => 'import-export-processing', 'title' => 'Import and Export Processing', 'text' => 'Coordinated inbound and outbound processing to reduce friction at the border.'],
    ['icon' => 'cpu', 'img' => 'solutions.10', 'slug' => 'digital-gateway-technology', 'title' => 'Digital Gateway Technology', 'text' => 'A digital layer connecting documentation, clearance and partner systems into one flow.'],
    ['icon' => 'locate', 'img' => 'solutions.11', 'slug' => 'shipment-visibility', 'title' => 'Shipment Visibility and Tracking', 'text' => 'End-to-end visibility designed into every flow across the gateway ecosystem.'],
    ['icon' => 'truck', 'img' => 'solutions.12', 'slug' => 'last-mile-connectivity', 'title' => 'Distribution and Last-Mile Connectivity', 'text' => 'Onward distribution links connecting the gateway to regional and last-mile networks.'],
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
                @php $img = \App\Support\Media::get($s['img']); @endphp
                <a href="/solutions#{{ $s['slug'] }}" class="group block">
                    <div class="overflow-hidden rounded-lg">
                        <img src="{{ $img['src'] }}" alt="{{ $img['alt'] }}" width="{{ $img['width'] }}" height="{{ $img['height'] }}" class="aspect-video w-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy">
                    </div>
                    <h3 class="mt-4 text-sm font-semibold leading-snug text-ecpg-navy transition-colors group-hover:text-ecpg-orange">
                        {{ $s['title'] }}
                    </h3>
                    <p class="mt-2 text-xs leading-relaxed text-gray-500">
                        {{ $s['text'] }}
                    </p>
                </a>
            @endforeach
        </div>
    </div>
</section>
