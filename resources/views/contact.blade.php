<x-site-layout title="Contact Us | ECPG GLOBAL" description="Contact ECPG GLOBAL for gateway services, route enquiries, agent registration and cross-border shipment coordination.">
    <x-site.navbar />

    <main id="main-content">
        <x-site.page-hero
            title="Let&rsquo;s Connect"
            subtitle="Contact ECPG GLOBAL to discuss gateway services, international shipment coordination or partnership opportunities."
        />

        <section class="bg-white py-20 lg:py-28">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="grid items-start gap-10 lg:grid-cols-2 lg:gap-16">
                    <div>
                        <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Customer &amp; Service Enquiries</p>
                        <h2 class="mt-4 text-2xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-3xl">
                            Need help with an import, export, consolidation or gateway service request?
                        </h2>
                        <p class="mt-4 text-base leading-relaxed text-gray-600">
                            Tell us what you need and our team will review your enquiry.
                        </p>

                        <div class="mt-8 space-y-4">
                            <p class="flex items-center gap-3 text-sm text-gray-600">
                                <x-site.icon name="map-pin" class="w-4 h-4 shrink-0 text-ecpg-orange" />
                                Dar es Salaam, Tanzania
                            </p>
                            <p class="flex items-center gap-3 text-sm text-gray-600">
                                <x-site.icon name="mail" class="w-4 h-4 shrink-0 text-ecpg-orange" />
                                <a href="mailto:{{ \App\Models\SiteSetting::value('contact.email', 'info@ecpgglobal.com') }}" class="transition-colors hover:text-ecpg-orange">{{ \App\Models\SiteSetting::value('contact.email', 'info@ecpgglobal.com') }}</a>
                            </p>
                            <p class="flex items-center gap-3 text-sm text-gray-600">
                                <x-site.icon name="phone" class="w-4 h-4 shrink-0 text-ecpg-orange" />
                                <a href="tel:{{ \App\Models\SiteSetting::value('contact.phone_tel', '+255747007587') }}" class="transition-colors hover:text-ecpg-orange">{{ \App\Models\SiteSetting::value('contact.phone', '+255 747 007 587') }}</a>
                            </p>
                        </div>
                    </div>

                    <div class="reveal rounded-lg border border-gray-200 bg-gray-50 p-7 sm:p-9">
                        <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Direct routes</p>
                        <div class="mt-6 space-y-4">
                            <a href="{{ route('portal') }}" class="flex items-center justify-between gap-4 rounded-md border border-gray-200 bg-white p-4 transition-all hover:border-ecpg-orange">
                                <span class="text-sm font-semibold text-ecpg-navy">Access Service Portal</span>
                                <x-site.icon name="arrow-right" class="h-4 w-4 shrink-0 text-ecpg-orange" />
                            </a>
                            <a href="{{ route('portal') }}#service-request" class="flex items-center justify-between gap-4 rounded-md border border-gray-200 bg-white p-4 transition-all hover:border-ecpg-orange">
                                <span class="text-sm font-semibold text-ecpg-navy">Request a Gateway Service</span>
                                <x-site.icon name="arrow-right" class="h-4 w-4 shrink-0 text-ecpg-orange" />
                            </a>
                            <a href="/partnerships#partnership-enquiry" class="flex items-center justify-between gap-4 rounded-md border border-gray-200 bg-white p-4 transition-all hover:border-ecpg-orange">
                                <span class="text-sm font-semibold text-ecpg-navy">Partner With Us</span>
                                <x-site.icon name="arrow-right" class="h-4 w-4 shrink-0 text-ecpg-orange" />
                            </a>
                            <a href="/partnerships/cargo-agents" class="flex items-center justify-between gap-4 rounded-md border border-gray-200 bg-white p-4 transition-all hover:border-ecpg-orange">
                                <span class="text-sm font-semibold text-ecpg-navy">Register as a Cargo Agent</span>
                                <x-site.icon name="arrow-right" class="h-4 w-4 shrink-0 text-ecpg-orange" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <x-site.contact-message-form />
    </main>

    <x-site.footer />
</x-site-layout>
