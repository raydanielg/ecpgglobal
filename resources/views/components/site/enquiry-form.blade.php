@props([
    'title' => "Partner With Us.",
    'subtitle' => 'Connect with our team to explore partnership and collaboration opportunities.',
])

@php
$stakeholderTypes = [
    'Marketplace or seller',
    'Courier or express operator',
    'Airline or air cargo operator',
    'Cargo or logistics company',
    'Postal or EMS operator',
    'Government or airport authority',
    'Business customer',
    'Infrastructure or technology partner',
    'Other',
];
$interests = [
    'Gateway infrastructure development',
    'Gateway operations & management',
    'Origin collection & consolidation',
    'Digital trade infrastructure',
    'Marketplace integration',
    'Airline connectivity',
    'Institutional engagement',
    'Infrastructure & technology collaboration',
    'Other',
];
$selectedStakeholder = old('stakeholder_type', request('stakeholder'));
$input = 'w-full rounded-md border-gray-300 text-sm text-ecpg-navy placeholder:text-gray-400 focus:border-ecpg-orange focus:ring-ecpg-orange';
$label = 'block text-sm font-medium text-ecpg-navy';
@endphp

<section id="contact" class="scroll-mt-24 bg-gray-50 py-24 lg:py-32">
    <div class="mx-auto max-w-3xl px-6 lg:px-8">
        <div class="text-center">
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Partner enquiry</p>
            <h2 class="mt-4 text-3xl font-medium leading-tight tracking-tight text-ecpg-navy sm:text-4xl">
                {{ $title }}
            </h2>
            <p class="mt-4 text-base leading-relaxed text-gray-600">
                {{ $subtitle }}
            </p>
        </div>

        <div class="mt-12 rounded-lg border border-gray-200 bg-white p-8 shadow-sm sm:p-10">
            @if (session('enquiry_success'))
                <div class="flex items-start gap-3 rounded-md border border-green-200 bg-green-50 p-5">
                    <x-site.icon name="check" class="mt-0.5 w-6 h-6 shrink-0 text-green-600" />
                    <div>
                        <p class="font-semibold text-green-800">Enquiry received.</p>
                        <p class="mt-1 text-sm text-green-700">Thank you for your interest in ECPG GLOBAL. Our team will review your enquiry and respond shortly.</p>
                    </div>
                </div>
            @else
                <form id="enquiry-form" method="POST" action="{{ route('partnership-enquiries.store') }}" class="grid grid-cols-1 gap-6 sm:grid-cols-2" novalidate>
                    @csrf
                    <input type="hidden" name="enquiry_type" value="corporate">

                    {{-- Honeypot --}}
                    <div class="hidden" aria-hidden="true">
                        <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>

                    <div>
                        <label for="full_name" class="{{ $label }}">Name <span class="text-ecpg-orange">*</span></label>
                        <input id="full_name" name="full_name" type="text" required value="{{ old('full_name') }}" class="{{ $input }} mt-1.5">
                        @error('full_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="company_name" class="{{ $label }}">Organization <span class="text-ecpg-orange">*</span></label>
                        <input id="company_name" name="company_name" type="text" required value="{{ old('company_name') }}" class="{{ $input }} mt-1.5">
                        @error('company_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="country" class="{{ $label }}">Country <span class="text-ecpg-orange">*</span></label>
                        <input id="country" name="country" type="text" required value="{{ old('country') }}" class="{{ $input }} mt-1.5">
                        @error('country')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="position" class="{{ $label }}">Position <span class="text-xs font-normal text-gray-400">(optional)</span></label>
                        <input id="position" name="position" type="text" value="{{ old('position') }}" class="{{ $input }} mt-1.5">
                        @error('position')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="stakeholder_type" class="{{ $label }}">Stakeholder Type <span class="text-ecpg-orange">*</span></label>
                        <select id="stakeholder_type" name="stakeholder_type" required class="{{ $input }} mt-1.5">
                            <option value="">Select your stakeholder type</option>
                            @foreach ($stakeholderTypes as $opt)
                                <option value="{{ $opt }}" @selected($selectedStakeholder === $opt)>{{ $opt }}</option>
                            @endforeach
                        </select>
                        @error('stakeholder_type')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="interest" class="{{ $label }}">Area of Interest <span class="text-ecpg-orange">*</span></label>
                        <select id="interest" name="interest" required class="{{ $input }} mt-1.5">
                            <option value="">Select an area of interest</option>
                            @foreach ($interests as $opt)
                                <option value="{{ $opt }}" @selected(old('interest', request('interest')) === $opt)>{{ $opt }}</option>
                            @endforeach
                        </select>
                        @error('interest')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="email" class="{{ $label }}">Email <span class="text-ecpg-orange">*</span></label>
                        <input id="email" name="email" type="email" required value="{{ old('email') }}" class="{{ $input }} mt-1.5">
                        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="phone" class="{{ $label }}">Telephone <span class="text-ecpg-orange">*</span></label>
                        <input id="phone" name="phone" type="tel" required value="{{ old('phone') }}" placeholder="+255 ..." class="{{ $input }} mt-1.5">
                        @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="message" class="{{ $label }}">Message <span class="text-ecpg-orange">*</span></label>
                        <textarea id="message" name="message" rows="5" required class="{{ $input }} mt-1.5">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="flex items-start gap-3 text-sm text-gray-600">
                            <input type="checkbox" name="consent" value="1" required @checked(old('consent')) class="mt-0.5 rounded border-gray-300 text-ecpg-orange focus:ring-ecpg-orange">
                            <span>
                                I consent to ECPG GLOBAL processing the information provided to respond to my
                                enquiry, in line with the <a href="{{ route('privacy-policy') }}" class="font-medium text-ecpg-navy underline underline-offset-2">privacy notice</a>. <span class="text-ecpg-orange">*</span>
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
                                Submit Enquiry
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
