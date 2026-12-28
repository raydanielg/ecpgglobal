<x-guest-layout>
    <x-auth-page title="Create Account" subtitle="Register for ECPG GLOBAL dashboard access.">
        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-xs font-medium text-gray-600">Full Name</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Your name"
                    class="mt-2 block h-10 w-full rounded-md border border-gray-300 bg-white/80 px-3.5 text-sm text-gray-800 placeholder:text-gray-400 shadow-none transition focus:border-ecpg-orange focus:ring-0"
                >
            </div>

            <div>
                <label for="email" class="block text-xs font-medium text-gray-600">Email Address</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="username"
                    placeholder="you@example.com"
                    class="mt-2 block h-10 w-full rounded-md border border-gray-300 bg-white/80 px-3.5 text-sm text-gray-800 placeholder:text-gray-400 shadow-none transition focus:border-ecpg-orange focus:ring-0"
                >
            </div>

            <div>
                <label for="account_type" class="block text-xs font-medium text-gray-600">Account Type</label>
                <select
                    id="account_type"
                    name="account_type"
                    required
                    class="mt-2 block h-10 w-full rounded-md border border-gray-300 bg-white/80 px-3.5 text-sm text-gray-800 shadow-none transition focus:border-ecpg-orange focus:ring-0"
                >
                    <option value="">Select your account type</option>
                    @foreach (\App\Models\User::ACCOUNT_TYPES as $value => $label)
                        <option value="{{ $value }}" @selected(old('account_type', request('type')) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('account_type')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-medium text-gray-600">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Choose a password"
                    class="mt-2 block h-10 w-full rounded-md border border-gray-300 bg-white/80 px-3.5 text-sm text-gray-800 placeholder:text-gray-400 shadow-none transition focus:border-ecpg-orange focus:ring-0"
                >
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-medium text-gray-600">Confirm Password</label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Repeat your password"
                    class="mt-2 block h-10 w-full rounded-md border border-gray-300 bg-white/80 px-3.5 text-sm text-gray-800 placeholder:text-gray-400 shadow-none transition focus:border-ecpg-orange focus:ring-0"
                >
            </div>

            <button type="submit" class="flex h-10 w-full items-center justify-center rounded-md bg-ecpg-orange text-sm font-semibold text-white transition hover:bg-ecpg-orange-dark">
                Create Account
            </button>
        </form>

        <p class="mt-6 text-center">
            <a href="{{ route('login') }}" class="text-xs font-medium text-gray-600 hover:text-ecpg-orange">
                Already registered? Sign in
            </a>
        </p>
    </x-auth-page>
</x-guest-layout>
