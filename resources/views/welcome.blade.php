<x-site-layout>
    <x-site.navbar />

    <main>
        {{-- 1. Hero — the only full brand definition --}}
        <x-site.hero />

        {{-- 2. Value proposition --}}
        <x-site.intro />

        {{-- 3. Our Business — four pillars → /business --}}
        <x-site.challenges />

        {{-- 4. Industries We Serve — three sectors → /solutions --}}
        <x-site.solutions />

        {{-- 5. Flagship / network preview → /network --}}
        <x-site.infra-showcase />

        {{-- 6. Closing CTA + partner enquiry --}}
        <x-site.cta />

        <x-site.enquiry-form
            title="Partner With Us."
            subtitle="Tell us about your organisation and the gateway services you are interested in — our team will route your enquiry appropriately."
        />
    </main>

    <x-site.footer />
</x-site-layout>
