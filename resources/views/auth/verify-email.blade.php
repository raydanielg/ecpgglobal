<x-guest-layout>
    <x-auth-page title="Verify Your Email" subtitle="Before continuing, please verify your email address by clicking the link we just emailed to you. If you didn't receive it, we will gladly send another.">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="flex h-10 w-full items-center justify-center rounded-md bg-ecpg-orange text-sm font-semibold text-white transition hover:bg-ecpg-orange-dark">
                Resend Verification Email
            </button>
        </form>

        <div class="mt-6 flex items-center justify-center gap-4 text-center">
            <a href="{{ route('profile.show') }}" class="text-xs font-medium text-gray-600 hover:text-ecpg-orange">
                Edit Profile
            </a>
            <span class="text-gray-300">·</span>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="text-xs font-medium text-gray-600 hover:text-ecpg-orange">
                    Log Out
                </button>
            </form>
        </div>
    </x-auth-page>
</x-guest-layout>
