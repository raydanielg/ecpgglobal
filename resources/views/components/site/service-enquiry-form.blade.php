@props([
    'title' => 'Request a Gateway Service',
    'subtitle' => 'Tell us what you need to arrange. Our service team will review the shipment requirements and confirm the available service options.',
    'id' => 'service-request',
    'kicker' => 'Service request',
])

@php
$services = [
    'Import Gateway Processing',
    'Export Gateway Processing',
    'Collection & Consolidation',
    'Courier & Postal Processing',
    'Digital Shipment Coordination',
    'Onward Delivery Coordination',
];
$selectedService = old('interest', request('service'));
$accountTypes = \App\Models\User::ACCOUNT_TYPES;
$selectedAccountType = old('account_type', request('account_type'));
$input = 'w-full rounded-md border-gray-300 text-sm text-ecpg-navy placeholder:text-gray-400 focus:border-ecpg-orange focus:ring-ecpg-orange';
$label = 'block text-sm font-medium text-ecpg-navy';
@endphp

<section id="{{ $id }}" class="scroll-mt-24 bg-gray-50 py-24 lg:py-32">
    <div class="mx-auto max-w-3xl px-6 lg:px-8">
        <div class="text-center">
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">{{ $kicker }}</p>
            <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                {{ $title }}
            </h2>
            <p class="mt-4 text-base leading-relaxed text-gray-600">
                {{ $subtitle }}
            </p>
        </div>

        <div class="mt-12 rounded-lg border border-gray-200 bg-white p-8 shadow-sm sm:p-10">
            @if (session('enquiry_success'))
                <div class="flex items-start gap-3 rounded-md border border-green-200 bg-green-50 p-5" role="status">
                    <x-site.icon name="check" class="mt-0.5 w-6 h-6 shrink-0 text-green-600" />
                    <div>
                        <p class="font-semibold text-green-800">Request received.</p>
                        <p class="mt-1 text-sm text-green-700">{{ session('enquiry_success') }}</p>
                    </div>
                </div>
            @else
                @if ($errors->any())
                    <div class="mb-6 rounded-md border border-red-200 bg-red-50 p-4" role="alert">
                        <p class="text-sm text-red-700">We could not submit your request. Please check the required fields and try again.</p>
                    </div>
                @endif
                <form id="service-request-form" method="POST" action="{{ route('partnership-enquiries.store') }}" class="grid grid-cols-1 gap-6 sm:grid-cols-2" novalidate>
                    @csrf
                    <input type="hidden" name="enquiry_type" value="service_request">

                    {{-- Honeypot --}}
                    <div class="hidden" aria-hidden="true">
                        <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>

                    <div>
                        <label for="sr_full_name" class="{{ $label }}">Full Name <span class="text-ecpg-orange">*</span></label>
                        <input id="sr_full_name" name="full_name" type="text" required value="{{ old('full_name') }}" placeholder="Enter your full name" class="{{ $input }} mt-1.5">
                        @error('full_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="sr_company_name" class="{{ $label }}">Company Name <span class="text-xs font-normal text-gray-400">(optional)</span></label>
                        <input id="sr_company_name" name="company_name" type="text" value="{{ old('company_name') }}" placeholder="Enter your company name (optional)" class="{{ $input }} mt-1.5">
                        @error('company_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="sr_email" class="{{ $label }}">Email Address <span class="text-ecpg-orange">*</span></label>
                        <input id="sr_email" name="email" type="email" required value="{{ old('email') }}" placeholder="Enter your email address" class="{{ $input }} mt-1.5">
                        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="sr_phone" class="{{ $label }}">Phone Number <span class="text-xs font-normal text-gray-400">(optional)</span></label>
                        <input id="sr_phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="Include your country code" class="{{ $input }} mt-1.5">
                        @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="account_type" class="{{ $label }}">Account Type <span class="text-xs font-normal text-gray-400">(optional)</span></label>
                        <select id="account_type" name="account_type" class="{{ $input }} mt-1.5">
                            <option value="">Select if applicable</option>
                            @foreach ($accountTypes as $value => $typeLabel)
                                <option value="{{ $value }}" @selected($selectedAccountType === $value)>{{ $typeLabel }}</option>
                            @endforeach
                        </select>
                        @error('account_type')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="interest" class="{{ $label }}">Service Required <span class="text-ecpg-orange">*</span></label>
                        <select id="interest" name="interest" required class="{{ $input }} mt-1.5">
                            <option value="">Select a gateway service</option>
                            @foreach ($services as $opt)
                                <option value="{{ $opt }}" @selected($selectedService === $opt)>{{ $opt }}</option>
                            @endforeach
                        </select>
                        @error('interest')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="sr_origin" class="{{ $label }}">Origin <span class="text-ecpg-orange">*</span></label>
                        <input id="sr_origin" name="shipment_origin" type="text" required value="{{ old('shipment_origin') }}" placeholder="Enter origin country or city" class="{{ $input }} mt-1.5">
                        @error('shipment_origin')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="sr_destination" class="{{ $label }}">Destination <span class="text-ecpg-orange">*</span></label>
                        <input id="sr_destination" name="shipment_destination" type="text" required value="{{ old('shipment_destination') }}" placeholder="Enter destination country or city" class="{{ $input }} mt-1.5">
                        @error('shipment_destination')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="sr_message" class="{{ $label }}">Shipment Description <span class="text-ecpg-orange">*</span></label>
                        <textarea id="sr_message" name="message" rows="5" required placeholder="Briefly describe your goods and shipment requirements" class="{{ $input }} mt-1.5">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="flex items-start gap-3 text-sm text-gray-600">
                            <input type="checkbox" name="consent" value="1" required @checked(old('consent')) class="mt-0.5 rounded border-gray-300 text-ecpg-orange focus:ring-ecpg-orange">
                            <span>
                                I have read the <a href="{{ route('privacy-policy') }}" class="font-medium text-ecpg-navy underline underline-offset-2">Privacy Policy</a>
                                and understand that my information will be used to respond to this enquiry. <span class="text-ecpg-orange">*</span>
                            </span>
                        </label>
                        @error('consent')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-2">
                        <button
                            type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-md bg-ecpg-orange px-8 py-3.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-ecpg-orange-dark disabled:cursor-not-allowed disabled:opacity-70 sm:w-auto"
                        >
                            <span data-label class="inline-flex items-center gap-2">
                                Submit Service Request
                                <x-site.icon name="send" class="w-4 h-4" />
                            </span>
                            <span data-spinner class="hidden items-center gap-2">
                                <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"/></svg>
                                Submitting…
                            </span>
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</section>
