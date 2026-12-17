<x-site-layout title="Contact | ECPG GLOBAL" description="Contact the ECPG GLOBAL team for commercial partnerships, institutional engagement, technology integration or shipment-related enquiries.">
    <x-site.navbar />

    <main>
        <x-site.page-hero
            title="Let&rsquo;s Connect."
            subtitle="For commercial partnerships, institutional engagement, technology integration or gateway development, contact our team. For shipment-related enquiries, use Access Our Services or the individual enquiry route until the operating portal is live."
        />

        <section class="bg-white py-20 lg:py-28">
            <div class="mx-auto grid max-w-7xl gap-6 px-6 sm:grid-cols-2 lg:grid-cols-4 lg:px-8">
                <div class="reveal rounded-lg border border-gray-200 p-8">
                    <x-site.icon name="map-pin" class="w-7 h-7 text-ecpg-orange" />
                    <h3 class="mt-4 text-base font-semibold text-ecpg-navy">Location</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                        Dar es Salaam, Tanzania<br>International Connectivity
                    </p>
                </div>
                <div class="reveal rounded-lg border border-gray-200 p-8">
                    <x-site.icon name="mail" class="w-7 h-7 text-ecpg-orange" />
                    <h3 class="mt-4 text-base font-semibold text-ecpg-navy">Email</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                        <a href="mailto:info@ecpgglobal.com" class="hover:text-ecpg-orange">info@ecpgglobal.com</a>
                    </p>
                </div>
                <div class="reveal rounded-lg border border-gray-200 p-8">
                    <x-site.icon name="phone" class="w-7 h-7 text-ecpg-orange" />
                    <h3 class="mt-4 text-base font-semibold text-ecpg-navy">Phone</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                        <a href="tel:+255747007587" class="hover:text-ecpg-orange">+255 747 007 587</a><br>
                        <span class="text-xs text-gray-400">Tanzania</span>
                    </p>
                </div>
                <div class="reveal rounded-lg border border-gray-200 p-8">
                    <x-site.icon name="layers" class="w-7 h-7 text-ecpg-orange" />
                    <h3 class="mt-4 text-base font-semibold text-ecpg-navy">Enquiry Routes</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                        Corporate &amp; institutional enquiries use the first form below; individual
                        shipment enquiries use the service enquiry form.
                    </p>
                </div>
            </div>
        </section>

        <div id="corporate-enquiry" class="scroll-mt-24">
            <x-site.enquiry-form
                title="Corporate & Institutional Enquiries."
                subtitle="Commercial partnerships, institutional engagement, technology integration or gateway development — tell us your stakeholder type and area of interest."
            />
        </div>

        <x-site.service-enquiry-form />
    </main>

    <x-site.footer />
</x-site-layout>
