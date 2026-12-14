<x-guest-layout>
    <x-auth-page title="Two-Step Verification" subtitle="Confirm access to your account using your authenticator app or a recovery code.">
        <div x-data="{ recovery: false }">
            <form method="POST" action="{{ route('two-factor.login') }}" class="space-y-5">
                @csrf

                <div x-show="! recovery">
                    <label for="code" class="block text-xs font-medium text-gray-600">Authentication Code</label>
                    <input
                        id="code"
                        type="text"
                        inputmode="numeric"
                        name="code"
                        autofocus
                        x-ref="code"
                        autocomplete="one-time-code"
                        placeholder="6-digit code"
                        class="mt-2 block h-10 w-full rounded-md border border-gray-300 bg-white/80 px-3.5 text-sm tracking-widest text-gray-800 placeholder:text-gray-400 shadow-none transition focus:border-ecpg-orange focus:ring-0"
                    >
                </div>

                <div x-cloak x-show="recovery">
                    <label for="recovery_code" class="block text-xs font-medium text-gray-600">Recovery Code</label>
                    <input
                        id="recovery_code"
                        type="text"
                        name="recovery_code"
                        x-ref="recovery_code"
                        autocomplete="one-time-code"
                        placeholder="Emergency recovery code"
                        class="mt-2 block h-10 w-full rounded-md border border-gray-300 bg-white/80 px-3.5 text-sm text-gray-800 placeholder:text-gray-400 shadow-none transition focus:border-ecpg-orange focus:ring-0"
                    >
                </div>

                <button type="submit" class="flex h-10 w-full items-center justify-center rounded-md bg-ecpg-orange text-sm font-semibold text-white transition hover:bg-ecpg-orange-dark">
                    Verify &amp; Sign In
                </button>
            </form>

            <p class="mt-6 text-center">
                <button type="button" x-show="! recovery"
                    x-on:click="recovery = true; $nextTick(() => { $refs.recovery_code.focus() })"
                    class="text-xs font-medium text-gray-600 hover:text-ecpg-orange">
                    Use a recovery code
                </button>
                <button type="button" x-cloak x-show="recovery"
                    x-on:click="recovery = false; $nextTick(() => { $refs.code.focus() })"
                    class="text-xs font-medium text-gray-600 hover:text-ecpg-orange">
                    Use an authentication code
                </button>
            </p>
        </div>
    </x-auth-page>
</x-guest-layout>
