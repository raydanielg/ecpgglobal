<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Site Footer') }}
            </h2>
            <div class="flex gap-4">
                <a href="{{ route('dashboard.footer.nav.index') }}" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-600 px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                    Navigation
                </a>
                <a href="{{ route('dashboard.footer.subscribers.index') }}" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-600 px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                    Subscribers
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $get = fn (string $key, string $default = '') => old($key, $settings->get($key, $default));
        $input = 'mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 text-sm shadow-sm focus:border-ecpg-orange focus:ring-ecpg-orange';
        $label = 'block text-sm font-medium text-gray-700 dark:text-gray-300';
        $section = 'bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6';
        $heading = 'text-base font-semibold text-gray-900 dark:text-gray-100 border-b border-gray-100 dark:border-gray-700 pb-3 mb-5';
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            @if (session('status'))
                <div class="rounded-md bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('dashboard.footer.update') }}" enctype="multipart/form-data" class="space-y-8">
                @csrf
                @method('PUT')

                <div class="{{ $section }}">
                    <h3 class="{{ $heading }}">Brand &amp; Description</h3>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="footer_tagline" class="{{ $label }}">Tagline</label>
                            <input id="footer_tagline" name="footer_tagline" type="text" value="{{ $get('footer_tagline', $settings->get('footer.tagline', '')) }}" class="{{ $input }}">
                            @error('footer_tagline')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="footer_location" class="{{ $label }}">Location</label>
                            <input id="footer_location" name="footer_location" type="text" value="{{ $get('footer_location', $settings->get('footer.location', '')) }}" class="{{ $input }}">
                            @error('footer_location')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="footer_description" class="{{ $label }}">Corporate Description</label>
                            <textarea id="footer_description" name="footer_description" rows="3" class="{{ $input }}">{{ $get('footer_description', $settings->get('footer.description', '')) }}</textarea>
                            @error('footer_description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="footer_logo" class="{{ $label }}">Footer Logo</label>
                            <div class="mt-1 flex items-center gap-4">
                                <img src="{{ asset($settings->get('footer.logo', 'brand/logo.png')) }}" alt="Current footer logo" class="h-10 w-auto rounded-md bg-ecpg-navy px-2 py-1.5">
                                <input id="footer_logo" name="footer_logo" type="file" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:rounded-md file:border-0 file:bg-ecpg-navy file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-ecpg-navy-light">
                            </div>
                            <p class="mt-1 text-xs text-gray-500">PNG, JPG, SVG or WebP, max 2&nbsp;MB. Leave empty to keep the current logo.</p>
                            @error('footer_logo')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="copyright_name" class="{{ $label }}">Copyright Name</label>
                            <input id="copyright_name" name="copyright_name" type="text" value="{{ $get('copyright_name', $settings->get('footer.copyright_name', 'ECPG GLOBAL')) }}" class="{{ $input }}">
                            <p class="mt-1 text-xs text-gray-500">Rendered as &ldquo;&copy; {{ date('Y') }} {{ $settings->get('footer.copyright_name', 'ECPG GLOBAL') }}. All Rights Reserved.&rdquo;</p>
                            @error('copyright_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="contact_email" class="{{ $label }}">Contact Email</label>
                            <input id="contact_email" name="contact_email" type="email" value="{{ $get('contact_email', $settings->get('contact.email', 'info@ecpgglobal.com')) }}" class="{{ $input }}">
                            @error('contact_email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="contact_phone" class="{{ $label }}">Contact Phone (display)</label>
                            <input id="contact_phone" name="contact_phone" type="text" value="{{ $get('contact_phone', $settings->get('contact.phone', '+255 747 007 587')) }}" class="{{ $input }}">
                            @error('contact_phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="contact_phone_tel" class="{{ $label }}">Contact Phone (tel: link)</label>
                            <input id="contact_phone_tel" name="contact_phone_tel" type="text" value="{{ $get('contact_phone_tel', $settings->get('contact.phone_tel', '+255747007587')) }}" placeholder="+255747007587" class="{{ $input }}">
                            <p class="mt-1 text-xs text-gray-500">Digits only, used in the tel: href.</p>
                            @error('contact_phone_tel')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <div class="{{ $section }}">
                    <h3 class="{{ $heading }}">Newsletter</h3>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="newsletter_heading" class="{{ $label }}">Heading</label>
                            <input id="newsletter_heading" name="newsletter_heading" type="text" value="{{ $get('newsletter_heading', $settings->get('newsletter.heading', '')) }}" class="{{ $input }}">
                            @error('newsletter_heading')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div class="flex items-end pb-1">
                            <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                                <input type="hidden" name="newsletter_enabled" value="0">
                                <input type="checkbox" name="newsletter_enabled" value="1" @checked($settings->get('newsletter.enabled', '1') === '1') class="rounded border-gray-300 text-ecpg-orange focus:ring-ecpg-orange">
                                Newsletter form enabled
                            </label>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="newsletter_description" class="{{ $label }}">Description</label>
                            <textarea id="newsletter_description" name="newsletter_description" rows="2" class="{{ $input }}">{{ $get('newsletter_description', $settings->get('newsletter.description', '')) }}</textarea>
                            @error('newsletter_description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <div class="{{ $section }}">
                    <h3 class="{{ $heading }}">Corporate Relationship</h3>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="corporate_statement" class="{{ $label }}">Statement</label>
                            <textarea id="corporate_statement" name="corporate_statement" rows="2" class="{{ $input }}">{{ $get('corporate_statement', $settings->get('corporate.statement', '')) }}</textarea>
                            @error('corporate_statement')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="xerin_group_url" class="{{ $label }}">Xerin Group URL</label>
                            <input id="xerin_group_url" name="xerin_group_url" type="url" value="{{ $get('xerin_group_url', $settings->get('corporate.xerin_group_url', '')) }}" class="{{ $input }}">
                            @error('xerin_group_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="xerin_market_url" class="{{ $label }}">Xerin Market URL</label>
                            <input id="xerin_market_url" name="xerin_market_url" type="url" value="{{ $get('xerin_market_url', $settings->get('corporate.xerin_market_url', '')) }}" class="{{ $input }}">
                            @error('xerin_market_url')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <div class="{{ $section }}">
                    <h3 class="{{ $heading }}">Official Social Accounts</h3>
                    <p class="mb-5 text-xs text-gray-500">Only accounts listed here appear in the footer. Leave blank to hide an icon.</p>
                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ([
                            'social_facebook' => ['Facebook', 'social.facebook'],
                            'social_instagram' => ['Instagram', 'social.instagram'],
                            'social_tiktok' => ['TikTok', 'social.tiktok'],
                            'social_linkedin' => ['LinkedIn', 'social.linkedin'],
                            'social_x' => ['X (Twitter)', 'social.x'],
                        ] as $field => [$title, $key])
                            <div>
                                <label for="{{ $field }}" class="{{ $label }}">{{ $title }}</label>
                                <input id="{{ $field }}" name="{{ $field }}" type="url" value="{{ $get($field, $settings->get($key, '')) }}" placeholder="https://…" class="{{ $input }}">
                                @error($field)<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="inline-flex items-center rounded-md bg-ecpg-orange px-6 py-2.5 text-sm font-semibold text-white hover:bg-ecpg-orange-dark">
                        Save Footer Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
