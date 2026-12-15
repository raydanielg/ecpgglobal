@php
$audiences = [
    ['icon' => 'warehouse', 'title' => 'Cargo & logistics companies', 'pain' => 'Fragmented handovers, delays, expensive local infrastructure and limited visibility.', 'value' => 'Access shared gateway processing and digital shipment visibility while retaining your customer relationship.', 'cta' => 'Register your cargo company'],
    ['icon' => 'plane', 'title' => 'Airlines & cargo operators', 'pain' => 'Fragmented shipments, uneven cargo demand and manual handover information.', 'value' => 'Explore consolidated parcel flows, documented handovers and new cargo-related trade corridors.', 'cta' => 'Discuss airline connectivity'],
    ['icon' => 'shopping-bag', 'title' => 'E-commerce marketplaces & sellers', 'pain' => 'Difficult cross-border fulfilment, delivery uncertainty and limited market access.', 'value' => 'Connect marketplace orders to origin hubs, gateway processing and authorized delivery networks in African markets.', 'cta' => 'Explore marketplace integration'],
    ['icon' => 'mail', 'title' => 'Postal & courier operators', 'pain' => 'Inconsistent handovers and limited integrated parcel/EMS processing capacity.', 'value' => 'Explore shared processing infrastructure, postal integration and coordinated dispatch with authorized delivery networks.', 'cta' => 'Connect your network'],
    ['icon' => 'building', 'title' => 'Governments, authorities & airports', 'pain' => 'Fragmented trade flows, infrastructure gaps and incomplete shipment visibility.', 'value' => 'Explore regulated gateway development, traceable shipment flows, interoperable data and stronger trade facilitation.', 'cta' => 'Request institutional engagement'],
    ['icon' => 'trending-up', 'title' => 'Investors & infrastructure partners', 'pain' => 'Fragmented investment opportunities and difficult access to coordinated gateway projects.', 'value' => 'Explore infrastructure development, equipment, digital interoperability and commercial partnerships around a scalable gateway model.', 'cta' => 'Discuss strategic partnerships'],
    ['icon' => 'cpu', 'title' => 'Technology partners', 'pain' => 'Disconnected data, manual documents and fragmented partner workflows.', 'value' => 'Support interoperable systems, tracking, documentation and gateway workflow visibility.', 'cta' => 'Explore digital integration'],
    ['icon' => 'package', 'title' => 'End users & shipment help', 'pain' => 'Unclear provider options, uncertain routing and limited cross-border support.', 'value' => 'Request help connecting with suitable service providers and coordinated gateway processing when available.', 'cta' => 'Get shipment help'],
];

$flows = [
    ['step' => '01', 'title' => 'International origin', 'text' => 'Marketplace, courier or postal shipments.'],
    ['step' => '02', 'title' => 'Collection & consolidation', 'text' => 'Receive, register and prepare consignments.'],
    ['step' => '03', 'title' => 'Carrier transport', 'text' => 'Airline or approved cargo service provider.'],
    ['step' => '04', 'title' => 'Gateway processing', 'text' => 'Receiving, screening, sorting, tracking and handover.'],
    ['step' => '05', 'title' => 'Regulatory coordination', 'text' => 'Clearance and release by authorized entities.'],
    ['step' => '06', 'title' => 'Distribution & delivery', 'text' => 'Authorized postal, courier or delivery partner.'],
];
@endphp

<x-site-layout title="Opportunities | ECPG GLOBAL" description="Explore ECPG GLOBAL opportunities for cargo companies, airlines, marketplaces, postal and courier operators, institutions, investors, technology partners and end users.">
    <x-site.navbar />

    <main>
        <x-site.page-hero
            title="Find Your Opportunity"
            subtitle="One gateway for cargo companies, airlines, marketplaces, postal and courier operators, institutions, investors, technology partners and end users."
        />

        <section id="audiences" class="scroll-mt-24 bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Commercial opportunities</p>
                <h2 class="mt-4 max-w-3xl text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                    Your Customers. Our Infrastructure. Shared Growth.
                </h2>
                <p class="mt-5 max-w-3xl text-base leading-relaxed text-gray-600">
                    ECPG GLOBAL exists to create the infrastructure environment where trade participants can do business, cooperate and grow together. It is not designed to take customers from partner companies; it protects partner relationships while improving the gateway systems around them.
                </p>

                <div class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                    @foreach ($audiences as $audience)
                        <article id="{{ \Illuminate\Support\Str::slug($audience['title']) }}" class="reveal flex h-full flex-col rounded-lg border border-gray-200 bg-white p-7 transition-all hover:border-ecpg-orange hover:shadow-md">
                            <x-site.icon :name="$audience['icon']" class="h-8 w-8 text-ecpg-orange" />
                            <h3 class="mt-5 text-lg font-semibold leading-snug text-ecpg-navy">{{ $audience['title'] }}</h3>
                            <p class="mt-3 text-xs font-semibold uppercase tracking-[0.12em] text-gray-400">Pain point</p>
                            <p class="mt-1 text-sm leading-relaxed text-gray-600">{{ $audience['pain'] }}</p>
                            <p class="mt-4 text-xs font-semibold uppercase tracking-[0.12em] text-gray-400">Intended value</p>
                            <p class="mt-1 flex-1 text-sm leading-relaxed text-gray-600">{{ $audience['value'] }}</p>
                            <a href="#contact" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-ecpg-orange hover:text-ecpg-orange-dark">
                                {{ $audience['cta'] }}
                                <x-site.icon name="arrow-right" class="h-4 w-4" />
                            </a>
                        </article>
                    @endforeach
                </div>

                <div class="reveal mt-10 rounded-lg bg-ecpg-navy p-6 text-white lg:p-8">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Partner protection</p>
                    <p class="mt-3 max-w-4xl text-sm leading-relaxed text-white/75">
                        Cargo companies retain their customers. Airlines see better documented parcel flows. Governments and authorities keep their regulatory role. Marketplaces and sellers gain clearer access routes. Investors and technology partners engage with infrastructure, systems and scalable gateway development rather than a single cargo-service sales channel.
                    </p>
                </div>
            </div>
        </section>

        <section id="shipment-help" class="scroll-mt-24 bg-gray-50 py-20 lg:py-28">
            <div class="mx-auto grid max-w-7xl gap-10 px-6 lg:grid-cols-2 lg:px-8">
                <div class="reveal">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Individual customers</p>
                    <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                        Send, receive and track through a connected network.
                    </h2>
                    <p class="mt-5 text-base leading-relaxed text-gray-600">
                        ECPG GLOBAL is designed to connect you with suitable service providers and coordinated gateway processing. Booking, payment and live tracking will only be activated after the approved platform capability is ready.
                    </p>
                </div>
                <div class="reveal grid gap-3 sm:grid-cols-2">
                    @foreach (['Get shipment help', 'Find a logistics partner', 'Collection hub enquiries', 'Track a shipment — when live'] as $choice)
                        <div class="rounded-md border border-gray-200 bg-white p-5 text-sm font-semibold text-ecpg-navy">
                            {{ $choice }}
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="gateway-flow" class="scroll-mt-24 bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">How the gateway works</p>
                <h2 class="mt-4 max-w-3xl text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                    A connector between origins, carriers, regulators and delivery partners.
                </h2>
                <div class="mt-12 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($flows as $flow)
                        <div class="reveal rounded-lg border border-gray-200 bg-white p-6">
                            <span class="font-mono text-xs font-semibold tracking-[0.18em] text-ecpg-orange">{{ $flow['step'] }}</span>
                            <h3 class="mt-3 text-base font-semibold text-ecpg-navy">{{ $flow['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-gray-600">{{ $flow['text'] }}</p>
                        </div>
                    @endforeach
                </div>
                <p class="mt-8 rounded-md border border-dashed border-gray-300 bg-gray-50 p-4 text-xs leading-relaxed text-gray-500">
                    Customs coordination takes place at the appropriate regulated stages. The sequence may differ by country and shipment type.
                </p>
            </div>
        </section>

        <x-site.enquiry-form
            title="Request a Discussion."
            subtitle="Tell us your audience type and opportunity area so the ECPG GLOBAL team can route your enquiry appropriately."
        />
    </main>

    <x-site.footer />
</x-site-layout>
