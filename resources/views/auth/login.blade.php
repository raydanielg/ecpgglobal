<x-guest-layout>
    <x-auth-page title="Welcome Back" subtitle="Sign in to your ECPG GLOBAL account">
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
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

            <div>
                <label for="password" class="block text-xs font-medium text-gray-600">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Enter your password"
                    class="mt-2 block h-10 w-full rounded-md border border-gray-300 bg-white/80 px-3.5 text-sm text-gray-800 placeholder:text-gray-400 shadow-none transition focus:border-ecpg-orange focus:ring-0"
                >
            </div>

            <div class="flex items-center justify-between gap-3">
                <label for="remember_me" class="flex items-center gap-2 text-xs text-gray-600">
                    <input id="remember_me" name="remember" type="checkbox" class="h-3.5 w-3.5 rounded border-gray-300 text-ecpg-orange shadow-none focus:ring-ecpg-orange">
                    <span>Remember me</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-medium text-gray-700 hover:text-ecpg-orange">
                        Forgot password?
                    </a>
                @endif
            </div>

            <button type="submit" class="flex h-10 w-full items-center justify-center rounded-md bg-ecpg-orange text-sm font-semibold text-white transition hover:bg-ecpg-orange-dark">
                Sign In
            </button>
        </form>
    </x-auth-page>
</x-guest-layout>
