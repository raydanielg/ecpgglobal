<x-site-layout title="About ECPG GLOBAL | ECPG GLOBAL" description="ECPG GLOBAL is a specialized strategic trade infrastructure project connecting Africa with international e-commerce, courier and postal networks.">
    <x-site.navbar />

    <main>
        <x-site.page-hero
            title="About ECPG GLOBAL"
            subtitle="A specialized strategic trade infrastructure project connecting Africa with international markets."
        />

        <section id="who-we-are" class="scroll-mt-24 bg-white py-20 lg:py-28">
            <div class="mx-auto grid max-w-7xl items-center gap-14 px-6 lg:grid-cols-2 lg:gap-20 lg:px-8">
                <div class="reveal">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Who We Are</p>
                    <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                        Independent gateway infrastructure for connected trade.
                    </h2>
                    <p class="mt-6 text-base leading-relaxed text-gray-600">
                        ECPG GLOBAL is a specialized strategic trade infrastructure project conceived and initiated by Xerin Group Limited through its subsidiary, Xerin Logistics Limited. The initiative is designed to connect Africa with international e-commerce, courier and postal networks through specialized physical gateways, international collection and consolidation hubs, and integrated digital infrastructure. Its purpose is to enable trade participants to collaborate and grow, not to capture partner customers.
                    </p>
                    <a href="https://www.xeringroup.com" target="_blank" rel="noopener" class="mt-8 inline-flex items-center gap-2 rounded-md border border-gray-200 px-5 py-3 text-sm font-semibold text-ecpg-navy transition-colors hover:border-ecpg-orange hover:text-ecpg-orange">
                        Visit Xerin Group
                        <x-site.icon name="arrow-right" class="w-4 h-4" />
                        <span class="sr-only">(opens in new tab)</span>
                    </a>
                </div>
                <div class="reveal overflow-hidden rounded-lg">
                    <img src="{{ asset('brand/airport-apron.jpg') }}" alt="Aerial view of an airport apron with aircraft" class="aspect-[4/3] w-full object-cover" loading="lazy">
                </div>
            </div>
        </section>

        <section id="vision" class="scroll-mt-24 bg-gray-50 py-20 lg:py-28">
            <div class="mx-auto grid max-w-7xl gap-6 px-6 lg:grid-cols-2 lg:px-8">
                <div class="reveal rounded-lg border border-gray-200 bg-white p-8">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Vision</p>
                    <h3 class="mt-4 text-xl font-semibold text-ecpg-navy">Our Vision</h3>
                    <p class="mt-3 text-sm leading-relaxed text-gray-600">
                        To build a globally connected network of specialized trade gateways serving African and international markets.
                    </p>
                </div>
                <div class="reveal rounded-lg border border-gray-200 bg-white p-8">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Mission</p>
                    <h3 class="mt-4 text-xl font-semibold text-ecpg-navy">Our Mission</h3>
                    <p class="mt-3 text-sm leading-relaxed text-gray-600">
                        To simplify cross-border trade by connecting physical infrastructure, digital systems and participants through transparent, efficient gateway processes.
                    </p>
                </div>
            </div>
        </section>

        <section id="neutral-access" class="scroll-mt-24 bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="reveal rounded-lg bg-ecpg-navy p-8 text-white lg:p-12">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Neutral access principles</p>
                    <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight sm:text-4xl">
                        Designed for partners, not to replace them.
                    </h2>
                    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ([
                            'Partner-generated customers remain with their referring company.',
                            'Confidential partner information is protected and access is restricted.',
                            'Participation criteria and service responsibilities should be transparent.',
                            'Customer data sharing requires consent and appropriate handling controls.',
                            'Gateway access is intended to be fair, structured and rules-based.',
                            'Formal commitments remain subject to management and legal approval.',
                        ] as $principle)
                            <div class="rounded-md border border-white/10 bg-white/5 p-4 text-sm leading-relaxed text-white/75">
                                {{ $principle }}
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
