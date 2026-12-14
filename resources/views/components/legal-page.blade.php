@props(['title', 'intro' => null])

<x-site-layout>
    <x-site.navbar />

    <main class="mx-auto max-w-3xl px-6 py-32 lg:px-8 lg:py-40">
        <h1 class="text-3xl font-medium tracking-tight text-ecpg-navy sm:text-4xl">{{ $title }}</h1>
        <p class="mt-2 font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">ECPG GLOBAL</p>

        <div class="mt-10 space-y-6 text-sm leading-relaxed text-gray-600">
            @if ($intro)
                <p>{{ $intro }}</p>
            @endif
            {{ $slot }}
        </div>
    </main>

    <x-site.footer />
</x-site-layout>
