<x-site-layout>
    <x-site.navbar />

    <main class="mx-auto max-w-xl px-6 py-32 lg:px-8 lg:py-40">
        <h1 class="text-3xl font-medium tracking-tight text-ecpg-navy sm:text-4xl">Unsubscribe</h1>
        <p class="mt-2 font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">ECPG GLOBAL</p>

        <p class="mt-6 text-sm leading-relaxed text-gray-600">
            Enter the email address you subscribed with and we will send you a secure
            link to confirm your unsubscription from ECPG GLOBAL corporate updates.
        </p>

        @if (session('unsubscribe_status') === 'sent')
            <div class="mt-8 rounded-md border border-green-200 bg-green-50 p-5" role="status">
                <p class="font-semibold text-green-800">Check your inbox.</p>
                <p class="mt-1 text-sm text-green-700">
                    If that address is subscribed, an email with a confirmation link is on its way.
                </p>
            </div>
        @else
            <form method="POST" action="{{ route('newsletter.unsubscribe.request') }}" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-ecpg-navy">Email Address <span class="text-ecpg-orange">*</span></label>
                    <input id="email" name="email" type="email" required value="{{ old('email') }}"
                        class="mt-1.5 w-full rounded-md border-gray-300 text-sm text-ecpg-navy placeholder:text-gray-400 focus:border-ecpg-orange focus:ring-ecpg-orange">
                    @error('email', 'unsubscribe')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="inline-flex items-center gap-2 rounded-md bg-ecpg-orange px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-ecpg-orange-dark">
                    Send Unsubscribe Link
                </button>
            </form>
        @endif
    </main>

    <x-site.footer />
</x-site-layout>
