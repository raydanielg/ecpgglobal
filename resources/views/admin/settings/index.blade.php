<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-gray-800 dark:text-gray-200 leading-tight">System Settings</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="rounded-md bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="rounded-md bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
            @endif

            <div class="grid gap-6 lg:grid-cols-2">
                {{-- Corporate info --}}
                <form method="POST" action="{{ route('dashboard.settings.update') }}" class="space-y-4 rounded-lg border border-gray-200 bg-white p-5">
                    @csrf @method('PUT')
                    <h3 class="text-sm font-semibold text-ecpg-navy">Corporate information</h3>

                    @foreach ([
                        'company.name' => ['Company name', 'text'],
                        'company.tagline' => ['Tagline / slogan', 'text'],
                        'company.email' => ['Official email', 'email'],
                        'company.phone' => ['Official phone', 'text'],
                        'brand.logo' => ['Logo asset path', 'text'],
                    ] as $key => [$label, $type])
                        <div>
                            <label class="block text-xs font-semibold text-ecpg-navy">{{ $label }}</label>
                            <input name="{{ $key }}" type="{{ $type }}" value="{{ old($key, $settings->get($key)) }}"
                                class="mt-1 w-full rounded-md border-gray-300 text-sm focus:border-ecpg-orange focus:ring-ecpg-orange">
                        </div>
                    @endforeach

                    <div>
                        <label class="block text-xs font-semibold text-ecpg-navy">Contact response note</label>
                        <textarea name="contact.response_note" rows="3"
                            class="mt-1 w-full rounded-md border-gray-300 text-sm focus:border-ecpg-orange focus:ring-ecpg-orange">{{ old('contact.response_note', $settings->get('contact.response_note')) }}</textarea>
                    </div>

                    <div class="border-t border-gray-100 pt-4 text-right">
                        <button class="rounded-md bg-ecpg-orange px-5 py-2 text-xs font-semibold text-white hover:bg-ecpg-orange-dark">Save settings</button>
                    </div>
                </form>

                {{-- Integrations --}}
                <div class="rounded-lg border border-gray-200 bg-white p-5">
                    <h3 class="text-sm font-semibold text-ecpg-navy">Integrations</h3>
                    <ul class="mt-4 space-y-3">
                        @foreach ($integrations as $name => $status)
                            <li class="flex items-start gap-3">
                                <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full {{ $status['configured'] ? 'bg-green-500' : 'bg-amber-400' }}"></span>
                                <span>
                                    <span class="block text-xs font-semibold text-ecpg-navy">{{ $name }}</span>
                                    <span class="block text-[11px] text-gray-400">{{ $status['detail'] }}</span>
                                </span>
                                <span class="ml-auto text-[10px] font-semibold {{ $status['configured'] ? 'text-green-600' : 'text-amber-600' }}">
                                    {{ $status['configured'] ? 'Connected' : 'Not configured' }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                    <p class="mt-5 border-t border-gray-100 pt-4 text-[11px] text-gray-400">
                        Credentials live in server-side <code class="font-mono">.env</code> configuration and are never stored or displayed here.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
