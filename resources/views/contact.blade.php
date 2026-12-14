<x-site-layout>
    <x-site.navbar />

    <main>
        <x-site.page-hero
            title="Contact Us"
            subtitle="Connect with the ECPG GLOBAL team for partnership and collaboration enquiries."
        />

        <section class="bg-white py-20 lg:py-28">
            <div class="mx-auto grid max-w-7xl gap-12 px-6 lg:grid-cols-3 lg:px-8">
                <div class="reveal rounded-lg border border-gray-200 p-8">
                    <x-site.icon name="map-pin" class="w-7 h-7 text-ecpg-orange" />
                    <h3 class="mt-4 text-base font-semibold text-ecpg-navy">Location</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                        Dar es Salaam, Tanzania<br>International Connectivity
                    </p>
                </div>
                <div class="reveal rounded-lg border border-gray-200 p-8">
                    <x-site.icon name="globe" class="w-7 h-7 text-ecpg-orange" />
                    <h3 class="mt-4 text-base font-semibold text-ecpg-navy">Corporate Links</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                        <a href="https://www.xeringroup.com" target="_blank" rel="noopener" class="hover:text-ecpg-orange">www.xeringroup.com</a><br>
                        <a href="https://www.xerinmarket.com" target="_blank" rel="noopener" class="hover:text-ecpg-orange">www.xerinmarket.com</a>
                    </p>
                </div>
                <div class="reveal rounded-lg border border-gray-200 p-8">
                    <x-site.icon name="send" class="w-7 h-7 text-ecpg-orange" />
                    <h3 class="mt-4 text-base font-semibold text-ecpg-navy">Partnership Enquiries</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                        Use the form below — our team reviews every enquiry personally and responds promptly.
                    </p>
                </div>
            </div>
        </section>

        <x-site.enquiry-form
            title="Send Us a Message."
            subtitle="Whether it's a partnership, collaboration or general enquiry — we'd like to hear from you."
        />
    </main>

    <x-site.footer />
</x-site-layout>
