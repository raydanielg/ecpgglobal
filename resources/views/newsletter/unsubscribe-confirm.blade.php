<x-site-layout>
    <x-site.navbar />

    <main class="mx-auto max-w-xl px-6 py-32 lg:px-8 lg:py-40">
        <h1 class="text-3xl font-medium tracking-tight text-ecpg-navy sm:text-4xl">Confirm Unsubscribe</h1>
        <p class="mt-2 font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">ECPG GLOBAL</p>

        <p class="mt-6 text-sm leading-relaxed text-gray-600">
            You are about to unsubscribe <strong class="text-ecpg-navy">{{ $subscriber->email }}</strong>
            from ECPG GLOBAL corporate announcements, development updates and insights.
        </p>

        <form method="POST" action="{{ URL::signedRoute('newsletter.unsubscribe', ['subscriber' => $subscriber->token]) }}" class="mt-8">
            @csrf
            <button type="submit" class="inline-flex items-center gap-2 rounded-md bg-ecpg-orange px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-ecpg-orange-dark">
                Confirm Unsubscribe
            </button>
            <a href="{{ route('home') }}" class="ml-4 text-sm font-medium text-ecpg-navy underline underline-offset-2">Keep my subscription</a>
        </form>
    </main>

    <x-site.footer />
</x-site-layout>
