@props([
    'heading' => 'Choose Your Gateway Service',
    'subheading' => 'Select the service that matches your shipment requirements.',
    'id' => 'gateway-services',
    'detailed' => false,
    'kicker' => 'Gateway services',
])

@php
$services = [
    [
        'icon' => 'package',
        'slug' => 'import-gateway-processing',
        'title' => 'Import Gateway Processing',
        'text' => 'Receiving, sorting, labelling and onward handover for inbound shipments after the required release.',
        'for' => 'Importers, e-commerce, courier, postal and logistics customers.',
        'detail' => 'Inbound shipments: receiving, sorting, labelling and onward handover after the required release. For e-commerce, logistics, courier and postal customers.',
    ],
    [
        'icon' => 'plane',
        'slug' => 'export-gateway-processing',
        'title' => 'Export Gateway Processing',
        'text' => 'Shipment preparation, documentation coordination and authorized carrier handover.',
        'for' => 'Exporters, e-commerce sellers and freight forwarders.',
        'detail' => 'Outbound shipments: preparation, documentation coordination and handover to authorized carriers or service providers.',
    ],
    [
        'icon' => 'boxes',
        'slug' => 'collection-consolidation',
        'title' => 'Collection & Consolidation',
        'text' => 'Connect shipments through international collection and consolidation arrangements.',
        'for' => 'Freight forwarders, consolidators and cross-border sellers.',
        'detail' => 'Coordinate origin collection and consolidation through agreed international connections, subject to shipment and route requirements.',
    ],
    [
        'icon' => 'zap',
        'slug' => 'courier-postal-processing',
        'title' => 'Courier & Postal Processing',
        'text' => 'Structured processing and handover for courier, postal and express mail shipments.',
        'for' => 'Courier companies, postal and EMS operators.',
        'detail' => 'Coordinate parcel processing and handover within eligible courier, postal and EMS service arrangements.',
    ],
    [
        'icon' => 'cpu',
        'slug' => 'digital-shipment-coordination',
        'title' => 'Digital Shipment Coordination',
        'text' => 'Coordinate shipment information, documentation and service updates through digital channels.',
        'for' => 'Shippers and operators needing digital shipment coordination.',
        'detail' => 'Submit shipment information and coordinate supporting documentation and service updates through available digital channels.',
    ],
    [
        'icon' => 'truck',
        'slug' => 'onward-delivery-coordination',
        'title' => 'Onward Delivery Coordination',
        'text' => 'Connect released shipments with authorized delivery partners.',
        'for' => 'Customers needing onward delivery after gateway release.',
        'detail' => 'Arrange onward handover with eligible delivery partners after completion of the required release and service steps.',
    ],
];
@endphp

<section id="{{ $id }}" class="scroll-mt-24 {{ $detailed ? 'bg-gray-50' : 'bg-white' }} py-20 lg:py-28">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">{{ $kicker }}</p>
        <h2 class="mt-4 max-w-3xl text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
            {{ $heading }}
        </h2>
        <p class="mt-4 max-w-2xl text-base leading-relaxed text-gray-600">
            {{ $subheading }}
        </p>

        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($services as $service)
                <article id="{{ $service['slug'] }}" class="reveal flex h-full scroll-mt-28 flex-col rounded-lg border border-gray-200 bg-white p-6 transition-all hover:border-ecpg-orange hover:shadow-md">
                    <x-site.icon :name="$service['icon']" class="h-8 w-8 text-ecpg-orange" />
                    <h3 class="mt-5 text-base font-semibold leading-snug text-ecpg-navy">{{ $service['title'] }}</h3>
                    <p class="mt-3 flex-1 text-sm leading-relaxed text-gray-600">{{ $detailed ? $service['detail'] : $service['text'] }}</p>
                    <p class="mt-3 text-xs leading-relaxed text-gray-500">
                        <span class="font-semibold text-ecpg-navy">For:</span> {{ $service['for'] }}
                    </p>
                    <p class="mt-2 inline-flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-[0.1em] text-green-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                        Available now — Dar es Salaam
                    </p>
                    <a href="{{ route('portal') }}?service={{ urlencode($service['title']) }}#service-request" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-ecpg-orange hover:text-ecpg-orange-dark">
                        Access This Service
                        <x-site.icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</section>
