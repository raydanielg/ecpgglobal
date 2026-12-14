<x-guest-layout>
    <x-auth-page title="Reset Password" subtitle="Choose a new password for your account.">
        <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div>
                <label for="email" class="block text-xs font-medium text-gray-600">Email Address</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', $request->email) }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="you@example.com"
                    class="mt-2 block h-10 w-full rounded-md border border-gray-300 bg-white/80 px-3.5 text-sm text-gray-800 placeholder:text-gray-400 shadow-none transition focus:border-ecpg-orange focus:ring-0"
                >
            </div>

            <div>
                <label for="password" class="block text-xs font-medium text-gray-600">New Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Enter new password"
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
                    placeholder="Repeat new password"
                    class="mt-2 block h-10 w-full rounded-md border border-gray-300 bg-white/80 px-3.5 text-sm text-gray-800 placeholder:text-gray-400 shadow-none transition focus:border-ecpg-orange focus:ring-0"
                >
            </div>

            <button type="submit" class="flex h-10 w-full items-center justify-center rounded-md bg-ecpg-orange text-sm font-semibold text-white transition hover:bg-ecpg-orange-dark">
                Reset Password
            </button>
        </form>
    </x-auth-page>
</x-guest-layout>
