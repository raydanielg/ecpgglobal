<x-site-layout title="Contact | ECPG GLOBAL" description="Contact the ECPG GLOBAL corporate office in Dar es Salaam, Tanzania.">
    <x-site.navbar />

    <main>
        <x-site.page-hero
            title="Contact Us"
            subtitle="Connect with the ECPG GLOBAL team for partnership and collaboration enquiries."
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
                    <x-site.icon name="globe" class="w-7 h-7 text-ecpg-orange" />
                    <h3 class="mt-4 text-base font-semibold text-ecpg-navy">Corporate Links</h3>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                        <a href="https://www.xeringroup.com" target="_blank" rel="noopener" class="hover:text-ecpg-orange">www.xeringroup.com</a><br>
                        <a href="https://www.xerinmarket.com" target="_blank" rel="noopener" class="hover:text-ecpg-orange">www.xerinmarket.com</a>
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
