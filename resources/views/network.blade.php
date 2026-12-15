@php
$africanGateways = [
    ['status' => 'Flagship concept', 'city' => 'Dar es Salaam, Tanzania', 'detail' => 'JNIA-area gateway development concept for e-commerce, courier and postal flows.'],
    ['status' => 'Future market', 'city' => 'East Africa', 'detail' => 'Potential gateway expansion subject to business case, approvals and partner readiness.'],
    ['status' => 'Future market', 'city' => 'West Africa', 'detail' => 'Potential gateway expansion subject to verified operating requirements.'],
    ['status' => 'Future market', 'city' => 'Southern Africa', 'detail' => 'Potential gateway expansion subject to market validation and regulatory context.'],
];

$collectionHubs = [
    'United Arab Emirates', 'Oman', 'China', 'India', 'Türkiye', 'United States', 'Additional strategic origins'
];
@endphp

<x-site-layout title="Network | ECPG GLOBAL" description="ECPG GLOBAL planned African gateway development and potential international collection hub network.">
    <x-site.navbar />

    <main>
        <x-site.page-hero
            title="Gateway Network"
            subtitle="Starting in Tanzania. Connecting Africa. Reaching the World through planned gateways and strategic origin hubs."
        />

        <section class="bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="grid gap-10 lg:grid-cols-2 lg:gap-14">
                    <div class="reveal">
                        <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">African gateway development</p>
                        <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                            A planned network of specialized gateways.
                        </h2>
                        <p class="mt-5 text-base leading-relaxed text-gray-600">
                            ECPG GLOBAL's flagship development focus begins in Tanzania, with future African markets to be evaluated based on verified demand, regulatory requirements, partner readiness and infrastructure feasibility.
                        </p>
                    </div>
                    <div class="reveal rounded-lg border border-dashed border-gray-300 bg-gray-50 p-6">
                        <p class="text-sm font-semibold text-ecpg-navy">Publication status</p>
                        <p class="mt-2 text-sm leading-relaxed text-gray-600">
                            Locations on this page are shown as planned or potential network directions only. They are not operating claims, concession claims or confirmations of live facilities unless expressly labelled as confirmed.
                        </p>
                    </div>
                </div>

                <div class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                    @foreach ($africanGateways as $gateway)
                        <article class="reveal rounded-lg border border-gray-200 bg-white p-6">
                            <span class="inline-flex rounded-full bg-ecpg-orange/10 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.12em] text-ecpg-orange">{{ $gateway['status'] }}</span>
                            <h3 class="mt-5 text-lg font-semibold text-ecpg-navy">{{ $gateway['city'] }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-gray-600">{{ $gateway['detail'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="bg-gray-50 py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">International collection hubs</p>
                <h2 class="mt-4 max-w-3xl text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                    Potential origin hubs for collection and consolidation.
                </h2>
                <p class="mt-5 max-w-3xl text-base leading-relaxed text-gray-600">
                    Potential hubs will be assessed for verified facilities, partner capability, trade lanes, compliance requirements and operational readiness before any public operating claim is made.
                </p>

                <div class="mt-10 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($collectionHubs as $hub)
                        <div class="reveal flex items-center gap-3 rounded-md border border-gray-200 bg-white p-5 text-sm font-semibold text-ecpg-navy">
                            <x-site.icon name="map-pin" class="h-5 w-5 shrink-0 text-ecpg-orange" />
                            {{ $hub }}
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="reveal overflow-hidden rounded-lg bg-ecpg-navy text-white lg:grid lg:grid-cols-2">
                    <div class="p-8 lg:p-12">
                        <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Inbound and outbound</p>
                        <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight sm:text-4xl">
                            Built for imports into Africa and exports from Africa.
                        </h2>
                        <p class="mt-5 text-sm leading-relaxed text-white/70">
                            The gateway model is intended to support reverse flows for African businesses exporting to global markets as well as inbound e-commerce, courier and postal flows. Regulatory processes remain with authorized entities.
                        </p>
                        <a href="/opportunities#contact" class="mt-8 inline-flex items-center gap-2 rounded-md bg-ecpg-orange px-6 py-3 text-sm font-semibold text-white hover:bg-ecpg-orange-dark">
                            Explore network opportunities
                            <x-site.icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    </div>
                    <img src="{{ asset('brand/runway-aerial.jpg') }}" alt="Airport runway viewed from above" class="h-full min-h-72 w-full object-cover" loading="lazy">
                </div>
            </div>
        </section>
    </main>

    <x-site.footer />
</x-site-layout>
