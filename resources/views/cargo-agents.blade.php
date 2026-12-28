@php
$steps = [
    ['num' => '1', 'title' => 'Apply', 'text' => 'Submit an application through the designated registration channel.'],
    ['num' => '2', 'title' => 'Review', 'text' => 'Your application and supporting information are reviewed in accordance with the applicable onboarding requirements.'],
    ['num' => '3', 'title' => 'Confirmation', 'text' => 'If eligible, you will receive instructions for accessing the permitted gateway services.'],
];
@endphp

<x-site-layout
    title="Individual Cargo Agents | ECPG GLOBAL"
    description="Learn how eligible independent cargo agents can apply for structured access to gateway services in accordance with local requirements."
>
    <x-site.navbar />

    <main id="main-content">
        <x-site.page-hero
            title="Structured Access for Individual Cargo Agents"
            subtitle="ECPG GLOBAL provides eligible independent cargo agents with a structured approach to accessing specialized gateway infrastructure and cargo processing services."
        />

        {{-- Who can apply --}}
        <section class="bg-white py-16 lg:py-20">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="grid gap-10 lg:grid-cols-2 lg:gap-16">
                    <div>
                        <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Who Can Apply?</p>
                        <p class="mt-4 text-base leading-relaxed text-gray-600">
                            Independent cargo agents who meet the applicable country-specific
                            eligibility and documentation requirements may apply to register
                            for eligible gateway services.
                        </p>
                    </div>
                    <div>
                        <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">How Registration Works</p>
                        <ol class="mt-4 space-y-4">
                            @foreach ($steps as $step)
                                <li class="reveal flex gap-4 rounded-md border border-gray-200 bg-gray-50 p-4">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-ecpg-navy text-sm font-bold text-white">{{ $step['num'] }}</span>
                                    <div>
                                        <p class="text-sm font-semibold text-ecpg-navy">{{ $step['title'] }}</p>
                                        <p class="mt-1 text-sm leading-relaxed text-gray-600">{{ $step['text'] }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </div>

                <p class="mt-10 rounded-md border border-dashed border-gray-300 bg-gray-50 p-4 text-xs leading-relaxed text-gray-500">
                    Registration is subject to verification and does not itself grant regulatory,
                    customs or airport access authorization.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="#agent-registration" class="inline-flex items-center justify-center gap-2 rounded-md bg-ecpg-orange px-7 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-ecpg-orange-dark">
                        Register as a Cargo Agent
                        <x-site.icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a href="/login" class="inline-flex items-center justify-center gap-2 rounded-md border border-ecpg-navy px-7 py-3.5 text-sm font-semibold text-ecpg-navy transition-colors hover:bg-ecpg-navy hover:text-white">
                        Access Agent Portal
                    </a>
                    <a href="/contact?type={{ urlencode('Agent Registration') }}#contact-message" class="inline-flex items-center justify-center gap-2 rounded-md border border-gray-300 px-7 py-3.5 text-sm font-semibold text-ecpg-navy transition-colors hover:border-ecpg-orange hover:text-ecpg-orange">
                        Contact Agent Support
                    </a>
                </div>
            </div>
        </section>

        {{-- Registration enquiry --}}
        <x-site.agent-registration-form />
    </main>

    <x-site.footer />
</x-site-layout>
