@php
$concept = 'rounded-full bg-ecpg-orange px-3 py-1 font-mono text-[10px] uppercase tracking-[0.14em] text-white';
$multimodal = [
    ['mode' => 'Sea-to-Air / Air-to-Sea', 'purpose' => 'Combine maritime and air connections where handling, timing and routing justify it.'],
    ['mode' => 'Air-to-Rail / Rail-to-Air', 'purpose' => 'Connect airport gateways with approved inland rail corridors.'],
    ['mode' => 'Air-to-Road / Air-to-Air', 'purpose' => 'Support domestic and regional feeder, transit and onward movement.'],
];
@endphp

<x-site-layout title="Infrastructure | ECPG GLOBAL" description="Purpose-designed specialized gateway infrastructure — physical processing facilities and interoperable digital systems for e-commerce, courier and postal trade.">
    <x-site.navbar />

    <main>
        <x-site.page-hero
            title="Infrastructure"
            subtitle="Purpose-designed gateway infrastructure for e-commerce, courier and postal trade."
        />

        {{-- Overview --}}
        <section class="bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="max-w-2xl">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Overview</p>
                    <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                        Purpose-Designed Gateway Infrastructure.
                    </h2>
                    <p class="mt-5 text-base leading-relaxed text-gray-600">
                        New facilities or upgrades to existing infrastructure combine processing
                        equipment, designated handling areas, secure digital workflows and
                        authorized partner interfaces.
                    </p>
                </div>

                {{-- Multimodal concept --}}
                <div class="reveal mt-12 rounded-lg border border-gray-200 bg-gray-50 p-6 lg:p-8" role="img" aria-label="Conceptual model: air, sea, rail and road connections feed a specialized ECPG GLOBAL gateway for receiving, processing, sorting and documented handover, connecting domestic, regional and international flows.">
                    <div class="grid grid-cols-2 gap-3 text-center sm:grid-cols-4">
                        <div class="rounded-md bg-white p-3 text-[11px] font-semibold uppercase tracking-[0.1em] text-ecpg-navy">Air — airport cargo</div>
                        <div class="rounded-md bg-white p-3 text-[11px] font-semibold uppercase tracking-[0.1em] text-ecpg-navy">Sea — port transfer</div>
                        <div class="rounded-md bg-white p-3 text-[11px] font-semibold uppercase tracking-[0.1em] text-ecpg-navy">Rail — inland connection</div>
                        <div class="rounded-md bg-white p-3 text-[11px] font-semibold uppercase tracking-[0.1em] text-ecpg-navy">Road — road feeder</div>
                    </div>
                    <div class="my-4 rounded-md border-2 border-ecpg-orange bg-ecpg-navy p-5 text-center">
                        <p class="text-sm font-bold text-white">ECPG GLOBAL</p>
                        <p class="mt-1 text-xs text-white/70">E-Commerce | Courier &amp; Express | Postal Mail &amp; EMS</p>
                        <p class="mt-1 text-[11px] uppercase tracking-[0.14em] text-ecpg-orange">Receiving • Processing • Sorting • Documented handover</p>
                    </div>
                    <div class="grid grid-cols-1 gap-3 text-center sm:grid-cols-3">
                        <div class="rounded-md bg-white p-3 text-[11px] font-semibold uppercase tracking-[0.1em] text-ecpg-navy">Domestic delivery &amp; fulfilment</div>
                        <div class="rounded-md bg-white p-3 text-[11px] font-semibold uppercase tracking-[0.1em] text-ecpg-navy">Regional transit &amp; connections</div>
                        <div class="rounded-md bg-white p-3 text-[11px] font-semibold uppercase tracking-[0.1em] text-ecpg-navy">International export &amp; onward routes</div>
                    </div>
                    <p class="mt-4 text-[11px] leading-relaxed text-gray-500">
                        Conceptual model — specialized gateway processing may connect with air, sea, rail and road feeder or onward services where authorized and feasible. Not a claim that all modes are live.
                    </p>
                </div>

                <div class="mt-12 grid gap-6 sm:grid-cols-2">
                    <div class="reveal rounded-lg border border-gray-200 bg-white p-7">
                        <x-site.icon name="warehouse" class="w-7 h-7 text-ecpg-orange" />
                        <h3 class="mt-4 text-base font-semibold text-ecpg-navy">Physical Gateway Infrastructure</h3>
                        <p class="mt-2 text-sm leading-relaxed text-gray-600">
                            Dedicated areas for receiving, screening, sorting, labelling, documentation,
                            storage where appropriate, and documented handover or dispatch.
                        </p>
                    </div>
                    <div class="reveal rounded-lg border border-gray-200 bg-white p-7">
                        <x-site.icon name="cpu" class="w-7 h-7 text-ecpg-orange" />
                        <h3 class="mt-4 text-base font-semibold text-ecpg-navy">Digital Gateway Infrastructure</h3>
                        <p class="mt-2 text-sm leading-relaxed text-gray-600">
                            Interoperable shipment records, processing workflows, partner interfaces
                            and authorized stakeholder connectivity.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Global Cargo Connectivity --}}
        <section class="bg-gray-50 py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="reveal max-w-3xl rounded-lg bg-ecpg-navy p-8 text-white lg:p-12">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Global Cargo Connectivity</p>
                    <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight sm:text-4xl">
                        Receive from any international origin.
                    </h2>
                    <p class="mt-5 text-sm leading-relaxed text-white/75">
                        ECPG GLOBAL is designed to receive and process e-commerce, courier and postal
                        shipments from any international origin, regardless of whether an ECPG
                        collection hub is present in the country of origin. Through airline
                        connectivity, authorized ground handling arrangements and digital
                        integration, eligible shipments can be transferred directly from aircraft
                        arrival to ECPG GLOBAL facilities for processing and onward distribution,
                        subject to applicable approvals.
                    </p>
                </div>
            </div>
        </section>

        {{-- Flagship Gateway --}}
        <section class="bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="grid items-center gap-10 lg:grid-cols-2">
                    <div class="reveal">
                        <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Flagship Gateway</p>
                        <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                            Dar es Salaam, Tanzania.
                        </h2>
                        <p class="mt-5 text-base leading-relaxed text-gray-600">
                            Our flagship gateway at Julius Nyerere International Airport forms the
                            foundation of our specialized gateway network, designed to support
                            e-commerce, courier and postal trade flows.
                        </p>
                        <p class="mt-5 inline-flex rounded-full border border-amber-300 bg-amber-50 px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.12em] text-amber-700">
                            In development — service commencement subject to required approvals
                        </p>
                    </div>
                    <div class="reveal group relative overflow-hidden rounded-lg">
                        <img src="{{ \App\Support\Media::src('infrastructure.concept') }}" alt="{{ \App\Support\Media::alt('infrastructure.concept') }}" width="{{ \App\Support\Media::get('infrastructure.concept')['width'] }}" height="{{ \App\Support\Media::get('infrastructure.concept')['height'] }}" class="aspect-[16/10] w-full object-cover transition-transform duration-700 group-hover:scale-105" loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-ecpg-navy/90 via-ecpg-navy/20 to-transparent"></div>
                        <div class="absolute bottom-0 p-7">
                            <span class="{{ $concept }}">Concept visualization</span>
                            <p class="mt-3 text-sm text-white/80">Proposed gateway facility concept — not a photograph of completed works.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Multimodal connectivity --}}
        <section class="bg-gray-50 py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Multimodal Connectivity</p>
                <h2 class="mt-4 max-w-3xl text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                    Beyond the Airport Gateway.
                </h2>
                <p class="mt-5 max-w-3xl text-base leading-relaxed text-gray-600">
                    Our long-term infrastructure strategy is to connect these specialized shipment
                    flows with maritime, rail and road networks for efficient feeder, transit and
                    onward distribution across national and regional trade corridors.
                </p>

                <div class="mt-10 overflow-hidden rounded-lg border border-gray-200 bg-white">
                    @foreach ($multimodal as $row)
                        <div class="reveal grid gap-2 border-b border-gray-100 px-6 py-5 last:border-b-0 sm:grid-cols-3 sm:gap-6">
                            <p class="text-sm font-semibold text-ecpg-navy">{{ $row['mode'] }}</p>
                            <p class="text-sm leading-relaxed text-gray-600 sm:col-span-2">{{ $row['purpose'] }}</p>
                        </div>
                    @endforeach
                </div>
                <p class="mt-4 text-xs leading-relaxed text-gray-500">
                    Future multimodal links are strategic capabilities, not confirmed live routes.
                </p>
            </div>
        </section>

        <x-site.cta />
    </main>

    <x-site.footer />
</x-site-layout>
