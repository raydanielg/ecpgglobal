<x-site-layout title="About ECPG GLOBAL | ECPG GLOBAL" description="ECPG GLOBAL is a strategic trade infrastructure initiative headquartered in Dar es Salaam, Tanzania — developing the E-Commerce, Courier and Postal Gateway for cross-border commerce.">
    <x-site.navbar />

    <main>
        <x-site.page-hero
            title="About ECPG GLOBAL"
            subtitle="A strategic trade infrastructure initiative connecting Africa with international markets."
        />

        <section id="who-we-are" class="scroll-mt-24 bg-white py-20 lg:py-28">
            <div class="mx-auto grid max-w-7xl items-center gap-14 px-6 lg:grid-cols-2 lg:gap-20 lg:px-8">
                <div class="reveal">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Who We Are</p>
                    <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                        E-Commerce, Courier and Postal Gateway.
                    </h2>
                    <p class="mt-6 text-base leading-relaxed text-gray-600">
                        ECPG GLOBAL is a strategic trade infrastructure initiative developed by
                        <strong class="font-semibold text-ecpg-navy">Xerin Logistics Limited</strong>,
                        within <strong class="font-semibold text-ecpg-navy">Xerin Group Limited</strong>.
                    </p>
                    <p class="mt-4 text-base leading-relaxed text-gray-600">
                        The initiative combines specialised airport gateway infrastructure, digital
                        technology and international logistics connectivity to address the evolving
                        requirements of cross-border commerce — starting with our flagship development
                        at Julius Nyerere International Airport, Dar es Salaam.
                    </p>
                </div>
                <div class="reveal overflow-hidden rounded-lg">
                    <img src="{{ asset('brand/airport-apron.jpg') }}" alt="Aerial view of an airport apron with aircraft" class="aspect-[4/3] w-full object-cover" loading="lazy">
                </div>
            </div>
        </section>

        <section id="structure" class="scroll-mt-24 bg-gray-50 py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Our Corporate Group</p>
                <div class="mt-8 grid gap-6 lg:grid-cols-2">
                    <div class="reveal rounded-lg border border-gray-200 bg-white p-8">
                        <x-site.icon name="building" class="w-8 h-8 text-ecpg-orange" />
                        <h3 class="mt-5 text-xl font-semibold text-ecpg-navy">Xerin Logistics Limited</h3>
                        <p class="mt-3 text-sm leading-relaxed text-gray-600">
                            The developing company behind ECPG GLOBAL — responsible for shaping
                            the gateway concept, building strategic partnerships and driving the
                            initiative's implementation.
                        </p>
                        <a href="https://www.xeringroup.com" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-2 text-sm font-medium text-ecpg-orange hover:text-ecpg-orange-dark">
                            www.xeringroup.com <x-site.icon name="arrow-right" class="w-4 h-4" />
                        </a>
                    </div>
                    <div class="reveal rounded-lg border border-gray-200 bg-white p-8">
                        <x-site.icon name="layers" class="w-8 h-8 text-ecpg-orange" />
                        <h3 class="mt-5 text-xl font-semibold text-ecpg-navy">Xerin Market</h3>
                        <p class="mt-3 text-sm leading-relaxed text-gray-600">
                            A digital commerce platform within the wider Xerin ecosystem — supporting
                            marketplace access, online trade visibility and future digital commerce
                            opportunities connected to the gateway initiative.
                        </p>
                        <a href="https://www.xerinmarket.com" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-2 text-sm font-medium text-ecpg-orange hover:text-ecpg-orange-dark">
                            www.xerinmarket.com <x-site.icon name="arrow-right" class="w-4 h-4" />
                        </a>
                    </div>
                </div>

                <div id="leadership" class="reveal mt-6 scroll-mt-24 rounded-lg border border-gray-200 bg-white p-8">
                    <x-site.icon name="landmark" class="w-8 h-8 text-ecpg-orange" />
                    <h3 class="mt-5 text-xl font-semibold text-ecpg-navy">Leadership &amp; Oversight</h3>
                    <p class="mt-3 max-w-3xl text-sm leading-relaxed text-gray-600">
                        ECPG GLOBAL is led by the leadership of Xerin Logistics Limited under the
                        strategic oversight of Xerin Group Limited. Formal governance, compliance
                        and reporting structures apply as the initiative progresses from development
                        into implementation — see our
                        <a href="{{ route('legal.corporate-governance') }}" class="font-medium text-ecpg-navy underline underline-offset-2">Corporate Governance</a>
                        statement.
                    </p>
                </div>
            </div>
        </section>

        <section id="vision" class="scroll-mt-24 bg-white py-20 lg:py-28">
            <div class="mx-auto grid max-w-7xl gap-12 px-6 lg:grid-cols-3 lg:px-8">
                <div class="reveal">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Vision</p>
                    <h3 class="mt-4 text-xl font-semibold text-ecpg-navy">Our Vision</h3>
                    <p class="mt-3 text-sm leading-relaxed text-gray-600">
                        To build an internationally connected network of specialised physical and
                        digital trade gateways that enables businesses, logistics providers and
                        consumers to participate more efficiently in global commerce.
                    </p>
                </div>
                <div class="reveal">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Mission</p>
                    <h3 class="mt-4 text-xl font-semibold text-ecpg-navy">Our Mission</h3>
                    <p class="mt-3 text-sm leading-relaxed text-gray-600">
                        To simplify cross-border trade by bringing physical gateway infrastructure,
                        logistics operations and digital connectivity together — making international
                        commerce faster, more transparent and more accessible.
                    </p>
                </div>
                <div class="reveal">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Values</p>
                    <h3 class="mt-4 text-xl font-semibold text-ecpg-navy">Our Corporate Values</h3>
                    <ul class="mt-3 space-y-2 text-sm leading-relaxed text-gray-600">
                        <li class="flex gap-2"><span class="text-ecpg-orange">—</span> Integrity in every engagement</li>
                        <li class="flex gap-2"><span class="text-ecpg-orange">—</span> Partnership before transactions</li>
                        <li class="flex gap-2"><span class="text-ecpg-orange">—</span> Infrastructure built for the long term</li>
                        <li class="flex gap-2"><span class="text-ecpg-orange">—</span> Regional roots, international standards</li>
                    </ul>
                </div>
            </div>

            <div class="mx-auto mt-16 max-w-7xl px-6 lg:px-8">
                <div class="reveal rounded-lg bg-ecpg-navy p-10 text-center lg:p-14">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Our Strategic Approach</p>
                    <p class="mx-auto mt-4 max-w-2xl text-lg font-medium leading-relaxed text-white">
                        Starting in Tanzania. Connecting Africa. Reaching the World — one specialised
                        gateway at a time, developed with partners who share our long-term vision.
                    </p>
                </div>
            </div>
        </section>

        <x-site.cta />
    </main>

    <x-site.footer />
</x-site-layout>
