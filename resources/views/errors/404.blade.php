<x-site-layout title="Page Not Found | ECPG GLOBAL" description="The page you are looking for may have moved or is no longer available.">
    <x-site.navbar />

    <main id="main-content" class="relative flex min-h-svh items-center justify-center overflow-hidden bg-ecpg-navy px-6">
        <div class="absolute inset-0">
            <img src="{{ asset('brand/runway-aerial.jpg') }}" alt="" class="h-full w-full object-cover opacity-10">
            <div class="absolute inset-0 bg-gradient-to-b from-ecpg-navy/60 to-ecpg-navy"></div>
        </div>

        <div class="relative z-10 text-center">
            <img src="{{ asset('brand/logo.png') }}" alt="ECPG GLOBAL" class="mx-auto h-12 w-auto rounded-md bg-white px-3 py-2">
            <h1 class="mt-10 text-3xl font-medium text-white sm:text-4xl">Page Not Found</h1>
            <p class="mx-auto mt-3 max-w-md text-sm text-white/60">
                The page you are looking for may have moved or is no longer available.
            </p>
            <div class="mt-8 flex flex-col items-center justify-center gap-4 sm:flex-row">
                <a href="/" class="inline-flex items-center gap-2 rounded-md bg-ecpg-orange px-7 py-3 text-sm font-semibold text-white hover:bg-ecpg-orange-dark transition-colors">
                    Back to Home
                </a>
                <a href="/contact" class="inline-flex items-center gap-2 rounded-md border border-white/30 px-7 py-3 text-sm font-semibold text-white hover:bg-white/10 transition-colors">
                    Contact Us
                </a>
            </div>
        </div>
    </main>
</x-site-layout>
