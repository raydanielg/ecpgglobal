@props(['title', 'subtitle' => null])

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
            <div id="auth-toast" role="status" onclick="this.remove()" class="inline-flex w-auto max-w-[90vw] cursor-pointer items-center gap-2 whitespace-nowrap rounded-md border px-5 py-2.5 shadow-xl backdrop-blur-md transition-all duration-300 sm:max-w-2xl {{ $errors->any() ? 'border-red-200/60 bg-red-50/95 text-red-700' : 'border-green-200/60 bg-green-50/95 text-green-700' }}">
                <x-site.icon :name="$errors->any() ? 'x' : 'check'" class="h-3 w-3 shrink-0" />
                <p class="truncate text-xs font-medium leading-snug">
                    {{ $errors->any() ? $errors->first() : session('status') }}
                </p>
            </div>
        </div>
    @endif

    <main class="relative z-10 flex min-h-screen items-center justify-center px-6 py-10 lg:justify-end lg:px-32 xl:px-40">
        <section class="w-full max-w-[320px] rounded-lg bg-white/95 px-7 py-8 text-[#111827] shadow-2xl backdrop-blur-sm">
            <div class="text-center">
                <img src="{{ asset('brand/logo.png') }}" alt="ECPG GLOBAL — Simplifying Cross-Border Trade" class="mx-auto h-14 w-auto">
                <h1 class="mt-7 text-lg font-semibold tracking-tight">{{ $title }}</h1>
                @if ($subtitle)
                    <p class="mt-2 text-xs leading-relaxed tracking-wide text-gray-500">{{ $subtitle }}</p>
                @endif
            </div>

            <div class="mt-7">
                {{ $slot }}
            </div>
        </section>
    </main>

    <footer class="absolute bottom-6 left-6 z-10 text-[10px] text-white/40">
        &copy; {{ date('Y') }} ECPG GLOBAL. All rights reserved.
    </footer>
</div>

<script>
    // Submit buttons: spinner + disabled state during submission
    document.querySelectorAll('main form').forEach(function (form) {
        form.addEventListener('submit', function () {
            var btn = form.querySelector('button[type="submit"]');
            if (!btn || btn.dataset.loading) return;
            btn.dataset.loading = '1';
            btn.disabled = true;
            btn.classList.add('cursor-wait', 'opacity-90');
            btn.innerHTML =
                '<svg class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" aria-hidden="true">' +
                '<circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity="0.25"/>' +
                '<path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>' +
                '</svg><span class="ml-2">Please wait…</span>';
        });
    });

    // Auto-dismiss toast after 6 seconds
    setTimeout(function () {
        var toast = document.getElementById('auth-toast');
        if (toast) {
            toast.classList.add('opacity-0', '-translate-y-2');
            setTimeout(function () { toast.remove(); }, 300);
        }
    }, 6000);
</script>
