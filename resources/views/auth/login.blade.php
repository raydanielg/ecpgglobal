<x-guest-layout>
    <div class="relative min-h-screen overflow-hidden bg-[#101827] font-sans">
        <picture>
            <source media="(max-width: 640px)" srcset="{{ asset('images/homepage/01-homepage-hero-mobile.webp') }}">
            <img
                src="{{ asset('images/homepage/01-homepage-hero.webp') }}"
                alt="ECPG GLOBAL secure access background"
                class="absolute inset-0 h-full w-full object-cover"
                fetchpriority="high"
            >
        </picture>

        <div class="absolute inset-0 bg-black/45"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-[#13241f]/80 via-[#2b2418]/35 to-black/40"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-black/10"></div>

        {{-- Toast notifications --}}
        @if ($errors->any() || session('status'))
            <div class="fixed inset-x-0 top-5 z-50 flex justify-center px-4">
                <div id="login-toast" class="flex w-full max-w-sm items-start gap-3 rounded-lg border px-4 py-3 shadow-2xl backdrop-blur-md transition-all duration-300 {{ $errors->any() ? 'border-red-200/60 bg-red-50/95' : 'border-green-200/60 bg-green-50/95' }}">
                    <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $errors->any() ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600' }}">
                        <x-site.icon :name="$errors->any() ? 'x' : 'check'" class="h-3.5 w-3.5" />
                    </span>
                    <div class="flex-1 text-xs leading-relaxed">
                        @if ($errors->any())
                            <p class="font-semibold text-red-800">Sign-in failed</p>
                            <ul class="mt-0.5 space-y-0.5 text-red-700">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="font-semibold text-green-800">{{ session('status') }}</p>
                        @endif
                    </div>
                    <button type="button" onclick="document.getElementById('login-toast').remove()" aria-label="Dismiss" class="-m-1 shrink-0 rounded p-1 {{ $errors->any() ? 'text-red-400 hover:text-red-600' : 'text-green-400 hover:text-green-600' }}">
                        <x-site.icon name="x" class="h-3.5 w-3.5" />
                    </button>
                </div>
            </div>
        @endif

        <main class="relative z-10 flex min-h-screen items-center justify-center px-6 py-10 lg:justify-end lg:px-32 xl:px-40">
            <section class="w-full max-w-[320px] rounded-lg bg-white/95 px-7 py-8 text-[#111827] shadow-2xl backdrop-blur-sm">
                <div class="text-center">
                    <img src="{{ asset('brand/logo.png') }}" alt="ECPG GLOBAL — Simplify Cross-Border Trade" class="mx-auto h-14 w-auto">
                    <h1 class="mt-7 text-lg font-semibold tracking-tight">Welcome Back</h1>
                    <p class="mt-1 text-xs tracking-wide text-gray-500">Sign in to your ECPG GLOBAL account</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="mt-7 space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-medium text-gray-600">Email Address</label>
                        <div class="relative mt-2">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                                <x-site.icon name="mail" class="h-3.5 w-3.5" />
                            </span>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="you@example.com"
                                class="block h-10 w-full rounded-md border border-gray-300 bg-white/80 pl-10 pr-3.5 text-sm text-gray-800 placeholder:text-gray-400 shadow-none transition focus:border-ecpg-orange focus:ring-0"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-medium text-gray-600">Password</label>
                        <div class="relative mt-2">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                                <x-site.icon name="lock" class="h-3.5 w-3.5" />
                            </span>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Enter your password"
                                class="block h-10 w-full rounded-md border border-gray-300 bg-white/80 pl-10 pr-10 text-sm text-gray-800 placeholder:text-gray-400 shadow-none transition focus:border-ecpg-orange focus:ring-0"
                            >
                            <button type="button" data-toggle-password aria-label="Show password" class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-ecpg-orange">
                                <x-site.icon name="eye" class="h-3.5 w-3.5 icon-eye" />
                                <x-site.icon name="eye-off" class="hidden h-3.5 w-3.5 icon-eye-off" />
                            </button>
                        </div>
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

                    <button type="submit" class="flex h-10 w-full items-center justify-center rounded-md bg-ecpg-orange text-sm font-semibold text-white shadow-lg shadow-ecpg-orange/30 transition hover:bg-ecpg-orange-dark">
                        Sign In
                    </button>
                </form>
            </section>
        </main>

        <footer class="absolute bottom-6 left-6 z-10 text-[10px] text-white/40">
            &copy; {{ date('Y') }} ECPG GLOBAL. All rights reserved.
        </footer>
    </div>

    <script>
        document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
            button.addEventListener('click', function () {
                var input = document.getElementById('password');
                var visible = input.type === 'text';
                input.type = visible ? 'password' : 'text';
                button.querySelector('.icon-eye').classList.toggle('hidden', !visible);
                button.querySelector('.icon-eye-off').classList.toggle('hidden', visible);
                button.setAttribute('aria-label', visible ? 'Show password' : 'Hide password');
            });
        });

        // Auto-dismiss toast after 6 seconds
        setTimeout(function () {
            var toast = document.getElementById('login-toast');
            if (toast) {
                toast.classList.add('opacity-0', '-translate-y-2');
                setTimeout(function () { toast.remove(); }, 300);
            }
        }, 6000);
    </script>
</x-guest-layout>
