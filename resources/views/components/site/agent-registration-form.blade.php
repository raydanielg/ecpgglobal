@props([
    'title' => 'Register as a Cargo Agent',
    'subtitle' => 'Complete the enquiry below to express your interest in accessing eligible ECPG GLOBAL gateway services as an independent cargo agent. Our team will confirm the registration process and applicable requirements.',
    'id' => 'agent-registration',
])

@php
$gateways = ['Dar es Salaam, Tanzania', 'Other — expanding regions'];
$selectedGateway = old('preferred_gateway', request('gateway'));
$input = 'w-full rounded-md border-gray-300 text-sm text-ecpg-navy placeholder:text-gray-400 focus:border-ecpg-orange focus:ring-ecpg-orange';
$label = 'block text-sm font-medium text-ecpg-navy';
@endphp

<section id="{{ $id }}" class="scroll-mt-24 bg-gray-50 py-24 lg:py-32">
    <div class="mx-auto max-w-3xl px-6 lg:px-8">
        <div class="text-center">
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-ecpg-orange">Registration enquiry</p>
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
                        <p class="font-semibold text-green-800">Registration enquiry received.</p>
                        <p class="mt-1 text-sm text-green-700">{{ session('enquiry_success') }}</p>
                    </div>
                </div>
            @else
                @if ($errors->any())
                    <div class="mb-6 rounded-md border border-red-200 bg-red-50 p-4" role="alert">
                        <p class="text-sm text-red-700">We could not submit your registration enquiry. Please check the required information and try again.</p>
                    </div>
                @endif
                <form method="POST" action="{{ route('partnership-enquiries.store') }}" class="grid grid-cols-1 gap-6 sm:grid-cols-2" novalidate>
                    @csrf
                    <input type="hidden" name="enquiry_type" value="agent_registration">

                    {{-- Honeypot --}}
                    <div class="hidden" aria-hidden="true">
                        <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>

                    <div>
                        <label for="ar_full_name" class="{{ $label }}">Full Name <span class="text-ecpg-orange">*</span></label>
                        <input id="ar_full_name" name="full_name" type="text" required value="{{ old('full_name') }}" placeholder="Enter your full name" class="{{ $input }} mt-1.5">
                        @error('full_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="ar_email" class="{{ $label }}">Email Address <span class="text-ecpg-orange">*</span></label>
                        <input id="ar_email" name="email" type="email" required value="{{ old('email') }}" placeholder="Enter your email address" class="{{ $input }} mt-1.5">
                        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="ar_phone" class="{{ $label }}">Phone Number <span class="text-ecpg-orange">*</span></label>
                        <input id="ar_phone" name="phone" type="tel" required value="{{ old('phone') }}" placeholder="Include your country code" class="{{ $input }} mt-1.5">
                        @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="ar_country" class="{{ $label }}">Country <span class="text-ecpg-orange">*</span></label>
                        <input id="ar_country" name="country" type="text" required value="{{ old('country') }}" placeholder="Select your country" class="{{ $input }} mt-1.5">
                        @error('country')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="preferred_gateway" class="{{ $label }}">Preferred Gateway <span class="text-ecpg-orange">*</span></label>
                        <select id="preferred_gateway" name="preferred_gateway" required class="{{ $input }} mt-1.5">
                            <option value="">Select your preferred gateway</option>
                            @foreach ($gateways as $opt)
                                <option value="{{ $opt }}" @selected($selectedGateway === $opt)>{{ $opt }}</option>
                            @endforeach
                        </select>
                        @error('preferred_gateway')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="ar_company_name" class="{{ $label }}">Business Name <span class="text-xs font-normal text-gray-400">(optional)</span></label>
                        <input id="ar_company_name" name="company_name" type="text" value="{{ old('company_name') }}" placeholder="Enter your business name, if applicable (optional)" class="{{ $input }} mt-1.5">
                        @error('company_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="agent_experience" class="{{ $label }}">Agent Experience <span class="text-xs font-normal text-gray-400">(optional)</span></label>
                        <textarea id="agent_experience" name="agent_experience" rows="3" placeholder="Briefly describe your cargo handling or coordination experience (optional)" class="{{ $input }} mt-1.5">{{ old('agent_experience') }}</textarea>
                        @error('agent_experience')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="ar_message" class="{{ $label }}">Additional Information <span class="text-xs font-normal text-gray-400">(optional)</span></label>
                        <textarea id="ar_message" name="message" rows="3" placeholder="Tell us what services you require (optional)" class="{{ $input }} mt-1.5">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="flex items-start gap-3 text-sm text-gray-600">
                            <input type="checkbox" name="consent" value="1" required @checked(old('consent')) class="mt-0.5 rounded border-gray-300 text-ecpg-orange focus:ring-ecpg-orange">
                            <span>
                                I have read the <a href="{{ route('privacy-policy') }}" class="font-medium text-ecpg-navy underline underline-offset-2">Privacy Policy</a>
                                and understand that my information will be used to review and respond to my registration enquiry. <span class="text-ecpg-orange">*</span>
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
                                Submit Registration Enquiry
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
