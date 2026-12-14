<x-guest-layout>
    <x-auth-page title="Confirm Password" subtitle="This is a secure area. Please confirm your password before continuing.">
        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
            @csrf

            <div>
                <label for="password" class="block text-xs font-medium text-gray-600">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autofocus
                    autocomplete="current-password"
                    placeholder="Enter your password"
                    class="mt-2 block h-10 w-full rounded-md border border-gray-300 bg-white/80 px-3.5 text-sm text-gray-800 placeholder:text-gray-400 shadow-none transition focus:border-ecpg-orange focus:ring-0"
                >
            </div>

            <button type="submit" class="flex h-10 w-full items-center justify-center rounded-md bg-ecpg-orange text-sm font-semibold text-white transition hover:bg-ecpg-orange-dark">
                Confirm
            </button>
        </form>
    </x-auth-page>
</x-guest-layout>
