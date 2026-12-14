@php
$challenges = [
    ['icon' => 'route', 'title' => 'Fragmented Cross-Border Logistics', 'text' => 'Shipments move through disconnected carriers, agents and checkpoints, adding cost, delay and uncertainty to every trade lane.'],
    ['icon' => 'package', 'title' => 'Limited Parcel Processing Infrastructure', 'text' => 'Few facilities are purpose-built for high-volume e-commerce and courier parcel sorting, screening and clearance.'],
    ['icon' => 'file-text', 'title' => 'Manual Documentation and Disconnected Systems', 'text' => 'Paper-based processes and siloed platforms slow clearance and introduce errors across the trade chain.'],
    ['icon' => 'eye-off', 'title' => 'Limited Shipment Visibility', 'text' => 'Businesses and consumers lack reliable end-to-end tracking across international courier and postal flows.'],
    ['icon' => 'globe', 'title' => 'Complex International Market Access', 'text' => 'Regional businesses face significant friction reaching global marketplaces, carriers and customers.'],
    ['icon' => 'arrow-left-right', 'title' => 'Inefficient Import and Export Coordination', 'text' => 'Inbound and outbound flows are rarely integrated, creating duplicated effort and missed consolidation opportunities.'],
];
@endphp

<section class="bg-gray-50 py-24 lg:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">The Challenge</p>
            <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                Addressing the Challenges of Cross-Border Trade.
            </h2>
        </div>

        <div class="mt-14 grid gap-px overflow-hidden rounded-lg border border-gray-200 bg-gray-200 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($challenges as $c)
                <div class="group bg-white p-8 transition-colors hover:bg-ecpg-navy">
                    <x-site.icon :name="$c['icon']" class="w-7 h-7 text-ecpg-orange" />
                    <h3 class="mt-5 text-base font-semibold text-ecpg-navy group-hover:text-white">
                        {{ $c['title'] }}
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600 group-hover:text-white/70">
                        {{ $c['text'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
