<x-guest-layout>
    <x-auth-page title="Forgot Password" subtitle="Enter your email address and we will send you a password reset link.">
        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-xs font-medium text-gray-600">Email Address</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="you@example.com"
                    class="mt-2 block h-10 w-full rounded-md border border-gray-300 bg-white/80 px-3.5 text-sm text-gray-800 placeholder:text-gray-400 shadow-none transition focus:border-ecpg-orange focus:ring-0"
                >
            </div>

            <button type="submit" class="flex h-10 w-full items-center justify-center rounded-md bg-ecpg-orange text-sm font-semibold text-white transition hover:bg-ecpg-orange-dark">
                Send Reset Link
            </button>
        </form>

        <p class="mt-6 text-center">
            <a href="{{ route('login') }}" class="text-xs font-medium text-gray-600 hover:text-ecpg-orange">
                ← Back to sign in
            </a>
        </p>
    </x-auth-page>
</x-guest-layout>
