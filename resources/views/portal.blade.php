@php
$accountTypes = [
    ['icon' => 'plane', 'title' => 'Airline', 'text' => 'Airline service coordination', 'url' => '/portal?account_type=airline#service-request'],
    ['icon' => 'mail', 'title' => 'Postal Operator', 'text' => 'Postal and EMS service requests', 'url' => '/portal?account_type=postal_operator#service-request'],
    ['icon' => 'zap', 'title' => 'Courier Company', 'text' => 'Courier parcel processing', 'url' => '/portal?account_type=courier_company#service-request'],
    ['icon' => 'boxes', 'title' => 'Freight Forwarder', 'text' => 'Cargo and consolidation coordination', 'url' => '/portal?account_type=freight_forwarder#service-request'],
    ['icon' => 'shopping-bag', 'title' => 'E-Commerce Company', 'text' => 'Cross-border shipment requests', 'url' => '/portal?account_type=ecommerce_company#service-request'],
    ['icon' => 'user', 'title' => 'Individual Cargo Agent', 'text' => 'Eligible agent registration and requests', 'url' => '/partnerships/cargo-agents'],
    ['icon' => 'truck', 'title' => 'Ground Handling Partner', 'text' => 'Authorized operational coordination', 'restricted' => true, 'url' => '/partnerships'],
    ['icon' => 'landmark', 'title' => 'Institutional User', 'text' => 'Restricted institutional access', 'restricted' => true, 'url' => '/partnerships'],
];

$services = [
    'Import Gateway Processing',
    'Export Gateway Processing',
    'Collection & Consolidation',
    'Courier & Postal Processing',
    'Digital Shipment Coordination',
    'Onward Delivery Coordination',
];

$selectedService = request('service');
@endphp

<x-site-layout
    title="Access Service Portal | ECPG GLOBAL"
    description="Access ECPG GLOBAL gateway services — select your account type or gateway service to get started in Dar es Salaam, Tanzania."
>
    <x-site.navbar />

    <main id="main-content">
        <x-site.page-hero
            title="Access Service Portal"
            subtitle="Select your service or account type to get started. If you already have an account, sign in to access the services available to you."
        />

        {{-- Sign in / register --}}
        <section class="bg-white pt-16 lg:pt-20">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="reveal rounded-lg border border-gray-200 bg-gray-50 p-7 sm:flex sm:items-center sm:justify-between sm:gap-6 sm:p-8">
                    <p class="text-sm leading-relaxed text-gray-600">
                        Service accounts are provisioned by our team during onboarding.
                        Already registered? Sign in — otherwise select your account type
                        below and submit a service request to start access.
                    </p>
                    <div class="mt-5 flex shrink-0 flex-col gap-3 sm:mt-0 sm:flex-row">
                        <a href="/login" class="inline-flex items-center justify-center gap-2 rounded-md bg-ecpg-orange px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-ecpg-orange-dark">
                            Sign In
                            <x-site.icon name="arrow-right" class="h-4 w-4" />
                        </a>
                        <a href="#service-request" class="inline-flex items-center justify-center gap-2 rounded-md border border-ecpg-navy px-6 py-3 text-sm font-semibold text-ecpg-navy transition-colors hover:bg-ecpg-navy hover:text-white">
                            Request Account Access
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- Account types --}}
        <section id="account-types" class="scroll-mt-24 bg-white py-16 lg:py-20">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Account types</p>
                <h2 class="mt-4 max-w-3xl text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                    Select your account type.
                </h2>
                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-gray-600">
                    Choose the account type that matches your organization to start a
                    service enquiry, or request access for restricted account types.
                </p>

                <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($accountTypes as $type)
                        <a href="{{ $type['url'] }}" class="reveal group flex h-full flex-col rounded-lg border border-gray-200 bg-white p-5 transition-all hover:border-ecpg-orange hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ecpg-orange">
                            <x-site.icon :name="$type['icon']" class="h-7 w-7 text-ecpg-orange" />
                            <h3 class="mt-4 text-sm font-semibold text-ecpg-navy">{{ $type['title'] }}</h3>
                            <p class="mt-1.5 flex-1 text-xs leading-relaxed text-gray-500">{{ $type['text'] }}</p>
                            @if ($type['restricted'] ?? false)
                                <p class="mt-3 text-[11px] font-medium uppercase tracking-[0.08em] text-gray-400">Restricted — subject to agreed roles</p>
                                <span class="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-ecpg-navy group-hover:text-ecpg-orange">
                                    Request access
                                    <x-site.icon name="arrow-right" class="h-3.5 w-3.5" />
                                </span>
                            @else
                                <span class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-ecpg-orange group-hover:text-ecpg-orange-dark">
                                    Select
                                    <x-site.icon name="arrow-right" class="h-3.5 w-3.5" />
                                </span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Service + gateway selector --}}
        <section class="bg-gray-50 py-16 lg:py-20">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="reveal rounded-lg border border-gray-200 bg-white p-7 sm:p-9">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Service &amp; gateway</p>
                    <h2 class="mt-4 text-2xl font-medium tracking-tight text-ecpg-navy">Start a service request.</h2>
                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-gray-600">
                        Select your service country and the gateway service you need.
                    </p>

                    <form method="GET" action="{{ route('portal') }}#service-request" class="mt-7 grid gap-5 sm:grid-cols-2">
                        @if (request('account_type'))
                            <input type="hidden" name="account_type" value="{{ request('account_type') }}">
                        @endif
                        <div>
                            <label for="gateway" class="block text-sm font-medium text-ecpg-navy">Country / Gateway</label>
                            <select id="gateway" name="gateway" class="mt-1.5 w-full rounded-md border-gray-300 text-sm focus:border-ecpg-orange focus:ring-ecpg-orange">
                                <option>Dar es Salaam, Tanzania</option>
                            </select>
                        </div>
                        <div>
                            <label for="service" class="block text-sm font-medium text-ecpg-navy">Gateway Service</label>
                            <select id="service" name="service" class="mt-1.5 w-full rounded-md border-gray-300 text-sm focus:border-ecpg-orange focus:ring-ecpg-orange">
                                <option value="">Select a gateway service</option>
                                @foreach ($services as $service)
                                    <option value="{{ $service }}" @selected($selectedService === $service)>{{ $service }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex flex-col gap-3 sm:col-span-2 sm:flex-row">
                            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-md bg-ecpg-navy px-7 py-3 text-sm font-semibold text-white transition-colors hover:bg-ecpg-navy-light">
                                Continue
                                <x-site.icon name="arrow-right" class="h-4 w-4 text-ecpg-orange" />
                            </button>
                            <a href="/contact" class="inline-flex items-center justify-center gap-2 rounded-md border border-gray-300 px-7 py-3 text-sm font-semibold text-ecpg-navy transition-colors hover:border-ecpg-orange hover:text-ecpg-orange">
                                Need Help?
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        {{-- Service request form — keeps the selected service --}}
        <x-site.service-enquiry-form id="service-request" />
    </main>

    <x-site.footer />
</x-site-layout>
