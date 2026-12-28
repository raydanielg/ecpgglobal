<x-site-layout
    title="ECPG GLOBAL | E-Commerce Courier Postal Gateway"
    description="ECPG GLOBAL services are available now in Dar es Salaam, Tanzania. Access our service portal for gateway services as we expand to other regions."
>
    <x-site.navbar />

    <main id="main-content">
        {{-- 1. Hero — identity, available-now status, portal entry --}}
        <x-site.hero />

        {{-- 2. Choose Your Gateway Service — six service cards --}}
        <x-site.service-cards />

        {{-- 3. Our Business — four pillars → /business --}}
        <x-site.challenges />

        {{-- 4. Who We Serve — customer & partner groups → /solutions --}}
        <x-site.intro />

        {{-- 5. Connecting Markets — network preview → /network --}}
        <x-site.infra-showcase />

        {{-- 6. Partnerships — Your Business. Your Customers. Our Infrastructure. --}}
        <x-site.cta />
    </main>

    <x-site.footer />
</x-site-layout>
