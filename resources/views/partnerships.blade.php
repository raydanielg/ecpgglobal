@php
$stakeholders = [
    [
        'icon' => 'shopping-bag',
        'slug' => 'marketplaces-sellers',
        'title' => 'Global Marketplaces & Sellers',
        'type' => 'Marketplace or seller',
        'text' => 'Reach new African markets. Use origin collection, consolidation and destination gateway services to connect orders with qualified logistics and delivery networks. Use your existing logistics partners or qualified providers to expand without duplicating infrastructure. Keep checkout, product payments and customer relationships in your own ecosystem.',
        'cta' => 'Explore Marketplace Partnerships',
    ],
    [
        'icon' => 'zap',
        'slug' => 'courier-express-operators',
        'title' => 'Courier & Express Operators',
        'type' => 'Courier or express operator',
        'text' => 'Protect speed, control and service quality. Access dedicated express processing, coordinated bulk handover, digital shipment records and shared capacity where agreed. Use selected infrastructure without duplicating your own sorting, distribution or existing courier arrangements.',
        'cta' => 'Connect Your Courier Network',
    ],
    [
        'icon' => 'plane',
        'slug' => 'airlines-air-cargo',
        'title' => 'Airlines & Air Cargo Operators',
        'type' => 'Airline or air cargo operator',
        'text' => 'Build stronger cargo flows. Connect to consolidated e-commerce, courier and postal shipment demand, coordinated origin hubs, documented cargo handovers and potential new trade corridors, supporting shipment visibility and capacity utilization.',
        'cta' => 'Discuss Airline Connectivity',
    ],
    [
        'icon' => 'warehouse',
        'slug' => 'cargo-logistics',
        'title' => 'Cargo & Logistics Companies',
        'type' => 'Cargo or logistics company',
        'text' => 'Extend your network without replacing it. Smaller operators can access origin collection, consolidation and gateway processing; established companies can select specific processing, handover, digital or onward-delivery services while retaining their own carriers and customers.',
        'cta' => 'Become a Logistics Partner',
    ],
    [
        'icon' => 'mail',
        'slug' => 'postal-ems-operators',
        'title' => 'Postal & EMS Operators',
        'type' => 'Postal or EMS operator',
        'text' => 'Connect postal mail flows. Access specialized processing, documented handovers and connectivity with authorized postal and delivery networks.',
        'cta' => 'Connect Your Postal Network',
    ],
    [
        'icon' => 'building',
        'slug' => 'governments-airports',
        'title' => 'Governments & Airport Authorities',
        'type' => 'Government or airport authority',
        'text' => 'Develop a specialized trade gateway. ECPG seeks to partner with governments and airport authorities to develop, upgrade and operate dedicated infrastructure for e-commerce, courier and postal mail. Shared facilities and coordinated digital workflows can strengthen trade facilitation, gateway efficiency and international connectivity.',
        'cta' => 'Request Institutional Engagement',
        'benefits' => ['Modernized gateway infrastructure', 'Private-sector participation', 'Potential additional airport revenues', 'More coordinated shipment processing', 'Stronger trade corridors and airport competitiveness'],
    ],
    [
        'icon' => 'landmark',
        'slug' => 'business-customers',
        'title' => 'B2B Customers / Businesses',
        'type' => 'Business customer',
        'text' => 'Connect your business to international markets. Find approved marketplaces, suppliers, logistics providers and authorized clearing and forwarding partners through the service portal. Coordinate sourcing, imports, exports and shipment handovers according to your requirements.',
        'cta' => 'Access Business Services',
        'cta_url' => '/contact#corporate-enquiry',
    ],
    [
        'icon' => 'package',
        'slug' => 'individual-customers',
        'title' => 'B2C Customers / Individuals',
        'type' => 'Individual customer',
        'text' => 'Shop and ship across borders with confidence. Discover available marketplaces and qualified service providers through the approved portal. Make purchases with the selected marketplace or supplier and arrange eligible shipment services through ECPG’s connected network. Use clear service options and tracking once activated.',
        'cta' => 'Access Our Services',
        'cta_url' => '/contact#service-enquiry',
    ],
    [
        'icon' => 'cpu',
        'slug' => 'infrastructure-technology',
        'title' => 'Infrastructure & Technology Partners',
        'type' => 'Infrastructure or technology partner',
        'text' => 'Collaborate on scalable gateway infrastructure. Explore approved opportunities to develop facilities, equipment and interoperable digital systems supporting specialized shipment processing.',
        'cta' => 'Discuss Strategic Collaboration',
    ],
];
@endphp

<x-site-layout title="Partnerships | ECPG GLOBAL" description="Your Business. Your Customers. Our Infrastructure — stakeholder-specific partnership opportunities with ECPG GLOBAL.">
    <x-site.navbar />

    <main>
        <x-site.page-hero
            title="Partnerships"
            subtitle="Your Business. Your Customers. Our Infrastructure."
        />

        <section class="bg-white pt-14 pb-4 lg:pt-20">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <p class="max-w-3xl text-base leading-relaxed text-gray-600">
                    Access the gateway services your business needs while retaining your customers,
                    commercial relationships and operating model.
                </p>
            </div>
        </section>

        <section id="stakeholders" class="scroll-mt-24 bg-white py-14 lg:py-20">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($stakeholders as $s)
                        <article id="{{ $s['slug'] }}" class="reveal flex h-full scroll-mt-28 flex-col rounded-lg border border-gray-200 bg-white p-7 transition-all hover:border-ecpg-orange hover:shadow-md">
                            <x-site.icon :name="$s['icon']" class="h-8 w-8 text-ecpg-orange" />
                            <h2 class="mt-5 text-lg font-semibold leading-snug text-ecpg-navy">{{ $s['title'] }}</h2>
                            <p class="mt-3 flex-1 text-sm leading-relaxed text-gray-600">{{ $s['text'] }}</p>
                            @if (! empty($s['benefits']))
                                <ul class="mt-4 space-y-1.5">
                                    @foreach ($s['benefits'] as $benefit)
                                        <li class="flex gap-2 text-xs leading-relaxed text-gray-600">
                                            <span class="text-ecpg-orange">—</span>{{ $benefit }}
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                            <a href="{{ $s['cta_url'] ?? ('?stakeholder='.urlencode($s['type']).'#contact') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-ecpg-orange hover:text-ecpg-orange-dark">
                                {{ $s['cta'] }}
                                <x-site.icon name="arrow-right" class="h-4 w-4" />
                            </a>
                        </article>
                    @endforeach
                </div>

                <p class="mt-8 rounded-md border border-dashed border-gray-300 bg-gray-50 p-4 text-xs leading-relaxed text-gray-500">
                    Benefits described are intended outcomes, not guarantees. Formal arrangements are
                    subject to approval and agreement.
                </p>
            </div>
        </section>

        <x-site.enquiry-form
            title="Partner With Us."
            subtitle="Tell us your stakeholder type and area of interest so the ECPG GLOBAL team can route your enquiry appropriately."
        />
    </main>

    <x-site.footer />
</x-site-layout>
