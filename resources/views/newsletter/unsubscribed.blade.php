<x-site-layout>
    <x-site.navbar />

    <main class="mx-auto max-w-xl px-6 py-32 lg:px-8 lg:py-40">
        <h1 class="text-3xl font-medium tracking-tight text-ecpg-navy sm:text-4xl">You've been unsubscribed.</h1>
        <p class="mt-2 font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">ECPG GLOBAL</p>

        <p class="mt-6 text-sm leading-relaxed text-gray-600">
            <strong class="text-ecpg-navy">{{ $subscriber->email }}</strong> will no longer receive
            corporate updates from ECPG GLOBAL. You can resubscribe at any time using the
            subscription form in our website footer.
        </p>

        <a href="{{ route('home') }}" class="mt-8 inline-flex items-center gap-2 rounded-md bg-ecpg-navy px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-ecpg-orange">
            Return to Homepage
        </a>
    </main>

    <x-site.footer />
</x-site-layout>
